<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Kerja Sama BSKJI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* ===== Base Reset & Font ===== */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; }

        /* ===== Login Background ===== */
        .login-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        /* ===== Glass Card ===== */
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 1.5rem;
            padding: 2rem;
            position: relative;
            z-index: 10;
        }

        /* ===== Input Fields ===== */
        .input-field {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            transition: all 0.2s;
            width: 100%;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
        }
        .input-field::placeholder { color: rgba(255,255,255,0.4); }
        .input-field:focus {
            outline: none;
            border-color: #f4c900;
            background: rgba(244,201,0,0.08);
            box-shadow: 0 0 0 3px rgba(244,201,0,0.15);
        }
        .input-field-password {
            padding-right: 2.5rem;
        }

        /* ===== Button ===== */
        .btn-login {
            background: linear-gradient(135deg, #f4c900, #e6b800);
            color: #0f172a;
            font-weight: 700;
            transition: all 0.2s;
            width: 100%;
            border-radius: 0.75rem;
            padding: 0.875rem;
            font-size: 0.875rem;
            letter-spacing: 0.025em;
            border: none;
            cursor: pointer;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(244,201,0,0.4);
        }
        .btn-login:active { transform: translateY(0); }

        /* ===== Dot Pattern ===== */
        .dot-pattern {
            background-image: radial-gradient(rgba(244,201,0,0.15) 1px, transparent 1px);
            background-size: 24px 24px;
            position: fixed;
            inset: 0;
            opacity: 0.5;
            pointer-events: none;
        }

        /* ===== Layout Utilities ===== */
        .login-wrapper {
            position: relative;
            width: 100%;
            max-width: 28rem;
        }
        .decorative-circle {
            position: absolute;
            width: 16rem;
            height: 16rem;
            border-radius: 50%;
            filter: blur(48px);
            pointer-events: none;
        }
        .decorative-circle-gold {
            top: -5rem;
            right: -5rem;
            background: rgba(244,201,0,0.1);
        }
        .decorative-circle-blue {
            bottom: -5rem;
            left: -5rem;
            background: rgba(37,99,235,0.1);
        }

        /* ===== Header ===== */
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-box {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 4rem;
            height: 4rem;
            border-radius: 1rem;
            background: #f4c900;
            margin-bottom: 1rem;
            box-shadow: 0 10px 15px -3px rgba(244,201,0,0.3);
        }
        .logo-box svg {
            width: 2rem;
            height: 2rem;
            color: #0f172a;
        }
        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
        }
        .login-subtitle {
            font-size: 0.875rem;
            color: #94a3b8;
            margin-top: 0.25rem;
        }

        /* ===== Form ===== */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            color: #cbd5e1;
            margin-bottom: 0.375rem;
        }
        .password-wrapper {
            position: relative;
        }
        .toggle-password-btn {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 0;
            transition: color 0.2s;
        }
        .toggle-password-btn:hover {
            color: #e2e8f0;
        }
        .toggle-password-btn svg {
            width: 1rem;
            height: 1rem;
        }

        /* ===== Remember Me ===== */
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .remember-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }
        .remember-label input[type="checkbox"] {
            width: 1rem;
            height: 1rem;
            border-radius: 0.25rem;
            accent-color: #f4c900;
        }
        .remember-label span {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        /* ===== Footer ===== */
        .login-footer {
            text-align: center;
            font-size: 0.75rem;
            color: #64748b;
            margin-top: 1.5rem;
        }

        /* ===== Error Box ===== */
        .error-box {
            margin-bottom: 1.25rem;
            border-radius: 0.75rem;
            background: rgba(239, 68, 68, 0.2);
            border: 1px solid rgba(239, 68, 68, 0.3);
            padding: 0.75rem 1rem;
        }
        .error-content {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #f87171;
            font-size: 0.875rem;
        }
        .error-content svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }
    </style>
</head>
<body class="login-bg">
    <div class="dot-pattern"></div>

    <div class="login-wrapper">
        {{-- Decorative circles --}}
        <div class="decorative-circle decorative-circle-gold"></div>
        <div class="decorative-circle decorative-circle-blue"></div>

        {{-- Card --}}
        <div class="glass-card">
            {{-- Logo & Header --}}
            <div class="login-header">
                <div class="logo-box">
                    <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </div>
                <h1 class="login-title">Kerja Sama BSKJI</h1>
                <p class="login-subtitle">Masuk ke sistem manajemen kerja sama</p>
            </div>

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="error-box">
                    <div class="error-content">
                        <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login.post') }}" class="login-form">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@bskji.go.id"
                        class="input-field"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-wrapper">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="input-field input-field-password"
                        >
                        <button type="button" onclick="togglePassword()" class="toggle-password-btn">
                            <svg id="eye-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <label class="remember-label">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                </div>

                <button id="login-btn" type="submit" class="btn-login">
                    Masuk ke Sistem
                </button>
            </form>

            <p class="login-footer">
                &copy; {{ date('Y') }} BSKJI — Kementerian Perindustrian
            </p>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
