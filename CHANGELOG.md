# Changelog

## Unreleased

- The Merchant API's create-refund route (`POST /api/merchant/v1/payments/{paymentId}/refunds`) now needs three fields: `note` (Markdown text, 1 to 5,000 characters), `proofFileName` and `proofFile` (a PNG, JPEG or PDF of at most 2.5 MiB, as base64). This package has no refund route, so its API and code do not change; if you call that route yourself with Laravel's HTTP client, send the three fields.
- New error codes on that route: `refund_method_not_international` (409), `refund_note_required` (400), `file_type_not_allowed` (400) and `file_too_large` (400); a missing field is `field_required` (400). A QRIS, virtual account, e-wallet or crypto payment that used to answer `409 payment_not_refundable` now answers `409 refund_method_not_international`. The refund object and the `refund.*` webhooks are unchanged.
- Contract snapshot refreshed: `paypal` is no longer a payment method type, the current client consent text version is `2026-12-09`, and the payout and sub-business payout account routes describe the `platform_holder_not_allowed` refusal and the platform's own accounts. The generated types do not change.

## 1.3.0

- `paymentLinks()->create` takes `reference`, your own order number, unique in your project. Every payment through the link carries it back as `paymentLinkReference`. Reusing one fails with `ConflictError` code `duplicate_reference`, and `$e->details[0]['id']` names the link that already has it.
- New `paymentLinks()->search(['query' => ...])` finds links by part of their name, a whole order number or a whole `pl_` id. New type `SearchPaymentLinksParams`. A class of yours that implements `PaymentLinkRepository` needs a `search` method.
- An error detail gains `id`: the public id of an existing object the item points at, or `null`.
- Breaking: `paymentLinks()->create` no longer takes `feeBearer` or `platformFee`. No payment adds a fee on top of its price any more; the API refuses both fields. A link still reads them when it was made before.
- `constructEvent` accepts `sub_business.verified`, `sub_business.rejected` and `sub_business.action_required`, and the contract snapshot has the sub-business verification routes (types only, no client methods).
- Contract snapshot refreshed: links also carry `checkoutTemplate`, `support`, `source` and `invoice`, `list` takes `source`, and payments carry `feeBearer`.

## 1.2.0

- Shopify orders: the `zeny.shopify` middleware (`VerifyShopifyWebhook`) checks `X-Shopify-Hmac-Sha256`, and `ShopifyOrder::paymentLink` turns an `orders/create` payload into a single-use payment link with an idempotency key from the order id. New config `shopify_webhook_secret` (`SHOPIFY_WEBHOOK_SECRET`). This package only; the Node SDK has no equivalent.

## 1.1.0

- `paymentLinks()->create` takes `feeBearer` (`merchant` or `payer`) and `platformFee` (`amount` or `rate`), and the returned link carries both. Both are behind flags until go-live: while off, setting one fails with `InvalidRequestError` code `feature_unavailable`.
- Contract snapshot refreshed. The generated types now cover balance, balance transactions, customers, invoices, plans, subscriptions, refunds and settlements, and `constructEvent` accepts the new webhook types: `refund.*`, `invoice.*`, `subscription.*` and `webhook.test`/`webhook.signature_check`. No client methods are added for these yet, and nothing existing is renamed or removed.
- A card payment method now carries `wallet` (`apple_pay`, `google_pay`, `link`, or empty), so `card` is no longer sent as an empty JSON object.
- The combined `ZenyEvent` alias is now too large for PHPStan to keep as shapes, so `$event['type']` no longer narrows `$event['data']` under static analysis. The runtime is unaffected; the per-family aliases still narrow.

## 1.0.0

- `Zeny` client for the Merchant API v1: payment links (create, retrieve, list, close, reopen, cancel), payments (create, retrieve, attempts), payouts (create, retrieve, cancel), disputes (list, retrieve) and Sandbox test funds.
- Results are read-only `ZenyObject`s with `lastResponse`; `toArray()` returns PHPStan array shapes generated from the API contract. Amounts are decimal strings.
- Automatic `Idempotency-Key`, reused across retries; `$e->idempotencyKey` for safe manual retries.
- Retries with backoff for transient failures, per-request timeout, `Retry-After` support.
- Typed error classes with a stable `code` and `requestId`.
- `constructEvent` webhook verification (HMAC-SHA256, timestamp tolerance) with typed events.
- Laravel 12 and 13: service provider with `config/zeny.php`, `Zeny` facade, and the `zeny.webhook` middleware with `VerifyZenyWebhook::event()`.
- Sandbox or Production chosen by the key prefix; `baseUrl` for white-label brands; any PSR-18 HTTP client.
