<?php

declare(strict_types=1);

use Zeny\Zeny;

$zeny = new Zeny((string) getenv('ZENY_SECRET_KEY'));

$balance = $zeny->balance->retrieve()->toArray();
echo $balance['available']['value'] ?? '0'; // what you may withdraw now, e.g. "150000"

// Every movement of the available money, newest first, a page at a time.
$params = ['type' => 'settlement', 'createdFrom' => '2026-12-01T00:00:00Z', 'limit' => 100];
do {
    $page = $zeny->balance->listTransactions($params)->toArray();
    foreach ($page['data'] as $transaction) {
        echo $transaction['id'], ' ', $transaction['amount']['value'] ?? '', PHP_EOL;
    }
    $params['cursor'] = $page['nextCursor'];
} while ($page['hasMore']);

// A platform reads a sub-business the same way.
$client = $zeny->balance->retrieveForSubBusiness('biz_...')->toArray();
$firstPage = $zeny->balance->listTransactionsForSubBusiness('biz_...', ['limit' => 20])->toArray();
