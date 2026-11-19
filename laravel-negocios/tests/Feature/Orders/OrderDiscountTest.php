<?php

namespace Tests\Feature\Orders;

use App\DTOs\OrderContext;
use App\Enums\OrderDiscountTypes;
use App\Models\Coupon;
use App\Models\Product;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class OrderDiscountTest extends TestCase
{
    use RefreshDatabase;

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

    #[DataProvider('volumeDiscountScenarios')]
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

    #[DataProvider('discountSelectionScenarios')]
    public function test_selects_best_discount(
        int $subtotal,
        int $couponPercentage,
        int $couponMaxDiscount,
        int $expectedDiscount,
        ?OrderDiscountTypes $expectedDiscountType
    ): void
    {
        $product = Product::factory()->create([
            'price' => $subtotal,
            'stock' => 1
        ]);

        $coupon = Coupon::factory()->create([
            'percentage' => $couponPercentage,
            'max_discount' => $couponMaxDiscount,
            'usage_limit' => 10,
            'used_count' => 0,
            'expires_at' => now()->addDay(),
        ]);

        $order = (new OrderService())->process(
            new OrderContext(
                items: [['product_id' => $product->id, 'quantity' => 1]],
                couponCode: $coupon->code,
            )
        );

        $this->assertSame($expectedDiscount, $order->discount);
        $this->assertSame(
            $subtotal - $expectedDiscount,
            $order->total
        );
        $this->assertSame($expectedDiscountType, $order->appliedDiscount);
    }

    // DATA PROVIDER
    public static function volumeDiscountScenarios(): array
    {
        return [
            'no discount' => [30000, 30000],
            'exact discount' => [50000, 47500],
            'rounded discount' => [99999, 94999]
        ];
    }

    public static function discountSelectionScenarios(): array
    {
        return [
            'coupon discount on range' => [20000, 10, 3000, 2000, OrderDiscountTypes::COUPON],
            'coupon discount ceiled' => [50000, 10, 3000, 3000, OrderDiscountTypes::COUPON],
            'bigger volume discount' => [99999, 10, 3000, 5000, OrderDiscountTypes::VOLUME],
            'discount tie' => [60000, 10, 3000, 3000, OrderDiscountTypes::VOLUME],
            'no discount' => [20000, 0, 0, 0, null],
        ];
    }
}
