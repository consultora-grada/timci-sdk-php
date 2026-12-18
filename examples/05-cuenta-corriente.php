<?php

declare(strict_types=1);

/*
 * Lo que debe un cliente: saldo por moneda, movimientos y el estado de cuenta en PDF.
 *
 *   php examples/05-cuenta-corriente.php
 */

use Grada\TimciApi\Api\CurrentAccountsApi;
use Grada\TimciApi\Api\CustomersApi;

require __DIR__ . '/_bootstrap.php'; // aporta $config y $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$accountsApi = new CurrentAccountsApi(null, $config);

// Una cuenta corriente por moneda. Un saldo positivo es lo que el cliente debe; uno negativo es un crédito a su favor.
foreach ($accountsApi->listCustomerCurrentAccounts(tenant_id: $tenantId, customer_id: $customer->getId()) as $account) {
    echo $account->getCurrencyId() . ': saldo ' . $account->getBalance() . "\n";

    $page = $accountsApi->listCurrentAccountMovements(
        tenant_id: $tenantId,
        customer_id: $customer->getId(),
        currency_id: $account->getCurrencyId(),
        range: '[0,9]',                 // los 10 movimientos más recientes
    );
    echo '  ' . $page->getTotal() . ' movimientos en total, se muestran ' . count($page->getData()) . "\n";

    // El estado de cuenta es un PDF: la llamada devuelve un archivo temporal que usted copia donde quiera.
    $pdf = $accountsApi->downloadCurrentAccountStatementPdf(
        tenant_id: $tenantId,
        customer_id: $customer->getId(),
        currency_id: $account->getCurrencyId(),
    );
    $target = sys_get_temp_dir() . '/estado-de-cuenta-' . $account->getCurrencyId() . '.pdf';
    copy($pdf->getPathname(), $target);
    echo "  estado de cuenta guardado en $target\n";
}
