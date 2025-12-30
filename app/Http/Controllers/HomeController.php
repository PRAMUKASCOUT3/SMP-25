<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userCount = \App\Models\User::count();
        $bookCount = \App\Models\Book::count();

        $activeBorrow = \App\Models\Transaction::where('status_id', 2)->count(); // Konfirmasi Pinjam
        $returned = \App\Models\Transaction::whereIn('status_id', [3, 4, 5, 6, 7])->count(); // Semua pengembalian

        // Diagram Peminjaman: status 1, 2, 8
        $borrowStatuses = \App\Models\Status::whereIn('id', [1, 2, 8])->get();
        $borrowData = [
            'labels' => $borrowStatuses->pluck('name'),
            'values' => $borrowStatuses->map(fn($s) => \App\Models\Transaction::where('status_id', $s->id)->count()),
        ];

        // Diagram Pengembalian: status 3–7
        $returnStatuses = \App\Models\Status::whereIn('id', [3, 4, 5, 6, 7])->get();
        $returnData = [
            'labels' => $returnStatuses->pluck('name'),
            'values' => $returnStatuses->map(fn($s) => \App\Models\Transaction::where('status_id', $s->id)->count()),
        ];

        return view('home', compact(
            'userCount',
            'bookCount',
            'activeBorrow',
            'returned',
            'borrowData',
            'returnData'
        ));
    }
}
