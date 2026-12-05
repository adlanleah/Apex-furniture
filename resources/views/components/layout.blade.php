@props(['title' => 'Dashboard'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }} · Apex Custom Furniture</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 48 48'%3E%3Crect width='48' height='48' rx='13' fill='%23FF6B2C'/%3E%3Cpath d='M11.5 38 24 9.5 36.5 38' fill='none' stroke='%23fff' stroke-width='5' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='M16 28.5h16' stroke='%231B1646' stroke-width='5' stroke-linecap='round'/%3E%3C/svg%3E">
    <meta name="theme-color" content="#2d1b69">
    <style>
/* Apex Custom Furniture — vibrant workshop theme (no build step needed) */
:root{
  --ink:#1b1646; --ink2:#2d1b69; --amber:#ff9f1c; --orange:#ff6b2c; --coral:#ff4d6d;
  --teal:#06b6a4; --violet:#7c3aed; --sky:#2f80ed; --lime:#84cc16;
  --bg:#fff8ef; --card:#ffffff; --line:#f0e4d3; --text:#2a2340; --muted:#7a7090;
  --radius:16px; --shadow:0 8px 24px rgba(45,27,105,.08);
}
*{box-sizing:border-box}
body{margin:0;font-family:'Segoe UI',system-ui,-apple-system,Roboto,sans-serif;background:var(--bg);color:var(--text);font-size:15px}
a{color:var(--violet);text-decoration:none} a:hover{text-decoration:underline}
h1,h2,h3{margin:0 0 .4rem;color:var(--ink)}

