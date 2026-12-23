<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('Dashboard', [
            'totalBuku'     => Book::count(),
            'totalAnggota'  => Member::count(),
            'pinjamanAktif' => Loan::where('status', 'dipinjam')->count(),
            'terbaru'       => Loan::with(['member:id,nama', 'books:id,judul'])
                ->latest('id')
                ->take(5)
                ->get(['id', 'member_id', 'tgl_pinjam', 'tgl_jatuh_tempo', 'status']),
        ]);
    }
}