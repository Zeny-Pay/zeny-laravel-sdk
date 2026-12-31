<?php

declare(strict_types=1);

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
