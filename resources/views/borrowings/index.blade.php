@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Borrowing Log</h3>
        <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Borrow a Book</a>
    </div>

    {{-- Status filter --}}
    <div class="btn-group mb-3" role="group">
        <a href="{{ route('borrowings.index') }}"
           class="btn btn-outline-secondary {{ $status === 'all' ? 'active' : '' }}">All</a>
        <a href="{{ route('borrowings.index', ['status' => 'borrowed']) }}"
           class="btn btn-outline-primary {{ $status === 'borrowed' ? 'active' : '' }}">Borrowed</a>
        <a href="{{ route('borrowings.index', ['status' => 'overdue']) }}"
           class="btn btn-outline-danger {{ $status === 'overdue' ? 'active' : '' }}">Overdue</a>
        <a href="{{ route('borrowings.index', ['status' => 'returned']) }}"
           class="btn btn-outline-success {{ $status === 'returned' ? 'active' : '' }}">Returned</a>
    </div>

    <table class="table table-bordered bg-white align-middle">
        <thead class="table-dark">
            <tr>
                <th>Book</th>
                <th>Borrower</th>
                <th>ID Number</th>
                <th>Borrowed</th>
                <th>Due</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($borrowings as $borrowing)
                <tr class="{{ $borrowing->status === 'Overdue' ? 'table-danger' : '' }}">
                    <td>{{ $borrowing->book->title }}</td>
                    <td>{{ $borrowing->borrower_name }}</td>
                    <td>{{ $borrowing->borrower_id_number }}</td>
                    <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                    <td class="{{ $borrowing->status === 'Overdue' ? 'fw-bold text-danger' : '' }}">
                        {{ $borrowing->due_date->format('M d, Y') }}
                    </td>
                    <td>
                        @if ($borrowing->status === 'Returned')
                            <span class="badge bg-success">Returned</span>
                        @elseif ($borrowing->status === 'Overdue')
                            <span class="badge bg-danger">Overdue</span>
                        @else
                            <span class="badge bg-primary">Borrowed</span>
                        @endif
                    </td>
                    <td>
                        @unless ($borrowing->returned_at)
                            <form action="{{ route('borrowings.return', $borrowing) }}" method="POST"
                                  onsubmit="return confirm('Mark this book as returned?');">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-success">Return</button>
                            </form>
                        @endunless
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">
                        No {{ $status === 'all' ? '' : $status }} borrowings found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection