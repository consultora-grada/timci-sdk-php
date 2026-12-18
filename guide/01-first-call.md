# 1. First call

By the end of this page you will have logged in and listed your customers from PHP.

## What you need

- **PHP 8.2 or later**, with the `curl`, `json` and `mbstring` extensions (almost every installation has them).
- **Composer**.
- The **email and password of your system user**, which Timci creates for your integration (see [how to get it](02-authentication.md#how-to-get-your-user)). Nothing else: the API address is already built into the package.

## Install

In your project:

```bash
composer require grada/timci-api-client:^1.2
```

Load Composer's autoloader once, at the start of your program:

```php
require 'vendor/autoload.php';
```

## How the package is organized

| Piece | Where | What it is |
|---|---|---|
| `Configuration` | `Grada\TimciApi\Configuration` | The API address and your access token. You create one and give it to every `…Api` object. |
| `…Api` classes | `Grada\TimciApi\Api\…` | One class per area: `CustomersApi`, `SalesApi`, `CollectionsApi`... Each method is one API operation. |
| Models | `Grada\TimciApi\Model\…` | The objects you send and receive: `CreateCustomerRequest`, `Customer`, `CommercialTransaction`... |
| `ApiException` | `Grada\TimciApi\ApiException` | What a call throws when the API answers an error. |

## The first program

This is the file [`examples/01-first-call.php`](../examples/01-first-call.php), explained line by line.

```php
$config = new Configuration();
```

The configuration. It already points to `https://api.timci.global`. Do not add `/v1` to the address: every path in the package already includes it.

```php
$tokens = (new AuthenticationApi(client: null, config: $config))->login(
    login_request: new LoginRequest([
        'email' => 'erp@example.com',
        'password' => 'your-password',
    ]),
);
```

`AuthenticationApi` groups the operations about logging in. Its first constructor argument is an HTTP client; `null` means "use the default (Guzzle)". `login` receives a `LoginRequest` with your email and password and answers a `TokenPair`: an `accessToken` (opens the doors for a short time) and a `refreshToken` (to get a new access token without asking for the password again).

```php
$config->setAccessToken($tokens->getAccessToken());
```

From this line on, every call made with this `$config` sends `Authorization: Bearer <accessToken>`. You do not build that header yourself.

```php
$tenants = (new AuthorizationApi(client: null, config: $config))->listMyTenants()->getTenants();
$tenantId = $tenants[0]->getId();
```

Your user can work in one or more organizations (*tenants*). This call lists them; each has an `id` and a `name`. Almost every other operation needs the id you choose here, as `tenant_id`. Store it in your configuration: it does not change.

```php
$customers = (new CustomersApi(client: null, config: $config))->listCustomers(
    tenant_id: $tenantId,
    sort: '["name","ASC"]',
    range: '[0,9]',
);
```

A list. `tenant_id` is the organization. `sort` and `range` are **texts that contain JSON** (see [Conventions](03-conventions.md#lists-sorting-paging-and-filtering)). The result is a PHP array of `Customer` objects.

```php
foreach ($customers as $customer) {
    echo $customer->getName() . "\n";
}
```

Each model has one getter per field: `getName()`, `getId()`, `getDefaultCurrencyId()`...

## Run it

```bash
TIMCI_EMAIL=erp@example.com TIMCI_PASSWORD='your-password' php examples/01-first-call.php
```

It prints the organization and the first customers, and the total number of customers (read from a response header: see [Conventions](03-conventions.md#lists-sorting-paging-and-filtering)).

## If it fails

| What you see | Probably | What to do |
|---|---|---|
| `ApiException` with code `401` | Wrong email or password | Check them; login has no other cause. |
| `ApiException` with code `403` | Your user lacks the permission for that operation | Ask Timci to give the role the permission. |
| `ApiException` with code `429` | Too many requests | Wait a minute; do not retry in a tight loop. |
| `ApiException` with code `0` | No connection | Check the network and the address. |
| `Class "Grada\TimciApi\…" not found` | The autoloader is not loaded | Add `require 'vendor/autoload.php';`. |

More in [Errors](05-errors.md).

Next: [2. Authentication](02-authentication.md).
