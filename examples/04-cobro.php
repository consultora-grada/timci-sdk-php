<?php

declare(strict_types=1);

/*
 * Registrar un pago recibido de un cliente e imputarlo a las ventas abiertas del cliente.
 *
 *   php examples/04-cobro.php
 *
 * "Imputar" un pago es decir qué documentos abiertos paga. Puede dejar que la API proponga la
 * imputación (primero el vencimiento más antiguo), revisarla y recién entonces guardarla con el cobro.
 */

use Grada\TimciApi\Api\CollectionsApi;
use Grada\TimciApi\Api\CurrentAccountsApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Api\EntitiesApi;
use Grada\TimciApi\Api\FxQuoteApi;
use Grada\TimciApi\Model\AllocationInput;
use Grada\TimciApi\Model\CreateCollectionRequest;
use Grada\TimciApi\Model\FxRateInput;
use Grada\TimciApi\Model\ProposeAllocationsRequest;

require __DIR__ . '/_bootstrap.php'; // aporta $config y $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$currencyId = $customer->getDefaultCurrencyId();
$paymentOption = (new EntitiesApi(null, $config))->getEntity(tenant_id: $tenantId, id: $tenantId)->getPaymentOptions()[0];
$today = date('Y-m-d');
$amount = '1000.00'; // lo que pagó el cliente; un texto con 2 decimales como máximo

// 1. Pregunte qué haría el pago. No se guarda nada. Cada línea es un documento abierto que se pagaría.
$proposal = (new CurrentAccountsApi(null, $config))->proposeAllocations(
    tenant_id: $tenantId,
    customer_id: $customer->getId(),
    currency_id: $currencyId,
    propose_allocations_request: new ProposeAllocationsRequest([
        'source_type' => 'collection',
        'amount' => $amount,
        'as_of' => $today,                // la fecha del cobro que está por guardar
    ]),
);
$allocations = [];
foreach ($proposal->getLines() as $line) {
    echo $line->getEntityTxnNumber() . ': paga ' . $line->getCashAmount() . ($line->getCloses() ? ' (lo cancela)' : '') . "\n";
    $allocations[] = new AllocationInput([
        'target_transaction_id' => $line->getTargetTransactionId(), // la venta o el débito que se paga
        'amount' => $line->getCashAmount(),                       // cuánto del pago se le imputa
    ]);
}

// 2. Cree el cobro como borrador, con esas imputaciones.
$collectionsApi = new CollectionsApi(null, $config);
$created = $collectionsApi->createCollection(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_collection_request: new CreateCollectionRequest([
        'customer_id' => $customer->getId(),
        'currency_id' => $currencyId,
        'transaction_date' => $today,
        'amount' => $amount,
        'payment_option_id' => $paymentOption->getId(), // cómo pagó el cliente (transferencia, cheque...), configurado en su entidad
        'allocations' => $allocations,
    ]),
);

// 3. Regístrelo, igual que una venta.
$quote = (new FxQuoteApi(null, $config))->getFxQuote(tenant_id: $tenantId, currency_id: $currencyId);
$collectionsApi->registerCollection(
    idempotency_key: newIdempotencyKey(),
    tenant_id: $tenantId,
    id: $created->getId(),
    fx_rate_input: new FxRateInput(['fx_rate' => $quote->getFxRate(), 'fx_rate_as_of' => $quote->getFxRateAsOf()]),
);
echo 'Cobro registrado: ' . $created->getId() . "\n";
