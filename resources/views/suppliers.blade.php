@extends('layout')@section('content')
<h1>Pemasok</h1>
<form class="box" method="post" action="{{ route('suppliers.store') }}">@csrf<h3>Tambah pemasok</h3><div class="two"><label class="f">Nama<input name="name" required></label><label class="f">Telepon<input name="phone"></label></div><label class="f">Alamat<input name="address"></label><button class="btn">Simpan pemasok</button></form>
<div class="box tw"><table><thead><tr><th>Nama</th><th>Telepon</th><th>Alamat</th><th class="r">Transaksi</th><th></th></tr></thead>
@forelse($rows as $s)<tr><td>{{ $s->name }}</td><td>{{ $s->phone ?: '-' }}</td><td>{{ $s->address ?: '-' }}</td><td class="r">{{ $s->movements_count }}</td><td>@can('del')<form class="in" method="post" action="{{ route('suppliers.destroy',$s) }}" onsubmit="return confirm('Hapus pemasok ini?')">@csrf @method('DELETE')<button class="btn ghost sm">Hapus</button></form>@endcan</td></tr>
@empty<tr><td colspan="5" class="empty">Belum ada pemasok.</td></tr>@endforelse</table></div>
@endsection
