<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($q, $s) {
                $q->where(function ($w) use ($s) {
                    $w->where('judul', 'ilike', "%{$s}%")
                      ->orWhere('penulis', 'ilike', "%{$s}%");
                });
            })
            ->orderBy('judul')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('books/Index', [
            'books'   => $books,
            'filters' => $request->only('search'),
        ]);
    }

    public function create()
    {
        return Inertia::render('books/Form', [
            'book'       => null,
            'categories' => Category::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function store(BookRequest $request)
    {
        Book::create($request->validated());

        return redirect()->route('books.index')->with('success', 'Buku ditambahkan.');
    }

    public function edit(Book $book)
    {
        return Inertia::render('books/Form', [
            'book'       => $book,
            'categories' => Category::orderBy('nama')->get(['id', 'nama']),
        ]);
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return redirect()->route('books.index')->with('success', 'Buku diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->exists()) {
            return back()->with('error', 'Buku tidak bisa dihapus karena punya riwayat peminjaman.');
        }

        $book->delete();

        return back()->with('success', 'Buku dihapus.');
    }
}