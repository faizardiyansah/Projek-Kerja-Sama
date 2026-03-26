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
        body { font-family: 'Inter', sans-serif; }
        .login-bg {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #0f172a 100%);
            min-height: 100vh;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
        }
        .input-field {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            transition: all 0.2s;
        }
        .input-field::placeholder { color: rgba(255,255,255,0.4); }
        .input-field:focus {
            outline: none;
            border-color: #f4c900;
            background: rgba(244,201,0,0.08);
            box-shadow: 0 0 0 3px rgba(244,201,0,0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #f4c900, #e6b800);
            color: #0f172a;
            font-weight: 700;
            transition: all 0.2s;
        }
        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(244,201,0,0.4);
        }
        .btn-login:active { transform: translateY(0); }
        .dot-pattern {
            background-image: radial-gradient(rgba(244,201,0,0.15) 1px, transparent 1px);
            background-size: 24px 24px;
        }
    </style>
</head>
<body class="login-bg flex items-center justify-center p-4">
    <div class="dot-pattern fixed inset-0 opacity-50 pointer-events-none"></div>

    <div class="relative w-full max-w-md">
        {{-- Decorative circle --}}
        <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#f4c900]/10 blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-20 -left-20 w-64 h-64 rounded-full bg-blue-600/10 blur-3xl pointer-events-none"></div>

        {{-- Card --}}
        <div class="glass-card rounded-3xl p-8 relative z-10">
            {{-- Logo & Header --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[#f4c900] mb-4 shadow-lg shadow-[#f4c900]/30">
                    <svg class="w-8 h-8 text-[#0f172a]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                    </svg>
                </div>
                <h1 class="text-2xl font-bold text-white">Kerja Sama BSKJI</h1>
                <p class="text-sm text-slate-400 mt-1">Masuk ke sistem manajemen kerja sama</p>
            </div>

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-5 rounded-xl bg-red-500/20 border border-red-500/30 px-4 py-3">
                    <div class="flex items-center gap-2 text-red-400 text-sm">
                        <svg class="w-4 h-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        {{ $errors->first() }}
                    </div>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        placeholder="nama@bskji.go.id"
                        class="input-field w-full rounded-xl px-4 py-3 text-sm"
                    >
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Password</label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            placeholder="••••••••"
                            class="input-field w-full rounded-xl px-4 py-3 text-sm pr-10"
                        >
                        <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-200 transition-colors">
                            <svg id="eye-icon" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded accent-[#f4c900]">
                        <span class="text-sm text-slate-400">Ingat saya</span>
                    </label>
                </div>

                <button id="login-btn" type="submit" class="btn-login w-full rounded-xl py-3.5 text-sm font-bold tracking-wide">
                    Masuk ke Sistem
                </button>
            </form>

            <p class="text-center text-xs text-slate-500 mt-6">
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
