<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class CalculateTotal
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $order->total = $order->subtotal - $order->discount;
        return $next($order);
    }
}
