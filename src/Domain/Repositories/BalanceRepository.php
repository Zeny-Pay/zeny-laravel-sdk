<?php

declare(strict_types=1);

namespace Zeny\Domain\Repositories;

use Zeny\Domain\ZenyObject;
use Zeny\Generated\MerchantV1;

/**
 * Read the balance and the movements of its available and disbursement money, for the key's own
 * business or a platform's sub-business. Read-only: money moves through payouts.
 *
 * @phpstan-import-type Balance from MerchantV1
 * @phpstan-import-type BalanceTransactionList from MerchantV1
 * @phpstan-import-type ListBalanceTransactionsParams from MerchantV1
 */
interface BalanceRepository
{
    /**
     * Reads the key's own business balance.
     *
     * @return ZenyObject<Balance>
     */
    public function retrieve(): ZenyObject;

    /**
     * Lists the key's own balance transactions, newest first, with optional
     * balance, type, createdFrom, createdTo, limit and cursor filters.
     *
     * @param  ListBalanceTransactionsParams  $params
     * @return ZenyObject<BalanceTransactionList>
     */
    public function listTransactions(array $params = []): ZenyObject;

    /**
     * Reads a platform's sub-business (`biz_…`) balance.
     *
     * @return ZenyObject<Balance>
     */
    public function retrieveForSubBusiness(string $id): ZenyObject;

    /**
     * Lists a platform's sub-business (`biz_…`) balance transactions, same
     * filters and pages as listTransactions.
     *
     * @param  ListBalanceTransactionsParams  $params
     * @return ZenyObject<BalanceTransactionList>
     */
    public function listTransactionsForSubBusiness(string $id, array $params = []): ZenyObject;
}
