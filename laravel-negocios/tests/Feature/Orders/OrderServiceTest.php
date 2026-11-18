<?php

namespace Tests\Feature\Orders;

use App\DTOs\OrderContext;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrderServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_calculates_order_subtotal(): void
    {
        $product = Product::factory()->create([
            'name' => 'Teclado Gamer',
            'price' => 25000,
            'stock' => 250
        ]);

        // 5 Teclados (250,00) = 125000
        $order = (new OrderService())->process(
            new OrderContext(items: [
                ['product_id' => $product->id, 'quantity' => 5],
            ])
        );

        $this->assertSame(125000, $order->subtotal);
    }

    public function test_rejects_empty_orders(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Nenhum produto encontrado.');

        (new OrderService())->process(
            new OrderContext(items: [])
        );
    }

    #[DataProvider('stockScenarios')]
    public function test_validates_stock(array $quantities, bool $shouldPass): void
    {
        $product = Product::factory()->create([
            'name' => 'PC Gamer',
            'price' => 4000000,
            'stock' => 10
        ]);

        if (!$shouldPass) {
            $this->expectException(\InvalidArgumentException::class);
            $this->expectExceptionMessage('Quantidade nos produtos [' . $product->id . '] excede o estoque.');
        }

        $items = collect($quantities)
            ->map(fn($q) => ['product_id' => $product->id, 'quantity' => $q]);

        $order = (new OrderService())->process(
            new OrderContext(items: $items->toArray())
        );

        if ($shouldPass) {
            $this->assertInstanceOf(OrderContext::class, $order);
        }
    }

    public function test_applies_correct_volume_discount(): void
    {
        $product = Product::factory()->create([
            'name' => 'Mouse',
            'price' => 99999,
            'stock' => 1
        ]);

        $order = (new OrderService())->process(
            new OrderContext(items: [['product_id' => $product->id, 'quantity' => 1]]),
        );

        $this->assertSame(5000, $order->discount);
    }

    public function test_doesnt_apply_volume_discount_on_low_subtotal(): void
    {
        $product = Product::factory()->create([
            'name' => 'Fones de Ouvido',
            'price' => 49999,
            'stock' => 1
        ]);

        $order = (new OrderService())->process(
            new OrderContext(items: [['product_id' => $product->id, 'quantity' => 1]]),
        );

        $this->assertSame(0, $order->discount);
    }

    #[DataProvider('discountScenarios')]
    public function test_calculates_total(int $price, int $expectedTotal): void
    {
        $product = Product::factory()->create([
            'name' => 'Produto',
            'price' => $price,
            'stock' => 1
        ]);

        $order = (new OrderService())->process(
            new OrderContext(items: [['product_id' => $product->id, 'quantity' => 1]])
        );

        $this->assertSame($expectedTotal, $order->total);
    }

    // DATA PROVIDERS
    public static function stockScenarios(): array
    {
        return [
            'less than stock' => [[5], true],
            'exact stock' => [[10], true],
            'more than stock' => [[11], false],
            'repeated products within stock' => [[3, 4], true],
            'repeated products exceeding stock' => [[6, 5], false],
        ];
    }

    public static function discountScenarios(): array
    {
        return [
            'no discount' => [30000, 30000],
            'exact discount' => [50000, 47500],
            'rounded discount' => [99999, 94999]
        ];
    }
}
