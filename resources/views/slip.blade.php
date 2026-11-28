@extends('layout')@section('content')
<div class="box narrow"><h1>Siapkan barang keluar</h1><p class="hj">Mutasi tercatat. Ambil dan siapkan barang berikut.</p>
<div class="big">{{ -$m->qty }} {{ $m->product->unit }} · {{ $m->product->name }}</div>
<table>@foreach([['SKU',$m->product->sku],['Kategori',$m->product->category],['Tanggal keluar',$T::g($m->moved_at,true).' · '.$T::h($m->moved_at)],['Nilai (harga jual)','Rp'.number_format(-$m->qty*$m->product->sell_price,0,',','.')],['Sisa stok',$m->product->movements()->sum('qty').' '.$m->product->unit],['Dicatat oleh',$m->user?->name],['No. dokumen',$m->doc_no ?: '-'],['Penerima / tujuan',$m->recipient ?: '-'],['Catatan',$m->note ?: '-']] as [$k,$v])<tr><td class="hj">{{ $k }}</td><td><b>{{ $v }}</b></td></tr>@endforeach</table>
<form method="post" action="{{ route('prepare',$m) }}" class="noprint">@csrf<input type="hidden" name="ready" value="{{ $m->prepared_at ? 0 : 1 }}">
@if($m->prepared_at)<p><span class="tag ok">Sudah disiapkan</span> {{ $m->prepared_at->timezone(config('app.timezone'))->format('d/m/Y H:i') }}</p><button class="btn ghost">Batalkan tanda siap</button>
@else<button class="btn">Tandai sudah disiapkan</button>@endif <button type="button" class="btn ghost" onclick="print()">Cetak</button> <a class="btn ghost" href="{{ route('moves') }}">Kembali</a></form></div>
@endsection
