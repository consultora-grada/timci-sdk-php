# 3. Conventions

How to write requests the API accepts, and how to read what comes back. Read this page once, completely: most "it does not work" problems are one of these rules.

## Named arguments, always

In the generated classes **the order of the parameters changes from one operation to another**:

```php
$sales->createSale($tenant_id, $idempotency_key, $create_sale_request);     // tenant first
$sales->registerSale($idempotency_key, $tenant_id, $id, $fx_rate_input);    // key first
$fxQuote->getFxQuote($currency_id, $tenant_id);                             // currency first
```

If you pass them by position, a swapped pair type-checks (they are all texts) and fails later with a confusing error. **Pass every argument by name.** PHP 8 allows it and the names are always the same as in the documentation of the operation (`tenant_id`, `idempotency_key`, `id`, `customer_id`...):

```php
$sales->registerSale(
    idempotency_key: $key,
    tenant_id: $tenantId,
    id: $saleId,
    fx_rate_input: new FxRateInput(['fx_rate' => '1', 'fx_rate_as_of' => '2026-12-17']),
);
```

Named arguments also let you skip optional ones: `listCustomers(tenant_id: $t, range: '[0,9]')` leaves `sort` and `filter` empty.

## Models: building what you send

A request body is a model object. You build it with an array **whose keys are in `snake_case`**, or with setters:

```php
$body = new CreateCustomerRequest([
    'name' => 'Acme S.A.',
    'document_number' => '30-12345678-9',   // snake_case, even though the JSON field is documentNumber
    'default_payment_term_days' => 30,
]);

// the same, with setters
$body = (new CreateCustomerRequest())
    ->setName('Acme S.A.')
    ->setDocumentNumber('30-12345678-9')
    ->setDefaultPaymentTermDays(30);
```

> **A key written in camelCase is silently ignored.** `'documentNumber' => '...'` does not fail: the field simply does not travel, and the API answers that `documentNumber` is missing. The reference pages in [`docs/Model`](../docs/Model) show the names you must use in the array. The JSON on the wire is camelCase; the SDK converts it for you.

Rules of thumb:

- **Required fields** are marked in the model's page in [`docs/Model`](../docs/Model). Send all of them: a missing one answers `400` with the field in `source`.
- **Fields that are not in the model are dropped** by the API, not rejected. If a value seems to be ignored, check the name.
- **Lists of objects** take a PHP array of models: `'items' => [new CommercialTransactionItemInput([...]), ...]`.
- **Fixed values** (enumerations) have constants: `CreateCustomerRequest::PERSON_TYPE_LEGAL_PERSON`. Use them instead of retyping the text.
- **Nullable fields** accept `null` to say "no value".

## Models: reading what you receive

Every answer is a model with a getter per field:

```php
$customer = $customersApi->getCustomer(tenant_id: $tenantId, id: $id);
echo $customer->getName();
echo $customer->getDefaultCurrencyId();
```

- A field that does not apply comes as `null`. Check before using it.
- **Be tolerant when reading.** New optional fields and new values of an enumeration can appear in the API without a new major version. Ignore what you do not know; do not fail on an unknown value.
- **Creating answers only the id.** `createSale`, `createCustomer`, `createCollection`... answer a `CreatedResource` with `getId()`. To see the document, read it with the matching `get…` call.

## Money, quantities and dates

| What | How it travels | Example |
|---|---|---|
| Amounts | **Text**, never a number | `'1250.50'` |
| Quantities | Text | `'2'`, `'0.5'` |
| Unit prices | Text, up to 6 decimals | `'12.345678'` |
| Other amounts | Text, at most 2 decimals | `'105.00'` |
| Percentages | Text, 0 to 100 | `'10'` |
| Dates | Text `YYYY-MM-DD` | `'2026-12-17'` |
| Ids | UUID in text | `'0b9c2b1e-7f1a-4c8e-9d6e-0e1f2a3b4c5d'` |

**Never use `float` for money.** `1250.50` as a number may become `1250.4999999`. Keep amounts as texts, and calculate with `bcmath` (`bcadd('1250.50', '10.25', 2)`) or a decimal library. `date('Y-m-d')` gives today's date in the format the API wants.

Every id in a path or a query is a UUID: anything else answers `400`.

## Lists: sorting, paging and filtering

Every list operation (`listCustomers`, `listSales`...) takes three optional arguments, all of them **texts containing JSON**:

| Argument | Format | Example |
|---|---|---|
| `sort` | `["field","ASC"]` or `["field","DESC"]` | `'["name","ASC"]'` |
| `range` | `[first,last]`, zero based, **both included** | `'[0,24]'` = 25 rows |
| `filter` | JSON object, one condition per field | see below |

Build them with `json_encode` so you never fight with quotes:

```php
$sales = $salesApi->listSales(
    tenant_id: $tenantId,
    sort: json_encode(['transactionDate', 'DESC']),
    range: json_encode([0, 24]),
    filter: json_encode([
        'customerId' => ['operator' => 'eq', 'value' => $customerId],
        'status' => ['operator' => 'eq', 'value' => 'registered'],
    ]),
);
```

For sales, debits, credits and collections the filter accepts `customerId`, `status`, `currencyId`, `transactionDate`, `amount`, `entityTxnNumber` and `concept`. The operators depend on the field (`eq` for all; `contains` for text; `before`, `after` and `between` for dates; `gt`, `lt` and `between` for amounts). The page of each list in [`docs/Api`](../docs/Api) says what it supports.

**The answer is the array of rows. The total number of rows is not in the body: it comes in the header `Content-Range`** (`customers 0-24/137`: rows 0 to 24 of 137). To read it, call the variant of the method that ends in `WithHttpInfo`, which also returns the status and the headers:

```php
[$customers, $status, $headers] = $customersApi->listCustomersWithHttpInfo(tenant_id: $tenantId, range: '[0,24]');
$total = (int) substr(strrchr($headers['Content-Range'][0], '/'), 1);   // 137
```

To read **everything**, page until a page comes back short:

```php
$all = [];
$pageSize = 100;
for ($first = 0; ; $first += $pageSize) {
    $page = $customersApi->listCustomers(
        tenant_id: $tenantId,
        sort: '["name","ASC"]',
        range: json_encode([$first, $first + $pageSize - 1]),
    );
    array_push($all, ...$page);
    if (count($page) < $pageSize) {
        break;
    }
}
```

Always send a `range`, and always a sensible size: a list without a limit is slow for you and for the API. Some lists answer a page object instead of an array (for example `listCurrentAccountMovements` answers `getData()` and `getTotal()`); the method's page in `docs/Api` says which.

## Files (PDF, images)

An operation that downloads a file (`downloadDocumentPdf`, `downloadCurrentAccountStatementPdf`...) returns an `SplFileObject` on a temporary file. Copy it where you want it; do not read it as text:

```php
$file = $documentsApi->downloadDocumentPdf(tenant_id: $tenantId, document_id: $documentId);
copy($file->getPathname(), '/var/invoices/' . $documentId . '.pdf');
```

The temporary file disappears when the program ends.

## Calls that answer "no content"

Many writes (register, void, update, delete...) answer `204`: success with no body. The method returns `null` (or nothing). If it does not throw, it worked.

## Limits

- **100 requests per minute** (per IP) in general; **20 per minute** for login and refresh. Beyond that the API answers `429` and **did not execute** the request: wait and send it again.
- Keep one `Configuration` and reuse the `…Api` objects: creating them is cheap, but logging in again for every call is not.

Next: [4. Idempotency](04-idempotency.md).
