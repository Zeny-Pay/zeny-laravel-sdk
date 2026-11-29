<?php

declare(strict_types=1);

use Zeny\Domain\Errors\SignatureVerificationError;
use Zeny\Domain\Shopify\ShopifyWebhook;
use Zeny\Infrastructure\Crypto\NativeHmacVerifier;

const SHOPIFY_SECRET = 'shpss_test_secret';
const SHOPIFY_BODY = '{"id":820982911946154508,"name":"#1001","total_price":"150000.00","currency":"IDR"}';

function shopifySignature(string $body, string $secret = SHOPIFY_SECRET): string
{
    return base64_encode(hash_hmac('sha256', $body, $secret, true));
}

function shopifyCodeOf(callable $call): string
{
    try {
        $call();
    } catch (SignatureVerificationError $error) {
        return $error->code;
    }

    return 'none';
}

test('a body signed with the app secret returns the order', function (): void {
    $order = ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY, shopifySignature(SHOPIFY_BODY), SHOPIFY_SECRET);

    expect($order['name'])->toBe('#1001');
});

test('a body signed with another secret is a mismatch', function (): void {
    $code = shopifyCodeOf(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY, shopifySignature(SHOPIFY_BODY, 'other'), SHOPIFY_SECRET));

    expect($code)->toBe('signature_mismatch');
});

test('a body changed after signing is a mismatch', function (): void {
    $code = shopifyCodeOf(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY.' ', shopifySignature(SHOPIFY_BODY), SHOPIFY_SECRET));

    expect($code)->toBe('signature_mismatch');
});

test('a missing header is signature_missing', function (): void {
    $code = shopifyCodeOf(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY, null, SHOPIFY_SECRET));

    expect($code)->toBe('signature_missing');
});

test('a header that is not base64 is signature_malformed', function (): void {
    $code = shopifyCodeOf(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY, '!!not base64!!', SHOPIFY_SECRET));

    expect($code)->toBe('signature_malformed');
});

test('a signed body that is not a JSON object is invalid_payload', function (): void {
    $code = shopifyCodeOf(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, '[1]', shopifySignature('[1]'), SHOPIFY_SECRET));

    expect($code)->toBe('invalid_payload');
});

test('an empty secret is refused before anything is checked', function (): void {
    expect(fn () => ShopifyWebhook::verify(new NativeHmacVerifier, SHOPIFY_BODY, shopifySignature(SHOPIFY_BODY), ''))
        ->toThrow(InvalidArgumentException::class);
});
