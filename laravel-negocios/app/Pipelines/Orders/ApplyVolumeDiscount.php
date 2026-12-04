<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class ApplyVolumeDiscount
{
    public function handle(OrderContext $order, \Closure $next)
    {
        if($order->subtotal >= 50000) {
            $order->volumeDiscount = intdiv($order->subtotal * 5 + 50, 100);
        }

        return $next($order);
    }
}
