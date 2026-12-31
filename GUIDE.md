# Guide

Everything past the quickstart: every option, every edge case. New here? Start with the [README](README.md).

- [Payment links in detail](#payment-links-in-detail)
- [Custom checkout](#custom-checkout)
- [Laravel setup](#laravel-setup)
- [Webhooks](#webhooks)
- [Shopify orders](#shopify-orders)
- [Errors](#errors)
- [Idempotency and retries](#idempotency-and-retries)
- [Environments and `baseUrl`](#environments-and-baseurl)
- [Differences from the Node SDK](#differences-from-the-node-sdk)

## Payment links in detail

Amounts are decimal strings, never numbers. Pass your own idempotency key derived from the order, so a retried request returns the same link instead of a second one. Do not mark the order paid when the payer comes back: wait for the `payment.paid` webhook, which carries the link id in `paymentLink`.

`maxPayments` caps how many paid payments a link takes (0 or omitted: no limit); once reached, a new payment on the link fails with `ConflictError` code `payment_link_closed`, and payers already paying may still finish, so refund any extra. `requiredPayerFields` lists the details a payer must give (`name`, `email`, `phone`); a link you read back may hold a value added later, so accept unknown ones. `description` (one line, up to 500 characters) is shown under the name, and `expiredRedirectUrl` (an `https` URL) is where a payer who opens an expired link is sent.

`reference` is your own order number: printable text, at most 100 characters, unique in your project, and it never changes. Every payment through the link carries it back as `paymentLinkReference` (in the API and the `payment.paid` webhook), so you can find the order without storing the link id. Reusing one fails with `ConflictError` code `duplicate_reference`, and `$e->details[0]['id']` is the link that already has it. Links no longer take `feeBearer` or `platformFee`: no payment adds a fee on top of its price. A link made before still reads both, so accept them.

`items` puts products from your dashboard on the link: up to 100, each `productId` (`prd_…`, shown on the Products page) with a `quantity` from 1 to 999. The link then costs their total at their current prices, and the payer sees each one, so leave `amount` out; if you send it, it must equal that total, or the call fails with `ConflictError` code `items_total_mismatch`. An archived product fails with `product_archived`, an unknown one with `NotFoundError` code `product_not_found`. The link reads them back in `items` with the name and price they had when it was made, so a later price change never touches it. A support page takes no products.

`customFields` asks every payer up to 3 questions of your own (`type` `text`, `numeric` or `dropdown`, optionally `required`), such as a job or a field of study. The answers come back on the payment as `payer.customFields` (`key`, `label`, `value` in the link's order). Never ask for an ID number, card or bank details, a password, health or religion: such a label is refused.

The other calls on a link: `retrieve($id)`, `list(['status' => 'active', 'limit' => 20])` (a cursor list: pass `nextCursor` back as `cursor` while `hasMore` is true; canceled links are left out), `search(['query' => 'INV-1042'])` (part of a name, a whole order number or a whole `pl_` id, same pages), `close($id)` (stops new payments), `reopen($id)` (fails for an expired or canceled link) and `cancel($id)` (only while the link has no payments; otherwise `ConflictError` with code `payment_link_has_payments`).

Price a link in `USD`, `MYR` or `SGD` by sending that `currency`: the payer's card is charged exactly that price, only the card is offered, and you receive rupiah, which follows the exchange rate, less the cost of converting it. The link reads back in its own currency; its payments' `amount`, `fees` and `net` stay in IDR. A currency none of your payment methods can charge is refused with `currency_not_supported`.

## Custom checkout

To build the checkout page yourself, create a payment, start an attempt with the payer's chosen instrument, then show the payer what `nextAction` asks.

```php
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Zeny\Laravel\Facades\Zeny;

Route::post('/orders/{order}/checkout', function (Order $order): RedirectResponse|string {
    $payment = Zeny::payments()->create([
        'reference' => "order-{$order->id}", // your order id, unique in your project
        'amount' => ['value' => $order->total, 'currency' => 'IDR'],
    ])->toArray();

    $attempt = Zeny::payments()->createAttempt($payment['id'], ['instrument' => 'BCA'])->toArray();

    $next = $attempt['nextAction'];

    return match ($next['type'] ?? null) {
        'display_va' => 'Transfer to '.($next['displayVa']['bank'] ?? '').' '.($next['displayVa']['number'] ?? ''),
        'display_qr' => $next['displayQr']['data'] ?? '', // render this as a QR code
        'redirect' => redirect()->away($next['redirect']['url'] ?? ''),
        // No action, or a type this version does not know: wait for the webhook.
        default => "Attempt is {$attempt['status']}; wait for payment.paid",
    };
});
```

`instrument` is a bank code for a virtual account (`"BCA"`), `"QRIS"` or an e-wallet (`"GOPAY"`). A refused attempt is not an exception: it comes back with `status: "failed"` and a `failure`; start a new attempt with a new key. Here too, mark the order paid only on the `payment.paid` webhook.

### Results

Every call returns a read-only `ZenyObject`. Read fields with array access (`$payment['id']`), or call `toArray()` for the whole body with its PHPStan array shape, so static analysis knows every field. `json_encode($result)` gives the API body unchanged. `$result->lastResponse` holds `statusCode`, `requestId`, `idempotentReplayed`, `idempotencyKey` and `headers`, and is left out of `toArray()` and `json_encode`.

## Laravel setup

The package reads its settings from `config/zeny.php`. Publish the file only if you want to change it:

```bash
php artisan vendor:publish --tag=zeny-config
```

| Variable | Default | Meaning |
|---|---|---|
| `ZENY_SECRET_KEY` | none | Secret key; the prefix picks Sandbox (`sk_test_`) or Production (`sk_live_`). |
| `ZENY_WEBHOOK_SECRET` | none | Webhook signing secret (`whsec_...`) for the `zeny.webhook` middleware. |
| `ZENY_BASE_URL` | from the key | API host, for white-label brands only. |
| `ZENY_MAX_RETRIES` | `2` | Automatic retries of transient failures. |
| `ZENY_TIMEOUT_MS` | `30000` | Timeout of each request, in milliseconds. Leave it unset when you bind your own HTTP client. |

The client is a lazy singleton: a missing or malformed key throws when it is first used, not at boot. Inject `Zeny\Zeny` or use the facade (`Zeny::payments()`, `Zeny::paymentLinks()`, ...). To send requests through your own HTTP client, bind a PSR-18 client as `zeny.http_client` in the container; that client then owns its timeout and redirect policy, and setting `ZENY_TIMEOUT_MS` as well throws.

## Webhooks

Add an https endpoint in the dashboard, pick its events and copy its secret (`whsec_...`). The `zeny.webhook` middleware checks the signature and the timestamp of the raw body, answers 400 when they fail, and hands the route a typed event through `VerifyZenyWebhook::event($request)` (also stored in the `zenyEvent` request attribute). Exclude the route from CSRF protection.

Insert each event under a unique constraint on its `id`: events can repeat, and a repeat must change nothing. Answer 2xx only after the insert commits, and 500 if it fails, so the event comes again. Events can arrive out of order: ignore one whose `resourceVersion` is older than the one you hold. Skip types you do not know. Sandbox events arrive with `mode: "test"`.

Event types: `payment.paid`, `payment.expired`, `payment_attempt.failed`, `payout.paid`, `payout.failed`, `payout.rejected`, `payout.canceled`, `dispute.opened`, `dispute.closed`, `refund.succeeded`, `refund.failed`, `refund.rejected`, `invoice.created`, `invoice.paid`, `invoice.payment_failed`, `invoice.uncollectible`, `subscription.activated`, `subscription.canceled`, `subscription.past_due`, `subscription.unpaid`, `webhook.test`, `webhook.signature_check`.

The Laravel route is in the [README](README.md#know-when-youre-paid). It records the event and updates the order in one transaction, so a failure rolls both back and answers 500. For slower work, store the event the same way and process stored events from a queued job.

Without Laravel, pass the raw body and the headers to `constructEvent` yourself:

```php
use Zeny\Domain\Errors\SignatureVerificationError;
use Zeny\Zeny;

$secret = (string) getenv('ZENY_WEBHOOK_SECRET'); // whsec_...
$pdo = new PDO((string) getenv('DATABASE_DSN'), options: [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$rawBody = (string) file_get_contents('php://input'); // the raw body, byte for byte
try {
    $event = Zeny::webhooks()->constructEvent($rawBody, getallheaders(), $secret);
} catch (SignatureVerificationError) {
    http_response_code(400);
    exit;
}

// A unique key on id: a repeat inserts nothing and still answers 200. A failed
// insert throws, PHP answers 500 and the event comes again.
$pdo->prepare('INSERT INTO webhook_events (id, type, payload) VALUES (?, ?, ?) ON CONFLICT (id) DO NOTHING')
    ->execute([$event['id'], $event['type'], $rawBody]);

// Answered only after the insert committed. A worker processes stored events by
// type and skips types it does not know; failures there never lose the event.
http_response_code(200);
```

## Shopify orders

Turn each Shopify order into a payment link. Shopify calls your route when an order is created, the SDK checks Shopify's signature, and you create one single-use link for the order total.

Add your Shopify app's client secret to `.env`, then add the `zeny.shopify` middleware to the route:

```
SHOPIFY_WEBHOOK_SECRET=...
```

```php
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
```

- The middleware checks `X-Shopify-Hmac-Sha256` over the raw body. A bad or missing signature gets `401`, and a missing secret throws, so nothing is accepted by accident.
- `ShopifyOrder::paymentLink` reads `id`, `name`, `total_price` and `currency` from the order, and sets `maxPayments` to `1`. The idempotency key is `shopify-order-{id}`.
- Keep the link id with your order record, like any other link. When the `payment.paid` webhook arrives, the payment's `paymentLink` is that id, so you know which Shopify order to mark paid (through Shopify's Admin API, which this package does not call).
- Getting the link's `url` to the customer is up to you, for example in the order confirmation email.
- Shopify retries a webhook that does not get a 2xx, and may send the same one twice. The idempotency key makes a repeat safe.

## Payouts and the disbursement balance

Payouts are paid from your disbursement balance. Money from your payments settles into another balance, the available one, so fill the disbursement balance first: a payout it does not cover is refused with `insufficient_balance`. A top-up by bank transfer, in the dashboard, has no fee from us. Or move money from your available balance:

```php
use Zeny\Domain\Errors\ConflictError;
use Zeny\Zeny;

$zeny = new Zeny((string) getenv('ZENY_SECRET_KEY'));

$quote = $zeny->disbursementFundings->quote(['amount' => '500000'])->toArray();
echo $quote['fee']['value'] ?? '', ' ', $quote['total']['value'] ?? ''; // show both before you move the money

if ($quote['covered'] && $quote['total'] !== null) {
    try {
        $move = $zeny->disbursementFundings->create([
            'amount' => ['value' => '500000', 'currency' => 'IDR'], // arrives in full
            'expectedTotal' => ['value' => $quote['total']['value'], 'currency' => 'IDR'],
        ])->toArray();
        echo $move['id']; // bmv_...: spendable by payouts at once
    } catch (ConflictError $e) {
        if ($e->code !== 'disbursement_funding_fee_changed') {
            throw $e;
        }
        echo 'The fee changed, so nothing was moved. Read the quote again.';
    }
}
```

- **A move has a fee,** the same as a withdrawal, taken on top of the amount. Each payout you send later has its own fee.
- **It cannot be moved back** to the available balance or withdrawn to your own account.
- `expectedTotal` is the quote's `total`. When the fee changed since, the call throws `ConflictError` with code `disbursement_funding_fee_changed` and nothing is moved.
- Other refusals: `insufficient_balance` (the available balance does not cover the total), `outstanding_debt` and `payout_not_priced` (contact support).
- A payout pays someone else. To take your own money out, withdraw in the dashboard: an account in your business's name is refused with `own_account_needs_withdrawal`.

## Balance

`balance` reads what you hold. `available` is what you may withdraw, or move to the disbursement balance, now; `disbursement` is what payouts are paid from; `pending` is paid money still settling by the bank or payment channel, and `nextSettlementAt` says when the next part becomes available. `listTransactions` lists every movement of the available money (or, with `balance` set to `disbursement`, of the disbursement balance), newest first: filter by `type` (`settlement`, `payout`, `reversal`, ...), `createdFrom` and `createdTo` (RFC 3339), and page with `limit` (at most 100, default 20) and `cursor` (pass `nextCursor` back while `hasMore` is true; a cursor only works with the filters that made it). A platform reads a sub-business (`biz_...`) with `retrieveForSubBusiness` and `listTransactionsForSubBusiness`.

```php
use Zeny\Zeny;

$zeny = new Zeny((string) getenv('ZENY_SECRET_KEY'));

$balance = $zeny->balance->retrieve()->toArray();
echo $balance['available']['value'] ?? '0'; // what you may withdraw now, e.g. "150000"

// Every movement of the available money, newest first, a page at a time.
$params = ['type' => 'settlement', 'createdFrom' => '2026-12-01T00:00:00Z', 'limit' => 100];
do {
    $page = $zeny->balance->listTransactions($params)->toArray();
    foreach ($page['data'] as $transaction) {
        echo $transaction['id'], ' ', $transaction['amount']['value'] ?? '', PHP_EOL;
    }
    $params['cursor'] = $page['nextCursor'];
} while ($page['hasMore']);

// A platform reads a sub-business the same way.
$client = $zeny->balance->retrieveForSubBusiness('biz_...')->toArray();
$firstPage = $zeny->balance->listTransactionsForSubBusiness('biz_...', ['limit' => 20])->toArray();
```

## Errors

Every failure is a `Zeny\Domain\Errors\ZenyError` subclass (`InvalidRequestError`, `AuthenticationError`, `PermissionError`, `NotFoundError`, `ConflictError`, `IdempotencyError`, `RateLimitError`, `OverloadedError`, `ProviderUnavailableError`, `ApiError`, `ConnectionError`, `SignatureVerificationError`). Branch on `$e->code`, which is stable, keep a default branch because new codes appear, and log `$e->requestId` so support can find the request. Invalid arguments (a malformed key, a bad option) throw `InvalidArgumentException` before any request.

```php
use Illuminate\Support\Facades\Log;
use Zeny\Domain\Errors\ZenyError;
use Zeny\Laravel\Facades\Zeny;

try {
    Zeny::payments()->create([
        'reference' => 'order-1042',
        'amount' => ['value' => '150000', 'currency' => 'IDR'],
    ]);
} catch (ZenyError $e) {
    Log::error("Payment API error {$e->code}", ['requestId' => $e->requestId]); // quote requestId to support
    switch ($e->code) {
        case 'duplicate_reference':
            // The order already has a payment; read it instead of creating another.
            break;
        case 'amount_above_limit':
            // Not retryable: ask the payer for a smaller amount.
            break;
        case 'rate_limited':
            // The SDK already retried; back off before trying again.
            break;
        default:
            // New codes can appear. Log them and show a generic message.
            break;
    }
}
```

## Idempotency and retries

Every POST sends an `Idempotency-Key`. The SDK generates one for you and reuses it on each automatic retry, so a retried request never runs twice. It retries transient failures (429, 5xx, timeouts, dropped connections) up to `maxRetries` times, 2 by default, with backoff, and honours `Retry-After`.

Pass your own key with `RequestOptions` to make a retry safe across restarts, for example from your order id:

```php
use Zeny\Domain\RequestOptions;
use Zeny\Laravel\Facades\Zeny;

// Your own key: derive it from the order so a restarted worker repeats the same intent.
$payment = Zeny::payments()->create(
    ['reference' => 'order-123', 'amount' => ['value' => '150000', 'currency' => 'IDR']],
    new RequestOptions(idempotencyKey: 'order-123:create'),
);

echo $payment->toArray()['id'];
```

When a call still fails and you retry it yourself, reuse `$e->idempotencyKey`: a fresh key could charge twice. A `ConnectionError` means the outcome is unknown, so this is the case that matters.

```php
use Zeny\Domain\Errors\ConnectionError;
use Zeny\Domain\RequestOptions;
use Zeny\Laravel\Facades\Zeny;

$params = ['reference' => 'order-124', 'amount' => ['value' => '150000', 'currency' => 'IDR']];

try {
    Zeny::payments()->create($params);
} catch (ConnectionError $e) {
    // Without the original key a retry would get a fresh one, so give up instead.
    if ($e->idempotencyKey === null) {
        throw $e;
    }
    // The outcome is unknown. Reusing the failed call's key cannot double-charge:
    // if the first request went through, you get that payment back.
    Zeny::payments()->create($params, new RequestOptions(idempotencyKey: $e->idempotencyKey));
}
```

## Environments and `baseUrl`

The key prefix picks the environment: `sk_test_` talks to Sandbox, `sk_live_` to Production. A Sandbox key is refused in Production and the other way round. Keep keys in configuration, not code. A white-label brand has its own host: set `ZENY_BASE_URL`, or `baseUrl` when you build the client yourself. `timeoutMs` (default 30000), `maxRetries` (default 2) and `httpClient` (any PSR-18 client; the default is Guzzle with redirects off) are the other options. A custom `httpClient` owns its timeout, so it cannot be combined with `timeoutMs`.

```php
use Zeny\Zeny;

// A white-label brand has its own host; the key prefix still picks Sandbox or Production.
$brandClient = new Zeny((string) getenv('ZENY_SECRET_KEY'), [
    'baseUrl' => 'https://api.brand.example',
    'timeoutMs' => 15000,
    'maxRetries' => 3,
]);
```

## Differences from the Node SDK

- Results are `ZenyObject`s with `->lastResponse`, because PHP has no hidden properties; `json_encode` still gives the body only.
- Types are PHPStan array shapes generated from the OpenAPI contract, reached through `toArray()`.
- The HTTP client is any PSR-18 client instead of `fetch`. A client you pass in owns its own timeout and redirect policy.
- `constructEvent` is synchronous.
- Shopify order support (`ShopifyOrder`, `VerifyShopifyWebhook`, the `zeny.shopify` middleware) exists only in this package.
