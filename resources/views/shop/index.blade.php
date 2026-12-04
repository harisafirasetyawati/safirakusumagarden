@extends('layouts.garden')
@section('title', 'Menu')
@section('content')
<section class="page-hero"><span class="eyebrow">MADE FOR YOUR MOMENT</span><h1>Menu pilihan kami</h1><p>Temukan makanan dan minuman untuk menemani setiap momen santaimu.</p></section>
<section class="section">
    <form method="GET" action="{{ route('menu.index') }}" class="filter-bar">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari makanan atau minuman...">
        <select name="type"><option value="">Semua jenis</option><option value="food" @selected(request('type') === 'food')>Makanan</option><option value="drink" @selected(request('type') === 'drink')>Minuman</option></select>
        <select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)request('category') === (string)$category->id)>{{ $category->name }}</option>@endforeach</select>
        <button class="btn btn-primary" type="submit">Cari menu</button>
    </form>
    <div class="product-grid">
        @forelse($products as $product)
            <article class="product-card">
                <a class="product-art" href="{{ route('menu.show', $product) }}"><span class="product-flower">✿</span><small>{{ $product->category->name }}</small></a>
                <div class="product-info"><div><h3>{{ $product->name }}</h3><p>{{ Str::limit($product->description, 85) }}</p></div><strong>Rp{{ number_format($product->price, 0, ',', '.') }}</strong></div>
                <a class="card-link" href="{{ route('menu.show', $product) }}">Lihat detail <span>↗</span></a>
            </article>
        @empty
            <div class="empty-state"><span>☘</span><h3>Menu belum ditemukan</h3><p>Coba kata kunci atau kategori yang berbeda.</p><a class="text-link" href="{{ route('menu.index') }}">Tampilkan semua menu</a></div>
        @endforelse
    </div>
    <div class="pagination-wrap">{{ $products->links() }}</div>
</section>
@endsection
