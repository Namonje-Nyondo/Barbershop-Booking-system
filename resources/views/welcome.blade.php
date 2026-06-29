<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>DaHustla Barbershop</title>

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
        }
        .welcome-card {
            max-width: 460px;
            width: 100%;
            border-radius: 12px;
            text-align: center;
        }
        .welcome-brand {
            color: #D4AF37;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 1.8rem;
        }
        .welcome-icon {
            font-size: 3.5rem;
            color: #D4AF37;
        }
    </style>
</head>
<body>
    <div class="card welcome-card">
        <div class="card-body p-4 p-sm-5">
            <div class="welcome-icon mb-3">
                <i class="mdi mdi-content-cut"></i>
            </div>
            <h2 class="welcome-brand mb-2">DaHustla Barbershop</h2>
            <p class="text-muted mb-4">
                Experience premium grooming, customized scheduling, and top-tier styling services tailored completely to your lifestyle.
            </p>
            <a href="{{ url('/login') }}" class="btn btn-success w-100">Login</a>
        </div>
    </div>
</body>
</html>