@extends('layout')@section('content')
<div class="bar"><h1>Mutasi stok</h1><span class="sp"></span>@can('exp')<a class="btn ghost" href="{{ route('export.moves') }}">Ekspor mutasi</a>@endcan</div>
<form class="box" method="post" action="{{ route('moves.store') }}">@csrf<h3>Catat mutasi</h3><div class="two">
<label class="f">Barang<select name="product_id">@foreach($ps as $p)<option value="{{ $p->id }}">{{ $p->name }} (stok {{ (int)$p->stock }} {{ $p->unit }})</option>@endforeach</select></label>
<label class="f">Jenis<select name="type">@can('in')<option value="IN">Barang masuk</option>@endcan @can('out')<option value="OUT">Barang keluar</option>@endcan @can('adj')<option value="ADJUST">Koreksi stok</option>@endcan</select></label>
<label class="f">Jumlah (koreksi boleh negatif)<input type="number" name="qty" required></label><label class="f">Tanggal (Masehi)<input type="date" name="moved_at" value="{{ now()->toDateString() }}" required></label>
<label class="f">No. dokumen (surat jalan / faktur)<input name="doc_no"></label>
<label class="f">Pemasok (untuk barang masuk)<select name="supplier_id"><option value="">-</option>@foreach($suppliers as $s)<option value="{{ $s->id }}">{{ $s->name }}</option>@endforeach</select></label>
<label class="f">Penerima / tujuan (untuk barang keluar)<input name="recipient"></label><label class="f">Catatan<input name="note"></label></div><button class="btn">Simpan mutasi</button></form>
<div class="box tw"><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th class="r">Jumlah</th><th>Dokumen</th><th>Pihak</th><th>Petugas</th><th>Penyiapan</th></tr></thead>
@foreach($ms as $m)<tr><td>{{ $T::g($m->moved_at) }}<span class="hj">{{ $T::h($m->moved_at) }}</span></td><td>{{ $m->product?->name }}</td><td><span class="tag {{ $m->type==='IN'?'in':($m->type==='OUT'?'wn':'ok') }}">{{ ['IN'=>'Masuk','OUT'=>'Keluar','ADJUST'=>'Koreksi'][$m->type] }}</span></td>
<td class="r">{{ $m->qty>0?'+':'' }}{{ number_format($m->qty,0,',','.') }} {{ $m->product?->unit }}</td><td>{{ $m->doc_no ?: '-' }}</td><td>{{ $m->supplier?->name ?? ($m->recipient ?: '-') }}</td><td>{{ $m->user?->username }}</td>
<td>@if($m->type==='OUT')<span class="tag {{ $m->prepared_at?'ok':'wn' }}">{{ $m->prepared_at?'Sudah disiapkan':'Perlu disiapkan' }}</span> <a class="btn ghost sm" href="{{ route('slip',$m) }}">Lihat</a>@endif</td></tr>@endforeach</table></div>
@endsection
