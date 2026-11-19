<?php

namespace App\Enums;

enum OrderDiscountTypes : string
{
    case COUPON = 'cupom';
    case VOLUME = 'volume';
}
