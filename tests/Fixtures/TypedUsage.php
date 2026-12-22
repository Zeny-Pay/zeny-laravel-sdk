<?php

declare(strict_types=1);

namespace Zeny\Tests\Fixtures;

use Zeny\Generated\MerchantV1;

/**
 * Never run: PHPStan checks it, so a generated alias that PHPStan can't parse,
 * or one that stops narrowing, fails `composer typecheck`.
 *
 * @phpstan-import-type Money from MerchantV1
 * @phpstan-import-type CreatePaymentParams from MerchantV1
 * @phpstan-import-type S_merchant_payment_v1_PaymentEvent from MerchantV1
 * @phpstan-import-type S_merchant_payment_v1_RefundEvent from MerchantV1
 * @phpstan-import-type S_merchant_billing_v1_InvoiceEvent from MerchantV1
 * @phpstan-import-type S_merchant_billing_v1_SubscriptionEvent from MerchantV1
 * @phpstan-import-type ListDisputesParams from MerchantV1
 * @phpstan-import-type CreatePaymentLinkParams from MerchantV1
 * @phpstan-import-type PaymentLinkCustomField from MerchantV1
 * @phpstan-import-type PayerCustomField from MerchantV1
 * @phpstan-import-type PaymentLinkItem from MerchantV1
 */
final class TypedUsage
{
    /** @param Money $money */
    public static function value(array $money): string
    {
        return $money['value'];
    }

    /** @return CreatePaymentParams */
    public static function params(): array
    {
        return ['reference' => 'order-1', 'amount' => ['value' => '150000', 'currency' => 'IDR']];
    }

    /**
     * A link's questions go in on create; a read may carry a type this
     * version does not know, so `type` is a plain string.
     *
     * @return CreatePaymentLinkParams
     */
    public static function linkWithQuestions(): array
    {
        return ['name' => 'Pelatihan Data Analyst', 'customFields' => [
            ['key' => 'pekerjaan', 'label' => 'Pekerjaan', 'type' => 'dropdown', 'required' => true, 'options' => ['Mahasiswa', 'Karyawan']],
        ]];
    }

    /**
     * A link's products go in as ids and quantities, never prices.
     *
     * @return CreatePaymentLinkParams
     */
    public static function linkWithProducts(): array
    {
        return ['name' => 'Paket sarapan', 'items' => [
            ['productId' => 'prd_0195a1b2-0000-7000-8000-000000000001', 'quantity' => 2],
        ]];
    }

    /** @param PaymentLinkItem $item */
    public static function itemName(array $item): string
    {
        return $item['name'];
    }

    /** @param PaymentLinkCustomField $question */
    public static function questionType(array $question): string
    {
        return $question['type'];
    }

    /** @param PayerCustomField $answer */
    public static function answerValue(array $answer): string
    {
        return $answer['value'];
    }

    /** @param ListDisputesParams $params */
    public static function limit(array $params): int
    {
        return $params['limit'] ?? 10;
    }

    /**
     * Every event family alias must parse and expose its object. The combined
     * ZenyEvent union is past what PHPStan keeps as shapes, so it is not
     * narrowed here; the families are read one by one.
     *
     * @param  S_merchant_payment_v1_PaymentEvent  $event
     */
    public static function paymentEvent(array $event): string
    {
        return $event['data']['object']['reference'];
    }

    /** @param S_merchant_payment_v1_RefundEvent $event */
    public static function refundEvent(array $event): string
    {
        return $event['data']['object']['payment'];
    }

    /** @param S_merchant_billing_v1_InvoiceEvent $event */
    public static function invoiceEvent(array $event): string
    {
        return $event['data']['object']['subscriptionId'];
    }

    /** @param S_merchant_billing_v1_SubscriptionEvent $event */
    public static function subscriptionEvent(array $event): string
    {
        return $event['data']['object']['customerId'];
    }
}
