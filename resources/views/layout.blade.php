<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title>@yield('title','Lumbung')</title><link rel="stylesheet" href="{{ asset('css/lumbung.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;800&family=Figtree:wght@400;500;700&display=swap" rel="stylesheet"></head>
<body>@php $on = fn (...$r) => request()->routeIs(...$r) ? 'on' : ''; @endphp
@auth<div class="shell"><aside class="side"><div class="brand"><span class="logo">L</span><div><b>Lumbung</b><small>Inventaris gudang</small></div></div>
<nav><a class="{{ $on('dash') }}" href="{{ route('dash') }}">Dasbor</a><a class="{{ $on('products*','kartu','import') }}" href="{{ route('products') }}">Barang</a>
<a class="{{ $on('moves*','slip') }}" href="{{ route('moves') }}">Mutasi stok</a>@can('prod')<a class="{{ $on('suppliers*') }}" href="{{ route('suppliers') }}">Pemasok</a>@endcan
<a class="{{ $on('report') }}" href="{{ route('report') }}">Laporan</a>@can('usr')<a class="{{ $on('users*') }}" href="{{ route('users') }}">Pengguna</a>@endcan
@can('log')<a class="{{ $on('logs') }}" href="{{ route('logs') }}">Log audit</a>@endcan<a class="{{ $on('account*') }}" href="{{ route('account') }}">Akun saya</a></nav>
<div class="side-foot"><div class="datebox">{{ $T::g(now(), true) }}<small>{{ $T::h(now()) }}</small></div>
<div class="userbox"><b>{{ auth()->user()->name }}</b><small>{{ auth()->user()->role }}</small></div>
<form method="post" action="{{ route('logout') }}">@csrf<button class="btn ghost sm">Keluar</button></form></div></aside>
<main>@else<main class="guest-main">@endauth
@if(session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
@if($errors->any())<div class="flash bad" role="alert">{{ $errors->first() }}</div>@endif
@yield('content')</main>@auth</div>@endauth</body></html>
