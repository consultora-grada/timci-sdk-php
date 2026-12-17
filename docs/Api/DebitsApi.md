# Grada\TimciApi\DebitsApi

Debits: draft, register, void and allocation to a document

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createDebit()**](DebitsApi.md#createDebit) | **POST** /v1/tenants/{tenantId}/debits | Create a debit (draft) |
| [**deleteDebit()**](DebitsApi.md#deleteDebit) | **DELETE** /v1/tenants/{tenantId}/debits/{id} | Delete a debit (draft) |
| [**getDebit()**](DebitsApi.md#getDebit) | **GET** /v1/tenants/{tenantId}/debits/{id} | Get a debit |
| [**listDebits()**](DebitsApi.md#listDebits) | **GET** /v1/tenants/{tenantId}/debits | List debits |
| [**registerDebit()**](DebitsApi.md#registerDebit) | **POST** /v1/tenants/{tenantId}/debits/{id}/register | Register a debit |
| [**replaceDebitAllocations()**](DebitsApi.md#replaceDebitAllocations) | **POST** /v1/tenants/{tenantId}/debits/{id}/replace-allocations | Replace the allocations of a debit |
| [**resendDebitNotification()**](DebitsApi.md#resendDebitNotification) | **POST** /v1/tenants/{tenantId}/debits/{id}/resend-notification | Resend the notification of a debit |
| [**updateDebit()**](DebitsApi.md#updateDebit) | **PATCH** /v1/tenants/{tenantId}/debits/{id} | Update a debit |
| [**voidDebit()**](DebitsApi.md#voidDebit) | **POST** /v1/tenants/{tenantId}/debits/{id}/void | Void a debit |


## `createDebit()`

```php
createDebit($tenant_id, $idempotency_key, $create_debit_request): \Grada\TimciApi\Model\CreatedResource
```

Create a debit (draft)

Create a debit in draft. `customerId`, `currencyId` and `transactionDate` (YYYY-MM-DD) are required. Also required: `concept`, `amount` (greater than zero), `monetaryPolicyId` and `dueDate`. Optional: `allocations` (each with `targetTransactionId` and `amount`). Other optional fields: `entityId`, `fxRate`, `fxRateAsOf`, `fxRateManual` and `taxAttributes`. The body is read field by field and no schema describes it: an unknown field is ignored. Money amounts are strings with at most 2 decimals (a unit price, up to 6). Allocations are checked against the amount when the transaction is registered or its allocations are replaced. The number (`entityTxnNumber`) is taken now, from one sequence shared by sales, debits, credits and collections of the entity. Requires debits.add.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$create_debit_request = new \Grada\TimciApi\Model\CreateDebitRequest(); // \Grada\TimciApi\Model\CreateDebitRequest

try {
    $result = $apiInstance->createDebit($tenant_id, $idempotency_key, $create_debit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->createDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **create_debit_request** | [**\Grada\TimciApi\Model\CreateDebitRequest**](../Model/CreateDebitRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\CreatedResource**](../Model/CreatedResource.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `deleteDebit()`

```php
deleteDebit($idempotency_key, $tenant_id, $id): mixed
```

Delete a debit (draft)

Delete a debit. Only a draft can be deleted; its number is not reused. Requires debits.delete.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteDebit($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->deleteDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getDebit()`

```php
getDebit($tenant_id, $id): \Grada\TimciApi\Model\CommercialTransaction
```

Get a debit

Get a debit. Requires debits.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getDebit($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->getDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\CommercialTransaction**](../Model/CommercialTransaction.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDebits()`

```php
listDebits($tenant_id, $sort, $range, $filter): \Grada\TimciApi\Model\CommercialTransaction[]
```

List debits

List debits of the entity. List route: `sort`, `range` and `filter` are JSON strings; the total goes in the `Content-Range` header. Requires debits.list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string | JSON `[\"field\",\"ASC\"|\"DESC\"]`
$range = 'range_example'; // string | JSON `[start,end]`, zero based and inclusive; the total comes back in `Content-Range`
$filter = 'filter_example'; // string | JSON object with the filters of the resource

try {
    $result = $apiInstance->listDebits($tenant_id, $sort, $range, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->listDebits: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**| JSON &#x60;[\&quot;field\&quot;,\&quot;ASC\&quot;|\&quot;DESC\&quot;]&#x60; | [optional] |
| **range** | **string**| JSON &#x60;[start,end]&#x60;, zero based and inclusive; the total comes back in &#x60;Content-Range&#x60; | [optional] |
| **filter** | **string**| JSON object with the filters of the resource | [optional] |

### Return type

[**\Grada\TimciApi\Model\CommercialTransaction[]**](../Model/CommercialTransaction.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `registerDebit()`

```php
registerDebit($idempotency_key, $tenant_id, $id, $fx_rate_input): mixed
```

Register a debit

Register a draft debit. Only a draft can be registered. Body: `fxRate` (greater than zero) and `fxRateAsOf` are required, `fxRateManual` (boolean) is optional; the amount in the base currency is computed by the server (amount × `fxRate`), so `amountInBase` is not needed. A registration that allocates to documents that are no longer available answers 400 `ALLOCATION_TARGET_UNAVAILABLE`. Requires debits.register.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$fx_rate_input = new \Grada\TimciApi\Model\FxRateInput(); // \Grada\TimciApi\Model\FxRateInput

try {
    $result = $apiInstance->registerDebit($idempotency_key, $tenant_id, $id, $fx_rate_input);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->registerDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **fx_rate_input** | [**\Grada\TimciApi\Model\FxRateInput**](../Model/FxRateInput.md)|  | |

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `replaceDebitAllocations()`

```php
replaceDebitAllocations($idempotency_key, $tenant_id, $id, $allocations_request): mixed
```

Replace the allocations of a debit

Replace the allocations of a debit (body: `allocations`, each with `targetTransactionId` and `amount`). It reverts the current allocations and applies the new ones in one step. Only a registered transaction can replace its allocations (not a draft or a voided one), and neither can the reverse of a void or a policy adjustment note. If the new allocations go to documents that are no longer available, it answers 400 `ALLOCATION_TARGET_UNAVAILABLE`; if other documents depend on the current ones, `VOID_BLOCKED_BY_ALLOCATIONS`. Requires debits.update.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$allocations_request = new \Grada\TimciApi\Model\AllocationsRequest(); // \Grada\TimciApi\Model\AllocationsRequest

try {
    $result = $apiInstance->replaceDebitAllocations($idempotency_key, $tenant_id, $id, $allocations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->replaceDebitAllocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **allocations_request** | [**\Grada\TimciApi\Model\AllocationsRequest**](../Model/AllocationsRequest.md)|  | |

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `resendDebitNotification()`

```php
resendDebitNotification($idempotency_key, $tenant_id, $id): \Grada\TimciApi\Model\ResendNotificationResult
```

Resend the notification of a debit

Send again the email that notifies the customer of this debit. Requires outboundEmails.manage.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->resendDebitNotification($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->resendDebitNotification: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\ResendNotificationResult**](../Model/ResendNotificationResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updateDebit()`

```php
updateDebit($idempotency_key, $tenant_id, $id, $update_debit_request): mixed
```

Update a debit

Update a debit. Only a draft can be updated. Send the fields to change. The customer and the entity cannot be changed. Requires debits.update.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$update_debit_request = new \Grada\TimciApi\Model\UpdateDebitRequest(); // \Grada\TimciApi\Model\UpdateDebitRequest

try {
    $result = $apiInstance->updateDebit($idempotency_key, $tenant_id, $id, $update_debit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->updateDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **update_debit_request** | [**\Grada\TimciApi\Model\UpdateDebitRequest**](../Model/UpdateDebitRequest.md)|  | |

### Return type

**mixed**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `voidDebit()`

```php
voidDebit($idempotency_key, $tenant_id, $id): \Grada\TimciApi\Model\VoidTransactionResult
```

Void a debit

Void a registered debit with a reverse transaction. Only a registered debit can be voided, and the reverse of a void cannot be voided. If other documents depend on it, it answers 400 `VOID_BLOCKED_BY_ALLOCATIONS` with the blocking documents and nothing is changed. Requires debits.void.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DebitsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->voidDebit($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DebitsApi->voidDebit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\VoidTransactionResult**](../Model/VoidTransactionResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
