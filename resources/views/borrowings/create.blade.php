@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="mb-0">Log New Book Borrowing</h4>
            </div>
            <div class="card-body">
                @if($books->isEmpty())
                    <div class="alert alert-warning mb-0">
                        No books currently have available copies to borrow. <a href="{{ route('books.index') }}">Return to Books Catalog</a>.
                    </div>
                @else
                    <form action="{{ route('borrowings.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Select Book</label>
                            <select name="book_id" class="form-select" required>
                                <option value="">-- Choose an available book --</option>
                                @foreach($books as $book)
                                    <option value="{{ $book->id }}" {{ (old('book_id', $selectedBookId) == $book->id) ? 'selected' : '' }}>
                                        {{ $book->title }} ({{ $book->copies_available }} available)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Borrower Full Name</label>
                            <input type="text" name="borrower_name" class="form-control" value="{{ old('borrower_name') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Borrower ID Number</label>
                                <input type="text" name="borrower_id_number" class="form-control" placeholder="e.g., 2026-1042" value="{{ old('borrower_id_number') }}" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label">Due Date</label>
                                <input type="date" name="due_date" class="form-control" min="{{ now()->addDay()->format('Y-m-d') }}" value="{{ old('due_date', now()->addDays(7)->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('borrowings.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="submit" class="btn btn-primary">Confirm Borrowing</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection