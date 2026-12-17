# Grada\TimciApi\CreditsApi

Credits: draft, register, void and allocation to documents

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**createCredit()**](CreditsApi.md#createCredit) | **POST** /v1/tenants/{tenantId}/credits | Create a credit (draft) |
| [**deleteCredit()**](CreditsApi.md#deleteCredit) | **DELETE** /v1/tenants/{tenantId}/credits/{id} | Delete a credit (draft) |
| [**getCredit()**](CreditsApi.md#getCredit) | **GET** /v1/tenants/{tenantId}/credits/{id} | Get a credit |
| [**listCredits()**](CreditsApi.md#listCredits) | **GET** /v1/tenants/{tenantId}/credits | List credits |
| [**registerCredit()**](CreditsApi.md#registerCredit) | **POST** /v1/tenants/{tenantId}/credits/{id}/register | Register a credit |
| [**replaceCreditAllocations()**](CreditsApi.md#replaceCreditAllocations) | **POST** /v1/tenants/{tenantId}/credits/{id}/replace-allocations | Replace the allocations of a credit |
| [**resendCreditNotification()**](CreditsApi.md#resendCreditNotification) | **POST** /v1/tenants/{tenantId}/credits/{id}/resend-notification | Resend the notification of a credit |
| [**setCreditHoldFromAutoAllocation()**](CreditsApi.md#setCreditHoldFromAutoAllocation) | **POST** /v1/tenants/{tenantId}/credits/{id}/hold-from-auto-allocation | Keep a credit out of the automatic allocation |
| [**updateCredit()**](CreditsApi.md#updateCredit) | **PATCH** /v1/tenants/{tenantId}/credits/{id} | Update a credit |
| [**voidCredit()**](CreditsApi.md#voidCredit) | **POST** /v1/tenants/{tenantId}/credits/{id}/void | Void a credit |


## `createCredit()`

```php
createCredit($tenant_id, $idempotency_key, $create_credit_request): \Grada\TimciApi\Model\CreatedResource
```

Create a credit (draft)

Create a credit in draft. `customerId`, `currencyId` and `transactionDate` (YYYY-MM-DD) are required. Also required: `concept` and `amount` (greater than zero). Optional: `allocations` (each with `targetTransactionId` and `amount`) and `holdFromAutoAllocation`. Other optional fields: `entityId`, `fxRate`, `fxRateAsOf`, `fxRateManual` and `taxAttributes`. The body is read field by field and no schema describes it: an unknown field is ignored. Money amounts are strings with at most 2 decimals (a unit price, up to 6). Allocations are checked against the amount when the transaction is registered or its allocations are replaced. The number (`entityTxnNumber`) is taken now, from one sequence shared by sales, debits, credits and collections of the entity. Requires credits.add.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$create_credit_request = new \Grada\TimciApi\Model\CreateCreditRequest(); // \Grada\TimciApi\Model\CreateCreditRequest

try {
    $result = $apiInstance->createCredit($tenant_id, $idempotency_key, $create_credit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->createCredit: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **create_credit_request** | [**\Grada\TimciApi\Model\CreateCreditRequest**](../Model/CreateCreditRequest.md)|  | |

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

## `deleteCredit()`

```php
deleteCredit($idempotency_key, $tenant_id, $id): mixed
```

Delete a credit (draft)

Delete a credit. Only a draft can be deleted; its number is not reused. Requires credits.delete.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->deleteCredit($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->deleteCredit: ', $e->getMessage(), PHP_EOL;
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

## `getCredit()`

```php
getCredit($tenant_id, $id): \Grada\TimciApi\Model\CommercialTransaction
```

Get a credit

Get a credit. Requires credits.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getCredit($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->getCredit: ', $e->getMessage(), PHP_EOL;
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

## `listCredits()`

```php
listCredits($tenant_id, $sort, $range, $filter): \Grada\TimciApi\Model\CommercialTransaction[]
```

List credits

List credits of the entity. List route: `sort`, `range` and `filter` are JSON strings; the total goes in the `Content-Range` header. Requires credits.list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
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
    $result = $apiInstance->listCredits($tenant_id, $sort, $range, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->listCredits: ', $e->getMessage(), PHP_EOL;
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

## `registerCredit()`

```php
registerCredit($idempotency_key, $tenant_id, $id, $fx_rate_input): mixed
```

Register a credit

Register a draft credit. Only a draft can be registered. Body: `fxRate` (greater than zero) and `fxRateAsOf` are required, `fxRateManual` (boolean) is optional; the amount in the base currency is computed by the server (amount × `fxRate`), so `amountInBase` is not needed. A registration that allocates to documents that are no longer available answers 400 `ALLOCATION_TARGET_UNAVAILABLE`. Requires credits.register.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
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
    $result = $apiInstance->registerCredit($idempotency_key, $tenant_id, $id, $fx_rate_input);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->registerCredit: ', $e->getMessage(), PHP_EOL;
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

## `replaceCreditAllocations()`

```php
replaceCreditAllocations($idempotency_key, $tenant_id, $id, $allocations_request): mixed
```

Replace the allocations of a credit

Replace the allocations of a credit (body: `allocations`, each with `targetTransactionId` and `amount`). It reverts the current allocations and applies the new ones in one step. Only a registered transaction can replace its allocations (not a draft or a voided one), and neither can the reverse of a void or a policy adjustment note. If the new allocations go to documents that are no longer available, it answers 400 `ALLOCATION_TARGET_UNAVAILABLE`; if other documents depend on the current ones, `VOID_BLOCKED_BY_ALLOCATIONS`. Requires credits.update.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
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
    $result = $apiInstance->replaceCreditAllocations($idempotency_key, $tenant_id, $id, $allocations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->replaceCreditAllocations: ', $e->getMessage(), PHP_EOL;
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

## `resendCreditNotification()`

```php
resendCreditNotification($idempotency_key, $tenant_id, $id): \Grada\TimciApi\Model\ResendNotificationResult
```

Resend the notification of a credit

Send again the email that notifies the customer of this credit. Requires outboundEmails.manage.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->resendCreditNotification($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->resendCreditNotification: ', $e->getMessage(), PHP_EOL;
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

## `setCreditHoldFromAutoAllocation()`

```php
setCreditHoldFromAutoAllocation($idempotency_key, $tenant_id, $id, $hold_from_auto_allocation_request): mixed
```

Keep a credit out of the automatic allocation

Set `holdFromAutoAllocation` (boolean, in the body) of the credit: when true, the automatic allocation that runs when a sale is registered does not use its balance. A voided credit cannot be changed. Requires credits.update.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$hold_from_auto_allocation_request = new \Grada\TimciApi\Model\HoldFromAutoAllocationRequest(); // \Grada\TimciApi\Model\HoldFromAutoAllocationRequest

try {
    $result = $apiInstance->setCreditHoldFromAutoAllocation($idempotency_key, $tenant_id, $id, $hold_from_auto_allocation_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->setCreditHoldFromAutoAllocation: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **hold_from_auto_allocation_request** | [**\Grada\TimciApi\Model\HoldFromAutoAllocationRequest**](../Model/HoldFromAutoAllocationRequest.md)|  | |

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

## `updateCredit()`

```php
updateCredit($idempotency_key, $tenant_id, $id, $update_debit_request): mixed
```

Update a credit

Update a credit. Only a draft can be updated. Send the fields to change. The customer and the entity cannot be changed. Requires credits.update.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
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
    $result = $apiInstance->updateCredit($idempotency_key, $tenant_id, $id, $update_debit_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->updateCredit: ', $e->getMessage(), PHP_EOL;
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

## `voidCredit()`

```php
voidCredit($idempotency_key, $tenant_id, $id): \Grada\TimciApi\Model\VoidTransactionResult
```

Void a credit

Void a registered credit with a reverse transaction. Only a registered credit can be voided, and the reverse of a void cannot be voided. If other documents depend on it, it answers 400 `VOID_BLOCKED_BY_ALLOCATIONS` with the blocking documents and nothing is changed. Requires credits.void.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CreditsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->voidCredit($idempotency_key, $tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CreditsApi->voidCredit: ', $e->getMessage(), PHP_EOL;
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
