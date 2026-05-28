<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EduPortal - Secure Sign In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light min-vh-100 d-flex align-items-center py-5">

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10 col-md-8 col-lg-5">
                
                <div class="text-center mb-4">
                    <h2 class="font-weight-bold text-dark">EduPortal</h2>
                    <p class="text-muted small">Course Registration & Result Management System</p>
                </div>

                <div class="card shadow border-0 rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <h4 class="card-title font-weight-bold text-dark mb-4">Secure Login</h4>

                        @if ($errors->any())
                            <div class="alert alert-danger shadow-sm mb-4 small" role="alert">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label text-secondary small font-weight-bold">Email Address</label>
                                <input type="email" name="email" id="email" class="form-control form-control-lg" value="{{ old('email') }}" placeholder="name@example.com" required autofocus autocomplete="username">
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label text-secondary small font-weight-bold">Password</label>
                                <input type="password" name="password" id="password" class="form-control form-control-lg" placeholder="••••••••" required autocomplete="current-password">
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                                <label class="form-check-label text-muted small" for="remember_me">
                                    Remember my session on this device
                                </label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg shadow-sm font-weight-bold">
                                    Sign In to Portal
                                </button>
                            </div>
                            
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>
</html>