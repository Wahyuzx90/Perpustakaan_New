@extends('layouts.app')

@section('content')
<h3>Tambah Book</h3>

<div class="card">
    <div class="card-body">

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- KATEGORI -->
            <div class="mb-3">
                <label>Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JUDUL -->
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control">
            </div>

            <!-- PENULIS -->
            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" class="form-control">
            </div>

            <!-- TAHUN -->
            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" class="form-control">
            </div>

            <!-- STOK -->
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" class="form-control">
            </div>

            <!-- ✅ GAMBAR -->
            <div class="mb-3">
                <label>Gambar Buku</label>
                <input type="file" name="image" class="form-control">
            </div>

            <button class="btn btn-success">Simpan</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>
@endsection