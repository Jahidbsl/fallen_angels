<?php

namespace App\Livewire\Partials;

use App\Helpers\CartManagement;
use App\Models\Chat;
use App\Models\Message;
use Livewire\Component;
use Livewire\Attributes\On;
use Illuminate\Support\Facades\Auth;

class Navbar extends Component
{
    public $total_count = 0;
    public $search = '';


   public function mount(){
    $this->total_count = count(CartManagement::getCartItemsFromCookie());
   }
    #[On('update-cart-count')]
    public function updateCartCount($total_count = null)
    {
        if (!is_null($total_count)) {
            $this->total_count = $total_count;
        } else {
            $this->loadCartCount();
        }
    }

  

 
  
    public function render()
    {
        return view('livewire.partials.navbar');
    }
}
