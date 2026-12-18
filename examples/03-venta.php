<?php

declare(strict_types=1);

/*
 * La vida de una venta: crear un borrador, registrarla y volver a leerla.
 *
 *   php examples/03-venta.php
 *
 * Una venta empieza como BORRADOR: todavía se puede editar o borrar y no toca el saldo del cliente.
 * REGISTRARLA la oficializa: recibe su número, el saldo se mueve y se emite el documento.
 * Una venta registrada ya no se edita; solo se puede ANULAR (voidSale), lo que deja un asiento inverso.
 */

use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Api\FxQuoteApi;
use Grada\TimciApi\Api\MonetaryPoliciesApi;
use Grada\TimciApi\Api\SalesApi;
use Grada\TimciApi\Model\CommercialTransactionItemInput;
use Grada\TimciApi\Model\CreateSaleRequest;
use Grada\TimciApi\Model\FxRateInput;

require __DIR__ . '/_bootstrap.php'; // aporta $config y $tenantId

$customer = (new CustomersApi(null, $config))->listCustomers(tenant_id: $tenantId, range: '[0,0]')[0];
$monetaryPolicy = (new MonetaryPoliciesApi(null, $config))
    ->listMonetaryPolicies(tenant_id: $tenantId, entity_id: $tenantId, range: '[0,0]')[0];
$salesApi = new SalesApi(null, $config);
$today = date('Y-m-d');

// 1. Crear el borrador.
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_sale_request: new CreateSaleRequest([
        'customer_id' => $customer->getId(),
        'currency_id' => $customer->getDefaultCurrencyId(),
        'price_list_id' => $customer->getPriceListId(),
        'monetary_policy_id' => $monetaryPolicy->getId(),   // qué pasa si se paga tarde (interés, descuento...)
        'transaction_date' => $today,                      // las fechas son textos "AAAA-MM-DD"
        'due_date' => date('Y-m-d', strtotime('+30 days')),
        'concept' => 'Servicio mensual',
        'items' => [
            new CommercialTransactionItemInput([
                'description' => 'Plan de alojamiento',
                'quantity' => '2',                        // las cantidades y los importes son TEXTOS, nunca números
                'unit_price_amount' => '1250.50',           // precio de una unidad; el total es cantidad x precio
                'discount_percent' => '10',                // porcentaje, de 0 a 100 (opcional)
            ]),
        ],
    ]),
);
$saleId = $created->getId(); // crear responde solo el id
echo "Borrador creado: $saleId\n";

// 2. Registrar necesita el tipo de cambio a la moneda base. Pregúntele a la API cuál usar;
//    cuando la venta está en la moneda base, el tipo de cambio es 1.
$quote = (new FxQuoteApi(null, $config))->getFxQuote(tenant_id: $tenantId, currency_id: $customer->getDefaultCurrencyId());

$salesApi->registerSale(
    idempotency_key: newIdempotencyKey(),                 // OJO: aquí la clave va primero (vea guide/03-convenciones.md)
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput([
        'fx_rate' => $quote->getFxRate(),
        'fx_rate_as_of' => $quote->getFxRateAsOf(),
    ]),
);

// 3. Léala de nuevo: ahora tiene número y un saldo abierto.
$sale = $salesApi->getSale(tenant_id: $tenantId, id: $saleId);
echo 'Venta N.º ' . $sale->getEntityTxnNumber() . ' ' . $sale->getStatus()
    . ', importe ' . $sale->getAmount() . ', pendiente ' . $sale->getOpenAmount() . "\n";
