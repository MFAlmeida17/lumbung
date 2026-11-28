@extends('layout')@section('content')
<h1>Pengguna dan peran</h1>
<form class="box" method="post" action="{{ route('users.store') }}">@csrf<h3>Tambah pengguna</h3><div class="two">
<label class="f">Nama lengkap<input name="name" required></label><label class="f">Nama pengguna<input name="username" required></label>
<label class="f">Kata sandi (min. 8 karakter)<input type="password" name="password" required minlength="8"></label>
<label class="f">Peran<select name="role"><option value="gudang">Petugas gudang</option><option value="kasir">Kasir</option><option value="admin">Administrator</option></select></label></div><button class="btn">Simpan pengguna</button></form>
<div class="box tw"><table><thead><tr><th>Nama</th><th>Pengguna</th><th>Peran</th><th></th></tr></thead>@foreach($users as $u)<tr><td>{{ $u->name }}</td><td>{{ $u->username }}</td><td>{{ $u->role }}</td>
<td>@if($u->id!==auth()->id())<form class="in" method="post" action="{{ route('users.destroy',$u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="btn ghost sm">Hapus</button></form>@else<span class="tag in">Anda</span>@endif</td></tr>@endforeach</table></div>
@endsection
