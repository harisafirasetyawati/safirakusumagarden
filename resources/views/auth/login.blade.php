@extends('layouts.garden')
@section('title', 'Dashboard Admin')
@section('content')
<section class="dashboard-head"><span class="eyebrow">ADMIN SPACE</span><h1>Selamat datang, {{ auth()->user()->name }}.</h1><p>Kelola menu Safira Kusuma Garden dari satu tempat.</p></section>
<section class="section dashboard-section">
    <div class="stats-grid"><div class="stat-card"><span>Total menu</span><strong>{{ $stats['products'] }}</strong><small>Semua produk terdaftar</small></div><div class="stat-card"><span>Kategori</span><strong>{{ $stats['categories'] }}</strong><small>Makanan dan minuman</small></div><div class="stat-card"><span>Menu tersedia</span><strong>{{ $stats['available'] }}</strong><small>Siap ditampilkan ke pelanggan</small></div></div>
    <h2 class="subheading">Kelola kafe</h2><div class="admin-actions"><a class="action-card" href="{{ route('admin.products.index') }}"><span>✿</span><strong>Kelola menu</strong><small>Tambah, edit, dan hapus produk</small>→</a><a class="action-card" href="{{ route('admin.categories.index') }}"><span>❧</span><strong>Kelola kategori</strong><small>Atur kategori makanan dan minuman</small>→</a><a class="action-card" href="{{ route('home') }}"><span>⌂</span><strong>Lihat website</strong><small>Tinjau tampilan pelanggan</small>→</a></div>
</section>
@endsection
