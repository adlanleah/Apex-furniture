<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reset password · Apex Custom Furniture</title>

    {{-- Self-contained styles: no Tailwind / Vite build needed for this page. --}}
    <style>
        *{box-sizing:border-box}
        html,body{margin:0;padding:0}
        body{font-family:'Segoe UI',system-ui,-apple-system,Roboto,Helvetica,Arial,sans-serif;color:#2a2340;background:#fff8ef;-webkit-font-smoothing:antialiased}
        svg{display:inline-block;flex-shrink:0}
        .page{min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr}

        /* Brand panel */
        .hero{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:center;padding:56px 64px;color:#fff;
              background:linear-gradient(150deg,#1b1646 0%,#4c1d95 50%,#ff4d6d 100%)}
        .hero::before{content:"";position:absolute;width:440px;height:440px;border-radius:50%;background:rgba(255,159,28,.32);right:-130px;bottom:-140px}
        .hero::after{content:"";position:absolute;width:280px;height:280px;border-radius:50%;background:rgba(6,182,164,.30);left:-90px;top:22%}
        .hero-inner{position:relative;z-index:2;max-width:520px}
        .brand{display:flex;align-items:center;gap:16px;margin-bottom:40px}
        .brand svg.mark{width:56px;height:56px;filter:drop-shadow(0 8px 16px rgba(255,107,44,.55))}
        .brand .name{font-size:26px;font-weight:800;letter-spacing:5px;line-height:1.1}
        .brand .sub{font-size:11px;letter-spacing:1.4px;text-transform:uppercase;opacity:.75;margin-top:3px}
        .hero h1{margin:0 0 14px;font-size:44px;line-height:1.1;font-weight:800;color:#fff}
        .hero h1 span{background:linear-gradient(90deg,#ffb703,#ff8a3c);-webkit-background-clip:text;background-clip:text;color:transparent}
        .hero p{margin:0;font-size:18px;line-height:1.55;opacity:.9}
        .points{list-style:none;margin:34px 0 0;padding:0}
        .points li{display:flex;align-items:center;gap:14px;margin:14px 0;font-weight:600;font-size:16px}
        .points .ic{width:40px;height:40px;border-radius:12px;display:grid;place-items:center;color:#fff;flex-shrink:0}
        .points .ic svg{width:20px;height:20px}
        .ic.a{background:linear-gradient(135deg,#ffb703,#ff6b2c)}
        .ic.b{background:linear-gradient(135deg,#14d4bd,#0891b2)}
        .ic.c{background:linear-gradient(135deg,#ff6b8b,#e11d48)}

        /* Form panel */
        .form-side{display:flex;align-items:center;justify-content:center;padding:40px 24px}
        .box{width:100%;max-width:420px}
        .mobile-brand{display:none;align-items:center;gap:12px;margin-bottom:26px}
        .mobile-brand svg{width:44px;height:44px}
        .mobile-brand b{font-size:22px;letter-spacing:5px;color:#1b1646}
        h2{margin:0;font-size:32px;font-weight:800;color:#1b1646}
        .lead{margin:6px 0 26px;color:#7a7090}
        .field{margin-bottom:18px}
        label.lbl{display:block;font-size:13px;font-weight:700;color:#1b1646;margin-bottom:6px}
        .row{display:flex;justify-content:space-between;align-items:center;margin-bottom:6px}
        .row label.lbl{margin:0}
        .row a{font-size:13px;font-weight:700;color:#6d28d9;text-decoration:none}
        .row a:hover{text-decoration:underline}
        .input{position:relative}
        .input .lead-ic{position:absolute;left:14px;top:50%;transform:translateY(-50%);color:#a39ab8;width:20px;height:20px;pointer-events:none}
        .input input{width:100%;padding:13px 14px 13px 46px;font:inherit;font-size:15px;color:#2a2340;background:#fffdf9;border:2px solid #e6d9c6;border-radius:13px;outline:none;transition:.15s}
        .input input::placeholder{color:#b4abc6}
        .input input:focus{border-color:#7c3aed;box-shadow:0 0 0 4px rgba(124,58,237,.15)}
        .input .eye{position:absolute;right:6px;top:50%;transform:translateY(-50%);background:none;border:0;padding:8px;cursor:pointer;color:#a39ab8;border-radius:10px}
        .input .eye:hover{color:#6d28d9}
        .input .eye svg{width:20px;height:20px}
        .input input.has-eye{padding-right:48px}
        .remember{display:inline-flex;align-items:center;gap:8px;font-size:14px;color:#5b5370;cursor:pointer;margin-bottom:20px}
        .remember input{width:17px;height:17px;accent-color:#7c3aed}
        .btn{display:flex;width:100%;align-items:center;justify-content:center;gap:10px;padding:15px;border:0;border-radius:13px;cursor:pointer;
             font:inherit;font-size:16px;font-weight:800;color:#2a1200;background:linear-gradient(135deg,#ffb703,#ff6b2c);box-shadow:0 10px 22px rgba(255,107,44,.38);transition:.15s}
        .btn:hover{filter:brightness(1.07);transform:translateY(-1px)}
        .btn svg{width:20px;height:20px}
        .register{text-align:center;margin-top:22px;color:#5b5370}
        .register a{font-weight:700;color:#6d28d9;text-decoration:none}
        .register a:hover{text-decoration:underline}
        .demo{margin-top:22px;padding:12px 14px;background:#fff;border:1.5px dashed #e8c98f;border-radius:13px;font-size:12.5px;color:#7a7090;line-height:1.6}
        .demo b{color:#2a2340}
        .status{margin-bottom:18px;padding:12px 16px;border-radius:12px;background:#dcfce7;border:1px solid #86efac;color:#14532d;font-weight:600}
        .errors{margin:7px 0 0;padding:0;list-style:none;color:#e11d48;font-size:13px;font-weight:600}

        @media(max-width:900px){
            .page{grid-template-columns:1fr}
            .hero{display:none}
            .mobile-brand{display:flex}
        }
    
        .big-ic{width:76px;height:76px;border-radius:24px;display:grid;place-items:center;color:#fff;margin:0 0 20px;box-shadow:0 16px 30px rgba(0,0,0,.18)}
        .big-ic.v{background:linear-gradient(135deg,#8b5cf6,#5b21b6);box-shadow:0 16px 30px rgba(124,58,237,.35)}
        .big-ic.o{background:linear-gradient(135deg,#ffb703,#ff6b2c);box-shadow:0 16px 30px rgba(255,107,44,.38)}
        .big-ic.t{background:linear-gradient(135deg,#14d4bd,#0891b2);box-shadow:0 16px 30px rgba(8,145,178,.35)}
        .btn-ghost{background:#fff;color:#5b5370;box-shadow:none;border:2px solid #e6d9c6}
        .btn-ghost:hover{border-color:#7c3aed;color:#6d28d9;filter:none}
        .gap{height:12px}
        .note{margin:0 0 22px;color:#5b5370;line-height:1.6}
        .back{text-align:center;margin-top:22px;color:#5b5370}
        .back a{font-weight:700;color:#6d28d9;text-decoration:none}.back a:hover{text-decoration:underline}
        .sent{margin:0 0 18px;padding:12px 16px;border-radius:12px;background:#dcfce7;border:1px solid #86efac;color:#14532d;font-weight:600}
</style>
</head>
<body>
<div class="page">

    {{-- ===== Brand panel ===== --}}
    <div class="hero">
        <div class="hero-inner">
            <div class="brand">
                <svg class="mark" width="56" height="56" viewBox="0 0 48 48" aria-label="Apex logo">
                    <defs>
                        <linearGradient id="apexg" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#FFB703"/><stop offset=".55" stop-color="#FF6B2C"/><stop offset="1" stop-color="#FF4D6D"/>
                        </linearGradient>
                    </defs>
                    <rect width="48" height="48" rx="13" fill="url(#apexg)"/>
                    <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
                </svg>
                <div>
                    <div class="name">APEX</div>
                    <div class="sub">Custom Furniture &amp; Commercial Interiors Ltd</div>
                </div>
            </div>

            <h1>Choose a new password, <span>and carry on.</span></h1>
            <p>Pick something strong that you don't use anywhere else.</p>
            <ul class="points"><li><span class="ic a"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4"/><path d="m21 2-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/></svg></span>Create a fresh, secure password</li><li><span class="ic b"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/></svg></span>Use at least 8 characters</li><li><span class="ic c"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>Sign in right after resetting</li></ul>
        </div>
    </div>

    <div class="form-side">
        <div class="box">
            <div class="mobile-brand">
                <svg width="44" height="44" viewBox="0 0 48 48" aria-label="Apex logo">
                    <rect width="48" height="48" rx="13" fill="#FF6B2C"/>
                    <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
                </svg>
                <b>APEX</b>
            </div>
            <div class="big-ic t"><svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="m15.5 7.5 2.3 2.3a1 1 0 0 0 1.4 0l2.1-2.1a1 1 0 0 0 0-1.4L19 4"/><path d="m21 2-9.6 9.6"/><circle cx="7.5" cy="15.5" r="5.5"/></svg></div>

            <h2>Reset your password</h2>
            <p class="lead">Enter your email and choose a new password below.</p>

            <form method="POST" action="{{ route('password.store') }}">
                @csrf

                <!-- Password Reset Token -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email Address -->
                <div class="field">
                    <label class="lbl" for="email">{{ __('Email') }}</label>
                    <div class="input">
                        <svg class="lead-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" placeholder="you@company.com">
                    </div>
                    @if ($errors->has('email'))
                        <ul class="errors">@foreach ($errors->get('email') as $m)<li>{{ $m }}</li>@endforeach</ul>
                    @endif
                </div>

                <!-- Password -->
                <div class="field">
                    <label class="lbl" for="password">{{ __('Password') }}</label>
                    <div class="input">
                        <svg class="lead-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input id="password" class="has-eye" type="password" name="password" required autocomplete="new-password" placeholder="••••••••">
                        <button type="button" class="eye" data-toggle="password" aria-label="Show password"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                    </div>
                    @if ($errors->has('password'))
                        <ul class="errors">@foreach ($errors->get('password') as $m)<li>{{ $m }}</li>@endforeach</ul>
                    @endif
                </div>

                <!-- Confirm Password -->
                <div class="field">
                    <label class="lbl" for="password_confirmation">{{ __('Confirm Password') }}</label>
                    <div class="input">
                        <svg class="lead-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input id="password_confirmation" class="has-eye" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••">
                        <button type="button" class="eye" data-toggle="password_confirmation" aria-label="Show password"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button>
                    </div>
                    @if ($errors->has('password_confirmation'))
                        <ul class="errors">@foreach ($errors->get('password_confirmation') as $m)<li>{{ $m }}</li>@endforeach</ul>
                    @endif
                </div>

                <button type="submit" class="btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                    {{ __('Reset Password') }}
                </button>
            </form>

            @if (Route::has('login'))
                <p class="back"><a href="{{ route('login') }}">&larr; Back to sign in</a></p>
            @endif
        </div>
    </div>
</div>
<script>
    // Show / hide password
    document.querySelectorAll('[data-toggle]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var input = document.getElementById(btn.getAttribute('data-toggle'));
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });
</script>
</body>
</html>