/* Shell */
.shell{display:flex;min-height:100vh}
.sidebar{width:250px;background:linear-gradient(170deg,var(--ink) 0%,var(--ink2) 60%,#5b21b6 100%);color:#fff;padding:22px 14px;position:sticky;top:0;height:100vh;overflow-y:auto;flex-shrink:0}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:18px;padding:4px 10px 18px;letter-spacing:.3px}
.brand img{width:40px;height:40px;border-radius:12px;box-shadow:0 6px 16px rgba(255,107,44,.5);flex-shrink:0}
.brand>div{line-height:1.15;letter-spacing:2px}
.brand small{display:block;font-weight:500;font-size:11px;opacity:.7;letter-spacing:1px;text-transform:uppercase}
.nav-title{font-size:11px;text-transform:uppercase;letter-spacing:1.4px;opacity:.55;margin:18px 12px 6px}
.sidebar a.nav{display:flex;gap:10px;align-items:center;color:#e9e3ff;padding:10px 12px;border-radius:12px;margin-bottom:3px;font-weight:500}
.sidebar a.nav:hover{background:rgba(255,255,255,.1);text-decoration:none}
.sidebar a.nav.active{background:linear-gradient(90deg,var(--amber),var(--orange));color:#2a1200;font-weight:700;box-shadow:0 6px 16px rgba(255,159,28,.4)}
.main{flex:1;min-width:0}
.topbar{display:flex;justify-content:space-between;align-items:center;padding:16px 32px;background:rgba(255,255,255,.85);backdrop-filter:blur(8px);border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
.topbar .who{display:flex;align-items:center;gap:12px}
.avatar{width:38px;height:38px;border-radius:50%;background:linear-gradient(135deg,var(--teal),var(--sky));color:#fff;display:grid;place-items:center;font-weight:700}
.role-pill{background:linear-gradient(90deg,var(--violet),var(--coral));color:#fff;padding:3px 10px;border-radius:99px;font-size:11px;font-weight:700;letter-spacing:.5px;text-transform:uppercase}
.content{padding:28px 32px 60px;max-width:1300px}
.page-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;flex-wrap:wrap;margin-bottom:20px}
.page-head p{margin:0;color:var(--muted)}

/* Cards & stats */
.card{background:var(--card);border-radius:var(--radius);box-shadow:var(--shadow);padding:22px;margin-bottom:22px;border:1px solid var(--line)}
.card h3{display:flex;align-items:center;gap:8px;font-size:16px;margin-bottom:14px}
.card h3>small,.card h3>button{margin-left:auto}
.card h3 .ico{color:var(--violet)}
.grid{display:grid;gap:20px}
.g2{grid-template-columns:repeat(auto-fit,minmax(380px,1fr))}
.g3{grid-template-columns:repeat(auto-fit,minmax(280px,1fr))}
.g4{grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}
.stat{border-radius:var(--radius);padding:20px 22px;color:#fff;position:relative;overflow:hidden;box-shadow:var(--shadow)}
.stat::after{content:"";position:absolute;right:-30px;top:-30px;width:110px;height:110px;border-radius:50%;background:rgba(255,255,255,.18)}
.stat .n{font-size:28px;font-weight:800;margin-top:6px}
.stat .l{opacity:.92;font-size:13px;font-weight:600;letter-spacing:.4px;text-transform:uppercase}
.s-amber{background:linear-gradient(135deg,#ffb703,#ff6b2c)}
.s-violet{background:linear-gradient(135deg,#8b5cf6,#5b21b6)}
.s-teal{background:linear-gradient(135deg,#14d4bd,#0891b2)}
.s-coral{background:linear-gradient(135deg,#ff6b8b,#e11d48)}

/* Buttons & forms */
.btn{display:inline-flex;align-items:center;gap:6px;border:0;cursor:pointer;padding:10px 18px;border-radius:12px;font-weight:700;font-size:14px;color:#fff;background:linear-gradient(135deg,var(--violet),#5b21b6);box-shadow:0 6px 14px rgba(124,58,237,.3)}
.btn:hover{filter:brightness(1.08);text-decoration:none}
.btn-amber{background:linear-gradient(135deg,var(--amber),var(--orange));color:#2a1200;box-shadow:0 6px 14px rgba(255,159,28,.4)}
.btn-teal{background:linear-gradient(135deg,#14d4bd,#0891b2);box-shadow:0 6px 14px rgba(6,182,164,.35)}
.btn-coral{background:linear-gradient(135deg,#ff6b8b,#e11d48);box-shadow:0 6px 14px rgba(225,29,72,.3)}
.btn-ghost{background:#fff;color:var(--ink);border:1px solid var(--line);box-shadow:none}
.btn-sm{padding:6px 12px;font-size:12.5px;border-radius:10px}
label{display:block;font-weight:600;font-size:13px;margin-bottom:5px;color:var(--ink)}
input,select,textarea{width:100%;padding:10px 12px;border:1.5px solid #e6d9c6;border-radius:12px;font:inherit;background:#fffdf9;color:var(--text)}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--violet);box-shadow:0 0 0 3px rgba(124,58,237,.15)}
input[type=checkbox]{width:auto}
.field{margin-bottom:16px}
.form-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:0 18px}
.err{color:#e11d48;font-size:12.5px;margin-top:4px;font-weight:600}
.filters{display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;margin-bottom:16px}
.filters>div{min-width:140px;flex:1}
.filters .grow{flex:2;min-width:220px}

/* Tables */
.table-wrap{overflow-x:auto}
table{width:100%;border-collapse:collapse}
th{text-align:left;font-size:11.5px;text-transform:uppercase;letter-spacing:.8px;color:var(--muted);padding:10px 12px;border-bottom:2px solid var(--line)}
td{padding:12px;border-bottom:1px solid #f6ede0;vertical-align:middle}
tr:hover td{background:#fffaf2}
.right{text-align:right}.muted{color:var(--muted)}.nowrap{white-space:nowrap}
.actions{text-align:right;white-space:nowrap}
.actions>*{display:inline-block;vertical-align:middle;margin-left:6px}
.actions form{display:inline-block}

/* Badges */
.badge{display:inline-block;padding:4px 11px;border-radius:99px;font-size:11.5px;font-weight:700;color:#fff;white-space:nowrap}
.st-new{background:#64748b}.st-design-in-progress{background:#2f80ed}.st-design-approved{background:#06b6a4}
.st-in-production{background:#ff6b2c}.st-quality-check{background:#7c3aed}.st-ready-for-delivery{background:#84cc16;color:#1a2e05}
.st-delivered{background:#16a34a}.st-cancelled{background:#e11d48}
.pay-unpaid{background:#e11d48}.pay-partial{background:#ff9f1c;color:#2a1200}.pay-paid{background:#16a34a}.pay-overdue{background:#9f1239}
.chip{display:inline-block;width:12px;height:12px;border-radius:4px;margin-right:6px;vertical-align:middle}

/* Alerts */
.alert{padding:12px 16px;border-radius:12px;margin-bottom:18px;font-weight:600}
.alert-success{background:#dcfce7;color:#14532d;border:1px solid #86efac}
.alert-error{background:#ffe4e6;color:#881337;border:1px solid #fda4af}
.alert-warn{background:#fff3cd;color:#7a4b00;border:1px solid #ffd666}

/* Progress & workload */
.bar{height:10px;border-radius:99px;background:#f3e8d6;overflow:hidden}
.bar>span{display:block;height:100%;border-radius:99px;background:linear-gradient(90deg,var(--teal),var(--lime))}
.bar.warn>span{background:linear-gradient(90deg,var(--amber),var(--orange))}
.bar.full>span{background:linear-gradient(90deg,var(--coral),#e11d48)}
.stepper{display:flex;gap:6px;flex-wrap:wrap;margin:6px 0 4px}
.step{flex:1;min-width:92px;text-align:center;font-size:11px;font-weight:700;padding:8px 4px;border-radius:10px;background:#f3e8d6;color:#9b8f7e}
.step.done{background:linear-gradient(135deg,#14d4bd,#0891b2);color:#fff}
.step.current{background:linear-gradient(135deg,var(--amber),var(--orange));color:#2a1200;box-shadow:0 4px 12px rgba(255,159,28,.45)}
.timeline{list-style:none;margin:0;padding:0 0 0 14px;border-left:3px solid #f1dfc4}
.timeline li{margin:0 0 14px;padding-left:14px;position:relative}
.timeline li::before{content:"";position:absolute;left:-23px;top:5px;width:12px;height:12px;border-radius:50%;background:var(--violet);border:3px solid #fff;box-shadow:0 0 0 2px var(--violet)}
dl.kv{display:grid;grid-template-columns:130px 1fr;gap:8px 14px;margin:0}
dl.kv dt{color:var(--muted);font-weight:600}dl.kv dd{margin:0}

/* Pagination */
.pager{display:flex;gap:6px;margin-top:16px;flex-wrap:wrap}
.pager a,.pager span{padding:7px 13px;border-radius:10px;border:1px solid var(--line);background:#fff;font-weight:700;color:var(--ink)}
.pager .active{background:linear-gradient(135deg,var(--violet),#5b21b6);color:#fff;border-color:transparent}
.pager .disabled{opacity:.4}

/* AJAX bits */
.suggest{position:relative}
.suggest-list{position:absolute;z-index:20;left:0;right:0;background:#fff;border:1px solid var(--line);border-radius:12px;box-shadow:var(--shadow);margin-top:4px;max-height:240px;overflow:auto}
.suggest-list div{padding:10px 14px;cursor:pointer}.suggest-list div:hover{background:#fff3e0}
.ok-text{color:#15803d;font-weight:700}.bad-text{color:#e11d48;font-weight:700}

/* Auth */
.auth{min-height:100vh;display:grid;grid-template-columns:1.1fr 1fr}
.auth-hero{background:linear-gradient(150deg,var(--ink),#5b21b6 55%,var(--coral));color:#fff;padding:56px;display:flex;flex-direction:column;justify-content:center;position:relative;overflow:hidden}
.auth-hero::before{content:"";position:absolute;width:420px;height:420px;border-radius:50%;background:rgba(255,159,28,.28);right:-120px;bottom:-120px}
.auth-hero h1{color:#fff;font-size:38px;line-height:1.15}.auth-hero p{opacity:.88;max-width:440px;font-size:16px}
.auth-hero ul{list-style:none;padding:0;margin:22px 0 0}.auth-hero li{margin:9px 0;font-weight:600}
.auth-form{display:grid;place-items:center;padding:32px;background:var(--bg)}
.auth-box{width:100%;max-width:420px}
.demo{font-size:12.5px;background:#fff;border:1px dashed #e0c9a6;border-radius:12px;padding:12px;margin-top:18px;color:var(--muted)}

@media(max-width:900px){.shell{flex-direction:column}.sidebar{width:100%;height:auto;position:relative}.auth{grid-template-columns:1fr}.auth-hero{display:none}.content{padding:20px 16px}.topbar{padding:12px 16px}}

/* Icons */
.ico{flex-shrink:0;vertical-align:-3px}
.btn .ico{vertical-align:middle}
.sidebar a.nav .ico{opacity:.9}
.sidebar a.nav.active .ico{opacity:1}
.alert .ico{vertical-align:-4px;margin-right:6px}
.ok-text .ico,.bad-text .ico{vertical-align:-4px}

</style>
</head>
<body>
@php
    $u = auth()->user();
    $is = fn (...$p) => request()->routeIs(...$p) ? 'active' : '';
@endphp
<div class="shell">
    <aside class="sidebar">
        <a href="{{ route('dashboard') }}" class="brand" style="color:#fff;text-decoration:none">
            <svg width="40" height="40" viewBox="0 0 48 48" aria-label="Apex logo" style="flex-shrink:0;border-radius:12px;box-shadow:0 6px 16px rgba(255,107,44,.5)">
                <defs><linearGradient id="apexg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FFB703"/><stop offset=".55" stop-color="#FF6B2C"/><stop offset="1" stop-color="#FF4D6D"/></linearGradient></defs>
                <rect width="48" height="48" rx="13" fill="url(#apexg)"/>
                <path d="M11.5 38 24 9.5 36.5 38" fill="none" stroke="#fff" stroke-width="4.6" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M16 28.5h16" fill="none" stroke="#1B1646" stroke-width="4.6" stroke-linecap="round"/>
            </svg>
            <div>APEX<small>Custom Furniture &amp; Interiors</small></div>
        </a>

        @unless($u->hasRole('client'))
            <a class="nav {{ $is('dashboard') }}" href="{{ route('dashboard') }}"><x-icon name="dashboard" /> Dashboard</a>
        @endunless

        @hasanyrole('admin|sales_manager|accountant|designer|craftsman')
            <div class="nav-title">Operations</div>
            <a class="nav {{ $is('orders.*') }}" href="{{ route('orders.index') }}"><x-icon name="orders" /> Orders</a>
        @endhasanyrole
        @can('create orders')
            <a class="nav {{ $is('orders.create') }}" href="{{ route('orders.create') }}"><x-icon name="plus" /> New Order</a>
        @endcan
        @can('manage clients')
            <a class="nav {{ $is('clients.*') }}" href="{{ route('clients.index') }}"><x-icon name="clients" /> Clients</a>
        @endcan

        @canany(['manage catalog', 'manage materials'])
            <div class="nav-title">Workshop</div>
        @endcanany
        @can('manage catalog')
            <a class="nav {{ $is('categories.*') }}" href="{{ route('categories.index') }}"><x-icon name="layers" /> Product Lines</a>
            <a class="nav {{ $is('products.*') }}" href="{{ route('products.index') }}"><x-icon name="armchair" /> Products</a>
        @endcan
        @can('manage materials')
            <a class="nav {{ $is('materials.*') }}" href="{{ route('materials.index') }}"><x-icon name="materials" /> Materials</a>
        @endcan

        @canany(['manage invoices', 'view reports'])
            <div class="nav-title">Finance</div>
        @endcanany
        @can('manage invoices')
            <a class="nav {{ $is('invoices.*') }}" href="{{ route('invoices.index') }}"><x-icon name="invoice" /> Invoices</a>
            <a class="nav {{ $is('payments.*') }}" href="{{ route('payments.index') }}"><x-icon name="payment" /> Payments</a>
        @endcan
        @can('view reports')
            <a class="nav {{ $is('reports.*') }}" href="{{ route('reports.index') }}"><x-icon name="trend" /> Reports</a>
        @endcan

        @can('manage users')
            <div class="nav-title">Administration</div>
            <a class="nav {{ $is('users.*') }}" href="{{ route('users.index') }}"><x-icon name="users" /> Employees</a>
        @endcan

        @can('use portal')
            <div class="nav-title">My Portal</div>
            <a class="nav {{ $is('portal.index', 'portal.show') }}" href="{{ route('portal.index') }}"><x-icon name="orders" /> My Orders</a>
            <a class="nav {{ $is('portal.invoices') }}" href="{{ route('portal.invoices') }}"><x-icon name="invoice" /> Invoices &amp; Receipts</a>
        @endcan
    </aside>

    <div class="main">
        <div class="topbar">
            <strong style="color:var(--ink);font-size:17px">{{ $title }}</strong>
            <div class="who">
                <span class="role-pill">{{ $u->roleLabel() }}</span>
                <div class="avatar">{{ strtoupper(substr($u->name, 0, 1)) }}</div>
                <a href="{{ route('profile.edit') }}" title="My profile" style="color:var(--ink);font-weight:600">{{ $u->name }}</a>
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost btn-sm"><x-icon name="logout" :size="15" /> Log out</button></form>
            </div>
        </div>

        <div class="content">
            @if(session('success'))<div class="alert alert-success"><x-icon name="success" /> {{ session('success') }}</div>@endif
            @if(session('error'))<div class="alert alert-error"><x-icon name="alert" /> {{ session('error') }}</div>@endif
            @if($errors->any())
                <div class="alert alert-error">
                    @foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach
                </div>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
