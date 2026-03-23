<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // 🔍 SEARCH
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // 📂 FILTER KATEGORI
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();
        $categories = Category::all();

        // 📊 TOTAL PER KATEGORI
        $total_per_category = Book::with('category')
            ->get()
            ->groupBy('category.nama_kategori')
            ->map(fn($item) => $item->count());

        return view('books.index', compact('books', 'categories', 'total_per_category'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // ✅ VALIDASI
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $filename = null;

        // 📸 UPLOAD GAMBAR
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);
        }

        Book::create([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'category_id' => $request->category_id,
            'image' => $filename
        ]);

        return redirect()->route('books.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        // ✅ VALIDASI
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok' => 'required|numeric',
            'category_id' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 📸 UPDATE GAMBAR
        if ($request->hasFile('image')) {

            // 🔥 HAPUS GAMBAR LAMA
            if ($book->image && file_exists(public_path('images/' . $book->image))) {
                unlink(public_path('images/' . $book->image));
            }

            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images'), $filename);

            $book->image = $filename;
        }

        $book->update([
            'judul' => $request->judul,
            'penulis' => $request->penulis,
            'tahun_terbit' => $request->tahun_terbit,
            'stok' => $request->stok,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('books.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        // 🔥 HAPUS GAMBAR SAAT DELETE
        if ($book->image && file_exists(public_path('images/' . $book->image))) {
            unlink(public_path('images/' . $book->image));
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Data berhasil dihapus');
    }
}