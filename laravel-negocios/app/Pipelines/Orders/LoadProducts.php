<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;
use App\Models\Product;

class LoadProducts
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $loaded = Product::query()->findMany(
            collect($order->items)->pluck('product_id')
        );

        $order->products = $loaded;
        return $next($order);
    }
}
