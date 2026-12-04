@extends('layouts.garden')
@section('title', 'Edit Menu')
@section('content')
<section class="dashboard-head compact"><span class="eyebrow">ADMIN</span><h1>Edit menu</h1></section><section class="section form-section"><form method="POST" action="{{ route('admin.products.update', $product) }}">@csrf @method('PUT')
<div class="form-card">
    <label>Nama menu<input name="name" value="{{ old('name', $product->name) }}" required maxlength="150"></label>@error('name')<small class="field-error">{{ $message }}</small>@enderror
    <label>Kategori<select name="category_id" required><option value="">Pilih kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected((string)old('category_id', $product->category_id) === (string)$category->id)>{{ $category->name }} — {{ $category->type === 'food' ? 'Makanan' : 'Minuman' }}</option>@endforeach</select></label>@error('category_id')<small class="field-error">{{ $message }}</small>@enderror
    <label>Harga (Rp)<input type="number" name="price" min="0" step="500" value="{{ old('price', $product->price) }}" required></label>@error('price')<small class="field-error">{{ $message }}</small>@enderror
    <label>Deskripsi<textarea name="description" rows="5" required>{{ old('description', $product->description) }}</textarea></label>@error('description')<small class="field-error">{{ $message }}</small>@enderror
    <label>URL gambar (opsional)<input type="url" name="image_url" value="{{ old('image_url', $product->image_url) }}" placeholder="https://contoh.com/gambar.jpg"></label>@error('image_url')<small class="field-error">{{ $message }}</small>@enderror
    <label class="check-label"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))> Menu tersedia untuk pelanggan</label>
    <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan menu</button><a class="btn btn-outline" href="{{ route('admin.products.index') }}">Batal</a></div>
</div>
</form></section>
@endsection
