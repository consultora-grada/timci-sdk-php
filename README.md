# grada/timci-api-client

PHP client for the **Timci REST API** (accounts receivable: customers, catalog, sales, debits, credits, collections, allocations, subscriptions, current accounts, documents). It is **generated** from the public OpenAPI contract with OpenAPI Generator; do not edit `src/` or `docs/` by hand.

- Package: `grada/timci-api-client` — namespace `Grada\TimciApi`
- PHP **8.2 or later**, Guzzle 7
- API origin: `https://api.timci.global` (the default host; business paths already include `/v1`, do not add it)

## Install

```bash
composer require grada/timci-api-client:^1.0
```

## Versions

| What | How it is numbered |
|---|---|
| API | Only the major, in the URL (`/v1`). A breaking change goes in `/v2`, never in `/v1`. |
| Contract | `info.version` of the OpenAPI document (`MAJOR.MINOR.PATCH`). |
| This SDK | `MAJOR.MINOR` is the contract's; the patch is the SDK's own (generator fix, docs, dependency). SDK `1.4.x` matches contract `1.4`. |

`^1.4` is safe inside `/v1`. The contract used for each release is kept in `openapi/timci-openapi-public.json`; the changes of every release are in [CHANGELOG.md](CHANGELOG.md).

## Quick start

You get a **system user** (email and password) from Timci. It can only do what its roles allow: anything else answers `403`.

```php
use Grada\TimciApi\Api\AuthenticationApi;
use Grada\TimciApi\Api\CustomersApi;
use Grada\TimciApi\Configuration;
use Grada\TimciApi\Model\LoginRequest;

$auth = new AuthenticationApi();
$tokens = $auth->login(new LoginRequest(['email' => 'erp@example.com', 'password' => '...']));

$config = (new Configuration())->setAccessToken($tokens->getAccessToken());
$customers = new CustomersApi(null, $config);

$list = $customers->listCustomers($tenantId, sort: '["name","ASC"]', range: '[0,24]');
```

### Refreshing the token

`POST /v1/auth/refresh` with the `refreshToken` returns a **new pair**. Each refresh token works **once**: store the new `refreshToken` from every response and discard the old one. Never send two refreshes with the same token (one retry is allowed within 30 seconds if the response was lost): the API treats a second use as theft and revokes **all** sessions of that user. **Serialize refreshes in one place of your code.**

### Writes need an `Idempotency-Key`

Every `POST`, `PUT`, `PATCH` and `DELETE` (except login, refresh, logout and the previews that do not write) takes the key as an argument (`$idempotency_key`). Use **a new key per operation and the same key to retry it**: a retry returns the stored answer instead of running twice.

```php
$id = $customers->createCustomer($tenantId, 'order-2026-000123', $body)->getId();
```

Creating answers the id, not the document: read it with the matching `get…` call.

### Errors

Errors throw `Grada\TimciApi\ApiException`. Decide by the HTTP status (`$e->getCode()`) and the `code` in the JSON body (`$e->getResponseBody()`):

```json
{ "errors": [ { "code": "VALIDATION", "message": "name is required", "source": "name" } ] }
```

The order of answers is 401 (no valid token), 403 (no permission), then 400 (invalid request).

### Things to know

- **Money and quantities are strings** (`"1250.50"`, never a number), with at most 2 decimals (a unit price, up to 6).
- **Every id is a UUID.**
- **Lists** take `sort`, `range` and `filter` as JSON-encoded strings and answer an array; the total is in the `Content-Range` header (read it with the `…WithHttpInfo` variant of the call).
- **Be tolerant on read.** A new optional field, or a new value in an enumeration, is a *minor* change of the contract: ignore what you do not know.
- Fields that are not in a request schema are dropped silently by the API, not rejected.
- Files (PDF, logo) are binary: read the body as bytes.

Every operation and model is documented in [`docs/`](docs/Api).

## Developing this package

`src/` and `docs/` come from the contract. To update them:

```bash
scripts/regenerate.sh ../timciai-backend/timci-openapi-public.json   # needs Java and Node
composer install && vendor/bin/phpunit
```

Review the diff, add a line to `CHANGELOG.md` and tag the release. The CI regenerates from `openapi/` and fails if `src/` or `docs/` do not match, and runs the tests on the oldest and the newest supported PHP.

## License

[MIT](LICENSE). The license covers this client library only; using the Timci API is governed by the terms of service of your Timci account.
