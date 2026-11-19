<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;
use App\Enums\OrderDiscountTypes;

class SelectBestDiscount
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $order->discount = max(
            $order->couponDiscount,
            $order->volumeDiscount
        );

        if($order->discount > 0) {
            if($order->discount === $order->couponDiscount) {
                $order->appliedDiscount = OrderDiscountTypes::COUPON;
            }

            if($order->discount === $order->volumeDiscount) {
                $order->appliedDiscount = OrderDiscountTypes::VOLUME;
            }
        }

        return $next($order);
    }
}
