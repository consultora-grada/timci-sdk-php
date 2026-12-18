<?php

declare(strict_types=1);

/*
 * What a customer owes: balance per currency, movements, and the statement as a PDF.
 *
 *   php examples/05-current-account.php
 */

use Grada\TimciApi\Api\CurrentAccountsApi;
use Grada\TimciApi\Api\CustomersApi;

require __DIR__ . '/_bootstrap.php'; // gives $config and $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$accountsApi = new CurrentAccountsApi(null, $config);

// One current account per currency. A positive balance is what the customer owes; negative is a credit in their favor.
foreach ($accountsApi->listCustomerCurrentAccounts(tenant_id: $tenantId, customer_id: $customer->getId()) as $account) {
    echo $account->getCurrencyId() . ': balance ' . $account->getBalance() . "\n";

    $page = $accountsApi->listCurrentAccountMovements(
        tenant_id: $tenantId,
        customer_id: $customer->getId(),
        currency_id: $account->getCurrencyId(),
        range: '[0,9]',                 // the 10 most recent movements
    );
    echo '  ' . $page->getTotal() . ' movements in total, showing ' . count($page->getData()) . "\n";

    // The statement is a PDF: the call returns a temporary file that you copy where you want it.
    $pdf = $accountsApi->downloadCurrentAccountStatementPdf(
        tenant_id: $tenantId,
        customer_id: $customer->getId(),
        currency_id: $account->getCurrencyId(),
    );
    $target = sys_get_temp_dir() . '/statement-' . $account->getCurrencyId() . '.pdf';
    copy($pdf->getPathname(), $target);
    echo "  statement saved in $target\n";
}
