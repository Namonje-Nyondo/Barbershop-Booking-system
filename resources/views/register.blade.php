<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Register - DaHustla Barbershop</title>

    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png') }}" />

    <style>
        body {
            background-color: #191b28;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-container {
            max-width: 900px;
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            min-height: 520px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }
        .auth-brand-panel {
            flex: 1;
            background-color: #14151f;
            background-image: linear-gradient(160deg, #14151f 0%, #1f2133 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 50px;
            text-align: center;
            color: #fff;
        }
        .auth-brand-panel .mdi {
            font-size: 4rem;
            color: #D4AF37;
            margin-bottom: 20px;
        }
        .auth-brand-panel h2 {
            color: #D4AF37;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
        }
        .auth-brand-panel p {
            color: #a0a0b8;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .auth-form-panel {
            flex: 1;
            background-color: #fff;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        @media (max-width: 768px) {
            .auth-container {
                flex-direction: column;
            }
            .auth-brand-panel {
                padding: 30px;
            }
            .auth-form-panel {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-brand-panel">
            <i class="mdi mdi-content-cut"></i>
            <h2>DaHustla</h2>
            <p>Join the team managing bookings, services, and daily operations for your barbershop.</p>
        </div>

        <div class="auth-form-panel">
            <h4 class="mb-1">Create an account</h4>
            <p class="text-muted mb-4">Set up your admin access</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="name" class="text-muted">Full Name</label>
                    <input id="name" type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Your full name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email" class="text-muted">Email</label>
                    <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password" class="text-muted">Password</label>
                    <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password" placeholder="Enter password">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation" class="text-muted">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password" placeholder="Confirm password">
                </div>

                <button type="submit" class="btn btn-success w-100 mt-2">Create Account</button>
            </form>

            <p class="text-center text-muted mt-3 mb-0">
                Already have an account? <a href="{{ url('/login') }}">Sign in</a>
            </p>
        </div>
    </div>
</body>
</html>