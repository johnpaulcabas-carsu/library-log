@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Borrowing Log</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Log New Borrowing</a>
</div>

<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <a class="nav-link {{ $status === 'all' ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => 'all']) }}">All</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'borrowed' ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => 'borrowed']) }}">Borrowed (Active)</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'overdue' ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => 'overdue']) }}">Overdue</a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $status === 'returned' ? 'active' : '' }}" href="{{ route('borrowings.index', ['status' => 'returned']) }}">Returned</a>
    </li>
</ul>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Book Title</th>
                    <th>Borrower</th>
                    <th>ID Number</th>
                    <th>Borrowed</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($borrowings as $borrowing)
                    @php
                        $isOverdue = is_null($borrowing->returned_at) && $borrowing->due_date->lt(today());
                    @endphp
                    <tr class="{{ $isOverdue ? 'table-danger' : '' }}">
                        <td class="fw-semibold">
                            <a href="{{ route('books.show', $borrowing->book) }}" class="text-decoration-none">
                                {{ $borrowing->book->title }}
                            </a>
                        </td>
                        <td>{{ $borrowing->borrower_name }}</td>
                        <td><code>{{ $borrowing->borrower_id_number }}</code></td>
                        <td>{{ $borrowing->borrowed_at->format('M d, Y') }}</td>
                        <td>{{ $borrowing->due_date->format('M d, Y') }}</td>
                        <td>
                            @if($borrowing->returned_at)
                                <span class="badge bg-success">Returned ({{ $borrowing->returned_at->format('M d') }})</span>
                            @elseif($isOverdue)
                                <span class="badge bg-danger">Overdue</span>
                            @else
                                <span class="badge bg-warning text-dark">Borrowed</span>
                            @endif
                        </td>
                        <td class="text-end">
                            @if(is_null($borrowing->returned_at))
                                <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline" onsubmit="return confirm('Mark this book as returned?');">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-success">Mark Returned</button>
                                </form>
                            @else
                                <span class="text-muted small">Completed</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">No borrowing records found for this filter.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($borrowings->hasPages())
        <div class="card-footer">
            {{ $borrowings->links() }}
        </div>
    @endif
</div>
@endsection