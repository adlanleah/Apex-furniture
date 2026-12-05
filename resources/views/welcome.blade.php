@php
   

    $icons = [
        'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'orders'    => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        'clients'   => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
        'armchair'  => '<path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V11a2 2 0 0 0-4 0z"/><path d="M5 18v2"/><path d="M19 18v2"/>',
        'materials' => '<path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/>',
        'invoice'   => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>',
        'reports'   => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>',
        'palette'   => '<circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>',
        'worker'    => '<path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/><path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M4 15v-3a6 6 0 0 1 6-6"/><path d="M14 6a6 6 0 0 1 6 6v3"/>',
        'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'factory'   => '<path d="M2 20a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V8l-7 5V8l-7 5V4a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/><path d="M17 18h1"/><path d="M12 18h1"/><path d="M7 18h1"/>',
        'lock'      => '<rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>',
        'check'     => '<path d="M20 6 9 17l-5-5"/>',
        'arrow'     => '<path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'sparkle'   => '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/>',
    ];
    $svg = fn ($n, $s = 20) => '<svg width="'.$s.'" height="'.$s.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$n] ?? '').'</svg>';
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Apex Custom Furniture &amp; Commercial Interiors Ltd</title>
    <meta name="description" content="Commercial order and production management for Apex Custom Furniture & Commercial Interiors Ltd.">
    <meta name="theme-color" content="#1b1646">
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Crect width='48' height='48' rx='13' fill='%23FF6B2C'/%3E%3Cpath d='M11.5 38 24 9.5 36.5 38' fill='none' stroke='%23fff' stroke-width='5' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M16 28.5h16' stroke='%231B1646' stroke-width='5' stroke-linecap='round'/%3E%3C/svg%3E">
    <style>
        :root{--ink:#1b1646;--ink2:#2d1b69;--amber:#ffb703;--orange:#ff6b2c;--coral:#ff4d6d;--teal:#14d4bd;--violet:#8b5cf6;--sky:#38bdf8;--lime:#a3e635;--bg:#fff8ef;--line:#f0e4d3;--muted:#6f6688}
        *{box-sizing:border-box}
        html{scroll-behavior:smooth}
        body{margin:0;font-family:'Segoe UI',system-ui,-apple-system,Roboto,Helvetica,Arial,sans-serif;background:var(--bg);color:#2a2340;line-height:1.5;overflow-x:hidden;-webkit-font-smoothing:antialiased}
        a{text-decoration:none;color:inherit}
        svg{display:inline-block;flex-shrink:0;vertical-align:middle}
        h1,h2,h3{margin:0;color:var(--ink);line-height:1.12}
        .wrap{max-width:1180px;margin:0 auto;padding:0 28px}

        /* ---------- buttons ---------- */
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:15px 28px;border-radius:99px;font-weight:800;font-size:16px;border:0;cursor:pointer;transition:transform .18s,box-shadow .18s,filter .18s}
        .btn:hover{transform:translateY(-3px)}
        .btn-primary{background:linear-gradient(135deg,#ffc53d,#ff6b2c);color:#2a1200;box-shadow:0 14px 30px rgba(255,107,44,.45)}
        .btn-primary:hover{box-shadow:0 20px 38px rgba(255,107,44,.55)}
        .btn-glass{background:rgba(255,255,255,.12);color:#fff;border:1.5px solid rgba(255,255,255,.4);backdrop-filter:blur(6px)}
        .btn-glass:hover{background:rgba(255,255,255,.2)}
        .btn-white{background:#fff;color:#c2410c;box-shadow:0 14px 30px rgba(0,0,0,.2)}
        .btn-sm{padding:10px 20px;font-size:14px}

        /* ---------- nav ---------- */
        .nav{position:absolute;top:0;left:0;right:0;z-index:20;padding:20px 0}
        .nav .wrap{display:flex;align-items:center;justify-content:space-between}
        .logo{display:flex;align-items:center;gap:12px;color:#fff}
        .logo svg.mark{width:44px;height:44px;border-radius:13px;box-shadow:0 8px 20px rgba(255,107,44,.55)}
        .logo b{display:block;font-size:21px;letter-spacing:5px;line-height:1}
        .logo small{display:block;font-size:10px;letter-spacing:1.3px;text-transform:uppercase;opacity:.75;margin-top:4px}
        .nav-links{display:flex;align-items:center;gap:6px}
        .nav-links a.t{color:#fff;font-weight:700;font-size:15px;padding:9px 16px;border-radius:99px;opacity:.9}
        .nav-links a.t:hover{background:rgba(255,255,255,.14);opacity:1}

        /* ---------- hero ---------- */
        .hero{position:relative;overflow:hidden;color:#fff;padding:150px 0 150px;
            background:linear-gradient(135deg,#140f3a 0%,#2d1b69 38%,#6d28d9 70%,#ff4d6d 118%);background-size:140% 140%;animation:bgshift 14s ease-in-out infinite alternate}
        @keyframes bgshift{from{background-position:0% 40%}to{background-position:100% 60%}}
        .hero::before{content:"";position:absolute;inset:0;background-image:linear-gradient(rgba(255,255,255,.055) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,.055) 1px,transparent 1px);background-size:46px 46px;-webkit-mask-image:radial-gradient(ellipse at 70% 40%,#000 0%,transparent 70%);mask-image:radial-gradient(ellipse at 70% 40%,#000 0%,transparent 70%)}
        .blob{position:absolute;border-radius:50%;filter:blur(60px);opacity:.55;animation:drift 12s ease-in-out infinite alternate}
        .b1{width:460px;height:460px;background:#ff9f1c;right:-120px;top:-60px}
        .b2{width:380px;height:380px;background:#14d4bd;left:-140px;bottom:-60px;animation-delay:-4s}
        .b3{width:300px;height:300px;background:#ff4d6d;left:42%;top:55%;animation-delay:-8s;opacity:.35}
        @keyframes drift{from{transform:translate(0,0) scale(1)}to{transform:translate(40px,-30px) scale(1.12)}}
        .hero .wrap{position:relative;z-index:2;display:grid;grid-template-columns:1.05fr .95fr;gap:50px;align-items:center}
        .pill{display:inline-flex;align-items:center;gap:8px;background:rgba(255,255,255,.14);border:1px solid rgba(255,255,255,.25);padding:8px 16px;border-radius:99px;font-weight:800;font-size:12.5px;letter-spacing:1px;text-transform:uppercase;margin-bottom:24px;backdrop-filter:blur(6px)}
        .pill svg{color:#ffc53d}
        .hero h1{color:#fff;font-size:clamp(38px,5.6vw,68px);font-weight:900;letter-spacing:-1.5px;margin-bottom:22px}
        .grad{background:linear-gradient(90deg,#ffd166,#ff8a3c 55%,#ff4d6d);-webkit-background-clip:text;background-clip:text;color:transparent}
        .hero p.lead{font-size:clamp(17px,1.8vw,20px);opacity:.92;max-width:560px;margin:0 0 32px}
        .cta{display:flex;gap:14px;flex-wrap:wrap}
        .chips{display:flex;gap:10px;flex-wrap:wrap;margin-top:34px}
        .chip{display:inline-flex;align-items:center;gap:7px;font-size:13.5px;font-weight:700;background:rgba(255,255,255,.1);padding:7px 14px;border-radius:99px}
        .chip svg{color:#5eead4}

        /* hero preview */
        .preview{position:relative;height:470px}
        .pcard{position:absolute;background:rgba(255,255,255,.96);color:#2a2340;border-radius:22px;box-shadow:0 30px 60px rgba(8,4,40,.45);padding:20px}
        .p-main{left:0;right:34px;top:30px;animation:float 7s ease-in-out infinite}
        .p-side{right:0;bottom:6px;width:230px;animation:float 8s ease-in-out -2s infinite}
        .p-mini{left:-12px;bottom:34px;width:200px;animation:float 6.5s ease-in-out -4s infinite;padding:16px 18px}
        @keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-14px)}}
        .p-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
        .p-head b{color:var(--ink);font-size:15px}
        .dots{display:flex;gap:5px}.dots i{width:9px;height:9px;border-radius:50%;background:#ffd1c2}.dots i:nth-child(2){background:#ffe7a6}.dots i:nth-child(3){background:#b6f0e6}
        .tiles{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:16px}
        .tile{border-radius:14px;padding:12px;color:#fff}
        .tile small{display:block;font-size:10px;font-weight:800;letter-spacing:.6px;text-transform:uppercase;opacity:.9}
        .tile b{font-size:22px;display:block;margin-top:2px}
        .t1{background:linear-gradient(135deg,#ffb703,#ff6b2c)}.t2{background:linear-gradient(135deg,#8b5cf6,#5b21b6)}.t3{background:linear-gradient(135deg,#14d4bd,#0891b2)}
        .bars{display:flex;align-items:flex-end;gap:9px;height:84px;margin-bottom:6px}
        .bars i{flex:1;border-radius:8px 8px 3px 3px;background:linear-gradient(180deg,#a78bfa,#6d28d9)}
        .bars i:nth-child(even){background:linear-gradient(180deg,#ffc53d,#ff6b2c)}
        .p-row{display:flex;align-items:center;gap:10px;margin:9px 0;font-size:13px;font-weight:700;color:var(--ink)}
        .p-row .bar{flex:1;height:8px;border-radius:99px;background:#f3e8d6;overflow:hidden}
        .p-row .bar span{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,#14d4bd,#a3e635)}
        .p-row .bar.w span{background:linear-gradient(90deg,#ffb703,#ff6b2c)}
        .stage{display:inline-block;padding:4px 11px;border-radius:99px;color:#fff;font-weight:800;font-size:11px}
        .ok{display:flex;align-items:center;gap:8px;font-weight:800;color:#15803d;font-size:13px}
        .ok .tick{width:26px;height:26px;border-radius:50%;background:#dcfce7;display:grid;place-items:center}
        .mini-t{font-size:11px;font-weight:800;letter-spacing:.7px;text-transform:uppercase;color:var(--muted);margin-bottom:6px}

        .wave{position:absolute;left:0;right:0;bottom:-1px;line-height:0;z-index:3}
        .wave svg{width:100%;height:90px}

        /* ---------- sections ---------- */
        section.sec{padding:96px 0 10px}
        .eyebrow{display:block;text-align:center;font-weight:900;letter-spacing:2px;text-transform:uppercase;font-size:13px;color:var(--orange);margin-bottom:12px}
        .title{font-size:clamp(30px,4.4vw,48px);font-weight:900;letter-spacing:-1px;text-align:center}
        .sub{text-align:center;color:var(--muted);max-width:640px;margin:14px auto 50px;font-size:18px}

        /* value strip */
        .strip{margin-top:-56px;position:relative;z-index:5}
        .strip .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
        .vcard{border-radius:22px;padding:24px;color:#fff;box-shadow:0 18px 40px rgba(45,27,105,.18);position:relative;overflow:hidden;transition:transform .2s}
        .vcard:hover{transform:translateY(-6px)}
        .vcard::after{content:"";position:absolute;right:-30px;top:-30px;width:120px;height:120px;border-radius:50%;background:rgba(255,255,255,.18)}
        .vcard svg{margin-bottom:12px}
        .vcard b{display:block;font-size:20px;font-weight:900}
        .vcard span{opacity:.92;font-size:14px}
        .v1{background:linear-gradient(135deg,#ffb703,#ff6b2c)}.v2{background:linear-gradient(135deg,#8b5cf6,#5b21b6)}
        .v3{background:linear-gradient(135deg,#14d4bd,#0891b2)}.v4{background:linear-gradient(135deg,#ff6b8b,#e11d48)}

        /* roles */
        .roles{display:grid;grid-template-columns:repeat(3,1fr);gap:22px}
        .role{background:#fff;border-radius:24px;padding:30px;border:1px solid var(--line);box-shadow:0 10px 28px rgba(45,27,105,.08);position:relative;overflow:hidden;transition:transform .22s,box-shadow .22s}
        .role::before{content:"";position:absolute;left:0;right:0;top:0;height:6px;background:var(--g)}
        .role:hover{transform:translateY(-8px);box-shadow:0 26px 50px rgba(45,27,105,.17)}
        .role .ic{width:60px;height:60px;border-radius:18px;display:grid;place-items:center;color:#fff;margin-bottom:20px;background:var(--g);box-shadow:0 12px 24px var(--sh)}
        .role h3{font-size:21px;margin-bottom:8px}
        .role p{margin:0;color:var(--muted);font-size:15.5px}
        .g-violet{--g:linear-gradient(135deg,#8b5cf6,#5b21b6);--sh:rgba(124,58,237,.35)}
        .g-amber{--g:linear-gradient(135deg,#ffc53d,#ff6b2c);--sh:rgba(255,107,44,.35)}
        .g-sky{--g:linear-gradient(135deg,#60a5fa,#2563eb);--sh:rgba(37,99,235,.35)}
        .g-coral{--g:linear-gradient(135deg,#ff6b8b,#e11d48);--sh:rgba(225,29,72,.35)}
        .g-teal{--g:linear-gradient(135deg,#14d4bd,#0891b2);--sh:rgba(8,145,178,.35)}
        .g-lime{--g:linear-gradient(135deg,#a3e635,#16a34a);--sh:rgba(22,163,74,.35)}

        /* pipeline */
        .pipe-wrap{position:relative;margin-top:10px}
        .pipe-wrap::before{content:"";position:absolute;left:7%;right:7%;top:30px;height:6px;border-radius:99px;background:linear-gradient(90deg,#64748b,#2f80ed,#14b8a6,#ff6b2c,#7c3aed,#84cc16,#16a34a)}
        .pipe{display:grid;grid-template-columns:repeat(7,1fr);gap:10px;position:relative}
        .step{text-align:center}
        .step .n{width:62px;height:62px;border-radius:50%;margin:0 auto 14px;display:grid;place-items:center;color:#fff;font-weight:900;font-size:21px;border:5px solid var(--bg);box-shadow:0 10px 22px rgba(45,27,105,.25);transition:transform .2s}
        .step:hover .n{transform:scale(1.14) rotate(-6deg)}
        .step b{display:block;color:var(--ink);font-size:16px}
        .step small{color:var(--muted);font-size:13px}
        .s1{background:#64748b}.s2{background:#2f80ed}.s3{background:#14b8a6}.s4{background:#ff6b2c}.s5{background:#7c3aed}.s6{background:#84cc16;color:#1a2e05}.s7{background:#16a34a}

        /* feature split */
        .split{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}
        .split h2{font-size:clamp(28px,3.8vw,42px);font-weight:900;letter-spacing:-1px;margin:10px 0 16px}
        .split p{color:var(--muted);font-size:18px;margin:0 0 22px}
        .ticks{list-style:none;margin:0;padding:0}
        .ticks li{display:flex;gap:14px;align-items:flex-start;margin:16px 0;font-size:16.5px}
        .ticks .tk{width:30px;height:30px;border-radius:50%;display:grid;place-items:center;color:#fff;flex-shrink:0;background:linear-gradient(135deg,#14d4bd,#0891b2);margin-top:1px}
        .ticks b{color:var(--ink)}
        .demo{background:linear-gradient(145deg,#1b1646,#4c1d95);border-radius:30px;padding:34px;position:relative;overflow:hidden;box-shadow:0 30px 60px rgba(45,27,105,.3)}
        .demo::before{content:"";position:absolute;width:260px;height:260px;border-radius:50%;background:rgba(255,159,28,.35);right:-80px;top:-90px;filter:blur(10px)}
        .demo .card{position:relative;background:#fff;border-radius:20px;padding:22px;margin-bottom:16px}
        .demo .card:last-child{margin-bottom:0}
        .mrow{display:flex;justify-content:space-between;align-items:center;padding:9px 0;border-bottom:1px solid #f6ede0;font-weight:700;font-size:14px;color:var(--ink)}
        .mrow:last-child{border-bottom:0}
        .good{color:#15803d}.bad{color:#e11d48}
        .tag{display:inline-block;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:900;color:#fff;margin-left:8px}

        /* CTA */
        .cta-band{margin:100px 28px 0;border-radius:36px;padding:76px 28px;text-align:center;color:#fff;position:relative;overflow:hidden;
            background:linear-gradient(120deg,#ff9f1c 0%,#ff6b2c 45%,#ff4d6d 100%)}
        .cta-band::before,.cta-band::after{content:"";position:absolute;border-radius:50%;background:rgba(255,255,255,.16)}
        .cta-band::before{width:340px;height:340px;left:-90px;top:-130px}
        .cta-band::after{width:260px;height:260px;right:-60px;bottom:-110px}
        .cta-band>*{position:relative;z-index:2}
        .cta-band h2{color:#fff;font-size:clamp(30px,4.6vw,52px);font-weight:900;letter-spacing:-1px;margin-bottom:14px}
        .cta-band p{max-width:560px;margin:0 auto 30px;font-size:18px;opacity:.96}

        /* footer */
        footer{margin-top:90px;background:#140f3a;color:#c9c2ea;padding:44px 0}
        footer .wrap{display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}
        footer .logo{color:#fff}
        footer small{opacity:.75}

        /* scroll reveal (only when JS is on) */
        .js .rv{opacity:0;transform:translateY(28px);transition:opacity .7s ease,transform .7s ease}
        .js .rv.in{opacity:1;transform:none}
        .js .rv.d1{transition-delay:.08s}.js .rv.d2{transition-delay:.16s}.js .rv.d3{transition-delay:.24s}

        @media(max-width:1000px){
            .hero .wrap{grid-template-columns:1fr}.preview{display:none}.hero{padding:130px 0 130px}
            .strip .grid{grid-template-columns:repeat(2,1fr)}.roles{grid-template-columns:repeat(2,1fr)}
            .split{grid-template-columns:1fr}.pipe-wrap::before{display:none}.pipe{grid-template-columns:repeat(4,1fr);row-gap:26px}
        }
        @media(max-width:640px){
            .nav-links a.t{display:none}.roles{grid-template-columns:1fr}.strip .grid{grid-template-columns:1fr}.pipe{grid-template-columns:repeat(2,1fr)}
            .logo small{display:none}.cta-band{margin:70px 14px 0;padding:56px 20px;border-radius:28px}
        }
        @media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}.js .rv{opacity:1;transform:none}}
    </style>
</head>
<body>
<script>document.documentElement.classList.add('js')</script>

{{-- ============ NAV ============ --}}
<header class="nav">
    <div class="wrap">
        <a href="{{ url('/') }}" class="logo">
            <svg class="mark" width="44" height="44" viewBox="0 0 48 48" aria-label="Apex logo">
                <defs><linearGradient id="apexg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFB703"/><stop offset=".55" stop-color="#FF6B2C"/><stop offset="1" stop-color="#FF4D6D"/></linearGradient></defs>
                <rect width="48" height="48" rx="13" fill="url(#apexg)"/>
                <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
            </svg>
            <div><b>APEX</b><small>Custom Furniture &amp; Interiors</small></div>
        </a>
        <nav class="nav-links">
            <a class="t" href="#roles">Who it's for</a>
            <a class="t" href="#workflow">How it works</a>
            <a class="t" href="#features">Features</a>
            @auth
                <a class="btn btn-primary btn-sm" href="{{ route('dashboard') }}">{!! $svg('dashboard', 17) !!} Dashboard</a>
            @else
                <a class="btn btn-primary btn-sm" href="{{ route('login') }}">{!! $svg('lock', 17) !!} Sign in</a>
            @endauth
        </nav>
    </div>
</header>

{{-- ============ HERO ============ --}}
<section class="hero">
    <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
    <div class="wrap">
        <div>
            <span class="pill">{!! $svg('sparkle', 15) !!} Order &amp; Production Management</span>
            <h1>Furniture made to order. <span class="grad">Managed to perfection.</span></h1>
            <p class="lead">Apex Custom Furniture &amp; Commercial Interiors Ltd runs every client order, design revision, material, workshop schedule and payment on one connected system.</p>
            <div class="cta">
                @auth
                    <a class="btn btn-primary" href="{{ route('dashboard') }}">{!! $svg('dashboard', 20) !!} Open my workspace {!! $svg('arrow', 18) !!}</a>
                @else
                    <a class="btn btn-primary" href="{{ route('login') }}">{!! $svg('lock', 20) !!} Sign in to your workspace {!! $svg('arrow', 18) !!}</a>
                    <a class="btn btn-glass" href="#workflow">See how it works</a>
                @endauth
            </div>
            <div class="chips">
                <span class="chip">{!! $svg('check', 15) !!} Live material checks</span>
                <span class="chip">{!! $svg('check', 15) !!} Capacity-aware scheduling</span>
                <span class="chip">{!! $svg('check', 15) !!} PDF, Excel &amp; CSV reports</span>
            </div>
        </div>

        {{-- illustrative product preview --}}
        <div class="preview" aria-hidden="true">
            <div class="pcard p-main">
                <div class="p-head"><b>Production overview</b><span class="dots"><i></i><i></i><i></i></span></div>
                <div class="tiles">
                    <div class="tile t1"><small>Today</small><b>Orders</b></div>
                    <div class="tile t2"><small>In shop</small><b>Active</b></div>
                    <div class="tile t3"><small>This month</small><b>Revenue</b></div>
                </div>
                <div class="bars"><i style="height:38%"></i><i style="height:62%"></i><i style="height:48%"></i><i style="height:80%"></i><i style="height:58%"></i><i style="height:92%"></i></div>
                <div class="p-row"><span class="stage" style="background:#ff6b2c">In Production</span><div class="bar"><span style="width:64%"></span></div></div>
                <div class="p-row"><span class="stage" style="background:#7c3aed">Quality Check</span><div class="bar"><span style="width:86%"></span></div></div>
            </div>
            <div class="pcard p-side">
                <div class="mini-t">Craftsman workload</div>
                <div class="p-row"><span>Moses</span><div class="bar"><span style="width:60%"></span></div></div>
                <div class="p-row"><span>Peter</span><div class="bar w"><span style="width:85%"></span></div></div>
            </div>
            <div class="pcard p-mini">
                <div class="ok"><span class="tick">{!! $svg('check', 15) !!}</span> Materials in stock</div>
            </div>
        </div>
    </div>
    <div class="wave"><svg viewBox="0 0 1440 90" preserveAspectRatio="none"><path d="M0 40C240 90 480 90 720 55S1200 0 1440 40V90H0Z" fill="#fff8ef"/></svg></div>
</section>

{{-- ============ VALUE STRIP ============ --}}
<div class="strip">
    <div class="wrap grid">
        <div class="vcard v1 rv">{!! $svg('orders', 30) !!}<b>Every order</b><span>tracked from quote to delivery</span></div>
        <div class="vcard v2 rv d1">{!! $svg('materials', 30) !!}<b>Real-time stock</b><span>know before you promise</span></div>
        <div class="vcard v3 rv d2">{!! $svg('factory', 30) !!}<b>Never overbooked</b><span>workshop capacity enforced</span></div>
        <div class="vcard v4 rv d3">{!! $svg('invoice', 30) !!}<b>Accurate billing</b><span>deposits, balances, receipts</span></div>
    </div>
</div>

{{-- ============ ROLES ============ --}}
<section class="sec" id="roles">
    <div class="wrap">
        <span class="eyebrow rv">Built for the whole team</span>
        <h2 class="title rv">One system. Six workspaces.</h2>
        <p class="sub rv">Each person signs in to a workspace that shows only what their role needs.</p>
        <div class="roles">
            <div class="role g-violet rv"><div class="ic">{!! $svg('shield', 28) !!}</div><h3>Administrators</h3><p>Manage clients, product lines, employees, materials and production schedules, with full reporting.</p></div>
            <div class="role g-amber rv d1"><div class="ic">{!! $svg('orders', 28) !!}</div><h3>Sales managers</h3><p>Create and track orders with live material and workshop-capacity checks before a promise is made.</p></div>
            <div class="role g-sky rv d2"><div class="ic">{!! $svg('palette', 28) !!}</div><h3>Designers</h3><p>See assigned orders and client specs, and upload versioned blueprints with a full revision history.</p></div>
            <div class="role g-coral rv"><div class="ic">{!! $svg('worker', 28) !!}</div><h3>Craftsmen</h3><p>Open approved designs instantly and move jobs through production, quality check and delivery.</p></div>
            <div class="role g-teal rv d1"><div class="ic">{!! $svg('invoice', 28) !!}</div><h3>Accountants</h3><p>Generate invoices, record deposits and balance payments, and issue PDF receipts.</p></div>
            <div class="role g-lime rv d2"><div class="ic">{!! $svg('clients', 28) !!}</div><h3>Clients</h3><p>A private portal to follow order progress, download design specs, invoices and receipts.</p></div>
        </div>
    </div>
</section>

{{-- ============ PIPELINE ============ --}}
<section class="sec" id="workflow">
    <div class="wrap">
        <span class="eyebrow rv">How it works</span>
        <h2 class="title rv">One clear production pipeline</h2>
        <p class="sub rv">Every order moves through the same visible stages, with a time-stamped history.</p>
        <div class="pipe-wrap rv">
            <div class="pipe">
                <div class="step"><div class="n s1">1</div><b>New</b><small>Order captured</small></div>
                <div class="step"><div class="n s2">2</div><b>Design</b><small>In progress</small></div>
                <div class="step"><div class="n s3">3</div><b>Approved</b><small>Client sign-off</small></div>
                <div class="step"><div class="n s4">4</div><b>Production</b><small>Materials used</small></div>
                <div class="step"><div class="n s5">5</div><b>Quality check</b><small>Final inspection</small></div>
                <div class="step"><div class="n s6">6</div><b>Ready</b><small>For delivery</small></div>
                <div class="step"><div class="n s7">{!! $svg('check', 26) !!}</div><b>Delivered</b><small>Invoice settled</small></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ FEATURE SPLIT ============ --}}
<section class="sec" id="features">
    <div class="wrap split">
        <div class="rv">
            <span class="eyebrow" style="text-align:left">Stop over-promising</span>
            <h2>Know it's possible <span class="grad" style="background:linear-gradient(90deg,#7c3aed,#ff4d6d);-webkit-background-clip:text;background-clip:text">before you say yes.</span></h2>
            <p>Sales sees stock and workshop capacity while building the order, so deadlines are ones the team can actually keep.</p>
            <ul class="ticks">
                <li><span class="tk">{!! $svg('check', 16) !!}</span><span><b>Material availability</b> — instant checks against each product's bill of materials, with low-stock alerts.</span></li>
                <li><span class="tk">{!! $svg('check', 16) !!}</span><span><b>Workshop capacity</b> — live craftsman workload stops overlapping schedules.</span></li>
                <li><span class="tk">{!! $svg('check', 16) !!}</span><span><b>Management reports</b> — daily sales, production pipeline and unpaid invoices in PDF, Excel or CSV.</span></li>
            </ul>
        </div>
        <div class="demo rv d1" aria-hidden="true">
            <div class="card">
                <div class="mini-t">Material check · Boardroom Table</div>
                <div class="mrow"><span>Mahogany Timber</span><span class="good">✔ need 0.8 m³ / have 18</span></div>
                <div class="mrow"><span>Steel Frame Tubing</span><span class="good">✔ need 12 m / have 120</span></div>
                <div class="mrow"><span>Varnish &amp; Finish</span><span class="good">✔ need 6 L / have 60</span></div>
            </div>
            <div class="card">
                <div class="mini-t">Workshop capacity</div>
                <div class="p-row"><span>Moses</span><div class="bar w"><span style="width:100%;background:linear-gradient(90deg,#ff6b8b,#e11d48)"></span></div><span class="bad">Full</span></div>
                <div class="p-row"><span>Peter</span><div class="bar"><span style="width:50%"></span></div><span class="good">Free</span></div>
            </div>
        </div>
    </div>
</section>

{{-- ============ CTA ============ --}}
<section class="cta-band rv">
    <h2>Ready to follow your order?</h2>
    <p>Staff and clients can securely access their workspaces using accounts created or invited by the Apex team.</p>
    @auth
        <a class="btn btn-white" href="{{ route('dashboard') }}">{!! $svg('dashboard', 20) !!} Go to dashboard {!! $svg('arrow', 18) !!}</a>
    @else
        <a class="btn btn-white" href="{{ route('login') }}">{!! $svg('lock', 20) !!} Sign in {!! $svg('arrow', 18) !!}</a>
    @endauth
</section>

<footer>
    <div class="wrap">
        <div class="logo">
            <svg class="mark" width="40" height="40" viewBox="0 0 48 48" aria-hidden="true">
                <rect width="48" height="48" rx="13" fill="#FF6B2C"/>
                <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
            </svg>
            <div><b style="font-size:18px">APEX</b><small>Custom Furniture &amp; Commercial Interiors Ltd</small></div>
        </div>
        <small>&copy; {{ date('Y') }} Apex Custom Furniture &amp; Commercial Interiors Ltd</small>
    </div>
</footer>

<script>
    // Scroll-reveal
    (function () {
        var els = document.querySelectorAll('.rv');
        if (!('IntersectionObserver' in window)) { els.forEach(function (e) { e.classList.add('in'); }); return; }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
        }, { threshold: 0.12 });
        els.forEach(function (e) { io.observe(e); });
    })();
</script>
</body>
</html>
