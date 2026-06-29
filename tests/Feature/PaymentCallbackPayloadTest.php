<?php

namespace Tests\Feature;

use App\Http\Controllers\Api\PaymentController;
use Illuminate\Http\Request;
use Tests\TestCase;

class PaymentCallbackPayloadTest extends TestCase
{
    public function test_it_extracts_reference_and_transaction_from_loose_payload(): void
    {
        $controller = new class extends PaymentController {
            public function parse(Request $request): array
            {
                return $this->extractCallbackPayload($request);
            }
        };

        $request = Request::create(
            '/api/payments/callback',
            'POST',
            [],
            [],
            [],
            ['CONTENT_TYPE' => 'application/json'],
            '{response:{reference_no:DH-ARQRMNZO-1782482356,transaction_id:2202201321,response_code:200}}'
        );

        $payload = $controller->parse($request);

        $this->assertSame('DH-ARQRMNZO-1782482356', $payload['reference']);
        $this->assertSame('2202201321', $payload['transaction_id']);
        $this->assertSame('200', $payload['response_code']);
    }
}
