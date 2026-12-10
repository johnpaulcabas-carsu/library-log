@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">{{ $book->title }}</h2>
    <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">← Back to Books</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><strong>Author:</strong> {{ $book->author }}</div>
            <div class="col-md-3"><strong>ISBN:</strong> <code>{{ $book->isbn }}</code></div>
            <div class="col-md-3"><strong>Category:</strong> {{ $book->category }}</div>
            <div class="col-md-3">
                <strong>Available Copies:</strong>
                <span class="badge {{ $book->copies_available > 0 ? 'bg-success' : 'bg-danger' }}">
                    {{ $book->copies_available }}
                </span>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h5 class="mb-0">Borrowing History</h5>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Borrower</th>
                    <th>ID Number</th>
                    <th>Borrowed Date</th>
                    <th>Due Date</th>
                    <th>Returned Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($book->borrowings as $borrowing)
                    <tr>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td>{{ $borrowing->borrower_id_number }}</td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>{{ $borrowing->returned_at ? $borrowing->returned_at->format('M d, Y') : '—' }}</td>
                        <td>
                            @if($borrowing->returned_at)
                                <span class="badge bg-success">Returned</span>
                            @elseif($borrowing->due_date->lt(today()))
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-warning text-dark">Borrowed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No borrowing records for this book yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection