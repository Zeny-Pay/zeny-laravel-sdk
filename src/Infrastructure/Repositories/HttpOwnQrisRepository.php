<?php

declare(strict_types=1);

namespace Zeny\Infrastructure\Repositories;

use Zeny\Domain\Repositories\OwnQrisRepository;
use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;
use Zeny\Infrastructure\Http\HttpTransport;

/**
 * OwnQrisRepository over the Merchant API.
 *
 * @phpstan-import-type OwnQris from MerchantV1
 */
final class HttpOwnQrisRepository implements OwnQrisRepository
{
    public function __construct(private readonly HttpTransport $transport) {}

    public function retrieve(): ZenyObject
    {
        /** @var ZenyObject<OwnQris> $ownQris */
        $ownQris = Calls::get($this->transport, Routes::OWN_QRIS);

        return $ownQris;
    }

    public function request(array $params): ZenyObject
    {
        /** @var ZenyObject<OwnQris> $ownQris */
        $ownQris = Calls::post($this->transport, Routes::OWN_QRIS_REQUEST, $params);

        return $ownQris;
    }

    public function retrieveForSubBusiness(string $id): ZenyObject
    {
        /** @var ZenyObject<OwnQris> $ownQris */
        $ownQris = Calls::get($this->transport, Routes::subBusinessOwnQris($id));

        return $ownQris;
    }

    public function requestForSubBusiness(string $id, array $params): ZenyObject
    {
        /** @var ZenyObject<OwnQris> $ownQris */
        $ownQris = Calls::post($this->transport, Routes::subBusinessOwnQrisRequest($id), $params);

        return $ownQris;
    }
}
