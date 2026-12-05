@php
    $user = auth()->user();
    $roleNames = $user->getRoleNames();               // Spatie
    $role = $roleNames->first();                       // primary role slug, e.g. "sales_manager"
    $roleLabel = $role ? ucwords(str_replace('_', ' ', $role)) : 'No role assigned';
    $firstName = explode(' ', trim($user->name))[0];
    $hour = now()->hour;
    $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

    // ---- inline SVG icon paths (24x24, stroke icons) ----
    $icons = [
        'dashboard' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>',
        'orders'    => '<path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/>',
        'plus'      => '<circle cx="12" cy="12" r="10"/><path d="M8 12h8"/><path d="M12 8v8"/>',
        'clients'   => '<path d="M6 22V4a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v18Z"/><path d="M6 12H4a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h2"/><path d="M18 9h2a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-2"/><path d="M10 6h4"/><path d="M10 10h4"/><path d="M10 14h4"/><path d="M10 18h4"/>',
        'layers'    => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
        'armchair'  => '<path d="M19 9V6a2 2 0 0 0-2-2H7a2 2 0 0 0-2 2v3"/><path d="M3 16a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-5a2 2 0 0 0-4 0v1.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V11a2 2 0 0 0-4 0z"/><path d="M5 18v2"/><path d="M19 18v2"/>',
        'materials' => '<path d="M22 8.35V20a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V8.35A2 2 0 0 1 3.26 6.5l8-3.2a2 2 0 0 1 1.48 0l8 3.2A2 2 0 0 1 22 8.35Z"/><path d="M6 18h12"/><path d="M6 14h12"/><rect width="12" height="12" x="6" y="10"/>',
        'invoice'   => '<path d="M4 2v20l2-1 2 1 2-1 2 1 2-1 2 1 2-1 2 1V2l-2 1-2-1-2 1-2-1-2 1-2-1-2 1Z"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 17.5v-11"/>',
        'payment'   => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>',
        'reports'   => '<path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/>',
        'users'     => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
        'user'      => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
        'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/>',
        'palette'   => '<circle cx="13.5" cy="6.5" r=".5" fill="currentColor"/><circle cx="17.5" cy="10.5" r=".5" fill="currentColor"/><circle cx="8.5" cy="7.5" r=".5" fill="currentColor"/><circle cx="6.5" cy="12.5" r=".5" fill="currentColor"/><path d="M12 2C6.5 2 2 6.5 2 12s4.5 10 10 10c.926 0 1.648-.746 1.648-1.688 0-.437-.18-.835-.437-1.125-.29-.289-.438-.652-.438-1.125a1.64 1.64 0 0 1 1.668-1.668h1.996c3.051 0 5.555-2.503 5.555-5.554C21.965 6.012 17.461 2 12 2z"/>',
        'worker'    => '<path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1v2z"/><path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M4 15v-3a6 6 0 0 1 6-6"/><path d="M14 6a6 6 0 0 1 6 6v3"/>',
        'shield'    => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
        'clock'     => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'alert'     => '<path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/>',
    ];
    $svg = fn ($name, $size = 20) => '<svg width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.($icons[$name] ?? '').'</svg>';

    // ---- sidebar: [route, label, icon, roles allowed (null = everyone)] ----
    $staff = ['admin', 'sales_manager', 'accountant', 'designer', 'craftsman'];
    $navItems = [
        ['dashboard',        'Dashboard',           'dashboard', null],
        ['orders.index',     'Orders',              'orders',    $staff],
        ['orders.create',    'New order',           'plus',      ['admin', 'sales_manager']],
        ['clients.index',    'Clients',             'clients',   ['admin', 'sales_manager']],
        ['categories.index', 'Product lines',       'layers',    ['admin']],
        ['products.index',   'Products',            'armchair',  ['admin']],
        ['materials.index',  'Materials',           'materials', ['admin']],
        ['invoices.index',   'Invoices',            'invoice',   ['admin', 'accountant']],
        ['payments.index',   'Payments',            'payment',   ['admin', 'accountant']],
        ['reports.index',    'Reports',             'reports',   ['admin', 'sales_manager', 'accountant']],
        ['users.index',      'Employees',           'users',     ['admin']],
        ['portal.index',     'My orders',           'orders',    ['client']],
        ['portal.invoices',  'Invoices & receipts', 'invoice',   ['client']],
    ];
    // only show links whose route exists AND the user's role allows
    $nav = collect($navItems)->filter(fn ($i) => \Illuminate\Support\Facades\Route::has($i[0]) && ($i[3] === null || $user->hasAnyRole($i[3])));

    // ---- role-specific intro + quick actions ----
    $profiles = [
        'admin' => ['Administrator', 'shield', 'a', 'You have full control: manage clients, product lines, products, materials, employees, production schedules and reports.',
            [['orders.create', 'Create an order', 'plus'], ['clients.index', 'Manage clients', 'clients'], ['users.index', 'Manage employees', 'users'], ['reports.index', 'View reports', 'reports']]],
        'sales_manager' => ['Sales Manager', 'orders', 'b', 'Create and track client orders. Material availability and workshop capacity are checked before you commit to a delivery date.',
            [['orders.create', 'Create an order', 'plus'], ['orders.index', 'Track orders', 'orders'], ['clients.index', 'Find a client', 'clients'], ['reports.index', 'Sales reports', 'reports']]],
        'designer' => ['Designer', 'palette', 'c', 'Open your assigned orders, review client specifications and upload design blueprints and revisions.',
            [['orders.index', 'My assigned orders', 'orders']]],
        'craftsman' => ['Craftsman', 'worker', 'd', 'See approved designs for your jobs and move them through In Production, Quality Check and Ready for Delivery.',
            [['orders.index', 'My production jobs', 'orders']]],
        'accountant' => ['Accountant', 'invoice', 'e', 'Generate invoices, record deposits and balance payments, and issue receipts. Keep an eye on what is still unpaid.',
            [['invoices.index', 'Invoices', 'invoice'], ['payments.index', 'Payments', 'payment'], ['reports.index', 'Unpaid invoices report', 'reports']]],
        'client' => ['Client', 'clients', 'f', 'Follow your order progress live, download design specifications, and view your invoices and payment receipts.',
            [['portal.index', 'My orders', 'orders'], ['portal.invoices', 'Invoices & receipts', 'invoice']]],
    ];
    $profile = $profiles[$role] ?? null;
    $actions = $profile ? collect($profile[4])->filter(fn ($a) => \Illuminate\Support\Facades\Route::has($a[0])) : collect();
    $isActive = fn ($route) => request()->routeIs($route) ? 'active' : '';

    // ---- local-only diagnostics: why is the sidebar short/empty? ----
    $missingRoutes = collect($navItems)->reject(fn ($i) => \Illuminate\Support\Facades\Route::has($i[0]))->pluck(0);
    try { $existingRoles = \Spatie\Permission\Models\Role::pluck('name'); } catch (\Throwable $e) { $existingRoles = collect(); }
    $showDiagnostics = app()->environment('local') && ($nav->count() <= 1 || ! $profile);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard · Apex Custom Furniture</title>
    <style>
        :root{--ink:#1b1646;--ink2:#2d1b69;--amber:#ff9f1c;--orange:#ff6b2c;--coral:#ff4d6d;--teal:#06b6a4;--violet:#7c3aed;--bg:#fff8ef;--line:#f0e4d3;--muted:#7a7090;--shadow:0 8px 24px rgba(45,27,105,.08)}
        *{box-sizing:border-box}
        body{margin:0;font-family:'Segoe UI',system-ui,-apple-system,Roboto,Helvetica,Arial,sans-serif;background:var(--bg);color:#2a2340;font-size:15px}
        a{text-decoration:none;color:var(--violet)}
        svg{display:inline-block;flex-shrink:0;vertical-align:middle}
        .shell{display:flex;min-height:100vh}

        /* sidebar */
        .sidebar{width:250px;flex-shrink:0;background:linear-gradient(170deg,#1b1646 0%,#2d1b69 60%,#5b21b6 100%);color:#fff;padding:22px 14px;position:sticky;top:0;height:100vh;overflow-y:auto}
        .brand{display:flex;align-items:center;gap:12px;padding:4px 10px 22px;color:#fff}
        .brand svg{width:42px;height:42px;filter:drop-shadow(0 6px 14px rgba(255,107,44,.5))}
        .brand b{display:block;font-size:19px;letter-spacing:4px;line-height:1.1}
        .brand small{display:block;font-size:10px;letter-spacing:1px;text-transform:uppercase;opacity:.7;margin-top:2px}
        .sidebar a.nav{display:flex;align-items:center;gap:11px;color:#e9e3ff;padding:11px 12px;border-radius:12px;margin-bottom:3px;font-weight:600}
        .sidebar a.nav:hover{background:rgba(255,255,255,.1)}
        .sidebar a.nav.active{background:linear-gradient(90deg,var(--amber),var(--orange));color:#2a1200;box-shadow:0 6px 16px rgba(255,159,28,.4)}
        .sidebar a.nav svg{width:19px;height:19px}

        /* main */
        .main{flex:1;min-width:0}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 32px;background:rgba(255,255,255,.88);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
        .topbar h1{margin:0;font-size:18px;color:var(--ink)}
        .who{display:flex;align-items:center;gap:12px}
        .pill{background:linear-gradient(90deg,var(--violet),var(--coral));color:#fff;padding:4px 11px;border-radius:99px;font-size:11px;font-weight:800;letter-spacing:.6px;text-transform:uppercase}
        .avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--teal),#2f80ed);color:#fff;display:grid;place-items:center;font-weight:800}
        .who a.name{color:var(--ink);font-weight:600}
        .logout{display:inline-flex;align-items:center;gap:6px;background:#fff;border:1px solid var(--line);border-radius:10px;padding:7px 12px;font:inherit;font-size:13px;font-weight:700;color:var(--ink);cursor:pointer}
        .logout:hover{background:#fff3e0}
        .content{padding:28px 32px 60px;max-width:1300px}

        /* hero */
        .hero{position:relative;overflow:hidden;border-radius:22px;padding:30px 34px;color:#fff;margin-bottom:24px;box-shadow:var(--shadow);
              background:linear-gradient(135deg,#1b1646 0%,#5b21b6 55%,#ff4d6d 130%)}
        .hero::before{content:"";position:absolute;width:300px;height:300px;border-radius:50%;background:rgba(255,159,28,.30);right:-70px;top:-110px}
        .hero::after{content:"";position:absolute;width:170px;height:170px;border-radius:50%;background:rgba(6,182,164,.30);right:150px;bottom:-90px}
        .hero>*{position:relative;z-index:2}
        .hero .date{font-size:13px;letter-spacing:.8px;text-transform:uppercase;opacity:.8;font-weight:700}
        .hero h2{margin:6px 0 8px;font-size:32px;color:#fff}
        .hero p{margin:0;max-width:640px;opacity:.92;line-height:1.55}
        .hero .badge{display:inline-flex;align-items:center;gap:8px;margin-top:16px;background:rgba(255,255,255,.17);padding:7px 14px;border-radius:99px;font-weight:700;font-size:13px}

        /* cards */
        .grid{display:grid;gap:20px;margin-bottom:24px}
        .g4{grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
        .g2{grid-template-columns:repeat(auto-fit,minmax(380px,1fr))}
        .section-title{font-size:13px;letter-spacing:1.2px;text-transform:uppercase;color:var(--muted);font-weight:800;margin:6px 0 12px}
        .action{display:flex;align-items:center;gap:14px;background:#fff;border:1px solid var(--line);border-radius:18px;padding:18px;box-shadow:var(--shadow);color:var(--ink);font-weight:700;transition:.18s}
        .action:hover{transform:translateY(-3px);box-shadow:0 16px 30px rgba(45,27,105,.14)}
        .action .ic{width:46px;height:46px;border-radius:14px;display:grid;place-items:center;color:#fff}
        .action .ic svg{width:22px;height:22px}
        .action small{display:block;color:var(--muted);font-weight:500;margin-top:2px}
        .c0{background:linear-gradient(135deg,#ffb703,#ff6b2c)}.c1{background:linear-gradient(135deg,#8b5cf6,#5b21b6)}
        .c2{background:linear-gradient(135deg,#14d4bd,#0891b2)}.c3{background:linear-gradient(135deg,#ff6b8b,#e11d48)}
        .stat{border-radius:18px;padding:20px 22px;color:#fff;position:relative;overflow:hidden;box-shadow:var(--shadow)}
        .stat::after{content:"";position:absolute;right:-28px;top:-28px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,.18)}
        .stat .l{font-size:12.5px;font-weight:700;letter-spacing:.5px;text-transform:uppercase;opacity:.92}
        .stat .n{font-size:26px;font-weight:800;margin-top:6px}
        .s-amber{background:linear-gradient(135deg,#ffb703,#ff6b2c)}.s-violet{background:linear-gradient(135deg,#8b5cf6,#5b21b6)}
        .s-coral{background:linear-gradient(135deg,#ff6b8b,#e11d48)}.s-teal{background:linear-gradient(135deg,#14d4bd,#0891b2)}
        .card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:22px;box-shadow:var(--shadow)}
        .card h3{margin:0 0 14px;font-size:16px;color:var(--ink);display:flex;align-items:center;gap:8px}
        .card h3 svg{color:var(--violet)}
        table{width:100%;border-collapse:collapse}
        th{text-align:left;font-size:11.5px;letter-spacing:.8px;text-transform:uppercase;color:var(--muted);padding:9px 10px;border-bottom:2px solid var(--line)}
        td{padding:11px 10px;border-bottom:1px solid #f6ede0}
        .muted{color:var(--muted)}.late{color:#e11d48;font-weight:700}
        .badge-st{display:inline-block;padding:4px 11px;border-radius:99px;font-size:11.5px;font-weight:700;color:#fff;background:#64748b;white-space:nowrap}
        .st-design-in-progress{background:#2f80ed}.st-design-approved{background:#06b6a4}.st-in-production{background:#ff6b2c}
        .st-quality-check{background:#7c3aed}.st-ready-for-delivery{background:#84cc16;color:#1a2e05}.st-delivered{background:#16a34a}.st-cancelled{background:#e11d48}
        .btn{display:inline-block;padding:7px 14px;border-radius:10px;background:linear-gradient(135deg,var(--violet),#5b21b6);color:#fff;font-weight:700;font-size:13px}
        .notice{background:#fff3cd;border:1px solid #ffd666;color:#7a4b00;padding:14px 18px;border-radius:14px;font-weight:600;display:flex;gap:10px;align-items:center}

        @media(max-width:900px){.shell{flex-direction:column}.sidebar{width:100%;height:auto;position:relative}.content{padding:18px 16px}.topbar{padding:12px 16px}.g2{grid-template-columns:1fr}.hero{padding:24px 22px}.hero h2{font-size:26px}}
    </style>
</head>
<body>
<div class="shell">

    {{-- ===== Sidebar ===== --}}
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand">
            <svg width="42" height="42" viewBox="0 0 48 48" aria-label="Apex logo">
                <defs><linearGradient id="apexg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFB703"/><stop offset=".55" stop-color="#FF6B2C"/><stop offset="1" stop-color="#FF4D6D"/></linearGradient></defs>
                <rect width="48" height="48" rx="13" fill="url(#apexg)"/>
                <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
            </svg>
            <div><b>APEX</b><small>Custom Furniture &amp; Interiors</small></div>
        </a>

        @foreach ($nav as $item)
            <a class="nav {{ $isActive($item[0]) }}" href="{{ route($item[0]) }}">{!! $svg($item[2], 19) !!} {{ $item[1] }}</a>
        @endforeach
    </aside>

    <div class="main">
        {{-- ===== Top bar ===== --}}
        <div class="topbar">
            <h1>Dashboard</h1>
            <div class="who">
                <span class="pill">{{ $roleLabel }}</span>
                <div class="avatar">{{ strtoupper(substr($user->name, 0, 1)) }}</div>
                @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                    <a class="name" href="{{ route('profile.edit') }}" title="My profile">{{ $user->name }}</a>
                @else
                    <span class="name">{{ $user->name }}</span>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="logout" type="submit">{!! $svg('logout', 15) !!} Log out</button>
                </form>
            </div>
        </div>

        <div class="content">

            {{-- ===== Welcome hero ===== --}}
            <section class="hero">
                <div class="date">{{ now()->format('l, d F Y') }}</div>
                <h2>{{ $greeting }}, {{ $firstName }}!</h2>
                <p>{{ $profile[3] ?? 'Your account does not have a role yet. Please ask the administrator to assign one so you can access the system.' }}</p>
                <span class="badge">{!! $svg($profile[1] ?? 'user', 16) !!} Signed in as {{ $roleLabel }}</span>
            </section>

            @unless ($profile)
                <div class="notice">{!! $svg('alert', 20) !!} No role is assigned to this account yet.</div>
            @endunless

            @if ($showDiagnostics)
                <div class="notice" style="display:block;margin:18px 0 24px;background:#e0f2fe;border-color:#7dd3fc;color:#0c4a6e;font-weight:500;line-height:1.7">
                    <strong>Why is my sidebar short? (shown only when APP_ENV=local)</strong><br>
                    Roles on <code>{{ $user->email }}</code>:
                    <strong>{{ $roleNames->isEmpty() ? 'NONE — assign one, e.g. $user->assignRole(\'admin\')' : $roleNames->implode(', ') }}</strong><br>
                    Roles that exist in the database:
                    <strong>{{ $existingRoles->isEmpty() ? 'NONE — run: php artisan db:seed --class=RolesAndPermissionsSeeder' : $existingRoles->implode(', ') }}</strong><br>
                    Sidebar routes not found:
                    <strong>{{ $missingRoutes->isEmpty() ? 'none' : $missingRoutes->implode(', ') }}</strong>
                    @if ($missingRoutes->isNotEmpty())
                        <br><small>Those links stay hidden until a route with that exact name exists (check with <code>php artisan route:list</code>).</small>
                    @endif
                </div>
            @endif

            {{-- ===== Live stats (shown when the controller passes $stats) ===== --}}
            @isset($stats)
                <div class="grid g4">
                    <div class="stat s-amber"><div class="l">Orders today</div><div class="n">{{ $stats['orders_today'] }}</div></div>
                    <div class="stat s-violet"><div class="l">Active orders</div><div class="n">{{ $stats['active_orders'] }}</div></div>
                    <div class="stat s-coral"><div class="l">Pending invoices</div><div class="n">UGX {{ number_format($stats['pending_invoices']) }}</div></div>
                    <div class="stat s-teal"><div class="l">Revenue this month</div><div class="n">UGX {{ number_format($stats['month_revenue']) }}</div></div>
                </div>
            @endisset

            {{-- ===== Quick actions for this role ===== --}}
            @if ($actions->isNotEmpty())
                <div class="section-title">Quick actions</div>
                <div class="grid g4">
                    @foreach ($actions as $i => $a)
                        <a class="action" href="{{ route($a[0]) }}">
                            <span class="ic c{{ $i % 4 }}">{!! $svg($a[2], 22) !!}</span>
                            <span>{{ $a[1] }}</span>
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- ===== Assigned orders (designer / craftsman) ===== --}}
            @isset($myOrders)
                <div class="card" style="margin-bottom:24px">
                    <h3>{!! $svg('worker', 18) !!} My assigned orders ({{ $myOrders->count() }})</h3>
                    <table>
                        <thead><tr><th>Order</th><th>Client</th><th>Stage</th><th>Due</th><th></th></tr></thead>
                        <tbody>
                        @forelse ($myOrders as $o)
                            <tr>
                                <td><strong>{{ $o->order_number }}</strong></td>
                                <td>{{ $o->client->company_name }}</td>
                                <td><span class="badge-st st-{{ \Illuminate\Support\Str::slug($o->stage) }}">{{ $o->stage }}</span></td>
                                <td class="{{ $o->isLate() ? 'late' : '' }}">{{ $o->due_date->format('d M Y') }}</td>
                                <td style="text-align:right"><a class="btn" href="{{ route('orders.show', $o) }}">Open</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="muted">No active orders assigned to you.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            @endisset

            {{-- ===== Recent orders (admin / sales / accountant) ===== --}}
            @isset($recentOrders)
                <div class="card">
                    <h3>{!! $svg('clock', 18) !!} Recent orders</h3>
                    <table>
                        <tbody>
                        @foreach ($recentOrders as $o)
                            <tr>
                                <td><a href="{{ route('orders.show', $o) }}"><strong>{{ $o->order_number }}</strong></a>
                                    <div class="muted">{{ $o->client->company_name }}</div></td>
                                <td style="text-align:right"><span class="badge-st st-{{ \Illuminate\Support\Str::slug($o->stage) }}">{{ $o->stage }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endisset

        </div>
    </div>
</div>
</body>
</html>
