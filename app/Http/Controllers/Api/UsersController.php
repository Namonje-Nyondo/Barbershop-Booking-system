<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    // Register a new user
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']), // Securely encrypt password
        ]);

        // Create a secure token for this new user
        $token = $user->createToken('auth_token')->plainTextToken;

        // If the request wants JSON (like your Flutter mobile app)
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'User registered successfully!',
                'access_token' => $token,
                'token_type' => 'Bearer',
            ], 201);
        }

        // For standard web browser forms, log them in via session and redirect!
        Auth::login($user);
        return redirect('/dashboard');
    }

    // Login an existing user
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $validated['email'])->first();

        // Check if user exists and password is correct
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json(['message' => 'Invalid login credentials'], 401);
            }
            return back()->withErrors(['email' => 'Invalid login credentials']);
        }

        // Generate a fresh token
        $token = $user->createToken('auth_token')->plainTextToken;

        // If the request wants JSON (like Flutter)
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'message' => 'Logged in successfully!',
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '+1 323 555 0100', // Falls back if columns are nullable
                    'role' => $user->role ?? 'BARBER ADMIN',
                    'studio_assignment' => $user->studio_assignment ?? 'Main Luxury Suite • Studio 4',
                ]
            ]);
        }

        // For standard web browser forms, sign into state session and go to workspace
        Auth::login($user);
        return redirect('/dashboard');
    }
}