<?php

declare(strict_types=1);

namespace Zeny\Domain\Shopify;

use InvalidArgumentException;
use Zeny\Domain\IdempotencyKey;
use Zeny\Generated\MerchantV1;

/**
 * Turns a Shopify order payload (an `orders/create` webhook body) into the
 * arguments of `paymentLinks->create`: one single-use link for the order total.
 *
 * @phpstan-import-type CreatePaymentLinkParams from MerchantV1
 */
final class ShopifyOrder
{
    private const DECIMAL = '/^(0|[1-9][0-9]*)([.][0-9]+)?\z/';

    /**
     * The key is derived from the order id, so Shopify redelivering the same
     * webhook returns the same link instead of a second one.
     *
     * @param  array<string, mixed>  $order
     * @return array{orderId: string, params: CreatePaymentLinkParams, idempotencyKey: string}
     *
     * @throws InvalidArgumentException when `id`, `name`, `total_price` or `currency` is missing or malformed
     */
    public static function paymentLink(array $order): array
    {
        $orderId = self::orderId($order['id'] ?? null);
        $key = IdempotencyKey::parse('shopify-order-'.$orderId);

        return [
            'orderId' => $orderId,
            'params' => [
                'name' => 'Order '.self::text($order, 'name'),
                'amount' => ['value' => self::total($order), 'currency' => self::text($order, 'currency')],
                'maxPayments' => 1,
            ],
            'idempotencyKey' => (string) $key,
        ];
    }

    private static function orderId(mixed $id): string
    {
        if (is_int($id) && $id > 0) {
            return (string) $id;
        }
        if (is_string($id) && preg_match('/^[1-9][0-9]*\z/', $id) === 1) {
            return $id;
        }

        throw new InvalidArgumentException('The Shopify order needs a numeric `id`.');
    }

    /** @param  array<string, mixed>  $order */
    private static function text(array $order, string $field): string
    {
        $value = $order[$field] ?? null;
        if (! is_string($value) || $value === '') {
            throw new InvalidArgumentException("The Shopify order needs a non-empty `{$field}`.");
        }

        return $value;
    }

    /** @param  array<string, mixed>  $order */
    private static function total(array $order): string
    {
        $total = $order['total_price'] ?? null;
        if (! is_string($total) || preg_match(self::DECIMAL, $total) !== 1) {
            throw new InvalidArgumentException('The Shopify order needs a decimal string `total_price`.');
        }

        return $total;
    }
}
