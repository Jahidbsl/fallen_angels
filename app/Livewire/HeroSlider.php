<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class HeroSlider extends Component
{
    public $products;
    public $currentSlide = 0;

    public function mount()
    {
        $this->products = Product::latest()->take(10)->get();
    }

    public function nextSlide()
    {
        $this->currentSlide = ($this->currentSlide + 1) % count($this->products);
    }

    public function prevSlide()
    {
        $this->currentSlide = ($this->currentSlide - 1 + count($this->products)) % count($this->products);
    }

    public function render()
    {
        return view('livewire.hero-slider');
    }
}
