# 6. Recetas

Cada receta es una tarea, con las llamadas en orden. El código completo y ejecutable está en [`examples/`](../examples). Todas usan **argumentos con nombre** y **una clave de idempotencia nueva por cada escritura** ([Convenciones](03-convenciones.md), [Idempotencia](04-idempotencia.md)).

En cada fragmento, `$config` es una `Configuration` con el token de acceso ya puesto y `$tenantId` es su organización ([Primera llamada](01-primera-llamada.md)). `newIdempotencyKey()` es la función de [Idempotencia](04-idempotencia.md).

- [Preparación: encontrar los ids que va a necesitar](#preparación-encontrar-los-ids-que-va-a-necesitar)
- [Clientes](#clientes)
- [Facturar una venta](#facturar-una-venta)
- [Recibir un pago e imputarlo](#recibir-un-pago-e-imputarlo)
- [Débitos y créditos](#débitos-y-créditos)
- [Deshacer algo](#deshacer-algo)
- [Ver qué debe un cliente](#ver-qué-debe-un-cliente)
- [Documentos y PDF](#documentos-y-pdf)
- [Suscripciones (facturación recurrente)](#suscripciones-facturación-recurrente)
- [Importar muchos clientes desde Excel](#importar-muchos-clientes-desde-excel)

## Preparación: encontrar los ids que va a necesitar

Un cuerpo pide ids de otras cosas: la moneda, la lista de precios, el tipo de documento. Salen de llamadas de listado. Los que más necesita:

| Id | De dónde sale |
|---|---|
| `tenant_id` | `AuthorizationApi::listMyTenants()` |
| `entity_id` | El mismo valor que `tenant_id` (su organización). `EntitiesApi::getEntity(tenant_id: $t, id: $t)` muestra sus valores por defecto. |
| `currency_id` | `CurrenciesApi::listCurrencies(tenant_id: $t)` |
| `country_id` | `CountriesApi::listCountries(tenant_id: $t)` |
| `document_type_id` | `DocumentTypesApi::listDocumentTypes(tenant_id: $t)` |
| `price_list_id` | `PriceListsApi::listPriceLists(tenant_id: $t, entity_id: $t)` |
| `monetary_policy_id` | `MonetaryPoliciesApi::listMonetaryPolicies(tenant_id: $t, entity_id: $t)` |
| `payment_option_id` | `EntitiesApi::getEntity(...)->getPaymentOptions()` |
| `customer_id` | `CustomersApi::listCustomers(...)` o el id que devuelve `createCustomer` |

Casi nunca cambian: **búsquelos una vez y guárdelos** en su configuración, en lugar de preguntar en cada venta.

## Clientes

Script: [`examples/02-crear-cliente.php`](../examples/02-crear-cliente.php).

```php
$created = $customersApi->createCustomer(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_customer_request: new CreateCustomerRequest([
        'name' => 'Acme S.A.',
        'address' => 'Av. Siempre Viva 742',
        'person_type' => CreateCustomerRequest::PERSON_TYPE_LEGAL_PERSON,
        'document_type_id' => $documentTypeId,
        'document_number' => '30-12345678-9',
        'country_id' => $countryId,
        'entity_id' => $tenantId,
        'price_list_id' => $priceListId,
        'default_currency_id' => $currencyId,
        'default_payment_term_days' => 30,
        'default_overdue_notification_policy_key' => $overduePolicyKey,
        'is_active' => true,
    ]),
);
$customerId = $created->getId();
```

- **Buscar un cliente**: `listCustomers(tenant_id: $t, filter: json_encode(['name' => ['operator' => 'contains', 'value' => 'acme']]))`, o `getCustomer(tenant_id: $t, id: $customerId)`.
- **Cambiar datos**: `updateCustomer(...)`. Contactos (quién recibe los documentos por correo): `addCustomerContact`, `updateCustomerContact`, `removeCustomerContact`, `replaceCustomerContacts`.
- **Desactivar** (dejar de facturarle): `deactivateCustomer`; `activateCustomer` lo vuelve a activar.

`default_overdue_notification_policy_key` dice cuándo se le recuerdan al cliente los pagos vencidos: tómela de la organización (`getEntity(...)->getDefaultOverdueNotificationPolicyKey()`) o de `EntitiesApi::listOverdueNotificationPolicyCatalog`.

## Facturar una venta

Script: [`examples/03-venta.php`](../examples/03-venta.php). Una venta tiene **tres pasos**: crear el borrador, registrarla y leerla.

**1. Cree el borrador.** Todavía no cambia nada en el saldo del cliente.

```php
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_sale_request: new CreateSaleRequest([
        'customer_id' => $customerId,
        'currency_id' => $currencyId,
        'price_list_id' => $priceListId,
        'monetary_policy_id' => $monetaryPolicyId,   // regla de interés o descuento si se paga tarde o antes
        'transaction_date' => '2026-12-17',          // la fecha de la venta
        'due_date' => '2027-01-16',                  // cuándo debe pagarse
        'concept' => 'Servicio mensual',             // texto libre que se muestra en el documento (opcional)
        'items' => [
            new CommercialTransactionItemInput([
                'description' => 'Plan de alojamiento',
                'quantity' => '2',                   // texto
                'unit_price_amount' => '1250.50',    // precio de UNA unidad, texto
                'discount_percent' => '10',          // opcional, de 0 a 100
            ]),
        ],
    ]),
);
$saleId = $created->getId();
```

La API calcula el total a partir de los ítems (cantidad × precio, menos el descuento, más impuestos si su organización los usa). Puede verificar los impuestos antes con `TaxesApi::calculateTaxes`. Si la línea se refiere a un producto de su catálogo, agregue `'sellable_item_id' => $itemId`.

**2. Regístrela.** Esto es lo que la oficializa. Necesita el tipo de cambio a su moneda base; pregúntele a la API cuál usar (es `1` cuando la venta está en la moneda base):

```php
$quote = $fxQuoteApi->getFxQuote(currency_id: $currencyId, tenant_id: $tenantId);

$salesApi->registerSale(
    idempotency_key: newIdempotencyKey(),     // cuidado: aquí la clave es el PRIMER parámetro
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput([
        'fx_rate' => $quote->getFxRate(),
        'fx_rate_as_of' => $quote->getFxRateAsOf(),
    ]),
);
```

Registrar también hace que Timci emita el documento de la venta (vea [Documentos y PDF](#documentos-y-pdf)) y avise a los contactos del cliente que están configurados para recibir ventas.

**3. Léala.**

```php
$sale = $salesApi->getSale(tenant_id: $tenantId, id: $saleId);
echo $sale->getEntityTxnNumber();   // el número del documento
echo $sale->getOpenAmount();        // lo que falta pagar
```

Mientras no la registre, todavía puede cambiarla (`updateSale`) o borrarla (`deleteSale`).

## Recibir un pago e imputarlo

Script: [`examples/04-cobro.php`](../examples/04-cobro.php). Un *cobro* registra el dinero que pagó el cliente. **Imputarlo** decide qué ventas y débitos abiertos paga.

**1. Pregunte qué haría el pago.** No se guarda nada; la API devuelve una línea por documento abierto, primero el vencimiento más antiguo:

```php
$proposal = $currentAccountsApi->proposeAllocations(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
    propose_allocations_request: new ProposeAllocationsRequest([
        'source_type' => 'collection',
        'amount' => '1000.00',          // lo que pagó el cliente
        'as_of' => '2026-12-17',        // la fecha del cobro que va a guardar
    ]),
);

foreach ($proposal->getLines() as $line) {
    // $line->getTargetTransactionId()  la venta o el débito
    // $line->getCashAmount()           cuánto del pago se le imputa
    // $line->getCloses()               true si lo cancela por completo
}
```

**2. Cree el cobro con esas líneas** y **3. regístrelo**:

```php
$allocations = [];
foreach ($proposal->getLines() as $line) {
    $allocations[] = new AllocationInput([
        'target_transaction_id' => $line->getTargetTransactionId(),
        'amount' => $line->getCashAmount(),
    ]);
}

$created = $collectionsApi->createCollection(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_collection_request: new CreateCollectionRequest([
        'customer_id' => $customerId,
        'currency_id' => $currencyId,
        'transaction_date' => '2026-12-17',
        'amount' => '1000.00',
        'payment_option_id' => $paymentOptionId,   // cómo pagaron: transferencia, cheque...
        'allocations' => $allocations,
    ]),
);

$collectionsApi->registerCollection(
    idempotency_key: newIdempotencyKey(),
    tenant_id: $tenantId,
    id: $created->getId(),
    fx_rate_input: new FxRateInput(['fx_rate' => $quote->getFxRate(), 'fx_rate_as_of' => $quote->getFxRateAsOf()]),
);
```

Cosas que conviene saber:

- **Puede omitir la propuesta** y elegir las líneas usted (por ejemplo «este pago es de la factura 7»): arme la lista de `AllocationInput` a mano. `previewAllocationEffects` muestra qué haría una lista de líneas antes de guardarla.
- La **política de cada documento** (intereses, descuentos) puede decidir que un pago lo cancele, lo deje parcialmente pagado o genere un débito por recargo. La propuesta ya lo incluye: los campos `closes` y `emits` de cada línea dicen qué va a pasar.
- Imputar **más de lo que un documento acepta** se rechaza. Use como máximo el `settlementAmount` de la línea.
- **Cambie las imputaciones de un cobro registrado** con `replaceCollectionAllocations`. Para dejar un cobro o un crédito fuera de la imputación automática, `setCollectionHoldFromAutoAllocation`.

## Débitos y créditos

Funcionan **exactamente igual que una venta**: borrador (`createDebit` / `createCredit`), `registerDebit` / `registerCredit`, `getDebit` / `getCredit`.

- Un **débito** es un cargo adicional (un interés, un ítem olvidado).
- Un **crédito** es un descuento o una devolución a favor del cliente. Igual que un cobro, se puede imputar a documentos abiertos (`replaceCreditAllocations`).

## Deshacer algo

| Quiero... | Llamada | Notas |
|---|---|---|
| Descartar un borrador | `deleteSale`, `deleteDebit`, `deleteCredit`, `deleteCollection` | Solo mientras es un borrador. |
| Cancelar un documento registrado | `voidSale`, `voidDebit`, `voidCredit`, `voidCollection` | Deja un asiento inverso; el original sigue visible. Lleva la clave primero: `void…(idempotency_key:, tenant_id:, id:)`. |
| Corregir un cobro registrado | `replaceCollectionAllocations` | Cambia qué documentos paga. |

Si otros documentos dependen del que anula, la API responde `400 VOID_BLOCKED_BY_ALLOCATIONS` con la lista de bloqueos y **no cambia nada** ([Errores](05-errores.md)).

## Ver qué debe un cliente

Script: [`examples/05-cuenta-corriente.php`](../examples/05-cuenta-corriente.php).

```php
// Una cuenta por moneda; un saldo > 0 es lo que el cliente le debe.
$accounts = $currentAccountsApi->listCustomerCurrentAccounts(tenant_id: $tenantId, customer_id: $customerId);

// Qué pasó en una moneda, 25 movimientos por página.
$page = $currentAccountsApi->listCurrentAccountMovements(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
    range: '[0,24]',
);
echo $page->getTotal();

// El estado de cuenta en PDF.
$pdf = $currentAccountsApi->downloadCurrentAccountStatementPdf(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
);
copy($pdf->getPathname(), '/var/statements/acme.pdf');
```

`getCurrentAccountSettlement` indica cuánto costaría hoy cada documento abierto (con su descuento o recargo) sin guardar nada.

## Documentos y PDF

Registrar una venta, un débito, un crédito o un cobro hace que Timci emita un **documento**. Para encontrarlo y descargarlo:

```php
$documents = $documentsApi->listDocuments(
    tenant_id: $tenantId,
    commercial_transaction_id: $saleId,   // la venta a la que pertenece este documento
);
$document = $documents[0];
echo $document->getStatus();             // vea abajo

$pdf = $documentsApi->downloadDocumentPdf(tenant_id: $tenantId, document_id: $document->getId());
copy($pdf->getPathname(), '/var/invoices/' . $document->getFileName());
```

Un documento no siempre está listo en el momento de registrar: `getStatus()` indica en qué estado está y `getHasContent()` dice si hay un PDF para descargar. Si la emisión falló, `retryDocument(...)` la intenta de nuevo (con su propia clave de idempotencia, como primer parámetro) y `skipDocument(...)` la omite.

## Suscripciones (facturación recurrente)

Una suscripción le factura al cliente cada `interval_months`, a partir de `starts_on`.

1. `createSubscription` con el cliente, el intervalo, la fecha de inicio, la lista de precios, la política monetaria y sus `lines` (lo que se factura cada vez). Empieza como borrador.
2. `registerSubscription` inicia la facturación (calcula la próxima fecha de facturación).
3. `getSubscription`, `updateSubscription`, `deleteSubscription` (solo el borrador).

Vea la página de [`SubscriptionsApi`](../docs/Api/SubscriptionsApi.md) para cada campo.

## Importar muchos clientes desde Excel

1. `downloadCustomerImportTemplate(tenant_id: $t)` da la plantilla de Excel con sus catálogos.
2. Complétela y envíela con `importCustomers(...)` (una clave de idempotencia nueva por cada archivo). La respuesta es `202` con el id de un **trabajo**: la importación corre en segundo plano.
3. `getImportJob(tenant_id: $t, job_id: $id)` indica cómo va; `listImportJobRows` lista cada fila con su resultado y sus errores.

Siguiente: [7. Referencia](07-referencia.md).
