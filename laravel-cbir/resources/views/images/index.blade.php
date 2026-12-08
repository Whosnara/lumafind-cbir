@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
    @php
        $totalGambar = $images->count();
        $fiturSiap = $images->filter(fn ($item) => ! empty($item->features))->count();
    @endphp

    <section class="page-intro">
        <div>
            <p class="eyebrow">Koleksi visual · CBIR</p>
            <h1 class="page-title">Galeri gambar</h1>
            <p class="page-lead">Kelola koleksi dan temukan gambar dengan komposisi warna yang serupa.</p>
            <div class="d-flex gap-2 flex-wrap mt-3">
                <span class="stat-chip"><span class="stat-dot"></span>{{ $totalGambar }} gambar</span>
                <span class="stat-chip">{{ $fiturSiap }} siap dicari</span>
            </div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <form action="{{ route('images.reindex') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Hitung ulang fitur</button>
            </form>
            <a href="{{ route('images.create') }}" class="btn btn-primary">+ Tambah gambar</a>
        </div>
    </section>

    @if ($images->isEmpty())
        <div class="surface empty-state">
            <p class="eyebrow">Mulai koleksi Anda</p>
            <h2 class="h4 text-dark">Belum ada gambar di galeri</h2>
            <p class="mb-3">Unggah gambar pertama untuk mulai membangun koleksi visual.</p>
            <a href="{{ route('images.create') }}" class="btn btn-primary">Tambah gambar</a>
        </div>
    @else
        <section class="gallery-grid">
            @foreach ($images as $image)
                <article class="gallery-card">
                    <div class="image-frame">
                        <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $image->name }}" loading="lazy">
                        @if ($image->features)
                            <span class="feature-tag">{{ count($image->features) }} fitur</span>
                        @else
                            <span class="feature-tag">Belum diindeks</span>
                        @endif
                    </div>
                    <div class="gallery-body">
                        <span class="card-kicker">Gambar {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h2 class="gallery-title">{{ $image->name }}</h2>
                        <p class="gallery-description">{{ $image->description ?: 'Belum ada deskripsi untuk gambar ini.' }}</p>
                        <div class="card-actions">
                            <a href="{{ route('images.show', $image) }}" class="btn btn-outline-secondary">Detail</a>
                            <a href="{{ route('images.edit', $image) }}" class="btn btn-outline-secondary">Edit</a>
                            <form action="{{ route('images.destroy', $image) }}" method="POST" onsubmit="return confirm('Hapus gambar ini dari koleksi?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>
    @endif
@endsection