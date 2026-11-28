@extends('layout')@section('content')
<div class="bar"><h1>Kartu stok</h1><span class="hj">{{ $p->sku }} · {{ $p->name }}</span><span class="sp"></span><a class="btn ghost" href="{{ route('products') }}">Kembali</a></div>
<div class="box tw"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th class="r">Jumlah</th><th class="r">Saldo</th><th>Catatan</th></tr></thead>
@foreach($rows as $m)<tr><td>{{ $T::g($m->moved_at) }}<span class="hj">{{ $T::h($m->moved_at) }}</span></td><td>{{ ['IN'=>'Masuk','OUT'=>'Keluar','ADJUST'=>'Koreksi'][$m->type] }}</td>
<td class="r">{{ $m->qty>0?'+':'' }}{{ $m->qty }}</td><td class="r"><b>{{ $m->saldo }}</b></td><td>{{ $m->note }}</td></tr>@endforeach</table></div>
@endsection
