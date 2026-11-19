<?php

namespace App\DTOs;

use App\Enums\OrderDiscountTypes;
use App\Models\Coupon;
use Illuminate\Database\Eloquent\Collection;

class OrderContext
{
    public Collection $products;
    public ?Coupon $coupon = null;
    public ?OrderDiscountTypes $appliedDiscount = null;

    public function __construct(
        public array $items,
        public ?string $couponCode = null,
        public int $subtotal = 0,
        public int $discount = 0,
        public int $total = 0,
        public int $volumeDiscount = 0,
        public int $couponDiscount = 0
    ) {
        $this->products = new Collection();
    }
}
