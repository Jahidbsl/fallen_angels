<?php

namespace App\Livewire;

use App\Models\Brand;
use App\Models\category;
use Livewire\Attributes\Title;
use Livewire\Component;
use App\Models\Product;

#[Title('Home Page - Fallen Angles')]

class HomePage extends Component
{
    public function render()
    {
        $brands = Brand::where('is_active', 1)->get();
        $categories = category::where('is_active', 1)->get();
        $products = Product::with('offer')->take(8)->get();
        return view('livewire.home-page', [
            'brands' => $brands,
            'categories' => $categories,
            'products' => $products
        ]);
    }
}
