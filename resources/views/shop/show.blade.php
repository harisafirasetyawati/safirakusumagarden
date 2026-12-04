@extends('layouts.garden')
@section('title', $product->name)
@section('content')
<section class="section detail-layout">
    <a class="text-link back-link" href="{{ route('menu.index') }}">← Kembali ke menu</a>
    <div class="detail-art"><span>✿</span><small>{{ $product->category->name }}</small></div>
    <div class="detail-copy"><span class="eyebrow">A LITTLE GARDEN FAVORITE</span><h1>{{ $product->name }}</h1><strong class="detail-price">Rp{{ number_format($product->price, 0, ',', '.') }}</strong><p>{{ $product->description }}</p><div class="availability"><span></span> Tersedia</div><a class="btn btn-primary" href="{{ route('contact') }}">Tanyakan menu ini</a></div>
</section>
@endsection
