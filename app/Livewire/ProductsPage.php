<?php

namespace App\Livewire;

use App\Helpers\CartManagement;
use App\Livewire\Partials\Navbar;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Jantinnerezo\LivewireAlert\Facades\LivewireAlert;


#[Title('Products Page - Fallen Angles')]
class ProductsPage extends Component
{
    public $search = '';

    use WithPagination;

    #[Url] public $selected_categories = [];
    #[Url] public $selected_brands = [];
    #[Url] public $featured;
    #[Url] public $on_sale;
    #[Url] public $in_stock;
    #[Url] public $price_range = 300000;
    #[Url] public $sort = 'latest';

    // add product to cart method
    public function addToCart($product_id)
    {
        $total_count = CartManagement::addItemToCart($product_id);
        $this->dispatch('update-cart-count', total_count: $total_count)->to(Navbar::class);


        LivewireAlert::title('')
            ->text('Product added to the cart successfully!')
            ->success()
            ->position('bottom-end')
            ->timer(3000)
            ->toast()
            ->show();
    }

    public function showFeaturedProducts()
    {
        $this->featured = 1;
        $this->resetPage();
    }


    public function render()
    {
        $productQuery = Product::query()->where('is_active', 1);
        $productQuery->whereBetween('price', [0, (int) $this->price_range]);

        if (!empty($this->selected_categories)) {
            $productQuery->whereIn('category_id', $this->selected_categories);
        }

        if (!empty($this->selected_brands)) {
            $productQuery->whereIn('brand_id', $this->selected_brands);
        }

        if ($this->featured) {
            $productQuery->where('featured', 1);
        }
        if ($this->on_sale) {
            $productQuery->where('on_sale', 1);
        }
        if ($this->in_stock) {
            $productQuery->where('in_stock', 1);
        }
        if ($this->sort == 'latest') {
            $productQuery->latest();
        }
        if ($this->sort == 'price') {
            $productQuery->orderBy('price');
        }

        $products = $productQuery->paginate(6);

        return view('livewire.products-page', [
            'products'   => $products,
            'brands'     => Brand::where('is_active', 1,)->get(['id', 'name', 'slug']),
            'categories' => Category::where('is_active', 1)->get(['id', 'name', 'slug']),



        ]);
    }
}
