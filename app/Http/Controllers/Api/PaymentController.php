<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function initiate(Request $request)
    {
        $validated = $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'phone_number' => 'required|string',
            'amount'       => 'required|numeric|min:1',
        ]);

        $booking = Booking::findOrFail($validated['booking_id']);

        // Generate unique reference
        $reference = 'DH-' . strtoupper(Str::random(8)) . '-' . time();

        // Call ZynlePay MoMo deposit
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post(env('ZYNLEPAY_BASE_URL') . '/zynlepay/jsonapi', [
                'auth' => [
                    'merchant_id' => env('ZYNLEPAY_MERCHANT_CODE'),
                    'api_id'      => env('ZYNLEPAY_API_ID'),
                    'api_key'     => env('ZYNLEPAY_API_KEY'),
                    'channel'     => 'momo',
                ],
                'data' => [
                    'method'       => 'runBillPayment',
                    'sender_id'    => $validated['phone_number'],
                    'reference_no' => $reference,
                    'amount'       => (string) $validated['amount'],
                    'callback_url' => env('ZYNLEPAY_CALLBACK_URL'),
                ],
            ]);

        $data = $response->json();

        Log::info('ZynlePay initiate response', $data ?? []);

        // FIX: ZynlePay nests the actual payload under a "response" key,
        // e.g. { "response": { "response_code": "120", ... } }.
        // Reading $data['response_code'] directly was always null, so the
        // success check below never matched and every initiate attempt
        // (including genuinely successful ones) fell through to the 422
        // failure branch. Unwrap it here, with a safe fallback in case
        // ZynlePay ever returns a flat (non-nested) payload instead.
        $result = $data['response'] ?? $data ?? [];

        // Save payment record regardless of outcome
        $payment = Payment::create([
            'booking_id'           => $booking->id,
            'reference'            => $reference,
            'transaction_id'       => $result['transaction_id'] ?? null,
            'phone_number'         => $validated['phone_number'],
            'amount'               => $validated['amount'],
            'operator'             => $result['operator'] ?? null,
            'status'               => 'pending',
            'response_code'        => $result['response_code'] ?? null,
            'response_description' => $result['response_description'] ?? null,
        ]);

        // Update booking payment status
        $booking->update(['payment_status' => 'pending']);

        // response_code 120 = "Transaction is initiated" (i.e. push sent,
        // awaiting PIN on the customer's phone) — this is a pending
        // success state, not a failure.
        if (isset($result['response_code']) && $result['response_code'] == '120') {
            return response()->json([
                'message'        => 'Payment initiated. Check your phone for a prompt.',
                'reference'      => $reference,
                'transaction_id' => $result['transaction_id'] ?? null,
                'status'         => 'pending',
            ], 200);
        }

        return response()->json([
            'message' => 'Payment initiation failed. Try again or pay later.',
            'details' => $result,
        ], 422);
    }

    public function callback(Request $request)
    {
        $callbackData = $this->extractCallbackPayload($request);
        $data = $callbackData['data'];
        $result = $callbackData['result'];
        $reference = $callbackData['reference'];
        $transactionId = $callbackData['transaction_id'];
        $responseCode = $callbackData['response_code'];

        Log::info('ZynlePay callback received', [
            'method' => $request->method(),
            'query' => $request->query(),
            'raw_body' => $request->getContent(),
            'parsed_data' => $data,
        ]);

        $payment = Payment::where('reference', $reference)
            ->orWhere('transaction_id', $transactionId)
            ->first();

        if (!$payment) {
            Log::warning('ZynlePay callback: payment not found, acknowledging webhook', compact('reference', 'transactionId', 'result'));
            return response()->json([
                'message' => 'Callback received. Payment record not found yet.',
                'reference' => $reference,
                'transaction_id' => $transactionId,
            ], 200);
        }

$status = match ($responseCode) {
    '200', '00', '000', 'TS', '100' => 'paid',
    '120' => 'pending',
    default => 'failed',
};

        $payment->update([
            'status'               => $status,
            'transaction_id'       => $transactionId ?: $payment->transaction_id,
            'operator'             => $result['operator'] ?? $payment->operator,
            'response_code'        => $responseCode,
            'response_description' => $result['response_description'] ?? $result['responseDescription'] ?? null,
        ]);

        $bookingUpdate = ['payment_status' => $status];
        if ($status === 'paid') {
            $bookingUpdate['status'] = 'Confirmed';
        }

        $payment->booking->update($bookingUpdate);

        return response()->json(['message' => 'Callback processed'], 200);
    }

    protected function extractCallbackPayload(Request $request): array
    {
        $rawBody = $request->getContent();
        $data = $request->all();
        $query = $request->query();

        if (empty($data) && !empty($rawBody)) {
            $decoded = json_decode($rawBody, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $data = $decoded;
            } elseif (str_contains($rawBody, '=')) {
                parse_str($rawBody, $parsed);
                if (!empty($parsed)) {
                    $data = $parsed;
                }
            } else {
                $data = $this->parseLooseCallbackPayload($rawBody);
            }
        }

        if (empty($data) && !empty($query)) {
            $data = $query;
        }

        $result = $data['response'] ?? $data;
        if (is_array($result) && isset($result['response'])) {
            $result = $result['response'];
        }

        $reference = $result['reference_no'] ?? $result['reference'] ?? $result['referenceNo'] ?? $data['reference_no'] ?? $data['reference'] ?? $data['referenceNo'] ?? '';
        $transactionId = $result['transaction_id'] ?? $result['transactionId'] ?? $data['transaction_id'] ?? $data['transactionId'] ?? '';
        $responseCode = $result['response_code'] ?? $result['responseCode'] ?? $data['response_code'] ?? $data['responseCode'] ?? null;

        return [
            'data' => $data,
            'result' => $result,
            'reference' => $reference,
            'transaction_id' => $transactionId,
            'response_code' => $responseCode,
        ];
    }

    protected function parseLooseCallbackPayload(string $rawBody): array
    {
        $payload = [];

        foreach (['reference_no', 'referenceNo', 'reference'] as $field) {
            if (preg_match('/' . preg_quote($field, '/') . '\s*:\s*([^,}\s]+)/i', $rawBody, $matches)) {
                $payload['reference'] = trim($matches[1], "\"'");
                break;
            }
        }

        foreach (['transaction_id', 'transactionId'] as $field) {
            if (preg_match('/' . preg_quote($field, '/') . '\s*:\s*([^,}\s]+)/i', $rawBody, $matches)) {
                $payload['transaction_id'] = trim($matches[1], "\"'");
                break;
            }
        }

        foreach (['response_code', 'responseCode'] as $field) {
            if (preg_match('/' . preg_quote($field, '/') . '\s*:\s*([^,}\s]+)/i', $rawBody, $matches)) {
                $payload['response_code'] = trim($matches[1], "\"'");
                break;
            }
        }

        return $payload;
    }
