@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>{{ $book->title }}</h3>
        <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to Books</a>
    </div>

    <div class="card card-body mb-4">
        <p class="mb-1"><strong>Author:</strong> {{ $book->author }}</p>
        <p class="mb-1"><strong>ISBN:</strong> {{ $book->isbn }}</p>
        <p class="mb-1"><strong>Category:</strong> {{ $book->category ?? 'None' }}</p>
        <p class="mb-0"><strong>Copies available:</strong> {{ $book->copies_available }}</p>
    </div>

    <h5>Borrowing History</h5>

    <table class="table table-bordered bg-white">
        <thead class="table-dark">
            <tr>
                <th>Borrower</th>
                <th>ID Number</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Returned</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($book->borrowings as $borrowing)
                <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                    <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y') : '—' }}</td>
                    <td>{{ $borrowing->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">No borrowing history yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection