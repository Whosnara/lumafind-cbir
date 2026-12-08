@extends('layouts.app')

@section('title', 'Hasil pencarian')

@section('content')
    <section class="page-intro">
        <div>
            <p class="eyebrow">Pencarian selesai</p>
            <h1 class="page-title">Hasil pencarian</h1>
            <p class="page-lead">Koleksi diurutkan dari komposisi warna paling mirip.</p>
        </div>
        <a href="{{ route('images.search.form') }}" class="btn btn-primary">Cari gambar lain</a>
    </section>

    <section class="surface query-panel">
        <img src="{{ $queryPreview }}" alt="Gambar acuan pencarian">
        <div>
            <p class="eyebrow">Gambar acuan</p>
            <h2 class="h5 mb-2">Kecocokan terbaik ada di urutan pertama</h2>
            <p class="page-lead mt-0">Skor menunjukkan kemiripan histogram warna antara gambar acuan dan gambar di galeri.</p>
        </div>
    </section>

    @if (count($results))
        <section class="results-grid">
            @foreach ($results as $result)
                @php $scorePercent = max(0, min(100, $result['score'] * 100)); @endphp
                <article class="result-card">
                    <div class="image-frame">
                        <img src="{{ asset('storage/' . $result['image']->image_path) }}" alt="{{ $result['image']->name }}" loading="lazy">
                    </div>
                    <div class="result-body">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rank-pill">{{ $loop->iteration }}</span>
                            <div>
                                <span class="card-kicker">Peringkat {{ $loop->iteration }}</span>
                                <h2 class="gallery-title mb-0">{{ $result['image']->name }}</h2>
                            </div>
                        </div>
                        <div class="score-line">
                            <span>{{ $result['label'] }}</span>
                            <span class="score-value">{{ number_format($scorePercent, 2) }}%</span>
                        </div>
                        <div class="similarity-track" aria-label="Skor kemiripan {{ number_format($scorePercent, 2) }} persen">
                            <div class="similarity-fill" style="width: {{ $scorePercent }}%"></div>
                        </div>
                        <a href="{{ route('images.show', $result['image']) }}" class="btn btn-outline-secondary btn-sm mt-3">Lihat detail</a>
                    </div>
                </article>
            @endforeach
        </section>
    @else
        <div class="surface empty-state">
            <h2 class="h4 text-dark">Belum ada gambar yang bisa dibandingkan</h2>
            <p>Tambahkan gambar ke galeri dan pastikan fiturnya sudah diindeks.</p>
            <a href="{{ route('images.index') }}" class="btn btn-primary">Buka galeri</a>
        </div>
    @endif
@endsection