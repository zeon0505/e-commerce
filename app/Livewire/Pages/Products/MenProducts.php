<?php

namespace App\Livewire\Pages\Products;

use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class MenProducts extends Component
{
    use WithPagination;

    public $search = '';
    public $sortBy = 'latest';
    public $priceRange = 'all';

    public function render()
    {
        $query = Product::where('category', 'Men');

        // Search
        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        // Price filter
        if ($this->priceRange !== 'all') {
            switch ($this->priceRange) {
                case 'under-500k':
                    $query->where('price', '<', 500000);
                    break;
                case '500k-1m':
                    $query->whereBetween('price', [500000, 1000000]);
                    break;
                case 'above-1m':
                    $query->where('price', '>', 1000000);
                    break;
            }
        }

        // Sorting
        switch ($this->sortBy) {
            case 'price-low':
                $query->orderBy('price', 'asc');
                break;
            case 'price-high':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }

        $products = $query->paginate(12);

        return view('livewire.pages.products.men-products', [
            'products' => $products
        ])->layout('components.layouts.app');
    }
}
