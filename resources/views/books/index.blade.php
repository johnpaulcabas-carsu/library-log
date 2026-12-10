@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Books Catalog</h2>
    <a href="{{ route('books.create') }}" class="btn btn-primary">+ Add New Book</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('books.index') }}" class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search by title, author, or ISBN..." value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-dark w-100">Filter</button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Category</th>
                    <th class="text-center">Copies Available</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($books as $book)
                    <tr>
                        <td class="fw-semibold">
                            <a href="{{ route('books.show', $book) }}" class="text-decoration-none">{{ $book->title }}</a>
                        </td>
                        <td>{{ $book->author }}</td>
                        <td><code>{{ $book->isbn }}</code></td>
                        <td><span class="badge bg-secondary">{{ $book->category }}</span></td>
                        <td class="text-center">
                            @if($book->copies_available > 0)
                                <span class="badge bg-success">{{ $book->copies_available }} available</span>
                            @else
                                <span class="badge bg-danger">Out of stock (0)</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="btn-group btn-group-sm">
                                @if($book->copies_available > 0)
                                    <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}" class="btn btn-outline-primary">Borrow</a>
                                @endif
                                <a href="{{ route('books.show', $book) }}" class="btn btn-outline-info">History</a>
                                <a href="{{ route('books.edit', $book) }}" class="btn btn-outline-secondary">Edit</a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this book?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" {{ $book->active_borrowings_count > 0 ? 'disabled title=Cannot_delete_with_active_borrowings' : '' }}>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">No books found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($books->hasPages())
        <div class="card-footer">
            {{ $books->links() }}
        </div>
    @endif
</div>
@endsection