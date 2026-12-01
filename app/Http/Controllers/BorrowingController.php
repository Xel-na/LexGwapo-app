<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = Borrowing::with('book');

        match ($status) {
            'borrowed' => $query->whereNull('returned_at')
                                ->where('due_date', '>=', today()),
            'overdue'  => $query->whereNull('returned_at')
                                ->where('due_date', '<', today()),
            'returned' => $query->whereNotNull('returned_at'),
            default    => null,   // "all" or anything unexpected: no filter
        };

        $borrowings = $query->latest()->get();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create()
    {
        // Only show books that still have copies
        $books = Book::where('copies_available', '>', 0)
            ->orderBy('title')
            ->get();

        return view('borrowings.create', compact('books'));
    }

    public function store(Request $request)
    {
        // Rule #2 is inside this validation: due_date must be after today
        $data = $request->validate([
            'book_id'            => 'required|exists:books,id',
            'borrower_name'      => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:50',
            'due_date'           => 'required|date|after:today',
        ]);

        // Save the borrowing and reduce the copies together
        $result = DB::transaction(function () use ($data) {
            // lockForUpdate stops two people from taking the last copy at once
            $book = Book::lockForUpdate()->findOrFail($data['book_id']);

            // Rule #1: no copies left
            if ($book->copies_available < 1) {
                return false;
            }

            Borrowing::create($data + ['borrowed_at' => today()]);
            $book->decrement('copies_available');

            return true;
        });

        if (! $result) {
            return back()
                ->withInput()
                ->with('error', 'Sorry, this book has no copies available.');
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Book borrowed successfully!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        $result = DB::transaction(function () use ($borrowing) {
            // Lock this row and re-read it, so a double-click can't return it twice
            $borrowing = Borrowing::lockForUpdate()->findOrFail($borrowing->id);

            // Rule #5: already returned
            if ($borrowing->returned_at) {
                return false;
            }

            $borrowing->update(['returned_at' => today()]);
            $borrowing->book->increment('copies_available');

            return true;
        });

        if (! $result) {
            return back()->with('error', 'This book has already been returned.');
        }

        return back()->with('success', 'Book returned successfully!');
    }
}