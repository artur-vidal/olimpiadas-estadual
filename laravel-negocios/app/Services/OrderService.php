<?php

namespace App\Services;

use App\DTOs\OrderContext;
use App\Pipelines\Orders\{ApplyVolumeDiscount,
    CalculateCouponDiscount,
    CalculateSubtotal,
    CalculateTotal,
    LoadCoupon,
    LoadProducts,
    SelectBestDiscount,
    ValidateCoupon,
    ValidateProducts,
    ValidateStock};
use Illuminate\Support\Facades\Pipeline;

class OrderService
{
    public function process(OrderContext $order): OrderContext
    {
        return Pipeline::send($order)
            ->through([
                LoadProducts::class,
                ValidateProducts::class,
                ValidateStock::class,
                CalculateSubtotal::class,

                LoadCoupon::class,
                ValidateCoupon::class,

                CalculateCouponDiscount::class,
                ApplyVolumeDiscount::class,
                SelectBestDiscount::class,

                CalculateTotal::class,
            ])
            ->thenReturn();
    }
}
