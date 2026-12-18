<?php

declare(strict_types=1);

/*
 * The life of a sale: create a draft, register it, read it back.
 *
 *   php examples/03-sale.php
 *
 * A sale is first a DRAFT: it can still be edited or deleted and it does not touch the customer's balance.
 * REGISTERING it makes it official: it gets its number, the balance moves and the document is issued.
 * A registered sale can no longer be edited; it can only be VOIDED (voidSale), which leaves a reverse entry.
 */

use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Api\FxQuoteApi;
use Grada\TimciApi\Api\MonetaryPoliciesApi;
use Grada\TimciApi\Api\SalesApi;
use Grada\TimciApi\Model\CommercialTransactionItemInput;
use Grada\TimciApi\Model\CreateSaleRequest;
use Grada\TimciApi\Model\FxRateInput;

require __DIR__ . '/_bootstrap.php'; // gives $config and $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$monetaryPolicy = (new MonetaryPoliciesApi(null, $config))
    ->listMonetaryPolicies(tenant_id: $tenantId, entity_id: $tenantId, range: '[0,0]')[0];
$salesApi = new SalesApi(null, $config);
$today = date('Y-m-d');

// 1. Create the draft.
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_sale_request: new CreateSaleRequest([
        'customer_id' => $customer->getId(),
        'currency_id' => $customer->getDefaultCurrencyId(),
        'price_list_id' => $customer->getPriceListId(),
        'monetary_policy_id' => $monetaryPolicy->getId(),   // what happens when it is paid late (interest, discount...)
        'transaction_date' => $today,                      // dates are texts "YYYY-MM-DD"
        'due_date' => date('Y-m-d', strtotime('+30 days')),
        'concept' => 'Monthly service',
        'items' => [
            new CommercialTransactionItemInput([
                'description' => 'Hosting plan',
                'quantity' => '2',                        // quantities and amounts are TEXTS, never numbers
                'unit_price_amount' => '1250.50',           // price of one unit; the total is quantity x price
                'discount_percent' => '10',                // percent, 0 to 100 (optional)
            ]),
        ],
    ]),
);
$saleId = $created->getId(); // creating answers only the id
echo "Draft created: $saleId\n";

// 2. Registering needs the exchange rate to the base currency. Ask the API which one to use;
//    when the sale is in the base currency the rate is 1.
$quote = (new FxQuoteApi(null, $config))->getFxQuote(tenant_id: $tenantId, currency_id: $customer->getDefaultCurrencyId());

$salesApi->registerSale(
    idempotency_key: newIdempotencyKey(),                 // NOTE: here the key comes first (see guide/03-conventions.md)
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput([
        'fx_rate' => $quote->getFxRate(),
        'fx_rate_as_of' => $quote->getFxRateAsOf(),
    ]),
);

// 3. Read it back: now it has a number and an open balance.
$sale = $salesApi->getSale(tenant_id: $tenantId, id: $saleId);
echo 'Sale #' . $sale->getEntityTxnNumber() . ' ' . $sale->getStatus()
    . ', amount ' . $sale->getAmount() . ', open ' . $sale->getOpenAmount() . "\n";
