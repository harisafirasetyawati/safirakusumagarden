@extends('layouts.garden')
@section('title', 'Kelola Menu')
@section('content')
<section class="dashboard-head compact"><span class="eyebrow">ADMIN · CAFE MENU</span><h1>Kelola menu</h1><p>Pastikan informasi menu dan harga selalu sesuai.</p><a class="btn btn-primary" href="{{ route('admin.products.create') }}">+ Tambah menu</a></section>
<section class="section admin-table-wrap"><table class="admin-table"><thead><tr><th>Nama menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
@forelse($products as $product)<tr><td><strong>{{ $product->name }}</strong><small>{{ Str::limit($product->description, 70) }}</small></td><td>{{ $product->category->name }}</td><td>Rp{{ number_format($product->price, 0, ',', '.') }}</td><td><span class="status-pill {{ $product->is_available ? 'is-available' : 'is-unavailable' }}">{{ $product->is_available ? 'Tersedia' : 'Tidak tersedia' }}</span></td><td class="table-actions"><a href="{{ route('admin.products.edit', $product) }}">Edit</a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Hapus menu ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>@empty<tr><td colspan="5">Belum ada menu.</td></tr>@endforelse
</tbody></table><div class="pagination-wrap">{{ $products->links() }}</div></section>
@endsection
