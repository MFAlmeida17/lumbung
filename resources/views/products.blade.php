@extends('layout')@section('content')
<div class="bar"><h1>Barang</h1><form method="get"><input name="q" value="{{ $q }}" placeholder="Cari nama, SKU, kategori"></form><span class="sp"></span>
@can('exp')<a class="btn ghost" href="{{ route('export.products') }}">Ekspor CSV</a>@endcan @can('prod')<a class="btn" href="{{ route('products.new') }}">Tambah barang</a>@endcan</div>
@can('imp')<form class="box bar" method="post" action="{{ route('import') }}" enctype="multipart/form-data">@csrf
<label class="f">Impor CSV (kolom: sku, nama, kategori, satuan, harga_beli, harga_jual, stok_min, stok)<input type="file" name="file" accept=".csv,text/csv" required></label>
<button class="btn">Impor</button><a class="btn ghost" href="{{ route('template') }}">Unduh templat</a></form>@endcan
<div class="box tw"><table><thead><tr><th>SKU</th><th>Nama</th><th>Kategori</th><th class="r">Stok</th><th>Satuan</th><th class="r">Harga jual</th><th>Status</th><th></th></tr></thead>
@forelse($ps as $p)@php $s=(int)$p->stock; @endphp<tr><td>{{ $p->sku }}</td><td>{{ $p->name }}</td><td>{{ $p->category }}</td><td class="r">{{ number_format($s,0,',','.') }}</td><td>{{ $p->unit }}</td>
<td class="r">Rp{{ number_format($p->sell_price,0,',','.') }}</td><td><span class="tag {{ $s<=$p->min_stock?'wn':'ok' }}">{{ $s<=0?'Habis':($s<=$p->min_stock?'Menipis':'Aman') }}</span></td>
<td class="nw"><a class="btn ghost sm" href="{{ route('kartu',$p) }}">Kartu stok</a> @can('prod')<a class="btn ghost sm" href="{{ route('products.edit',$p) }}">Ubah</a>@endcan
@can('del')<form class="in" method="post" action="{{ route('products.destroy',$p) }}" onsubmit="return confirm('Hapus {{ $p->name }} beserta riwayatnya?')">@csrf @method('DELETE')<button class="btn ghost sm">Hapus</button></form>@endcan</td></tr>
@empty<tr><td colspan="8" class="empty">Belum ada barang.</td></tr>@endforelse</table></div>
@endsection
