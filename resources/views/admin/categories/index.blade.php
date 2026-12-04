@extends('layouts.garden')
@section('title', 'Kelola Kategori')
@section('content')
<section class="dashboard-head compact"><span class="eyebrow">ADMIN · MENU SETTINGS</span><h1>Kelola kategori</h1><p>Atur kelompok makanan dan minuman.</p><a class="btn btn-primary" href="{{ route('admin.categories.create') }}">+ Tambah kategori</a></section>
<section class="section admin-table-wrap"><table class="admin-table"><thead><tr><th>Nama kategori</th><th>Jenis</th><th>Jumlah menu</th><th>Aksi</th></tr></thead><tbody>
@forelse($categories as $category)<tr><td><strong>{{ $category->name }}</strong><small>{{ $category->description }}</small></td><td>{{ $category->type === 'food' ? 'Makanan' : 'Minuman' }}</td><td>{{ $category->products_count }}</td><td class="table-actions"><a href="{{ route('admin.categories.edit', $category) }}">Edit</a><form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button>Hapus</button></form></td></tr>@empty<tr><td colspan="4">Belum ada kategori.</td></tr>@endforelse
</tbody></table><div class="pagination-wrap">{{ $categories->links() }}</div></section>
@endsection
