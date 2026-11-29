<?php

declare(strict_types=1);

namespace Zeny\Laravel\Middleware;

use Closure;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use LogicException;
use Symfony\Component\HttpFoundation\Response;
use Zeny\Domain\Errors\SignatureVerificationError;
use Zeny\Domain\Shopify\ShopifyWebhook;
use Zeny\Infrastructure\Crypto\NativeHmacVerifier;

/**
 * Verifies a Shopify webhook before the route runs and puts the decoded order
 * on the request as the `shopifyOrder` attribute. A bad signature gets 401, as
 * Shopify documents; a missing secret is thrown so nothing is ever accepted.
 */
final class VerifyShopifyWebhook
{
    /** The request attribute that holds the verified payload. */
    public const ATTRIBUTE = 'shopifyOrder';

    public function __construct(private readonly Repository $config) {}

    /** @param  Closure(Request): Response  $next */
    public function handle(Request $request, Closure $next): Response
    {
        $secret = $this->config->get('zeny.shopify_webhook_secret');
        try {
            $order = ShopifyWebhook::verify(
                new NativeHmacVerifier,
                $request->getContent(),
                $request->headers->get('X-Shopify-Hmac-Sha256'),
                is_string($secret) ? $secret : '',
            );
        } catch (SignatureVerificationError $error) {
            return new JsonResponse(['error' => ['type' => $error->type, 'code' => $error->code, 'message' => $error->getMessage()]], 401);
        }
        $request->attributes->set(self::ATTRIBUTE, $order);

        return $next($request);
    }

    /**
     * The verified order of a route behind this middleware.
     *
     * @return array<string, mixed>
     *
     * @throws LogicException when the route does not run behind the middleware
     */
    public static function order(Request $request): array
    {
        $order = $request->attributes->get(self::ATTRIBUTE);
        if (! is_array($order)) {
            throw new LogicException('No verified Shopify order on this request: add the zeny.shopify middleware to the route.');
        }

        /** @var array<string, mixed> $order */
        return $order;
    }
}
