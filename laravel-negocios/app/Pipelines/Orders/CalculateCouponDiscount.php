<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class CalculateCouponDiscount
{
    public function handle(OrderContext $order, \Closure $next)
    {
        if (is_null($order->coupon)) {
            $order->couponDiscount = 0;
            return $next($order);
        }

        $order->couponDiscount = min(
            intdiv($order->subtotal * $order->coupon->percentage + 50, 100),
            $order->coupon->max_discount
        );

        return $next($order);
    }
}