public function checkStatus(Request $request)
{
    $validated = $request->validate([
        'reference' => 'required|string',
    ]);

    $payment = Payment::where('reference', $validated['reference'])->first();

    if (!$payment) {
        return response()->json(['message' => 'Payment not found'], 404);
    }

    // If already resolved locally, return immediately without calling ZynlePay
    if (in_array($payment->status, ['paid', 'failed'])) {
        return response()->json([
            'status'         => $payment->status,
            'reference'      => $payment->reference,
            'transaction_id' => $payment->transaction_id,
        ]);
    }

    try {
        $response = Http::withoutVerifying()
            ->withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post('https://sandbox.zynlepay.com/zynlepay/jsonapi/paymentstatus', [
                'auth' => [
                    'merchant_id' => env('ZYNLEPAY_MERCHANT_CODE'),
                    'api_id'      => env('ZYNLEPAY_API_ID'),
                    'api_key'     => env('ZYNLEPAY_API_KEY'),
                    'channel'     => 'momo',
                ],
                'data' => [
                    'reference_no'   => $payment->reference,
                    'transaction_id' => $payment->transaction_id,
                ],
            ]);

        $data = $response->json();
        Log::info('ZynlePay status check response', $data ?? []);

        // Handle BOTH nested and flat response structures
        // Nested: { "response": { "response_code": "200", ... } }
        // Flat:   { "response_code": "990", "message": "..." }
        $result = $data['response'] ?? $data ?? [];
        $responseCode = $result['response_code'] 
            ?? $result['responseCode'] 
            ?? $data['response_code'] 
            ?? null;
        $responseDesc = $result['response_description'] 
            ?? $result['responseDescription'] 
            ?? $data['message'] 
            ?? null;

        Log::info('ZynlePay parsed response code', [
            'code' => $responseCode,
            'desc' => $responseDesc,
        ]);

        // 990 = too early to determine status, keep polling
        if ($responseCode === '990') {
            return response()->json([
                'status'    => 'pending',
                'reference' => $payment->reference,
                'message'   => 'Still processing. Please wait...',
            ]);
        }

        // Success codes
        if (in_array($responseCode, ['200', '00', '000', 'TS', '100'])) {
            $payment->update([
                'status'               => 'paid',
                'response_code'        => $responseCode,
                'response_description' => $responseDesc,
            ]);

            $payment->booking->update([
                'payment_status' => 'paid',
                'status'         => 'Confirmed',
            ]);

            return response()->json([
                'status'         => 'paid',
                'reference'      => $payment->reference,
                'transaction_id' => $payment->transaction_id,
            ]);
        }

        // Explicit failure codes
        if (in_array($responseCode, ['400', '500', '404', '999'])) {
            $payment->update([
                'status'               => 'failed',
                'response_code'        => $responseCode,
                'response_description' => $responseDesc,
            ]);

            return response()->json([
                'status'    => 'failed',
                'reference' => $payment->reference,
                'message'   => $responseDesc,
            ]);
        }

        // Unknown code — keep as pending, log for investigation
        Log::warning('ZynlePay unknown response code', [
            'code' => $responseCode,
            'full_response' => $data,
        ]);

        return response()->json([
            'status'    => 'pending',
            'reference' => $payment->reference,
        ]);

    } catch (\Exception $e) {
        Log::error('ZynlePay status check error', ['error' => $e->getMessage()]);

        return response()->json([
            'status'    => $payment->status,
            'reference' => $payment->reference,
        ]);
    }
}}