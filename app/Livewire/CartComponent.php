<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class CartComponent extends Component
{
    public $cart = [];
    public $showCart = false;

    protected $listeners = ['productAdded' => 'addToCart'];

    public function addToCart($productId, $quantity = 1, $size = null, $extras = [])
    {
        $product = Product::find($productId);

        $this->cart[] = [
            'product' => $product,
            'quantity' => $quantity,
            'size' => $size,
            'extras' => $extras,
        ];

        $this->showCart = true;
    }

    public function removeFromCart($index)
    {
        unset($this->cart[$index]);
        $this->cart = array_values($this->cart);
    }

    public function getTotal()
    {
        return collect($this->cart)->sum(function ($item) {
            return $item['product']->price * $item['quantity'];
        });
    }

    public function render()
    {
        return view('livewire.cart-component');
    }
}
