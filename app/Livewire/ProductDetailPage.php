<?php

namespace App\Livewire;

use App\Helpers\CartManagment;
use App\Livewire\Partials\Navbar;
use App\Models\Product;
use Livewire\Component;

class ProductDetailPage extends Component
{   
    public $slug;
    public function mount($slug){
        return $this->slug = $slug;
    }
    public $quantity = 1;
    public function increaseQuantity(){
        $this->quantity++;
    }
    public function dcreaseQuantity(){
        $this->quantity--;

    }
    public  function addToCart($product_id){
        $total_count = CartManagment::addItemToCartWithQty($product_id,$this->quantity);
        $this->dispatch('update-cart-count',total_count:$total_count)->to(Navbar::class); 
        $this->alert("success","Item added",[
            "position"=> 'bottom-end',
            'timer' => 3000,
            'toast' =>true
        ]);
    }
    public function render()
    {
        return view('livewire.product-detail-page',["product"=>Product::query()->where('slug',$this->slug)->firstOrFail()]);
    }
}
