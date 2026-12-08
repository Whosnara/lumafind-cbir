@extends('layouts.app')

@section('title', 'Edit gambar')

@section('content')
    <section class="page-intro">
        <div>
            <p class="eyebrow">Perbarui koleksi</p>
            <h1 class="page-title">Edit gambar</h1>
            <p class="page-lead">Ubah informasi gambar atau pilih file baru untuk memperbarui analisis fiturnya.</p>
        </div>
    </section>

    <form action="{{ route('images.update', $image) }}" method="POST" enctype="multipart/form-data" class="surface form-panel">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Nama gambar</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $image->name) }}" maxlength="255" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi <span class="form-hint fw-normal">(opsional)</span></label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description', $image->description) }}</textarea>
        </div>
        <div class="mb-4">
            <label class="form-label">Gambar saat ini</label>
            <div class="mb-3">
                <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" style="width: min(100%, 360px); aspect-ratio: 4/3; object-fit: cover; border-radius: 14px;">
            </div>
            <label for="image" class="form-label">Ganti file <span class="form-hint fw-normal">(opsional)</span></label>
            <input id="image" type="file" name="image" class="form-control" accept="image/jpeg,image/png">
            <div class="form-hint mt-2">Kosongkan jika tidak ingin mengganti gambar.</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-primary">Simpan perubahan</button>
            <a href="{{ route('images.show', $image) }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection