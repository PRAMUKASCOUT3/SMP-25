<?php

namespace App\Http\Controllers;

use App\Models\Rating;
use Illuminate\Http\Request;

class CatalogRatingController extends Controller
{

    public function index()
    {
        // Ambil semua ulasan
        $reviews = Rating::with(['book', 'user'])
            ->latest()
            ->paginate(10);

        // Tandai semua ulasan yang belum dibaca menjadi sudah dibaca
        Rating::where('is_read', 0)->update(['is_read' => 1]);

        return view('reviews.index', compact('reviews'));
    }


    public function store(Request $request, $bookId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string',
        ]);

        // Cek apakah user sudah pernah memberikan rating pada buku ini
        $existing = Rating::where('book_id', $bookId)
            ->where('user_id', auth()->id())
            ->first();

        if ($existing) {
            return redirect()->back()->withErrors([
                'rating' => 'Anda sudah pernah memberikan rating untuk buku ini.',
            ])->withInput();
        }

        // Simpan rating baru
        Rating::create([
            'book_id' => $bookId,
            'user_id' => auth()->id(),
            'rating' => $request->rating,
            'comment' => $request->comment,
            'is_read' => 0, // Tandai sebagai ulasan baru

        ]);

        return redirect()->back()->with('success', 'Rating & komentar berhasil dikirim!');
    }

    public function destroy($id)
    {
        $review = Rating::findOrFail($id);
        $review->delete();

        return redirect()->back()->with('success', 'Ulasan berhasil dihapus!');
    }
}
