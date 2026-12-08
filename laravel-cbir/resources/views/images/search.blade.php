@extends('layouts.app')

@section('title', 'Pencarian')

@section('content')
    <section class="page-intro">
        <div>
            <p class="eyebrow">Temukan kemiripan</p>
            <h1 class="page-title">Cari gambar</h1>
            <p class="page-lead">Unggah gambar acuan, lalu LumaFind akan mengurutkan koleksi berdasarkan kemiripan warna.</p>
        </div>
        <span class="stat-chip"><span class="stat-dot"></span>512 fitur warna</span>
    </section>

    <form action="{{ route('images.search') }}" method="POST" enctype="multipart/form-data" class="surface form-panel">
        @csrf
        <p class="eyebrow">Gambar acuan</p>
        <h2 class="h4 mb-2">Pilih gambar untuk dicari</h2>
        <p class="form-hint mb-4">Gunakan JPG, JPEG, atau PNG. Ukuran maksimum 2 MB.</p>

        <div class="mb-4">
            <label for="query_image" class="form-label">File gambar</label>
            <input id="query_image" type="file" name="query_image" class="form-control" accept="image/jpeg,image/png" required>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-primary">Cari kemiripan <span aria-hidden="true">→</span></button>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali ke galeri</a>
        </div>
    </form>
@endsection