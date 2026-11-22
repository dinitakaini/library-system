<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $loans = Loan::with(['book', 'member'])->latest()->get();

        return view('loans.index', compact('loans'));
    }

    // Menampilkan form peminjaman
    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $members = Member::all();

        return view('loans.create', compact('books', 'members'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
            'quantity' => 'required|integer|min:1',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
        ]);

        DB::transaction(function () use ($validated) {
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stock < $validated['quantity']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => 'Stok buku tidak mencukupi.',
                ]);
            }

            $book->decrement('stock', $validated['quantity']);

            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'quantity' => $validated['quantity'],
                'loan_date' => $validated['loan_date'],
                'due_date' => $validated['due_date'],
                'status' => 'dipinjam',
            ]);
        });

        return redirect('/loans')->with(
            'success',
            'Transaksi peminjaman berhasil disimpan.'
        );
    }

    // Memproses pengembalian buku
    public function returnBook($id)
    {
        DB::transaction(function () use ($id) {
            $loan = Loan::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status === 'dikembalikan') {
                return;
            }

            $book = Book::whereKey($loan->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('stock', $loan->quantity);

            $loan->update([
                'status' => 'dikembalikan',
                'return_date' => now()->toDateString(),
            ]);
        });

        return redirect('/loans')->with(
            'success',
            'Buku berhasil dikembalikan.'
        );
    }
}
