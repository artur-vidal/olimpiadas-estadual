<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class CalculateSubtotal
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $indexedProducts = $order->products->keyBy('id');

        $order->subtotal = collect($order->items)
            ->sum(function ($item) use($indexedProducts) {
                $product = $indexedProducts[$item['product_id']];
                return $product->price * $item['quantity'];
            });

        return $next($order);
    }
}
