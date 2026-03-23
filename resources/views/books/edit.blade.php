@extends('layouts.app')

@section('content')
<h3>Edit Book</h3>

<div class="card">
    <div class="card-body">

        <form action="{{ route('books.update',$book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <!-- KATEGORI -->
            <div class="mb-3">
                <label>Kategori</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" 
                        {{ $book->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- JUDUL -->
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" value="{{ $book->judul }}" class="form-control">
            </div>

            <!-- PENULIS -->
            <div class="mb-3">
                <label>Penulis</label>
                <input type="text" name="penulis" value="{{ $book->penulis }}" class="form-control">
            </div>

            <!-- TAHUN -->
            <div class="mb-3">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun_terbit" value="{{ $book->tahun_terbit }}" class="form-control">
            </div>

            <!-- STOK -->
            <div class="mb-3">
                <label>Stok</label>
                <input type="number" name="stok" value="{{ $book->stok }}" class="form-control">
            </div>

            <!-- ✅ GAMBAR -->
            <div class="mb-3">
                <label>Gambar Buku</label>
                <input type="file" name="image" class="form-control">
            </div>

            <!-- ✅ TAMPILKAN GAMBAR LAMA -->
            @if($book->image)
            <div class="mb-3">
                <p>Gambar Saat Ini:</p>
                <img src="{{ asset('images/'.$book->image) }}" width="120" class="rounded">
            </div>
            @endif

            <!-- PREVIEW GAMBAR BARU -->
            <img id="preview" width="120" class="mt-2 d-none"/>

            <button class="btn btn-primary">Update</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali</a>

        </form>

    </div>
</div>

<!-- ✅ SCRIPT PREVIEW -->
<script>
document.querySelector('input[name="image"]').addEventListener('change', function(e) {
    const preview = document.getElementById('preview');
    const file = e.target.files[0];

    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    }
});
</script>

@endsection