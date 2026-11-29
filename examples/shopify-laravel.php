<?php

declare(strict_types=1);

use App\Models\Order;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Route;
use Zeny\Domain\RequestOptions;
use Zeny\Domain\Shopify\ShopifyOrder;
use Zeny\Laravel\Facades\Zeny;
use Zeny\Laravel\Middleware\VerifyShopifyWebhook;

// Point a Shopify `orders/create` webhook at this route.
Route::post('/webhooks/shopify/orders', function (Request $request): Response {
    $order = VerifyShopifyWebhook::order($request); // checked by the zeny.shopify middleware
    $link = ShopifyOrder::paymentLink($order); // one single-use link for the order total

    // The key comes from the order id, so Shopify redelivering the webhook returns the same link.
    $created = Zeny::paymentLinks()->create($link['params'], new RequestOptions(idempotencyKey: $link['idempotencyKey']))->toArray();

    Order::attachShopifyLink($link['orderId'], $created['id'], $created['url']); // pl_..., matched on the payment.paid webhook

    return response()->noContent();
})->middleware('zeny.shopify')->withoutMiddleware(ValidateCsrfToken::class);
