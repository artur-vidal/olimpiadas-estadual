<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;
use App\Models\Coupon;

class LoadCoupon
{
    public function handle(OrderContext $order, \Closure $next)
    {
        if ($order->couponCode === null) {
            $order->coupon = null;
            return $next($order);
        }

        $order->coupon = Coupon::query()
            ->firstWhere('code', $order->couponCode);

        return $next($order);

    }
}
