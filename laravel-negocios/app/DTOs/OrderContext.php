<?php

namespace App\DTOs;

use Illuminate\Database\Eloquent\Collection;

class OrderContext
{
    public Collection $products;

    public function __construct(
        public array $items,
        public int $subtotal = 0,
        public int $discount = 0,
        public int $total = 0
    ) {
        $this->products = new Collection();
    }
}
