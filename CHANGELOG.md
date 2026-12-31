# Changelog

## Unreleased

- **Payouts are paid from the disbursement balance.** Payments settle into `available`; a payout takes the new `disbursement` balance and is refused with `insufficient_balance` until you fill it, with a top-up or a move.
- New `disbursementFundings()`: `quote(['amount' => ...])` prices a move from the available balance and `create(['amount' => ..., 'expectedTotal' => ...], $options)` books it. A move costs the same as a withdrawal and cannot be moved back. New refusals: `disbursement_funding_fee_changed` and `payout_not_priced`.
- `balance()->retrieve()` reads `disbursement`; `listTransactions` takes `balance` (`available` or `disbursement`), and a transaction carries `fee`. A fake of `ZenyApi` in your tests needs a `disbursementFundings` method.

## 1.7.0

- `paymentLinks()->create` takes `items`: products from your dashboard with a quantity each. The link costs their total and the payer sees each one; the link reads them back in `items`. Optional: a link without them works as before. New refusals: `items_total_mismatch`, `product_archived` and `product_not_found`.
- Breaking: `ownQris()` is gone, with its types. The API no longer takes a request for a QRIS in your own name (`/own-qris` and `/sub-businesses/{id}/own-qris` answer `404`); QRIS payments run on the shared QRIS as before.
- Docs: a payment link may be priced in `USD`, `MYR` or `SGD` (`amount.currency`); the payer's card is charged exactly that and you receive rupiah. No code change: the package already sends any currency.

## 1.6.0

- New `balance()`: `retrieve()` reads your balance (`available`, `pending` and its parts, `reserved`, `nextSettlementAt`, crypto) and `listTransactions($params)` a page of its movements, newest first (`type`, `createdFrom`, `createdTo`, `limit`, `cursor`).
- For a platform: `retrieveForSubBusiness($id)` and `listTransactionsForSubBusiness($id, $params)` read one of your sub-businesses' balance with your own key.
- Contract snapshot: a verification may read `reverification_required` and an own-QRIS request `revoked`; accept a status you do not know yet.
- Contract snapshot: a payment's settlement status may read `awaiting_funds` (the payment channel has settled it and the money is on its way to the bank; no `dueAt` yet, not withdrawable), and the balance gains `awaitingFunds`, the part of `pending` in that state. Types only; accept a status you do not know yet.

## 1.5.0

- New `ownQris()`: ask for a QRIS in your business's own name. `retrieve()` reads where you stand (`ask` names the details to send, `consentVersion` the notice to agree to) and `request()` asks with them; our staff check every request before it goes on.
- For a platform: `retrieveForSubBusiness($id)` and `requestForSubBusiness($id, $params)`. Send your managed client's own consent record as `consent`, or, for an owned account (your own outlet, asking on your verification), your `consentVersion`.
- A request may be refused with `own_qris_tax_card_required` (add the tax card photo on the dashboard first) or `own_qris_papers_in_use` (another request on the same business details is still being checked).

## 1.4.0

- Partial refunds in the contract snapshot: a refund gains `requestedCharge` (what you asked for, set only when staff lowered the refund below it), and the create-refund request takes `amount`, `note` and a proof file. Types only: the package has no refund methods yet.
- A sub-business gains `kind` (`managed` for a client account, `owned` for the platform's own account); accept a value you do not know yet.
- Breaking for types only: a payment attempt no longer has `uniqueCode`; the API stopped sending it.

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
