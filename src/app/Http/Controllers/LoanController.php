<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class LoanController extends Controller
{
    private const LAMA_PINJAM_HARI = 7;
    private const DENDA_PER_HARI = 1000;

    public function index(Request $request)
    {
        $loans = Loan::with(['member', 'books:id,judul'])
            ->when($request->search, function ($q, $s) {
                $q->whereHas('member', fn ($m) => $m->where('nama', 'ilike', "%{$s}%")
                    ->orWhere('no_anggota', 'ilike', "%{$s}%"));
            })
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('loans/Index', [
            'loans'   => $loans,
            'filters' => $request->only('search', 'status'),
        ]);
    }

    public function create()
    {
        return Inertia::render('loans/Create', [
            'members' => Member::orderBy('nama')->get(['id', 'no_anggota', 'nama']),
            'books'   => Book::where('stok', '>', 0)->orderBy('judul')->get(['id', 'judul', 'penulis', 'stok']),
        ]);
    }

    public function store(StoreLoanRequest $request)
    {
        DB::transaction(function () use ($request) {
            $books = Book::whereIn('id', $request->book_ids)->lockForUpdate()->get();

            foreach ($books as $book) {
                if ($book->stok < 1) {
                    throw ValidationException::withMessages([
                        'book_ids' => "Stok buku \"{$book->judul}\" habis.",
                    ]);
                }
            }

            $loan = Loan::create([
                'member_id'       => $request->member_id,
                'user_id'         => $request->user()->id,
                'tgl_pinjam'      => today(),
                'tgl_jatuh_tempo' => today()->addDays(self::LAMA_PINJAM_HARI),
                'status'          => 'dipinjam',
                'denda'           => 0,
            ]);

            $loan->books()->attach($books->pluck('id'));
            Book::whereIn('id', $books->pluck('id'))->decrement('stok');
        });

        return redirect()->route('loans.index')->with('success', 'Peminjaman dicatat.');
    }

    public function return(Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return back()->with('error', 'Peminjaman ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan) {
            $jatuhTempo = $loan->tgl_jatuh_tempo;
            $telat = today()->gt($jatuhTempo) ? (int) $jatuhTempo->diffInDays(today()) : 0;

            $loan->update([
                'status'      => 'dikembalikan',
                'tgl_kembali' => today(),
                'denda'       => $telat * self::DENDA_PER_HARI,
            ]);

            Book::whereIn('id', $loan->books()->pluck('books.id'))->increment('stok');
        });

        return back()->with('success', 'Buku dikembalikan.');
    }
}