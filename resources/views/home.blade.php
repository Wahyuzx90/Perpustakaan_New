@extends('layouts.app')

@section('content')

<style>
.hero {
    height: 90vh;
    background: url('https://images.unsplash.com/photo-1524995997946-a1c2e315a42f') center/cover no-repeat;
    position: relative;
}

.hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.5);
}

.hero-content {
    position: relative;
    z-index: 2;
    color: white;
    text-align: center;
    top: 50%;
    transform: translateY(-50%);
}

.section-bawah {
    background: #f8f9fa;
    padding: 40px;
    text-align: center;
}
</style>

<!-- HERO -->
<div class="hero">

    <div class="hero-overlay"></div>

    <div class="hero-content">
        <h1 class="fw-bold">My Book Library</h1>
        <p>Temukan koleksi buku terbaik untuk kamu</p>

        <a href="{{ route('books.index') }}" class="btn btn-primary mt-3">
            Lihat Buku
        </a>
    </div>

</div>

<!-- SECTION BAWAH -->
<div class="section-bawah">
    <h2>Selamat Datang di Perpustakaan</h2>
    <p>
        Temukan buku favoritmu di koleksi kami. Klik menu untuk melihat daftar lengkap.
    </p>

    <a href="{{ route('categories.index') }}" class="btn btn-success mt-2">
        Lihat Kategori
    </a>
</div>

@endsection