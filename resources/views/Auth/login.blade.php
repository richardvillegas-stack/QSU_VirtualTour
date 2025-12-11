<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login - QSU Virtual Tour</title>
    <link rel="stylesheet" href="{{ asset('css/cabarroguis/Login.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .page-expired-fix {
            clear: both;
            content: "";
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-header">
            <img src="{{ asset('images/QSU Logo.jpg') }}" alt="QSU Logo" class="logo">
            <h1>QSU Virtual Tour</h1>
            <p>Sign in to your account</p>
        </div>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    <p><i class="fas fa-exclamation-circle"></i> {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session('error'))
            <div class="error-message">
                <p><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</p>
            </div>
        @endif

        @if (session('success'))
            <div class="success-message">
                <p><i class="fas fa-check-circle"></i> {{ session('success') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}" class="login-form" id="loginForm" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        value="{{ old('email') }}" 
                        required 
                        autofocus 
                        placeholder="Enter your email"
                        autocomplete="email"
                    >
                </div>
                @error('email')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="password-wrapper">
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required 
                        placeholder="Enter your password"
                        autocomplete="current-password"
                    >
                    <button type="button" class="toggle-btn" id="togglePassword">Show</button>
                </div>
                @error('password')
                    <small class="error-text">{{ $message }}</small>
                @enderror
            </div>

            <div class="form-options">
                <label class="checkbox">
                    <input type="checkbox" name="remember" value="on">
                    <span class="checkmark"></span>
                    Remember me
                </label>
            </div>

            <button type="submit" class="btn login-btn" id="submitBtn">
                <i class="fas fa-sign-in-alt"></i>
                <span id="submitText">Sign In</span>
            </button>
        </form>

        <div style="margin: 20px 0; text-align: center; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap;">
            <p style="width: 100%; font-size: 14px; margin-bottom: 10px;">Quick Access:</p>
            <a href="{{ route('direct.login.cabarroguis') }}" class="btn login-btn" style="background-color: #2196F3; text-decoration: none; display: inline-block; padding: 10px 20px; border-radius: 5px;">
                <i class="fas fa-door-open"></i> Login to Cabarroguis
            </a>
            <a href="{{ route('direct.login.maddela') }}" class="btn login-btn" style="background-color: #4CAF50; text-decoration: none; display: inline-block; padding: 10px 20px; border-radius: 5px;">
                <i class="fas fa-door-open"></i> Login to Maddela
            </a>
        </div>

        <div class="login-footer">
            {{-- Default credentials removed for security. --}}
        </div>
    </div>

    <script>
        // Toggle password visibility
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('password');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                this.textContent = 'Hide';
            } else {
                passwordField.type = 'password';
                this.textContent = 'Show';
            }
        });

        // Prevent multiple submissions
        document.getElementById('loginForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            submitBtn.disabled = true;
            submitText.textContent = 'Signing in...';
            
            // Re-enable after 5 seconds in case of error
            setTimeout(() => {
                submitBtn.disabled = false;
                submitText.textContent = 'Sign In';
            }, 5000);
        });

        // Clear session/cache on page load to prevent 'page expired' errors
        if (performance.navigation.type === 1) {
            // Refresh detection
            fetch('{{ route("login") }}', { method: 'GET' })
                .catch(() => console.log('Cache cleared'));
        }
    </script>
</body>
</html>