<?php

declare(strict_types=1);

namespace Zeny\Infrastructure\Repositories;

use Zeny\Domain\Repositories\DisbursementFundingRepository;
use Zeny\Domain\RequestOptions;
use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;
use Zeny\Infrastructure\Http\HttpTransport;

/**
 * DisbursementFundingRepository over the Merchant API.
 *
 * @phpstan-import-type DisbursementFunding from MerchantV1
 * @phpstan-import-type DisbursementFundingQuote from MerchantV1
 */
final class HttpDisbursementFundingRepository implements DisbursementFundingRepository
{
    public function __construct(private readonly HttpTransport $transport) {}

    public function quote(array $params): ZenyObject
    {
        /** @var ZenyObject<DisbursementFundingQuote> $quote */
        $quote = Calls::get($this->transport, Routes::DISBURSEMENT_FUNDING_QUOTE, $params);

        return $quote;
    }

    public function create(array $params, ?RequestOptions $options = null): ZenyObject
    {
        /** @var ZenyObject<DisbursementFunding> $funding */
        $funding = Calls::post($this->transport, Routes::DISBURSEMENT_FUNDINGS, $params, $options);

        return $funding;
    }
}
