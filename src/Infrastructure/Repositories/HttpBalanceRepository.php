<?php

declare(strict_types=1);

namespace Zeny\Infrastructure\Repositories;

use Zeny\Domain\Repositories\BalanceRepository;
use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;
use Zeny\Infrastructure\Http\HttpTransport;

/**
 * BalanceRepository over the Merchant API.
 *
 * @phpstan-import-type Balance from MerchantV1
 * @phpstan-import-type BalanceTransactionList from MerchantV1
 */
final class HttpBalanceRepository implements BalanceRepository
{
    public function __construct(private readonly HttpTransport $transport) {}

    public function retrieve(): ZenyObject
    {
        /** @var ZenyObject<Balance> $balance */
        $balance = Calls::get($this->transport, Routes::BALANCE);

        return $balance;
    }

    public function listTransactions(array $params = []): ZenyObject
    {
        /** @var ZenyObject<BalanceTransactionList> $transactions */
        $transactions = Calls::get($this->transport, Routes::BALANCE_TRANSACTIONS, $params);

        return $transactions;
    }

    public function retrieveForSubBusiness(string $id): ZenyObject
    {
        /** @var ZenyObject<Balance> $balance */
        $balance = Calls::get($this->transport, Routes::subBusinessBalance($id));

        return $balance;
    }

    public function listTransactionsForSubBusiness(string $id, array $params = []): ZenyObject
    {
        /** @var ZenyObject<BalanceTransactionList> $transactions */
        $transactions = Calls::get($this->transport, Routes::subBusinessBalanceTransactions($id), $params);

        return $transactions;
    }
}
