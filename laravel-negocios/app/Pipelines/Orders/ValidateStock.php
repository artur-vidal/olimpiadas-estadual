<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class ValidateStock
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $indexedProducts = $order->products->keyBy('id');
        $itemCollection = collect($order->items);

        $amounts = $itemCollection->groupBy('product_id')->map(function ($item) {
            return $item->sum('quantity');
        });

        $estoquesInvalidos = $amounts
            ->filter(function ($quantity, $productId) use ($indexedProducts) {
                return $quantity > $indexedProducts[$productId]->stock;
            })
            ->keys();

        if($estoquesInvalidos->isNotEmpty()) {
            throw new \InvalidArgumentException('Quantidade nos produtos [' . $estoquesInvalidos->implode(', ') . '] excede o estoque.');
        }

        return $next($order);
    }
}
