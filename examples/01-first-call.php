<?php

declare(strict_types=1);

/*
 * The smallest complete program: log in, find your organization, list the first 10 customers.
 *
 *   TIMCI_EMAIL=erp@example.com TIMCI_PASSWORD=... php examples/01-first-call.php
 */

use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\AuthorizationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

require __DIR__ . '/../vendor/autoload.php';

// 1. The configuration holds the API address and, once you have it, the access token.
//    The default address is https://api.timci.global; set TIMCI_API_URL only to point somewhere else.
$config = new Configuration();
if (getenv('TIMCI_API_URL')) {
    $config->setHost(getenv('TIMCI_API_URL'));
}

// 2. Log in with the email and password of your system user. You get a pair of tokens.
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest([
        'email' => getenv('TIMCI_EMAIL'),
        'password' => getenv('TIMCI_PASSWORD'),
    ]),
);

// 3. From now on every call carries the access token (header "Authorization: Bearer ...").
$config->setAccessToken($tokens->getAccessToken());

// 4. Almost every operation works inside one organization, called a "tenant". Ask which ones you can use.
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();
echo 'Organization: ' . $tenants[0]->getName() . " ($tenantId)\n";

// 5. A list call. "sort" and "range" are JSON texts. range [0,9] means rows 0 to 9, both included.
$customersApi = new CustomersApi(client: null, config: $config);
[$customers, $status, $headers] = $customersApi->listCustomersWithHttpInfo(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);

// The total number of customers is not in the body: it comes in the Content-Range header ("customers 0-9/137").
echo 'Total: ' . ($headers['Content-Range'][0] ?? '?') . "\n";
foreach ($customers as $customer) {
    echo '- ' . $customer->getName() . ' (' . $customer->getId() . ")\n";
}
