@extends('layout')@section('content')
<form method="post" class="box narrow" action="{{ $p ? route('products.update',$p) : route('products.store') }}">@csrf @if($p) @method('PUT') @endif
<h1>{{ $p ? 'Ubah barang' : 'Tambah barang' }}</h1>
@foreach([['sku','SKU','text'],['name','Nama barang','text'],['category','Kategori','text'],['unit','Satuan','text'],['buy_price','Harga beli (Rp)','number'],['sell_price','Harga jual (Rp)','number'],['min_stock','Stok minimum','number']] as [$k,$l,$t])
<label class="f">{{ $l }}<input name="{{ $k }}" type="{{ $t }}" value="{{ old($k, $p->$k ?? '') }}" required></label>@endforeach
<div class="bar"><button class="btn">Simpan barang</button><a class="btn ghost" href="{{ route('products') }}">Batal</a></div></form>
@endsection
