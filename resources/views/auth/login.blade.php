<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in · Apex Custom Furniture</title>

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
        .google-divider{
                    display:flex;
                    align-items:center;
                    gap:14px;
                    margin:24px 0;
                    color:#a39ab8;
                    font-size:12px;
                    font-weight:700;
                    letter-spacing:1px;
                }
                .google-divider::before,
                .google-divider::after{
                    content:"";
                    flex:1;
                    height:1px;
                    background:#e6d9c6;
                }
                .google-btn{
                    display:flex;
                    width:100%;
                    align-items:center;
                    justify-content:center;
                    gap:12px;
                    padding:14px;
                    border:1.5px solid #e6d9c6;
                    border-radius:13px;
                    background:#fff;
                    color:#2a2340;
                    font:inherit;
                    font-size:15px;
                    font-weight:700;
                    text-decoration:none;
                    transition:.15s;
                }
                .google-btn:hover{
                    background:#fffdf9;
                    border-color:#b9a9d4;
                    box-shadow:0 4px 12px rgba(45,27,105,.08);
                }
                .google-btn svg{
                    width:20px;
                    height:20px;
                    flex-shrink:0;
                }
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

            <h1>From sketch to showroom, <span>in one place.</span></h1>
            <p>Track every custom order, design revision, material and payment — from the first client call to final delivery.</p>

            <ul class="points">
                <li><span class="ic a"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/></svg></span>
                    Designs &amp; revisions at every craftsman's fingertips</li>
                <li><span class="ic b"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/></svg></span>
                    Live material &amp; workshop-capacity checks</li>
                <li><span class="ic c"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/></svg></span>
                    Deposits, balances and receipts, always accurate</li>
            </ul>
        </div>
    </div>

    {{-- ===== Sign-in form ===== --}}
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

            <h2>Welcome back</h2>
            <p class="lead">Sign in to your Apex workspace or client portal.</p>

            <!-- Session Status -->
            @if (session('status'))
                <div class="status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="field">
                    <label class="lbl" for="email">{{ __('Email') }}</label>
                    <div class="input">
                        <svg class="lead-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="you@company.com">
                    </div>
                    @if ($errors->has('email'))
                        <ul class="errors">@foreach ($errors->get('email') as $m)<li>{{ $m }}</li>@endforeach</ul>
                    @endif
                </div>

                <!-- Password -->
                <div class="field">
                    <div class="row">
                        <label class="lbl" for="password">{{ __('Password') }}</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}">{{ __('Forgot your password?') }}</a>
                        @endif
                    </div>
                    <div class="input">
                        <svg class="lead-ic" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input id="password" class="has-eye" type="password" name="password" required autocomplete="current-password" placeholder="••••••••">
                        <button type="button" class="eye" id="toggle-password" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    @if ($errors->has('password'))
                        <ul class="errors">@foreach ($errors->get('password') as $m)<li>{{ $m }}</li>@endforeach</ul>
                    @endif
                </div>

                <!-- Remember Me -->
                <label class="remember" for="remember_me">
                    <input id="remember_me" type="checkbox" name="remember">
                    {{ __('Remember me') }}
                </label>

                <button type="submit" class="btn">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><polyline points="10 17 15 12 10 7"/><line x1="15" x2="3" y1="12" y2="12"/></svg>
                    {{ __('Log in') }}
                </button>

                <div class="google-divider">
                OR CONTINUE WITH
            </div>

            <a href="{{ route('google.redirect') }}" class="google-btn">
                <svg viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5Z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.9c-.58 2.96-2.27 5.48-4.79 7.18l7.73 6C44.36 38.01 46.98 31.88 46.98 24.55Z"/>
                    <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19Z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.91-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.18 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48Z"/>
                </svg>
                Continue with Google
            </a>

            </form>
        </div>
    </div>
</div>

<script>
    // Show / hide password
    document.getElementById('toggle-password').addEventListener('click', function () {
        var input = document.getElementById('password');
        var show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });
</script>
</body>
</html>
