<?php

namespace App\Http\Controllers;

use App\DTOs\OrderContext;
use App\Http\Requests\Order\OrderRequest;
use App\Services\OrderService;

class OrderController extends Controller
{
    public function order(OrderRequest $request)
    {
        $data = $request->validated();

        $order = (new OrderService)->process(
            new OrderContext(items: $data['items'])
        );

        dd($order);
    }
}
