<x-guest-layout>
    {{-- Custom Style --}}
    <style>
        /* Modern Body & Background Effect */
        body {
            background-color: #0f172a !important;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: #f8fafc;
        }

        /* Container & Card Modern Glow */
        .login-card {
            background: #1e293b;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 50px rgba(56, 189, 248, 0.08);
            padding: 32px 28px;
            position: relative;
            overflow: hidden;
        }

        /* Ambient Light Top Glow */
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #38bdf8, transparent);
        }

        /* Title & Header Styling */
        .login-header {
            text-align: center;
            margin-bottom: 28px;
        }

        .login-header h2 {
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: -0.5px;
            margin-bottom: 6px;
        }

        .login-header p {
            font-size: 13px;
            color: #94a3b8;
        }

        /* Form Controls Dark */
        .form-label-custom {
            color: #cbd5e1;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            display: block;
        }

        .input-group-custom {
            position: relative;
            margin-bottom: 20px;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #64748b;
            pointer-events: none;
            transition: color 0.2s ease;
        }

        .form-control-custom {
            width: 100%;
            background-color: rgba(15, 23, 42, 0.6) !important;
            border: 1px solid rgba(255, 255, 255, 0.1) !important;
            color: #f8fafc !important;
            border-radius: 10px;
            padding: 12px 14px 12px 42px;
            font-size: 14px;
            transition: all 0.25s ease;
            outline: none;
        }

        .form-control-custom:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.15) !important;
            background-color: rgba(15, 23, 42, 0.8) !important;
        }

        .form-control-custom:focus + .input-icon {
            color: #38bdf8;
        }

        /* Primary Button Gradient */
        .btn-gradient-submit {
            width: 100%;
            background: linear-gradient(135deg, #0284c7 0%, #2563eb 100%);
            color: #ffffff;
            font-weight: 600;
            font-size: 14px;
            border: none;
            border-radius: 10px;
            padding: 12px;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-top: 10px;
        }

        .btn-gradient-submit:hover {
            opacity: 0.93;
            box-shadow: 0 6px 20px rgba(2, 132, 199, 0.35);
            transform: translateY(-1px);
        }

        .btn-gradient-submit:active {
            transform: translateY(0);
        }

        /* Alert Styling */
        .alert-error {
            background: rgba(239, 68, 68, 0.12);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #fca5a5;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 12px;
            margin-top: 6px;
        }

        /* Checkbox & Links */
        .remember-checkbox {
            accent-color: #38bdf8;
            border-radius: 4px;
        }

        .link-forgot {
            color: #38bdf8;
            font-size: 13px;
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .link-forgot:hover {
            color: #7dd3fc;
            text-decoration: underline;
        }
    </style>

    <div class="login-card">
        {{-- Session Status --}}
        <x-auth-session-status class="mb-4 text-emerald-400 text-sm" :status="session('status')" />

        {{-- Header Form --}}
        <div class="login-header">
            <h2>Selamat Datang Kembali</h2>
            <p>Masukkan kredensial akun Anda untuk mengakses dashboard admin.</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email Address --}}
            <div class="input-group-custom">
                <label for="email" class="form-label-custom">Alamat Email</label>
                <div class="relative">
                    <input id="email" 
                           class="form-control-custom" 
                           type="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="nama@email.com"
                           required autofocus autocomplete="username" />
                    
                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                </div>
                
                @if ($errors->get('email'))
                    <div class="alert-error">
                        {{ $errors->get('email')[0] }}
                    </div>
                @endif
            </div>

            {{-- Password --}}
            <div class="input-group-custom">
                <label for="password" class="form-label-custom">Kata Sandi</label>
                <div class="relative">
                    <input id="password" 
                           class="form-control-custom" 
                           type="password" 
                           name="password" 
                           placeholder="••••••••"
                           required autocomplete="current-password" />
                    
                    <svg class="input-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                    </svg>
                </div>

                @if ($errors->get('password'))
                    <div class="alert-error">
                        {{ $errors->get('password')[0] }}
                    </div>
                @endif
            </div>

            {{-- Remember Me & Forgot Password --}}
            <div class="flex items-center justify-between mb-6">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me" type="checkbox" class="remember-checkbox h-4 w-4" name="remember">
                    <span class="ms-2 text-xs text-gray-400">Ingat Saya</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="link-forgot" href="{{ route('password.request') }}">
                        Lupa Kata Sandi?
                    </a>
                @endif
            </div>

            {{-- Submit Button --}}
            <button type="submit" class="btn-gradient-submit">
                <span>Masuk Sekarang</span>
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                    <polyline points="12 5 19 12 12 19"></polyline>
                </svg>
            </button>
        </form>
    </div>
</x-guest-layout>