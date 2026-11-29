<?php

declare(strict_types=1);

namespace Zeny\Domain\Shopify;

use InvalidArgumentException;
use JsonException;
use Zeny\Domain\Errors\SignatureVerificationError;
use Zeny\Domain\Webhook\HmacVerifier;

/**
 * Shopify signs a webhook body with base64(HMAC-SHA256(body)) under the app's
 * client secret and sends it in `X-Shopify-Hmac-Sha256`. This is a different
 * scheme from Zeny's own webhooks (no timestamp, base64 not hex), so it has
 * its own rule; the crypto comes in through the same port.
 */
final class ShopifyWebhook
{
    /**
     * Returns the decoded order or throws SignatureVerificationError with the
     * code `signature_missing`, `signature_malformed`, `signature_mismatch` or
     * `invalid_payload`. An empty secret is an InvalidArgumentException.
     *
     * @param  mixed  $hmacHeader  the `X-Shopify-Hmac-Sha256` value
     * @return array<string, mixed>
     */
    public static function verify(HmacVerifier $verifier, string $rawBody, mixed $hmacHeader, #[\SensitiveParameter] string $secret): array
    {
        if ($secret === '') {
            throw new InvalidArgumentException('The Shopify webhook secret is empty.');
        }
        $signature = self::decodeSignature($hmacHeader);
        if (! $verifier->verify($secret, $rawBody, $signature)) {
            throw self::fail('signature_mismatch', 'The Shopify webhook signature does not match.');
        }

        return self::decodeBody($rawBody);
    }

    private static function decodeSignature(mixed $header): string
    {
        if (! is_string($header) || $header === '') {
            throw self::fail('signature_missing', 'The X-Shopify-Hmac-Sha256 header is missing.');
        }
        $signature = base64_decode($header, true);
        if ($signature === false || strlen($signature) !== 32) {
            throw self::fail('signature_malformed', 'The X-Shopify-Hmac-Sha256 header is not a base64 SHA-256 digest.');
        }

        return $signature;
    }

    /** @return array<string, mixed> */
    private static function decodeBody(string $rawBody): array
    {
        try {
            $payload = json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
        } catch (JsonException $error) {
            throw self::fail('invalid_payload', 'The Shopify webhook body is not valid JSON.', $error);
        }
        if (! is_array($payload) || array_is_list($payload)) {
            throw self::fail('invalid_payload', 'The Shopify webhook body is not a JSON object.');
        }

        /** @var array<string, mixed> $payload */
        return $payload;
    }

    private static function fail(string $code, string $message, ?\Throwable $previous = null): SignatureVerificationError
    {
        return new SignatureVerificationError('signature_verification', $code, $message, previous: $previous);
    }
}
