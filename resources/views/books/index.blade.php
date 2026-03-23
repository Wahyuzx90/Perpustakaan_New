@extends('layouts.app')

@section('content')

<h3 class="mb-3">CRUD Book Laravel</h3>

<div class="card">
<div class="card-body">

<div class="d-flex justify-content-between mb-3">
    <h4>Data Book</h4>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Tambah</a>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<form action="{{ route('books.index') }}" method="GET" class="mb-3">
<div class="row">

<div class="col-md-4">
<input type="text" name="search" class="form-control" placeholder="Cari Judul..." value="{{ request('search') }}">
</div>

<div class="col-md-4">
<select name="category_id" class="form-select">
<option value="">-- Semua Kategori --</option>

@foreach($categories as $category)
<option value="{{ $category->id }}" 
{{ request('category_id') == $category->id ? 'selected' : '' }}>
{{ $category->nama_kategori }}
</option>
@endforeach

</select>
</div>

<div class="col-md-4">
<button class="btn btn-primary">Filter</button>
<a href="{{ route('books.index') }}" class="btn btn-secondary">Reset</a>
</div>

</div>
</form>

<p>
<b>Total Buku (sesuai filter): {{ $books->count() }}</b>
</p>

@foreach($total_per_category as $kategori => $total)
<span class="badge bg-secondary">
{{ $kategori }} : {{ $total }}
</span>
@endforeach

<table class="table table-bordered mt-3">

<thead class="table-dark">
<tr>
<th>No</th>
<th>Gambar</th> <!-- ✅ TAMBAHAN -->
<th>Kategori</th>
<th>Judul</th>
<th>Penulis</th>
<th>Tahun</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>

<tbody>

@forelse($books as $book)

<tr>

<td>{{ $loop->iteration }}</td>

<!-- ✅ GAMBAR -->
<td>
@if($book->image)
    <img src="{{ asset('images/'.$book->image) }}" width="80" class="rounded">
@else
    <span class="text-muted">Tidak ada</span>
@endif
</td>

<td>{{ $book->category->nama_kategori }}</td>

<td>{{ $book->judul }}</td>

<td>{{ $book->penulis }}</td>

<td>{{ $book->tahun_terbit }}</td>

<td>
<span class="badge bg-info">
{{ $book->stok }}
</span>
</td>

<td>

<a href="{{ route('books.edit',$book->id) }}" class="btn btn-warning btn-sm">
Edit
</a>

<form action="{{ route('books.destroy',$book->id) }}" method="POST" class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm"
onclick="return confirm('Yakin hapus data?')">
Hapus
</button>

</form>

</td>

</tr>

@empty

<tr>
<td colspan="8" class="text-center">
Data buku tidak ditemukan
</td>
</tr>

@endforelse

</tbody>
</table>

</div>
</div>

@endsection