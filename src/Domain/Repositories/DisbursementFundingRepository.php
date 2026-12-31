<?php

declare(strict_types=1);

namespace Zeny\Domain\Repositories;

use Zeny\Domain\RequestOptions;
use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;

/**
 * Fill the disbursement balance, which payouts are paid from, with money from
 * the available balance. A move has a fee, is booked at once and cannot be
 * moved back.
 *
 * @phpstan-import-type DisbursementFunding from MerchantV1
 * @phpstan-import-type DisbursementFundingQuote from MerchantV1
 * @phpstan-import-type CreateDisbursementFundingParams from MerchantV1
 */
interface DisbursementFundingRepository
{
    /**
     * Prices a move without booking it. Show its `fee` and `total` before you
     * move the money.
     *
     * @param  array{amount: string}  $params  what must arrive, in IDR
     * @return ZenyObject<DisbursementFundingQuote>
     */
    public function quote(array $params): ZenyObject;

    /**
     * Moves the money. `expectedTotal` is the quote's `total`; a fee that
     * changed since is refused.
     *
     * @param  CreateDisbursementFundingParams  $params
     * @return ZenyObject<DisbursementFunding>
     */
    public function create(array $params, ?RequestOptions $options = null): ZenyObject;
}
