# 6. Recipes

Each recipe is a task, with the calls in order. The complete, runnable code is in [`examples/`](../examples). All of them use **named arguments** and a **new idempotency key per write** ([Conventions](03-conventions.md), [Idempotency](04-idempotency.md)).

In every snippet, `$config` is a `Configuration` with the access token already set and `$tenantId` is your organization ([First call](01-first-call.md)). `newIdempotencyKey()` is the function from [Idempotency](04-idempotency.md).

- [Prepare: find the ids you will need](#prepare-find-the-ids-you-will-need)
- [Customers](#customers)
- [Bill a sale](#bill-a-sale)
- [Receive a payment and apply it](#receive-a-payment-and-apply-it)
- [Debits and credits](#debits-and-credits)
- [Undo something](#undo-something)
- [See what a customer owes](#see-what-a-customer-owes)
- [Documents and PDFs](#documents-and-pdfs)
- [Subscriptions (recurring billing)](#subscriptions-recurring-billing)
- [Import many customers from Excel](#import-many-customers-from-excel)

## Prepare: find the ids you will need

A body asks for ids of other things: the currency, the price list, the document type. They come from list calls. The ones you need most:

| Id | Where it comes from |
|---|---|
| `tenant_id` | `AuthorizationApi::listMyTenants()` |
| `entity_id` | The same value as `tenant_id` (your organization). `EntitiesApi::getEntity(tenant_id: $t, id: $t)` shows its defaults. |
| `currency_id` | `CurrenciesApi::listCurrencies(tenant_id: $t)` |
| `country_id` | `CountriesApi::listCountries(tenant_id: $t)` |
| `document_type_id` | `DocumentTypesApi::listDocumentTypes(tenant_id: $t)` |
| `price_list_id` | `PriceListsApi::listPriceLists(tenant_id: $t, entity_id: $t)` |
| `monetary_policy_id` | `MonetaryPoliciesApi::listMonetaryPolicies(tenant_id: $t, entity_id: $t)` |
| `payment_option_id` | `EntitiesApi::getEntity(...)->getPaymentOptions()` |
| `customer_id` | `CustomersApi::listCustomers(...)` or the id returned by `createCustomer` |

These almost never change: **look them up once and keep them** in your configuration instead of asking on every sale.

## Customers

Script: [`examples/02-create-customer.php`](../examples/02-create-customer.php).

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

- **Find a customer**: `listCustomers(tenant_id: $t, filter: json_encode(['name' => ['operator' => 'contains', 'value' => 'acme']]))`, or `getCustomer(tenant_id: $t, id: $customerId)`.
- **Change data**: `updateCustomer(...)`. Contacts (who receives the documents by email): `addCustomerContact`, `updateCustomerContact`, `removeCustomerContact`, `replaceCustomerContacts`.
- **Deactivate** (do not bill it any more): `deactivateCustomer`; `activateCustomer` brings it back.

`default_overdue_notification_policy_key` says when the customer is reminded of overdue payments: take it from the organization (`getEntity(...)->getDefaultOverdueNotificationPolicyKey()`) or from `EntitiesApi::listOverdueNotificationPolicyCatalog`.

## Bill a sale

Script: [`examples/03-sale.php`](../examples/03-sale.php). A sale has **three steps**: create the draft, register it, read it.

**1. Create the draft.** It changes nothing in the customer's balance yet.

```php
$created = $salesApi->createSale(
    tenant_id: $tenantId,
    idempotency_key: newIdempotencyKey(),
    create_sale_request: new CreateSaleRequest([
        'customer_id' => $customerId,
        'currency_id' => $currencyId,
        'price_list_id' => $priceListId,
        'monetary_policy_id' => $monetaryPolicyId,   // interest or discount rule when it is paid late or early
        'transaction_date' => '2026-12-17',          // the date of the sale
        'due_date' => '2027-01-16',                  // when it must be paid
        'concept' => 'Monthly service',              // free text shown on the document (optional)
        'items' => [
            new CommercialTransactionItemInput([
                'description' => 'Hosting plan',
                'quantity' => '2',                   // text
                'unit_price_amount' => '1250.50',    // price of ONE unit, text
                'discount_percent' => '10',          // optional, 0 to 100
            ]),
        ],
    ]),
);
$saleId = $created->getId();
```

The total is calculated by the API from the items (quantity × price, minus the discount, plus taxes if your organization uses them). You can check taxes first with `TaxesApi::calculateTaxes`. If the line refers to a product of your catalog, add `'sellable_item_id' => $itemId`.

**2. Register it.** This is what makes it official. It needs the exchange rate to your base currency; ask the API which one to use (it is `1` when the sale is in the base currency):

```php
$quote = $fxQuoteApi->getFxQuote(currency_id: $currencyId, tenant_id: $tenantId);

$salesApi->registerSale(
    idempotency_key: newIdempotencyKey(),     // careful: here the key is the FIRST parameter
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput([
        'fx_rate' => $quote->getFxRate(),
        'fx_rate_as_of' => $quote->getFxRateAsOf(),
    ]),
);
```

Registering also makes Timci issue the document of the sale (see [Documents and PDFs](#documents-and-pdfs)) and notify the customer's contacts that are set to receive sales.

**3. Read it.**

```php
$sale = $salesApi->getSale(tenant_id: $tenantId, id: $saleId);
echo $sale->getEntityTxnNumber();   // the number of the document
echo $sale->getOpenAmount();        // what is still to be paid
```

Until you register it, you can still change it (`updateSale`) or delete it (`deleteSale`).

## Receive a payment and apply it

Script: [`examples/04-collection.php`](../examples/04-collection.php). A *collection* records money the customer paid. **Applying** it (allocating, *imputar*) decides which open sales and debits it pays.

**1. Ask what the payment would do.** Nothing is saved; the API returns one line per open document, oldest due date first:

```php
$proposal = $currentAccountsApi->proposeAllocations(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
    propose_allocations_request: new ProposeAllocationsRequest([
        'source_type' => 'collection',
        'amount' => '1000.00',          // what the customer paid
        'as_of' => '2026-12-17',        // the date of the collection you will save
    ]),
);

foreach ($proposal->getLines() as $line) {
    // $line->getTargetTransactionId()  the sale or debit
    // $line->getCashAmount()           how much of the payment goes to it
    // $line->getCloses()               true if it settles it completely
}
```

**2. Create the collection with those lines**, and **3. register it**:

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
        'payment_option_id' => $paymentOptionId,   // how they paid: transfer, cash...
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

Things to know:

- **You can skip the proposal** and choose the lines yourself (for example "this payment is for invoice 7"): build the `AllocationInput` list by hand. `previewAllocationEffects` shows what a list of lines would do before you save it.
- The **policy of each document** (interest, discounts) may decide that a payment closes it, leaves it partly paid, or generates a surcharge debit. The proposal already includes that: the `closes` and `emits` fields of each line say what will happen.
- Applying **more than a document accepts** is rejected. Use at most the `settlementAmount` of the line.
- **Change the allocations of a registered collection** with `replaceCollectionAllocations`. To keep a collection or credit out of the automatic application, `setCollectionHoldFromAutoAllocation`.

## Debits and credits

They work **exactly like a sale**: draft (`createDebit` / `createCredit`), `registerDebit` / `registerCredit`, `getDebit` / `getCredit`.

- A **debit** is an extra charge (interest, a forgotten item).
- A **credit** is a discount or a return in the customer's favor. Like a collection, it can be applied to open documents (`replaceCreditAllocations`).

## Undo something

| I want to... | Call | Notes |
|---|---|---|
| Drop a draft | `deleteSale`, `deleteDebit`, `deleteCredit`, `deleteCollection` | Only while it is a draft. |
| Cancel a registered document | `voidSale`, `voidDebit`, `voidCredit`, `voidCollection` | Leaves a reverse entry; the original stays visible. Takes the key first: `void…(idempotency_key:, tenant_id:, id:)`. |
| Correct a registered collection | `replaceCollectionAllocations` | Changes which documents it pays. |

If other documents depend on the one you void, the API answers `400 VOID_BLOCKED_BY_ALLOCATIONS` with the list of blockers and **changes nothing** ([Errors](05-errors.md)).

## See what a customer owes

Script: [`examples/05-current-account.php`](../examples/05-current-account.php).

```php
// One account per currency; balance > 0 is what the customer owes you.
$accounts = $currentAccountsApi->listCustomerCurrentAccounts(tenant_id: $tenantId, customer_id: $customerId);

// What happened in one currency, 25 movements per page.
$page = $currentAccountsApi->listCurrentAccountMovements(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
    range: '[0,24]',
);
echo $page->getTotal();

// The statement as a PDF.
$pdf = $currentAccountsApi->downloadCurrentAccountStatementPdf(
    tenant_id: $tenantId,
    customer_id: $customerId,
    currency_id: $currencyId,
);
copy($pdf->getPathname(), '/var/statements/acme.pdf');
```

`getCurrentAccountSettlement` tells what each open document would cost today (with its discount or surcharge) without saving anything.

## Documents and PDFs

Registering a sale, debit, credit or collection makes Timci issue a **document**. To find it and download it:

```php
$documents = $documentsApi->listDocuments(
    tenant_id: $tenantId,
    commercial_transaction_id: $saleId,   // the sale this document belongs to
);
$document = $documents[0];
echo $document->getStatus();             // see below

$pdf = $documentsApi->downloadDocumentPdf(tenant_id: $tenantId, document_id: $document->getId());
copy($pdf->getPathname(), '/var/invoices/' . $document->getFileName());
```

A document is not always ready the moment you register: `getStatus()` tells where it is, and `getHasContent()` says whether there is a PDF to download. If the issue failed, `retryDocument(...)` tries it again (with its own idempotency key, as the first parameter) and `skipDocument(...)` leaves it out.

## Subscriptions (recurring billing)

A subscription bills the customer every `interval_months`, starting on `starts_on`.

1. `createSubscription` with the customer, the interval, the start date, the price list, the monetary policy and its `lines` (what is billed each time). It starts as a draft.
2. `registerSubscription` starts the billing (it computes the next billing date).
3. `getSubscription`, `updateSubscription`, `deleteSubscription` (only the draft).

See the page of [`SubscriptionsApi`](../docs/Api/SubscriptionsApi.md) for every field.

## Import many customers from Excel

1. `downloadCustomerImportTemplate(tenant_id: $t)` gives the Excel template with your catalogs.
2. Fill it in and send it with `importCustomers(...)` (a new idempotency key for each file). The answer is `202` with the id of a **job**: the import runs in the background.
3. `getImportJob(tenant_id: $t, job_id: $id)` tells how it goes; `listImportJobRows` lists each row with its result and errors.

Next: [7. Reference](07-reference.md).
