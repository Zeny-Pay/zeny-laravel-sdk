<?php

declare(strict_types=1);

use Zeny\Zeny;

$zeny = new Zeny((string) getenv('ZENY_SECRET_KEY'));

$own = $zeny->ownQris->retrieve()->toArray();
if ($own['status'] === 'available' && ! ($own['ask']['taxCardPhoto'] ?? false)) {
    $asked = $zeny->ownQris->request([
        'details' => ($own['ask']['village'] ?? false) ? ['regionCode' => '31.71.01.1001'] : [],
        'consentVersion' => $own['consentVersion'], // the notice your business agreed to
    ])->toArray();
    echo $asked['status']; // "checking": our staff check it first
}

// A platform asks for a client, with the client's own consent record.
$client = $zeny->ownQris->retrieveForSubBusiness('biz_...')->toArray();
$zeny->ownQris->requestForSubBusiness('biz_...', [
    'consent' => [
        'acceptedAt' => '2026-12-16T03:00:00Z',
        'ip' => '203.0.113.7',
        'termsVersion' => $client['consentVersion'],
    ],
]);

// An owned account (your own outlet) asks on your verification, with your notice version.
$outlet = $zeny->ownQris->retrieveForSubBusiness('biz_...')->toArray();
$zeny->ownQris->requestForSubBusiness('biz_...', ['consentVersion' => $outlet['consentVersion']]);
