@extends('layout')@section('content')
<div class="bar"><h1>Laporan</h1><span class="sp"></span><a class="btn ghost noprint" href="{{ request()->fullUrlWithQuery(['export'=>1]) }}">Ekspor CSV</a><button class="btn noprint" onclick="print()">Cetak</button></div>
<form class="box bar noprint" method="get"><label class="f">Dari<input type="date" name="from" value="{{ $from->toDateString() }}"></label><label class="f">Sampai<input type="date" name="to" value="{{ $to->toDateString() }}"></label><button class="btn">Tampilkan</button></form>
<div class="box"><h3>Periode</h3>{{ $T::g($from) }} ({{ $T::h($from) }}) s/d {{ $T::g($to) }} ({{ $T::h($to) }})
<div class="kpis"><div class="kpi g2"><span>Total masuk (nilai beli)</span><b>Rp{{ number_format($sum->sum('vin'),0,',','.') }}</b></div><div class="kpi g3"><span>Total keluar (nilai jual)</span><b>Rp{{ number_format($sum->sum('vout'),0,',','.') }}</b></div><div class="kpi g4"><span>Jumlah transaksi</span><b>{{ $ms->count() }}</b></div></div></div>
<div class="box tw"><h3>Ringkasan per barang</h3><table><thead><tr><th>Barang</th><th class="r">Masuk</th><th class="r">Keluar</th><th class="r">Selisih</th><th>Satuan</th></tr></thead>
@forelse($sum as $x)<tr><td>{{ $x['p']->name }}</td><td class="r">{{ number_format($x['in'],0,',','.') }}</td><td class="r">{{ number_format($x['out'],0,',','.') }}</td><td class="r"><b>{{ number_format($x['net'],0,',','.') }}</b></td><td>{{ $x['p']->unit }}</td></tr>
@empty<tr><td colspan="5" class="empty">Tidak ada mutasi pada periode ini.</td></tr>@endforelse</table></div>
<div class="box tw"><h3>Rincian transaksi</h3><table><thead><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th class="r">Jumlah</th><th>Dokumen</th><th>Pihak</th></tr></thead>
@foreach($ms as $m)<tr><td>{{ $T::g($m->moved_at) }}<span class="hj">{{ $T::h($m->moved_at) }}</span></td><td>{{ $m->product->name }}</td><td>{{ ['IN'=>'Masuk','OUT'=>'Keluar','ADJUST'=>'Koreksi'][$m->type] }}</td><td class="r">{{ $m->qty>0?'+':'' }}{{ $m->qty }} {{ $m->product->unit }}</td><td>{{ $m->doc_no ?: '-' }}</td><td>{{ $m->supplier?->name ?? ($m->recipient ?: '-') }}</td></tr>@endforeach</table></div>
@endsection
