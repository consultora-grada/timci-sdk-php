# grada/timci-api-client

PHP client for the **Timci REST API**: accounts receivable for your business. With it your system can manage customers and the commercial catalog, issue sales, debits and credits, register collections and apply them to what each customer owes, read current accounts, and download the documents Timci issues.

> **New here? Start with the [guide](guide/README.md).** It tells you what to read, in what order, and has runnable examples. This page is only the 5-minute version.

- Package `grada/timci-api-client`, namespace `Grada\TimciApi`
- PHP **8.2 or later** with `curl`, `json` and `mbstring`; Guzzle 7 (installed by Composer)
- API address: `https://api.timci.global` (already the default; do **not** add `/v1`, every path includes it)

## What you need from Timci

| You need | What it is |
|---|---|
| **A system user** | An email and a password created for your integration. See [How to get your user](#how-to-get-your-user). |
| **Your organization** | Timci calls it a *tenant*. You do not have to be given its id: the first call in the example below asks for it. |

### How to get your user

You cannot sign up for one yourself: the public API has no way to create users. **Timci creates it for you**, so ask your Timci contact. Tell them:

1. **Which organization** (company) the integration works for.
2. **What your system will do**: for example "create customers, issue sales and register collections", or "only read current accounts". Timci decides what to give you; a short list is easier to approve.
3. **Who receives the credentials** on your side.

You get an email and a password for a **system user**, one per integration (so it can be cut off without touching the others). Timci gives it the `integrator` role, which is meant for external systems:

- **It can**: customers and contacts, the commercial catalog, sales, debits, credits, collections, subscriptions, current accounts, documents, and reading taxes, countries, currencies, document types and the data of your organization.
- **It cannot**: change the data of your own organization, its payment options or its monetary policies; read mail bounces or alerts; manage users, roles or organizations. Those calls answer `403`.

If you need something the role does not give, ask Timci; do not look for a workaround. The API has no operation to change a password: keep it in a secret manager or an environment variable (never in the repository), and ask Timci for a new one if you think it has leaked or when you want to rotate it.

## Install

```bash
composer require grada/timci-api-client:^1.2
```

## Your first call

```php
<?php

use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\AuthorizationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

require 'vendor/autoload.php';

// The configuration holds the API address and, after logging in, your access token.
$config = new Configuration();

// 1. Log in. "email" and "password" are those of your system user.
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest(['email' => 'erp@example.com', 'password' => 'your-password']),
);

// 2. Keep the access token in the configuration: every later call sends it as "Authorization: Bearer ...".
$config->setAccessToken($tokens->getAccessToken());

// 3. Ask which organization (tenant) you work in. Almost every call needs its id.
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();

// 4. List the first 10 customers.
//    sort:  JSON text with the field and the direction, ["name","ASC"] or ["name","DESC"]
//    range: JSON text [first,last], zero based and both included: [0,9] means rows 0 to 9
$customers = (new CustomersApi(client: null, config: $config))->listCustomers(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);

foreach ($customers as $customer) {
    echo $customer->getName() . "\n";
}
```

Two habits that avoid most mistakes, both explained in the guide:

- **Always pass arguments by name** (`tenant_id: $tenantId`). The order of the parameters is not the same in every operation.
- **Amounts are texts**: `'1250.50'`, never `1250.5`.

## Where to go next

| I want to... | Read |
|---|---|
| Know what to read and in what order | [guide/README.md](guide/README.md) |
| Understand logging in, the tokens and refreshing them | [guide/02-authentication.md](guide/02-authentication.md) |
| Write correct requests (names, amounts, dates, lists) | [guide/03-conventions.md](guide/03-conventions.md) |
| Create things without creating them twice | [guide/04-idempotency.md](guide/04-idempotency.md) |
| Handle errors and retry | [guide/05-errors.md](guide/05-errors.md) |
| Do a concrete task (customer, sale, collection...) | [guide/06-recipes.md](guide/06-recipes.md) and the scripts in [`examples/`](examples) |
| Find the method for an operation | [guide/07-reference.md](guide/07-reference.md) |

## Versions

The API version is in the URL (`/v1`); a breaking change would go in `/v2`. This package's `MAJOR.MINOR` is that of the API contract it was generated from; the patch is its own. `^1.2` is safe inside `/v1`. What changed in each release: [CHANGELOG.md](CHANGELOG.md).

## Developing this package

`src/` and `docs/` are generated from the public contract: do not edit them by hand. `guide/` and `examples/` are written by hand and are run by the tests.

```bash
scripts/regenerate.sh ../timciai-backend/timci-openapi-public.json   # needs Java and Node
composer install && vendor/bin/phpunit
```

Review the diff, add a line to `CHANGELOG.md` and tag the release. The CI regenerates from `openapi/` and fails if `src/` or `docs/` do not match, runs the tests on the oldest and newest supported PHP, and runs every example against a stand-in of the API.

## License

[MIT](LICENSE). The license covers this client library only; using the Timci API is governed by the terms of service of your Timci account.
