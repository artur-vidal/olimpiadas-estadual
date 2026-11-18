<?php

namespace App\Services;

use App\DTOs\OrderContext;
use App\Pipelines\Orders\{ApplyVolumeDiscount,
    CalculateSubtotal,
    CalculateTotal,
    LoadProducts,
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
                ApplyVolumeDiscount::class,
                CalculateTotal::class,
            ])
            ->thenReturn();
    }
}
