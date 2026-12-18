# 7. Reference: which method does what

The package has two kinds of documentation:

- **This guide** explains how to use the API and what each task needs.
- **[`docs/Api`](../docs/Api)** and **[`docs/Model`](../docs/Model)** are generated from the API contract: one page per class and per model, listing **every parameter, its type, whether it is required, and what the operation answers**. Use them to look up a detail; they do not teach, they inform.

## Find a method

Each `…Api` class groups one area. Its page in `docs/Api` lists all its methods with the HTTP call behind each.

| Area | Class | Page | Typical use |
|---|---|---|---|
| Login, refresh, who am I | `AuthenticationApi` | [docs](../docs/Api/AuthenticationApi.md) | [Authentication](02-authentication.md) |
| Organizations and permissions of my user | `AuthorizationApi` | [docs](../docs/Api/AuthorizationApi.md) | [First call](01-first-call.md) |
| Your organization (entity), payment options | `EntitiesApi` | [docs](../docs/Api/EntitiesApi.md) | [Recipes](06-recipes.md#prepare-find-the-ids-you-will-need) |
| Customers and their contacts | `CustomersApi` | [docs](../docs/Api/CustomersApi.md) | [Customers](06-recipes.md#customers) |
| Excel import of customers | `CustomersApi`, `ImportJobsApi` | [docs](../docs/Api/ImportJobsApi.md) | [Import](06-recipes.md#import-many-customers-from-excel) |
| Products and services | `SellableItemsApi` | [docs](../docs/Api/SellableItemsApi.md) | catalog |
| Price lists and prices | `PriceListsApi`, `PriceListItemsApi` | [docs](../docs/Api/PriceListsApi.md) | catalog |
| Interest and discount rules | `MonetaryPoliciesApi` | [docs](../docs/Api/MonetaryPoliciesApi.md) | [Bill a sale](06-recipes.md#bill-a-sale) |
| Sales | `SalesApi` | [docs](../docs/Api/SalesApi.md) | [Bill a sale](06-recipes.md#bill-a-sale) |
| Debits | `DebitsApi` | [docs](../docs/Api/DebitsApi.md) | [Debits and credits](06-recipes.md#debits-and-credits) |
| Credits | `CreditsApi` | [docs](../docs/Api/CreditsApi.md) | [Debits and credits](06-recipes.md#debits-and-credits) |
| Collections (payments received) | `CollectionsApi` | [docs](../docs/Api/CollectionsApi.md) | [Receive a payment](06-recipes.md#receive-a-payment-and-apply-it) |
| Exchange rate to propose | `FxQuoteApi` | [docs](../docs/Api/FxQuoteApi.md) | before registering |
| Balances, movements, allocation proposals, statement | `CurrentAccountsApi` | [docs](../docs/Api/CurrentAccountsApi.md) | [Current account](06-recipes.md#see-what-a-customer-owes) |
| Recurring billing | `SubscriptionsApi` | [docs](../docs/Api/SubscriptionsApi.md) | [Subscriptions](06-recipes.md#subscriptions-recurring-billing) |
| Documents issued, PDFs, logo and templates | `DocumentsApi` | [docs](../docs/Api/DocumentsApi.md) | [Documents](06-recipes.md#documents-and-pdfs) |
| Taxes | `TaxesApi` | [docs](../docs/Api/TaxesApi.md) | before creating a sale |
| Emails sent to customers, bounces | `NotificationsApi` | [docs](../docs/Api/NotificationsApi.md) | follow up |
| Countries, currencies, document types | `CountriesApi`, `CurrenciesApi`, `DocumentTypesApi` | [docs](../docs/Api) | [Prepare](06-recipes.md#prepare-find-the-ids-you-will-need) |
| Pending alerts and set-up progress | `AccountsReceivableApi` | [docs](../docs/Api/AccountsReceivableApi.md) | monitoring |

## How a method is named

The method is named after the operation: **verb + thing**.

| Prefix | Does | Example |
|---|---|---|
| `list…` | A page of rows | `listCustomers` |
| `get…` | One row by id | `getCustomer` |
| `create…` | Creates, answers the id | `createCustomer` |
| `update…` | Changes fields | `updateCustomer` |
| `delete…` | Deletes a draft | `deleteSale` |
| `register…` | Makes a draft official | `registerSale` |
| `void…` | Cancels a registered document | `voidSale` |
| `activate…`, `deactivate…` | Turn a record on or off | `deactivateCustomer` |
| `download…` | Returns a file | `downloadDocumentPdf` |

Two variants exist for every method:

- `xxxWithHttpInfo(...)` returns `[answer, status, headers]` instead of just the answer. You need it to read headers such as `Content-Range`.
- `xxxAsync(...)` returns a promise, for concurrent calls with Guzzle.

## Where each model is documented

Every request and answer object has a page in [`docs/Model`](../docs/Model). The ones you will use most:

| Model | What it is |
|---|---|
| `CreateCustomerRequest`, `Customer` | A customer: what you send and what you read |
| `CreateSaleRequest`, `CommercialTransaction` | A sale (also debit, credit and collection when you read them) |
| `CommercialTransactionItemInput` | A line of a sale, debit or credit |
| `CreateCollectionRequest`, `AllocationInput` | A collection and the documents it pays |
| `FxRateInput` | The exchange rate needed to register |
| `CreatedResource` | The answer of every `create…`: just the `id` |
| `ErrorResponse` | The body of an error |

## The API contract

The exact description of the API this package was generated from is [`openapi/timci-openapi-public.json`](../openapi/timci-openapi-public.json) (OpenAPI 3.1). You can open it in Postman or Swagger UI, or use it to generate a client in another language.

If something in this guide and in that file disagree, the file is right: tell us.
