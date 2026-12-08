@extends('layouts.app')

@section('title', 'Tambah gambar')

@section('content')
    <section class="page-intro">
        <div>
            <p class="eyebrow">Perluas koleksi</p>
            <h1 class="page-title">Tambah gambar</h1>
            <p class="page-lead">Setiap gambar baru akan dianalisis dan disimpan bersama fitur warnanya.</p>
        </div>
    </section>

    <form action="{{ route('images.store') }}" method="POST" enctype="multipart/form-data" class="surface form-panel">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Nama gambar</label>
            <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" maxlength="255" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Deskripsi <span class="form-hint fw-normal">(opsional)</span></label>
            <textarea id="description" name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>
        <div class="mb-4">
            <label for="image" class="form-label">Pilih file gambar</label>
            <input id="image" type="file" name="image" class="form-control" accept="image/jpeg,image/png" required>
            <div class="form-hint mt-2">Format JPG, JPEG, atau PNG · maksimum 2 MB</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <button type="submit" class="btn btn-primary">Simpan ke galeri</button>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection