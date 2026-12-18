<?php

declare(strict_types=1);

/*
 * Register a payment received from a customer and apply it to the customer's open sales.
 *
 *   php examples/04-collection.php
 *
 * "Allocating" a payment (imputar) means saying which open documents it pays. You can let the API
 * propose the allocation (oldest due date first), look at it, and then save it with the collection.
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

require __DIR__ . '/_bootstrap.php'; // gives $config and $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$currencyId = $customer->getDefaultCurrencyId();
$paymentOption = (new EntitiesApi(null, $config))->getEntity(tenant_id: $tenantId, id: $tenantId)->getPaymentOptions()[0];
$today = date('Y-m-d');
$amount = '1000.00'; // what the customer paid; a text with at most 2 decimals

// 1. Ask what the payment would do. Nothing is saved. Each line is one open document that would be paid.
$proposal = (new CurrentAccountsApi(null, $config))->proposeAllocations(
    tenant_id: $tenantId,
    customer_id: $customer->getId(),
    currency_id: $currencyId,
    propose_allocations_request: new ProposeAllocationsRequest([
        'source_type' => 'collection',
        'amount' => $amount,
        'as_of' => $today,                // the date of the collection you are about to save
    ]),
);
$allocations = [];
foreach ($proposal->getLines() as $line) {
    echo $line->getEntityTxnNumber() . ': pays ' . $line->getCashAmount() . ($line->getCloses() ? ' (closes it)' : '') . "\n";
    $allocations[] = new AllocationInput([
        'target_transaction_id' => $line->getTargetTransactionId(), // the sale or debit that gets paid
        'amount' => $line->getCashAmount(),                       // how much of the payment goes to it
    ]);
}

// 2. Create the collection as a draft, with those allocations.
$collectionsApi = new CollectionsApi(null, $config);
$created = $collectionsApi->createCollection(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_collection_request: new CreateCollectionRequest([
        'customer_id' => $customer->getId(),
        'currency_id' => $currencyId,
        'transaction_date' => $today,
        'amount' => $amount,
        'payment_option_id' => $paymentOption->getId(), // how the customer paid (transfer, cash...), set up in your entity
        'allocations' => $allocations,
    ]),
);

// 3. Register it, as with a sale.
$quote = (new FxQuoteApi(null, $config))->getFxQuote(tenant_id: $tenantId, currency_id: $currencyId);
$collectionsApi->registerCollection(
    idempotency_key: newIdempotencyKey(),
    tenant_id: $tenantId,
    id: $created->getId(),
    fx_rate_input: new FxRateInput(['fxRate' => $quote->getFxRate(), 'fx_rate_as_of' => $quote->getFxRateAsOf()]),
);
echo 'Collection registered: ' . $created->getId() . "\n";
