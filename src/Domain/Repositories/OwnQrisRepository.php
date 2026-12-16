<?php

declare(strict_types=1);

namespace Zeny\Domain\Repositories;

use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;

/**
 * Ask for a QRIS in the business's own name. Staff check every request before
 * it goes on to the QRIS issuer. Read first: `ask` names the details to send
 * and `consentVersion` the notice to agree to. Asking twice changes nothing.
 *
 * @phpstan-import-type OwnQris from MerchantV1
 * @phpstan-import-type RequestOwnQrisParams from MerchantV1
 * @phpstan-import-type RequestSubBusinessOwnQrisParams from MerchantV1
 */
interface OwnQrisRepository
{
    /**
     * Reads where the key's own business stands.
     *
     * @return ZenyObject<OwnQris>
     */
    public function retrieve(): ZenyObject;

    /**
     * Asks for the key's own business.
     *
     * @param  RequestOwnQrisParams  $params
     * @return ZenyObject<OwnQris>
     */
    public function request(array $params): ZenyObject;

    /**
     * Reads where a platform's client sub-business (`biz_…`) stands.
     *
     * @return ZenyObject<OwnQris>
     */
    public function retrieveForSubBusiness(string $id): ZenyObject;

    /**
     * Asks for a platform's sub-business: a managed client with the client's own
     * consent record (`consent`), an owned account (your own outlet, asking on your
     * verification) with your `consentVersion`.
     *
     * @param  RequestSubBusinessOwnQrisParams  $params
     * @return ZenyObject<OwnQris>
     */
    public function requestForSubBusiness(string $id, array $params): ZenyObject;
}
