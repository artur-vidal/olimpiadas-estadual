<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class ValidateCoupon
{
    public function handle(OrderContext $order, \Closure $next)
    {
        if (is_null($order->couponCode)) {
            return $next($order);
        }

        if (is_null($order->coupon)) {
            throw new \InvalidArgumentException('Cupom não encontrado.');
        }

        if ($order->coupon->expires_at->isPast()) {
            throw new \InvalidArgumentException('Cupom expirado.');
        }

        if ($order->coupon->used_count >= $order->coupon->usage_limit) {
            throw new \InvalidArgumentException('Cupom esgotado.');
        }

        return $next($order);
    }
}
