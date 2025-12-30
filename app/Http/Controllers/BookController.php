<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        return view('book.index', [
            'books' => Book::latest()->get(),
            'categories' => Category::get(),
            'transactions' => Transaction::where('status_id', 2)
                ->orWhere('status_id', 3)
                ->get(),
        ]);
    }

    public function store(BookRequest $request)
    {
        $validate = $request->validated();
        $request->file('image')->getClientOriginalName();
        $validate['image'] = $request->file('image')->store('public/images');

        Book::create($validate);

        return back()->with('success', 'Proses penambahan data telah berhasil dilakukan.');
    }

    public function show($id)
    {
        // Ambil buku + relasi rating
        $book = Book::with('ratings')->findOrFail($id);

        // Hitung rata-rata rating
        $averageRating = $book->ratings()->avg('rating');

        return view('book.show', [
            'book' => $book,
            'categories' => Category::get(),
            'averageRating' => $averageRating,
        ]);
    }


    public function update(BookRequest $request, $id)
    {
        $book = Book::findOrFail($id);
        $validate = $request->validated();

        if ($request->hasFile('image')) {

            Storage::delete($book->image);
            $request->file('image')->getClientOriginalName();
            $validate['image'] = $request->file('image')->store('public/images');
        }

        $book->update($validate);

        return back()->with('success', 'Proses perubahan data telah berhasil dilakukan.');
    }

    public function destroy($id)
    {
        $book = Book::findOrfail($id);
        $book->delete();

        Storage::delete($book->image);

        return redirect('/books')->with('success', 'Proses penghapusan data telah berhasil dilakukan.');
    }
}
