<?php

// generated — do not edit
// Source: openapi/merchant.v1.json (composer generate)

declare(strict_types=1);

namespace Zeny\Generated;

/**
 * PHPStan shapes of the Merchant API v1 contract.
 *
 * @phpstan-type S_Error array{
 *     type: string,
 *     code: string,
 *     message: string,
 *     param: string|null,
 *     details: list<S_ErrorDetail>,
 *     requestId: string|null,
 * }
 * @phpstan-type S_ErrorDetail array{
 *     param: string|null,
 *     code: string,
 *     message: string,
 *     id: string|null,
 * }
 * @phpstan-type S_merchant_balance_v1_Balance array{
 *     object: string,
 *     available: S_type_v1_Money|null,
 *     pending: S_type_v1_Money|null,
 *     reserved: S_type_v1_Money|null,
 *     nextSettlementAt: string|null,
 *     crypto: list<S_merchant_balance_v1_CryptoBalance>,
 *     processing: S_type_v1_Money|null,
 *     pendingIsCeiling: bool,
 *     awaitingFunds: S_type_v1_Money|null,
 *     disbursement: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_balance_v1_BalanceTransaction array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     amount: S_type_v1_Money|null,
 *     balanceAfter: S_type_v1_Money|null,
 *     sourceId: string,
 *     description: string,
 *     createdAt: string|null,
 *     fee: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_balance_v1_CreateTestFundsRequest array{
 *     amount: S_type_v1_MoneyInput,
 * }
 * @phpstan-type S_merchant_balance_v1_CryptoBalance array{
 *     available: S_type_v1_Money|null,
 *     reserved: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_balance_v1_ListBalanceTransactionsResponse array{
 *     object: string,
 *     data: list<S_merchant_balance_v1_BalanceTransaction>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_balance_v1_TestFunds array{
 *     id: string,
 *     object: string,
 *     amount: S_type_v1_Money|null,
 *     createdAt: string|null,
 * }
 * @phpstan-type S_merchant_billing_v1_CreateCustomerRequest array{
 *     reference?: string,
 *     name?: string,
 *     email: string,
 *     phone?: string,
 * }
 * @phpstan-type S_merchant_billing_v1_CreatePlanRequest array{
 *     name: string,
 *     amount: S_type_v1_MoneyInput,
 *     interval?: 'day'|'week'|'month'|'year',
 *     intervalCount?: int,
 *     trialDays?: int,
 * }
 * @phpstan-type S_merchant_billing_v1_CreateSubscriptionRequest array{
 *     customerId?: string,
 *     planId?: string,
 *     collectionMode?: 'send_invoice'|'charge_automatically',
 *     billingStartsAt?: string,
 * }
 * @phpstan-type S_merchant_billing_v1_Customer array{
 *     id: string,
 *     object: string,
 *     reference: string,
 *     name: string,
 *     email: string,
 *     phone: string,
 *     erasedAt: string|null,
 *     createdAt: string|null,
 *     updatedAt: string|null,
 * }
 * @phpstan-type S_merchant_billing_v1_Invoice array{
 *     id: string,
 *     object: string,
 *     subscriptionId: string,
 *     paymentId: string,
 *     amount: S_type_v1_Money|null,
 *     status: string,
 *     periodStart: string|null,
 *     periodEnd: string|null,
 *     closesAt: string|null,
 *     url: string,
 *     attemptCount: int,
 *     nextAttemptAt: string|null,
 *     paidAt: string|null,
 *     closedAt: string|null,
 *     createdAt: string|null,
 *     updatedAt: string|null,
 *     lastDecline: string,
 * }
 * @phpstan-type S_merchant_billing_v1_InvoiceEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_billing_v1_InvoiceEvent_Data,
 * }
 * @phpstan-type S_merchant_billing_v1_InvoiceEvent_Data array{
 *     object: S_merchant_billing_v1_Invoice,
 * }
 * @phpstan-type S_merchant_billing_v1_ListCustomersResponse array{
 *     object: string,
 *     data: list<S_merchant_billing_v1_Customer>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_billing_v1_ListInvoicesResponse array{
 *     object: string,
 *     data: list<S_merchant_billing_v1_Invoice>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_billing_v1_ListPlansResponse array{
 *     object: string,
 *     data: list<S_merchant_billing_v1_Plan>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_billing_v1_ListSubscriptionsResponse array{
 *     object: string,
 *     data: list<S_merchant_billing_v1_Subscription>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_billing_v1_Plan array{
 *     id: string,
 *     object: string,
 *     name: string,
 *     amount: S_type_v1_Money|null,
 *     interval: string,
 *     intervalCount: int,
 *     trialDays: int,
 *     status: string,
 *     createdAt: string|null,
 *     updatedAt: string|null,
 * }
 * @phpstan-type S_merchant_billing_v1_Subscription array{
 *     id: string,
 *     object: string,
 *     customerId: string,
 *     planId: string,
 *     collectionMode: string,
 *     status: string,
 *     trialEnd: string|null,
 *     currentPeriodStart: string|null,
 *     currentPeriodEnd: string|null,
 *     cancelAtPeriodEnd: bool,
 *     cancelRequestedAt: string|null,
 *     endedAt: string|null,
 *     latestInvoice: S_merchant_billing_v1_Invoice|null,
 *     createdAt: string|null,
 *     updatedAt: string|null,
 * }
 * @phpstan-type S_merchant_billing_v1_SubscriptionEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_billing_v1_SubscriptionEvent_Data,
 * }
 * @phpstan-type S_merchant_billing_v1_SubscriptionEvent_Data array{
 *     object: S_merchant_billing_v1_Subscription,
 * }
 * @phpstan-type S_merchant_business_v1_CreateSubBusinessRequest array{
 *     name?: string,
 *     category?: string,
 * }
 * @phpstan-type S_merchant_business_v1_ListSubBusinessesResponse array{
 *     object: string,
 *     data: list<S_merchant_business_v1_SubBusiness>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_business_v1_ListVerificationMerchantCategoriesResponse array{
 *     object: string,
 *     data: list<S_merchant_business_v1_VerificationMerchantCategory>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_business_v1_ListVerificationRegionsResponse array{
 *     object: string,
 *     data: list<S_merchant_business_v1_VerificationRegion>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusiness array{
 *     id: string,
 *     object: string,
 *     merchantNumber: string,
 *     name: string,
 *     entityType: string,
 *     status: string,
 *     createdAt: string|null,
 *     kind: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessApiKey array{
 *     id: string,
 *     object: string,
 *     name: string,
 *     subBusinessId: string,
 *     projectId: string,
 *     mode: string,
 *     prefix: string,
 *     secret: string,
 *     createdAt: string|null,
 *     revokedAt: string|null,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessClientConsent array{
 *     acceptedAt: string,
 *     ip?: string,
 *     termsVersion?: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_business_v1_SubBusinessEvent_Data,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessEvent_Data array{
 *     object: S_merchant_business_v1_SubBusiness,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessPayoutAccount array{
 *     id: string,
 *     object: string,
 *     bankCode: string,
 *     accountNumberLast4: string,
 *     holderName: string,
 *     createdAt: string|null,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerification array{
 *     object: string,
 *     status: string,
 *     tier: string,
 *     submission: S_merchant_business_v1_SubBusinessVerificationSubmission|null,
 *     lastAttempt: S_merchant_business_v1_SubBusinessVerificationSubmission|null,
 *     draft: S_merchant_business_v1_SubBusinessVerificationDraft|null,
 *     completeness: S_merchant_business_v1_SubBusinessVerificationCompleteness|null,
 *     reverificationDueAt: string|null,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationCheck array{
 *     kind: string,
 *     outcome: string,
 *     detail: string,
 *     score: string,
 *     checkedAt: string|null,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationCompleteness array{
 *     done: int,
 *     total: int,
 *     percent: int,
 *     missing: list<S_merchant_business_v1_SubBusinessVerificationMissingItem>,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationDocument array{
 *     id: string,
 *     kind: string,
 *     personId: string,
 *     contentType: string,
 *     sizeBytes: int,
 *     uploadedAt: string|null,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationDraft array{
 *     businessName: string,
 *     category: string,
 *     updatedAt: string|null,
 *     people: list<S_merchant_business_v1_SubBusinessVerificationPerson>,
 *     documents: list<S_merchant_business_v1_SubBusinessVerificationDocument>,
 *     requirements: list<S_merchant_business_v1_SubBusinessVerificationRequirement>,
 *     missing: list<S_merchant_business_v1_SubBusinessVerificationMissingItem>,
 *     businessUrl: string,
 *     country: string,
 *     registrationNumber: string,
 *     wizard: S_merchant_business_v1_SubBusinessVerificationWizard|null,
 *     shareholders: list<S_merchant_business_v1_SubBusinessVerificationShareholder>,
 *     industry: string,
 *     productDescription: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationMissingItem array{
 *     kind: string,
 *     role: string,
 *     personId: string,
 *     field: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationPapers array{
 *     licenseNumber: string,
 *     taxNumberSaved: bool,
 *     incorporatedOn: string,
 *     incorporationPlace: string,
 *     registeredAddressLine: string,
 *     registeredCity: string,
 *     registeredPostalCode: string,
 *     registeredRegionCode: string,
 *     registeredRegionName: string,
 *     merchantCategoryCode: string,
 *     merchantCategoryName: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationPerson array{
 *     id: string,
 *     name: string,
 *     role: string,
 *     ownershipPct: string,
 *     idType: string,
 *     nationality: string,
 *     aliases: string,
 *     phone: string,
 *     ownerBasis: list<string>,
 *     personId: string,
 *     papersSaved: bool,
 *     birthPlace: string,
 *     sex: string,
 *     occupation: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationRequirement array{
 *     kind: string,
 *     roles: list<string>,
 *     optional: bool,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationReturnedItem array{
 *     kind: string,
 *     personId: string,
 *     personName: string,
 *     personRole: string,
 *     missing: bool,
 *     reason: string,
 *     note: string,
 *     personIdType: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationShareholder array{
 *     id: string,
 *     name: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationSubmission array{
 *     status: string,
 *     businessName: string,
 *     category: string,
 *     submittedAt: string|null,
 *     decidedAt: string|null,
 *     reviewerNote: string,
 *     failure: S_type_v1_Failure|null,
 *     checks: list<S_merchant_business_v1_SubBusinessVerificationCheck>,
 *     returned: list<S_merchant_business_v1_SubBusinessVerificationReturnedItem>,
 *     businessUrl: string,
 * }
 * @phpstan-type S_merchant_business_v1_SubBusinessVerificationWizard array{
 *     legalForm: string,
 *     tradeName: string,
 *     businessPhone: string,
 *     industry: string,
 *     productDescription: string,
 *     opsCountry: string,
 *     opsAddressLine: string,
 *     opsCity: string,
 *     opsPostalCode: string,
 *     representativeId: string,
 *     payoutAccountId: string,
 *     papers: S_merchant_business_v1_SubBusinessVerificationPapers|null,
 * }
 * @phpstan-type S_merchant_business_v1_VerificationMerchantCategory array{
 *     object: string,
 *     code: string,
 *     name: string,
 * }
 * @phpstan-type S_merchant_business_v1_VerificationRegion array{
 *     object: string,
 *     code: string,
 *     village: string,
 *     district: string,
 *     city: string,
 *     province: string,
 * }
 * @phpstan-type S_merchant_payment_v1_CardMethod array{
 *     wallet: string,
 * }
 * @phpstan-type S_merchant_payment_v1_CreatePaymentLinkItem array{
 *     productId?: string,
 *     quantity?: int,
 * }
 * @phpstan-type S_merchant_payment_v1_CreatePaymentLinkRequest array{
 *     name: string,
 *     amount?: S_type_v1_MoneyInput,
 *     instruments?: list<string>,
 *     successRedirectUrl?: string,
 *     expiresAt?: string,
 *     description?: string,
 *     maxPayments?: int,
 *     requiredPayerFields?: list<'name'|'email'|'phone'>,
 *     expiredRedirectUrl?: string,
 *     checkoutTemplate?: ''|'classic'|'express'|'support',
 *     support?: S_merchant_payment_v1_CreatePaymentLinkSupport,
 *     reference?: string,
 *     customFields?: list<S_merchant_payment_v1_PaymentLinkCustomFieldInput>,
 *     items?: list<S_merchant_payment_v1_CreatePaymentLinkItem>,
 * }
 * @phpstan-type S_merchant_payment_v1_CreatePaymentLinkSupport array{
 *     presets?: list<S_merchant_payment_v1_PaymentLinkSupportPresetInput>,
 *     minAmount: S_type_v1_MoneyInput,
 *     messageMaxLength?: int,
 * }
 * @phpstan-type S_merchant_payment_v1_CreatePaymentRequest array{
 *     reference: string,
 *     amount: S_type_v1_MoneyInput,
 *     description?: string,
 *     payer?: S_merchant_payment_v1_PayerInput,
 *     metadata?: array<string, string>,
 *     expiresAt?: string,
 * }
 * @phpstan-type S_merchant_payment_v1_Dispute array{
 *     id: string,
 *     object: string,
 *     payment: string,
 *     type: string,
 *     status: string,
 *     amount: S_type_v1_Money|null,
 *     frozenAmount: S_type_v1_Money|null,
 *     shortfallAmount: S_type_v1_Money|null,
 *     openedAt: string|null,
 *     resolvedAt: string|null,
 * }
 * @phpstan-type S_merchant_payment_v1_DisputeEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_DisputeEvent_Data,
 * }
 * @phpstan-type S_merchant_payment_v1_DisputeEvent_Data array{
 *     object: S_merchant_payment_v1_Dispute,
 * }
 * @phpstan-type S_merchant_payment_v1_DisputeSummary array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     status: string,
 *     amount: S_type_v1_Money|null,
 *     openedAt: string|null,
 *     resolvedAt: string|null,
 * }
 * @phpstan-type S_merchant_payment_v1_EwalletMethod array{
 *     provider: string,
 * }
 * @phpstan-type S_merchant_payment_v1_Fee array{
 *     type: string,
 *     amount: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payment_v1_Instrument array{
 *     object: string,
 *     code: string,
 *     name: string,
 *     methodType: string,
 *     fee: S_merchant_payment_v1_InstrumentFee|null,
 * }
 * @phpstan-type S_merchant_payment_v1_InstrumentFee array{
 *     fixed: S_type_v1_Money|null,
 *     rate: string,
 *     minimum: S_type_v1_Money|null,
 *     maximum: S_type_v1_Money|null,
 *     taxMode: string,
 *     tierBasis: string,
 *     tiers: list<S_merchant_payment_v1_InstrumentFeeTier>,
 *     currentTier: int,
 *     monthToDate: string,
 * }
 * @phpstan-type S_merchant_payment_v1_InstrumentFeeTier array{
 *     threshold: string,
 *     fixed: S_type_v1_Money|null,
 *     rate: string,
 *     minimum: S_type_v1_Money|null,
 *     maximum: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payment_v1_ListDisputesResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_Dispute>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_ListInstrumentsResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_Instrument>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_ListPaymentLinksResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_PaymentLink>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_ListPaymentsResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_Payment>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_ListRefundsResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_Refund>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_ListSettlementsResponse array{
 *     object: string,
 *     data: list<S_merchant_payment_v1_SettlementRun>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payment_v1_Payer array{
 *     name: string,
 *     email: string,
 *     phone: string,
 *     message: string,
 *     customFields: list<S_merchant_payment_v1_PayerCustomField>,
 * }
 * @phpstan-type S_merchant_payment_v1_PayerCustomField array{
 *     key: string,
 *     label: string,
 *     value: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PayerCustomFieldInput array{
 *     key?: string,
 *     label?: string,
 *     value?: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PayerInput array{
 *     name?: string,
 *     email?: string,
 *     phone?: string,
 *     message?: string,
 *     customFields?: list<S_merchant_payment_v1_PayerCustomFieldInput>,
 * }
 * @phpstan-type S_merchant_payment_v1_Payment array{
 *     id: string,
 *     object: string,
 *     reference: string,
 *     amount: S_type_v1_Money|null,
 *     amountReceived: S_type_v1_Money|null,
 *     amountRefunded: S_type_v1_Money|null,
 *     status: string,
 *     captureMethod: string,
 *     description: string,
 *     payer: S_merchant_payment_v1_Payer|null,
 *     metadata: array<string, string>,
 *     latestAttempt: S_merchant_payment_v1_PaymentAttempt|null,
 *     fees: list<S_merchant_payment_v1_Fee>,
 *     net: S_type_v1_Money|null,
 *     settlement: S_merchant_payment_v1_Settlement|null,
 *     disputes: list<S_merchant_payment_v1_DisputeSummary>,
 *     paymentLink: string,
 *     createdAt: string|null,
 *     paidAt: string|null,
 *     expiresAt: string|null,
 *     platformFee: S_type_v1_Money|null,
 *     feeBearer: string,
 *     paymentLinkReference: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentAttempt array{
 *     id: string,
 *     object: string,
 *     payment: string,
 *     status: string,
 *     paymentMethod: S_merchant_payment_v1_PaymentMethod|null,
 *     charge: S_type_v1_Money|null,
 *     nextAction: S_type_v1_NextAction|null,
 *     failure: S_type_v1_Failure|null,
 *     createdAt: string|null,
 *     expiresAt: string|null,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentAttemptEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_PaymentAttemptEvent_Data,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentAttemptEvent_Data array{
 *     object: S_merchant_payment_v1_PaymentAttempt,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_PaymentEvent_Data,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentEvent_Data array{
 *     object: S_merchant_payment_v1_Payment,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLink array{
 *     id: string,
 *     object: string,
 *     name: string,
 *     amount: S_type_v1_Money|null,
 *     status: string,
 *     instruments: list<string>,
 *     successRedirectUrl: string,
 *     url: string,
 *     paidCount: int,
 *     createdAt: string|null,
 *     expiresAt: string|null,
 *     description: string,
 *     maxPayments: int,
 *     requiredPayerFields: list<string>,
 *     expiredRedirectUrl: string,
 *     feeBearer: string,
 *     platformFee: S_merchant_payment_v1_PaymentLinkPlatformFee|null,
 *     checkoutTemplate: string,
 *     support: S_merchant_payment_v1_PaymentLinkSupport|null,
 *     source: string,
 *     invoice: S_merchant_payment_v1_PaymentLinkInvoice|null,
 *     reference: string,
 *     customFields: list<S_merchant_payment_v1_PaymentLinkCustomField>,
 *     items: list<S_merchant_payment_v1_PaymentLinkItem>,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkCustomField array{
 *     key: string,
 *     label: string,
 *     type: string,
 *     required: bool,
 *     options: list<string>,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkCustomFieldInput array{
 *     key?: string,
 *     label: string,
 *     type?: 'text'|'numeric'|'dropdown',
 *     required?: bool,
 *     options?: list<string>,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkInvoice array{
 *     id: string,
 *     subscriptionId: string,
 *     status: string,
 *     periodStart: string|null,
 *     periodEnd: string|null,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkItem array{
 *     name: string,
 *     quantity: int,
 *     unitPrice: S_type_v1_Money|null,
 *     amount: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkPlatformFee array{
 *     amount: S_type_v1_Money|null,
 *     rate: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkSupport array{
 *     presets: list<S_merchant_payment_v1_PaymentLinkSupportPreset>,
 *     minAmount: S_type_v1_Money|null,
 *     messageMaxLength: int,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkSupportPreset array{
 *     amount: S_type_v1_Money|null,
 *     label: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentLinkSupportPresetInput array{
 *     amount: S_type_v1_MoneyInput,
 *     label?: string,
 * }
 * @phpstan-type S_merchant_payment_v1_PaymentMethod array{
 *     type: string,
 *     instrument: string,
 *     va: S_merchant_payment_v1_VaMethod|null,
 *     qris: S_merchant_payment_v1_QrisMethod|null,
 *     ewallet: S_merchant_payment_v1_EwalletMethod|null,
 *     card: S_merchant_payment_v1_CardMethod|null,
 * }
 * @phpstan-type S_merchant_payment_v1_QrisMethod array<string, mixed>
 * @phpstan-type S_merchant_payment_v1_Refund array{
 *     id: string,
 *     object: string,
 *     payment: string,
 *     amount: S_type_v1_Money|null,
 *     reason: string,
 *     status: string,
 *     rejectionReason: string,
 *     createdAt: string|null,
 *     resolvedAt: string|null,
 *     charge: S_type_v1_Money|null,
 *     requestedCharge: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payment_v1_RefundEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_RefundEvent_Data,
 * }
 * @phpstan-type S_merchant_payment_v1_RefundEvent_Data array{
 *     object: S_merchant_payment_v1_Refund,
 * }
 * @phpstan-type S_merchant_payment_v1_SearchPaymentLinksRequest array{
 *     query: string,
 *     status?: ''|'active'|'closed'|'expired',
 *     limit?: int,
 *     cursor?: string,
 *     source?: ''|'payment_link'|'subscription_invoice',
 * }
 * @phpstan-type S_merchant_payment_v1_Settlement array{
 *     status: string,
 *     dueAt: string|null,
 *     settledAt: string|null,
 * }
 * @phpstan-type S_merchant_payment_v1_SettlementRun array{
 *     id: string,
 *     object: string,
 *     businessDate: string,
 *     paymentCount: int,
 *     gross: S_type_v1_Money|null,
 *     fees: S_type_v1_Money|null,
 *     net: S_type_v1_Money|null,
 *     disputed: S_type_v1_Money|null,
 *     createdAt: string|null,
 *     fxAdjustment: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payment_v1_VaMethod array{
 *     bank: string,
 * }
 * @phpstan-type S_merchant_payout_v1_BankAccountDestination array{
 *     bank: string,
 *     accountNumberLast4: string,
 * }
 * @phpstan-type S_merchant_payout_v1_CreateDisbursementFundingRequest array{
 *     amount: S_type_v1_MoneyInput,
 *     expectedTotal: S_type_v1_MoneyInput,
 * }
 * @phpstan-type S_merchant_payout_v1_CreatePayoutRequest array{
 *     reference: string,
 *     beneficiary: string,
 *     amount: S_type_v1_MoneyInput,
 *     description?: string,
 * }
 * @phpstan-type S_merchant_payout_v1_Destination array{
 *     type: string,
 *     holderName: string,
 *     bankAccount: S_merchant_payout_v1_BankAccountDestination|null,
 *     ewallet: S_merchant_payout_v1_EwalletDestination|null,
 * }
 * @phpstan-type S_merchant_payout_v1_DisbursementFunding array{
 *     object: string,
 *     id: string,
 *     amount: S_type_v1_Money|null,
 *     fee: S_type_v1_Money|null,
 *     total: S_type_v1_Money|null,
 *     createdAt: string|null,
 * }
 * @phpstan-type S_merchant_payout_v1_DisbursementFundingQuote array{
 *     object: string,
 *     amount: S_type_v1_Money|null,
 *     fee: S_type_v1_Money|null,
 *     total: S_type_v1_Money|null,
 *     available: S_type_v1_Money|null,
 *     covered: bool,
 * }
 * @phpstan-type S_merchant_payout_v1_EwalletDestination array{
 *     provider: string,
 *     accountNumberLast4: string,
 * }
 * @phpstan-type S_merchant_payout_v1_Fee array{
 *     type: string,
 *     amount: S_type_v1_Money|null,
 * }
 * @phpstan-type S_merchant_payout_v1_ListPayoutsResponse array{
 *     object: string,
 *     data: list<S_merchant_payout_v1_Payout>,
 *     hasMore: bool,
 *     nextCursor: string,
 * }
 * @phpstan-type S_merchant_payout_v1_Payout array{
 *     id: string,
 *     object: string,
 *     reference: string,
 *     amount: S_type_v1_Money|null,
 *     fees: list<S_merchant_payout_v1_Fee>,
 *     net: S_type_v1_Money|null,
 *     debit: S_type_v1_Money|null,
 *     beneficiary: string,
 *     destination: S_merchant_payout_v1_Destination|null,
 *     status: string,
 *     failure: S_type_v1_Failure|null,
 *     description: string,
 *     createdAt: string|null,
 *     paidAt: string|null,
 *     type: string,
 * }
 * @phpstan-type S_merchant_payout_v1_PayoutEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payout_v1_PayoutEvent_Data,
 * }
 * @phpstan-type S_merchant_payout_v1_PayoutEvent_Data array{
 *     object: S_merchant_payout_v1_Payout,
 * }
 * @phpstan-type S_merchant_webhook_v1_WebhookEndpoint array{
 *     id: string,
 *     object: string,
 *     url: string,
 * }
 * @phpstan-type S_merchant_webhook_v1_WebhookTestEvent array{
 *     id: string,
 *     object: string,
 *     type: string,
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_webhook_v1_WebhookTestEvent_Data,
 * }
 * @phpstan-type S_merchant_webhook_v1_WebhookTestEvent_Data array{
 *     object: S_merchant_webhook_v1_WebhookEndpoint,
 * }
 * @phpstan-type S_type_v1_DisplayPaymentCode array{
 *     store: string,
 *     code: string,
 * }
 * @phpstan-type S_type_v1_DisplayQr array{
 *     data: string,
 *     imageUrl: string,
 *     instructionsUrl: string,
 * }
 * @phpstan-type S_type_v1_DisplayVa array{
 *     bank: string,
 *     number: string,
 *     billerCode: string,
 * }
 * @phpstan-type S_type_v1_Failure array{
 *     code: string,
 *     message: string,
 * }
 * @phpstan-type S_type_v1_Money array{
 *     value: string,
 *     currency: string,
 * }
 * @phpstan-type S_type_v1_MoneyInput array{
 *     value?: string,
 *     currency?: string,
 * }
 * @phpstan-type S_type_v1_NextAction array{
 *     type: string,
 *     displayVa: S_type_v1_DisplayVa|null,
 *     displayQr: S_type_v1_DisplayQr|null,
 *     redirect: S_type_v1_Redirect|null,
 *     openApp: S_type_v1_OpenApp|null,
 *     displayPaymentCode: S_type_v1_DisplayPaymentCode|null,
 * }
 * @phpstan-type S_type_v1_OpenApp array{
 *     url: string,
 * }
 * @phpstan-type S_type_v1_Redirect array{
 *     url: string,
 * }
 * @phpstan-type Money S_type_v1_Money
 * @phpstan-type Payment S_merchant_payment_v1_Payment
 * @phpstan-type PaymentAttempt S_merchant_payment_v1_PaymentAttempt
 * @phpstan-type PaymentLink S_merchant_payment_v1_PaymentLink
 * @phpstan-type PaymentLinkList S_merchant_payment_v1_ListPaymentLinksResponse
 * @phpstan-type PaymentLinkCustomField S_merchant_payment_v1_PaymentLinkCustomField
 * @phpstan-type PaymentLinkItem S_merchant_payment_v1_PaymentLinkItem
 * @phpstan-type PaymentLinkCustomFieldInput S_merchant_payment_v1_PaymentLinkCustomFieldInput
 * @phpstan-type PayerCustomField S_merchant_payment_v1_PayerCustomField
 * @phpstan-type Payout S_merchant_payout_v1_Payout
 * @phpstan-type Dispute S_merchant_payment_v1_Dispute
 * @phpstan-type DisputeList S_merchant_payment_v1_ListDisputesResponse
 * @phpstan-type TestFunds S_merchant_balance_v1_TestFunds
 * @phpstan-type CreatePaymentParams S_merchant_payment_v1_CreatePaymentRequest
 * @phpstan-type CreatePaymentLinkParams S_merchant_payment_v1_CreatePaymentLinkRequest
 * @phpstan-type SearchPaymentLinksParams S_merchant_payment_v1_SearchPaymentLinksRequest
 * @phpstan-type CreatePayoutParams S_merchant_payout_v1_CreatePayoutRequest
 * @phpstan-type DisbursementFunding S_merchant_payout_v1_DisbursementFunding
 * @phpstan-type DisbursementFundingQuote S_merchant_payout_v1_DisbursementFundingQuote
 * @phpstan-type CreateDisbursementFundingParams S_merchant_payout_v1_CreateDisbursementFundingRequest
 * @phpstan-type CreateTestFundsParams S_merchant_balance_v1_CreateTestFundsRequest
 * @phpstan-type Balance S_merchant_balance_v1_Balance
 * @phpstan-type BalanceTransaction S_merchant_balance_v1_BalanceTransaction
 * @phpstan-type BalanceTransactionList S_merchant_balance_v1_ListBalanceTransactionsResponse
 * @phpstan-type ApiErrorBody S_Error
 * @phpstan-type PaymentEvent S_merchant_payment_v1_PaymentEvent
 * @phpstan-type PaymentAttemptEvent S_merchant_payment_v1_PaymentAttemptEvent
 * @phpstan-type PayoutEvent S_merchant_payout_v1_PayoutEvent
 * @phpstan-type DisputeEvent S_merchant_payment_v1_DisputeEvent
 * @phpstan-type CreatePaymentAttemptParams array{
 *     instrument: string,
 *     returnUrl?: string,
 * }
 * @phpstan-type ListDisputesParams array{
 *     status?: ''|'open'|'won'|'lost',
 *     limit?: int,
 *     cursor?: string,
 * }
 * @phpstan-type ListPaymentLinksParams array{
 *     status?: ''|'active'|'closed'|'expired',
 *     createdFrom?: string,
 *     createdTo?: string,
 *     limit?: int,
 *     cursor?: string,
 *     source?: ''|'payment_link'|'subscription_invoice',
 * }
 * @phpstan-type ListBalanceTransactionsParams array{
 *     limit?: int,
 *     cursor?: string,
 *     type?: ''|'settlement'|'payout'|'reversal'|'dispute_hold'|'dispute_release'|'dispute_loss'|'transfer'|'payment'|'refund'|'conversion'|'test_funds'|'topup'|'adjustment',
 *     createdFrom?: string,
 *     createdTo?: string,
 *     balance?: ''|'available'|'disbursement',
 * }
 * @phpstan-type ZenyEventType 'dispute.closed'|'dispute.opened'|'invoice.created'|'invoice.paid'|'invoice.payment_failed'|'invoice.uncollectible'|'payment.expired'|'payment.paid'|'payment_attempt.failed'|'payout.canceled'|'payout.failed'|'payout.paid'|'payout.rejected'|'refund.failed'|'refund.rejected'|'refund.succeeded'|'sub_business.action_required'|'sub_business.rejected'|'sub_business.verified'|'subscription.activated'|'subscription.canceled'|'subscription.past_due'|'subscription.unpaid'|'webhook.signature_check'|'webhook.test'
 * @phpstan-type ZenyEvent array{
 *     id: string,
 *     object: string,
 *     type: 'dispute.closed'|'dispute.opened',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_DisputeEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'invoice.created'|'invoice.paid'|'invoice.payment_failed'|'invoice.uncollectible',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_billing_v1_InvoiceEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'payment.expired'|'payment.paid',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_PaymentEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'payment_attempt.failed',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_PaymentAttemptEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'payout.canceled'|'payout.failed'|'payout.paid'|'payout.rejected',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payout_v1_PayoutEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'refund.failed'|'refund.rejected'|'refund.succeeded',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_payment_v1_RefundEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'sub_business.action_required'|'sub_business.rejected'|'sub_business.verified',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_business_v1_SubBusinessEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'subscription.activated'|'subscription.canceled'|'subscription.past_due'|'subscription.unpaid',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_billing_v1_SubscriptionEvent_Data,
 * }|array{
 *     id: string,
 *     object: string,
 *     type: 'webhook.signature_check'|'webhook.test',
 *     apiVersion: string,
 *     createdAt: string,
 *     mode: string,
 *     resourceVersion: int,
 *     data: S_merchant_webhook_v1_WebhookTestEvent_Data,
 * }
 */
final class MerchantV1
{
    /** Properties that hold a JSON object with no declared fields (a map or a free-form object). */
    public const OBJECT_FIELDS = ['metadata', 'qris'];
}
