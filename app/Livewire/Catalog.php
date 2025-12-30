<?php

namespace App\Livewire;

use App\Models\Book;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class Catalog extends Component
{
    use WithPagination;

    public $search = '';

    public $category_id = '';

    protected $paginationTheme = 'bootstrap';

    public function render()
    {
        // Query dasar sudah include rata-rata rating
        $query = Book::withAvg('ratings', 'rating')->latest();

        // Jika ada pencarian
        if ($this->search) {
            $query->where('title', 'like', '%' . $this->search . '%');
        }

        // Jika ada filter kategori
        if ($this->category_id) {
            $query->where('category_id', $this->category_id);
        }

        // Paginate akhir
        $books = $query->paginate(12);

        return view('livewire.catalog', [
            'books' => $books,
            'categories' => Category::get(),
        ]);
    }
}
