@extends('layout')@section('content')
<form method="post" class="box narrow">@csrf<h1>Masuk ke Lumbung</h1>
<label class="f">Nama pengguna<input name="username" value="{{ old('username') }}" required autofocus autocomplete="username"></label>
<label class="f">Kata sandi<input type="password" name="password" required autocomplete="current-password"></label>
<button class="btn">Masuk</button><p class="hj">{{ $T::g(now(), true) }} · {{ $T::h(now()) }}</p></form>
@endsection
