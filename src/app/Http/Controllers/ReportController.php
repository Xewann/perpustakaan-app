<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m']]);

        $rekap = Loan::query()
            ->selectRaw("to_char(tgl_pinjam, 'YYYY-MM') as bulan")
            ->selectRaw('count(*) as total_peminjaman')
            ->selectRaw("count(*) filter (where status = 'dikembalikan') as total_kembali")
            ->selectRaw('coalesce(sum(denda), 0) as total_denda')
            ->when($request->bulan, fn ($q, $b) => $q->whereRaw("to_char(tgl_pinjam, 'YYYY-MM') = ?", [$b]))
            ->groupByRaw("to_char(tgl_pinjam, 'YYYY-MM')")
            ->orderByDesc('bulan')
            ->get();

        return Inertia::render('reports/Index', [
            'rekap'   => $rekap,
            'filters' => $request->only('bulan'),
        ]);
    }
}