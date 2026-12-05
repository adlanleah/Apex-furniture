@props(['title' => 'Apex Custom Furniture', 'heading' => 'Welcome back', 'sub' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Apex Custom Furniture</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/apex.css') }}">
</head>
<body>
<div class="auth">
    <div class="auth-hero">
        <div class="brand" style="padding-left:0;font-size:24px">
            <img src="{{ asset('images/apex-mark.svg') }}" alt="Apex logo" style="width:56px;height:56px">
            <div>APEX<small>Custom Furniture &amp; Commercial Interiors Ltd</small></div>
        </div>
        <h1>From sketch to showroom, in one place.</h1>
        <p>Track every custom order, design revision, material and payment — from the first client call to final delivery.</p>
        <ul>
            <li><x-icon name="palette" /> Designs &amp; revisions at every craftsman's fingertips</li>
            <li><x-icon name="materials" /> Live material &amp; workshop-capacity checks</li>
            <li><x-icon name="invoice" /> Deposits, balances and receipts, always accurate</li>
        </ul>
    </div>
    <div class="auth-form">
        <div class="auth-box">
            <h2 style="font-size:28px">{{ $heading }}</h2>
            @if($sub)<p class="muted" style="margin-bottom:22px">{{ $sub }}</p>@endif

            @if(session('status') && ! in_array(session('status'), ['verification-link-sent']))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            {{ $slot }}
        </div>
    </div>
</div>
</body>
</html>
