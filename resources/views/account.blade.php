@extends('layout')@section('content')
<form method="post" class="box narrow" action="{{ route('account.password') }}">@csrf<h1>Akun saya</h1><p class="hj">{{ auth()->user()->name }} · {{ auth()->user()->username }} · peran: {{ auth()->user()->role }}</p>
<h3>Ganti kata sandi</h3><label class="f">Kata sandi saat ini<input type="password" name="current_password" required autocomplete="current-password"></label>
<label class="f">Kata sandi baru (min. 8 karakter)<input type="password" name="password" required minlength="8" autocomplete="new-password"></label>
<label class="f">Ulangi kata sandi baru<input type="password" name="password_confirmation" required autocomplete="new-password"></label><button class="btn">Simpan kata sandi</button></form>
@endsection
