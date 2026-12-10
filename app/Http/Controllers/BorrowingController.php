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
        $status = $request->input('status', 'all');
        $query = Borrowing::with('book');

        if ($status === 'borrowed') {
            $query->whereNull('returned_at')->whereDate('due_date', '>=', today());
        } elseif ($status === 'overdue') {
            $query->whereNull('returned_at')->whereDate('due_date', '<', today());
        } elseif ($status === 'returned') {
            $query->whereNotNull('returned_at');
        }

        $borrowings = $query->latest()->paginate(10)->withQueryString();

        return view('borrowings.index', compact('borrowings', 'status'));
    }

    public function create(Request $request)
    {
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();
        $selectedBookId = $request->input('book_id');

        return view('borrowings.create', compact('books', 'selectedBookId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => 'required|exists:books,id',
            'borrower_name' => 'required|string|max:255',
            'borrower_id_number' => 'required|string|max:50',
            'due_date' => 'required|date|after:today',
        ]);

        return DB::transaction(function () use ($validated) {
            $book = Book::lockForUpdate()->findOrFail($validated['book_id']);

            if ($book->copies_available < 1) {
                return back()->withInput()->with('error', 'No copies are currently available for this book.');
            }

            Borrowing::create([
                'book_id' => $book->id,
                'borrower_name' => $validated['borrower_name'],
                'borrower_id_number' => $validated['borrower_id_number'],
                'borrowed_at' => today(),
                'due_date' => $validated['due_date'],
            ]);

            $book->decrement('copies_available');

            return redirect()->route('borrowings.index')->with('success', 'Book borrowing logged successfully.');
        });
    }

    public function returnBook(Borrowing $borrowing)
    {
        if (!is_null($borrowing->returned_at)) {
            return redirect()->route('borrowings.index')
                ->with('error', 'This book has already been marked as returned.');
        }

        DB::transaction(function () use ($borrowing) {
            $borrowing->update(['returned_at' => today()]);
            $borrowing->book()->increment('copies_available');
        });

        return redirect()->route('borrowings.index')->with('success', 'Book marked as returned.');
    }
}   