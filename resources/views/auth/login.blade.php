<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login - WorkTrack</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body class="login-page">
    <div class="login-wrapper">
        <div class="login-brand">
            <div class="brand-logo">
                <img src="{{ asset('images/mylogo.png') }}" alt="WorkTrack Logo" class="mylogo">
            </div>

            <div class="brand-content">
                <span class="brand-tagline">EMPLOYEE MANAGEMENT SYSTEM</span>
                <h1>Manage your people. <span>Grow</span><br>your business.</h1>

                <p>A smarter way to manage employees, departments and your organization's workforce.</p>

                <div class="brand-footer">
                    <div class="brand-line"></div>
                    <span>Organize. Manage. Grow.</span>
                </div>
            </div>
        </div>
        <div class="login-form-section">
            <div class="login-card">
                <div class="logo">
                    <div class="logo-icon">W</div>
                    <span>WorkTrack</span>
                </div>
                <div class="login-heading">
                    <span class="welcome-label">WELCOME BACK</span>
                    <h2>Sign in to your account</h2>
                    <p>Enter your credentials to access your dashboard.</p>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" id="successMessage" role="alert">

                        <i class="bi bi-check-circle-fill me-2"></i>
                        {{ session('success') }}

                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control login-input" value="{{ old('email') }}"
                            placeholder="name@company.com" autocomplete="username" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control login-input"
                            placeholder="Enter your password" autocomplete="current-password" required>
                    </div>

                    <button type="submit" class="btn login-btn w-100">
                        Sign In
                        <span class="login-arrow">→</span>
                    </button>
                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const message = document.getElementById('successMessage');
            if (message) {
                setTimeout(function () {

                    const alert = bootstrap.Alert.getOrCreateInstance(message);
                    alert.close();

                }, 3000);
            }
        });
    </script>
</body>

</html>