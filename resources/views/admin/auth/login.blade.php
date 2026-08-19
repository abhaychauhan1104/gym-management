<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | FitZone</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #e63946;
            --primary-hover: #c1121f;
            --bg-dark: #080808;
            --bg-card: #121212;
            --border: rgba(255, 255, 255, 0.05);
            --text-main: #f3f4f6;
            --text-muted: #888;
            --font-main: 'Outfit', sans-serif;
            --font-display: 'Bebas Neue', sans-serif;
        }

        body {
            font-family: var(--font-main);
            background-color: var(--bg-dark);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(230, 57, 70, 0.08) 0%, transparent 70%);
            top: -250px;
            right: -250px;
            z-index: 1;
        }

        body::after {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(230, 57, 70, 0.08) 0%, transparent 70%);
            bottom: -250px;
            left: -250px;
            z-index: 1;
        }

        .login-container {
            width: 100%;
            max-width: 440px;
            padding: 1.5rem;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background-color: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 2.5rem 2rem;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            transition: all 0.3s ease;
        }

        .login-card:hover {
            border-color: rgba(230, 57, 70, 0.25);
            box-shadow: 0 15px 45px rgba(230, 57, 70, 0.05);
        }

        .brand-logo {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-logo i {
            color: var(--primary);
            font-size: 2.5rem;
            margin-bottom: 0.5rem;
            animation: pulse-glow 2.5s infinite alternate;
        }

        .brand-logo h2 {
            font-family: var(--font-display);
            font-size: 2.2rem;
            letter-spacing: 2px;
            color: #fff;
            margin: 0;
        }

        .brand-logo h2 span {
            color: var(--primary);
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #ccc;
            letter-spacing: 0.5px;
            margin-bottom: 0.5rem;
        }

        .form-control-dark {
            background-color: #1a1a1a !important;
            border: 1px solid var(--border) !important;
            color: #fff !important;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.92rem;
            transition: all 0.2s ease;
        }

        .form-control-dark:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.15) !important;
            outline: none;
        }

        .form-control-dark::placeholder {
            color: #666 !important;
        }

        .btn-red {
            background: linear-gradient(135deg, var(--primary), var(--primary-hover));
            color: #fff;
            border: none;
            padding: 0.75rem;
            font-size: 0.95rem;
            font-weight: 700;
            border-radius: 8px;
            letter-spacing: 1px;
            text-transform: uppercase;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(230, 57, 70, 0.2);
        }

        .btn-red:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(230, 57, 70, 0.4);
            background: var(--primary-hover);
        }

        .btn-red:active {
            transform: translateY(0);
        }

        .invalid-feedback {
            font-size: 0.78rem;
            color: var(--primary);
        }

        .form-check-input {
            background-color: #1a1a1a;
            border-color: var(--border);
        }

        .form-check-input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(230, 57, 70, 0.15);
        }

        @keyframes pulse-glow {
            0% { transform: scale(1); filter: drop-shadow(0 0 2px var(--primary)); }
            100% { transform: scale(1.05); filter: drop-shadow(0 0 12px var(--primary)); }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-card">
            <div class="brand-logo">
                <i class="fas fa-dumbbell"></i>
                <h2>FIT<span>ZONE</span></h2>
                <div class="text-secondary small mt-1" style="letter-spacing: 1px; text-transform: uppercase;">Admin Portal</div>
            </div>

            <form method="POST" action="{{ route('admin.login') }}">
                @csrf

                <!-- Email Input -->
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0 text-secondary" style="border-radius: 8px 0 0 8px;"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" id="email" class="form-control form-control-dark @error('email') is-invalid @enderror" placeholder="admin@fitzone.com" value="{{ old('email') }}" required autofocus style="border-radius: 0 8px 8px 0 !important;">
                    </div>
                    @error('email')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password Input -->
                <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0 text-secondary" style="border-radius: 8px 0 0 8px;"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control form-control-dark @error('password') is-invalid @enderror" placeholder="••••••••" required style="border-radius: 0 8px 8px 0 !important;">
                    </div>
                    @error('password')
                        <div class="invalid-feedback d-block mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                    <label class="form-check-label text-secondary small" for="remember">
                        Remember session on this device
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-red w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>Sign In to Portal
                </button>
            </form>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
