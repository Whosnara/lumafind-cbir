@extends('layouts.app')

@section('title', 'Detail gambar')

@section('content')
    <section class="page-intro">
        <div>
            <p class="eyebrow">Informasi koleksi</p>
            <h1 class="page-title">Detail gambar</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('images.edit', $image) }}" class="btn btn-primary">Edit gambar</a>
            <a href="{{ route('images.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </section>

    <article class="surface detail-layout">
        <img src="{{ asset('storage/' . $image->image_path) }}" class="detail-image" alt="{{ $image->name }}">
        <div class="detail-content">
            <p class="eyebrow">Koleksi LumaFind</p>
            <h2 class="page-title h2">{{ $image->name }}</h2>
            <p class="page-lead mb-4">{{ $image->description ?: 'Belum ada deskripsi untuk gambar ini.' }}</p>

            <div class="d-flex gap-2 flex-wrap mb-4">
                <span class="stat-chip"><span class="stat-dot"></span>{{ $image->features ? count($image->features) . ' fitur' : 'Belum diindeks' }}</span>
                <span class="stat-chip">Gambar tersimpan di galeri</span>
            </div>

            <p class="eyebrow">Lokasi file</p>
            <p class="form-hint mb-4">storage/{{ $image->image_path }}</p>

            @if ($image->features)
                <p class="eyebrow">Pratinjau 10 fitur pertama</p>
                <code class="feature-preview">{{ implode(', ', array_slice($image->features, 0, 10)) }} ...</code>
            @else
                <div class="alert alert-warning mb-0">Fitur belum diekstrak. Kembali ke galeri dan pilih Hitung ulang fitur.</div>
            @endif
        </div>
    </article>
@endsection