<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::orderBy('title')->get();

        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|max:50|unique:books,isbn',
            'category'         => 'nullable|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ]);

        Book::create($data);

        return redirect()->route('books.index')
            ->with('success', 'Book added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        $book->load('borrowings');   // get this book's borrowing history

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:255',
            'author'           => 'required|string|max:255',
            'isbn'             => 'required|string|max:50|unique:books,isbn,' . $book->id,
            'category'         => 'nullable|string|max:100',
            'copies_available' => 'required|integer|min:0',
        ]);

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Book updated successfully!');
    }

    public function destroy(Book $book)
    {
        // Business Rule #4: cannot delete if it has unreturned borrowings
        if ($book->borrowings()->whereNull('returned_at')->exists()) {
            return redirect()->route('books.index')
                ->with('error', 'Cannot delete this book: it still has unreturned borrowings.');
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book deleted successfully!');
    }
}
