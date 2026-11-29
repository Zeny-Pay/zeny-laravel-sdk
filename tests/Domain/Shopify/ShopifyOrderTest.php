<?php

declare(strict_types=1);

use Zeny\Domain\Shopify\ShopifyOrder;

/** @return array<string, mixed> */
function shopifyOrder(): array
{
    return ['id' => 820982911946154508, 'name' => '#1001', 'total_price' => '150000.00', 'currency' => 'IDR'];
}

test('an order becomes a single-use link for its total', function (): void {
    $link = ShopifyOrder::paymentLink(shopifyOrder());

    expect($link['params'])->toBe([
        'name' => 'Order #1001',
        'amount' => ['value' => '150000.00', 'currency' => 'IDR'],
        'maxPayments' => 1,
    ]);
});

test('the order id is returned as a string for the merchant to store', function (): void {
    expect(ShopifyOrder::paymentLink(shopifyOrder())['orderId'])->toBe('820982911946154508');
});

test('the idempotency key comes from the order id, so a redelivery returns the same link', function (): void {
    expect(ShopifyOrder::paymentLink(shopifyOrder())['idempotencyKey'])->toBe('shopify-order-820982911946154508');
});

test('a string id gives the same key as an integer id', function (): void {
    $order = ['id' => '820982911946154508'] + shopifyOrder();

    expect(ShopifyOrder::paymentLink($order)['idempotencyKey'])->toBe('shopify-order-820982911946154508');
});

foreach (['id', 'name', 'total_price', 'currency'] as $field) {
    test("a missing {$field} is refused", function () use ($field): void {
        $order = shopifyOrder();
        unset($order[$field]);

        expect(fn () => ShopifyOrder::paymentLink($order))->toThrow(InvalidArgumentException::class, $field);
    });
}

test('a total that is not a decimal string is refused', function (): void {
    $order = ['total_price' => 150000.0] + shopifyOrder();

    expect(fn () => ShopifyOrder::paymentLink($order))->toThrow(InvalidArgumentException::class, 'total_price');
});
