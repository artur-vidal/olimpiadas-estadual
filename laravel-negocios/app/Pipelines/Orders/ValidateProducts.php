<?php

namespace App\Pipelines\Orders;

use App\DTOs\OrderContext;

class ValidateProducts
{
    public function handle(OrderContext $order, \Closure $next)
    {
        $itemCollection = collect($order->items);

        $requestedIds = $itemCollection->pluck('product_id');
        $loadedIds = $order->products->pluck('id');

        $pedidoVazio = $itemCollection->isEmpty();
        if($pedidoVazio) {
            throw new \InvalidArgumentException('Nenhum produto encontrado.');
        }

        $todosCarregados = $requestedIds->diff($loadedIds)->isEmpty();
        if(!$todosCarregados) {
            throw new \InvalidArgumentException('Produtos inválidos.');
        }

        $quantidadesValidas = $itemCollection->every(fn($item) =>
            is_int($item['quantity']) &&
            $item['quantity'] > 0
        );

        if(!$quantidadesValidas) {
            throw new \InvalidArgumentException('Quantidades inválidas.');
        }

        return $next($order);
    }
}
