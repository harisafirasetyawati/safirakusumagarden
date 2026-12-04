@extends('layouts.garden')
@section('title', 'Edit Kategori')
@section('content')
<section class="dashboard-head compact"><span class="eyebrow">ADMIN</span><h1>Edit kategori</h1></section><section class="section form-section"><form method="POST" action="{{ route('admin.categories.update', $category) }}">@csrf @method('PUT')
<div class="form-card">
    <label>Nama kategori<input name="name" value="{{ old('name', $category->name) }}" required maxlength="100"></label>@error('name')<small class="field-error">{{ $message }}</small>@enderror
    <label>Jenis kategori<select name="type" required><option value="food" @selected(old('type', $category->type) === 'food')>Makanan</option><option value="drink" @selected(old('type', $category->type) === 'drink')>Minuman</option></select></label>@error('type')<small class="field-error">{{ $message }}</small>@enderror
    <label>Deskripsi<textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea></label>@error('description')<small class="field-error">{{ $message }}</small>@enderror
    <div class="form-actions"><button class="btn btn-primary" type="submit">Simpan kategori</button><a class="btn btn-outline" href="{{ route('admin.categories.index') }}">Batal</a></div>
</div>
</form></section>
@endsection
