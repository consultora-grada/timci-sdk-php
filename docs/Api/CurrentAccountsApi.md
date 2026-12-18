# Grada\TimciApi\CurrentAccountsApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**downloadCurrentAccountStatementPdf()**](CurrentAccountsApi.md#downloadCurrentAccountStatementPdf) | **GET** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/statement.pdf | Download current-account statement PDF |
| [**getCurrentAccountSettlement()**](CurrentAccountsApi.md#getCurrentAccountSettlement) | **GET** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/settlement | Get the settlement of a current account |
| [**listCurrentAccountAllocations()**](CurrentAccountsApi.md#listCurrentAccountAllocations) | **GET** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/allocations | List the allocations of a current account |
| [**listCurrentAccountMovements()**](CurrentAccountsApi.md#listCurrentAccountMovements) | **GET** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/movements | List the movements of a current account |
| [**listCustomerCurrentAccounts()**](CurrentAccountsApi.md#listCustomerCurrentAccounts) | **GET** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts | List the current accounts of a customer |
| [**previewAllocationEffects()**](CurrentAccountsApi.md#previewAllocationEffects) | **POST** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/allocation-preview | What a cash amount per document would do if it were saved |
| [**proposeAllocations()**](CurrentAccountsApi.md#proposeAllocations) | **POST** /v1/tenants/{tenantId}/customers/{customerId}/current-accounts/{currencyId}/allocation-proposal | FIFO proposal of the allocations of a new or edited collection, credit or debit |


## `downloadCurrentAccountStatementPdf()`

```php
downloadCurrentAccountStatementPdf($tenant_id, $customer_id, $currency_id): \SplFileObject
```

Download current-account statement PDF

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string

try {
    $result = $apiInstance->downloadCurrentAccountStatementPdf($tenant_id, $customer_id, $currency_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->downloadCurrentAccountStatementPdf: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |

### Return type

**\SplFileObject**

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/pdf`, `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCurrentAccountSettlement()`

```php
getCurrentAccountSettlement($tenant_id, $customer_id, $currency_id, $as_of, $as_ofs, $ids): \Grada\TimciApi\Model\GetCurrentAccountSettlement200Response
```

Get the settlement of a current account

Settlement of the open documents of the customer in one currency as of `asOf` (query, YYYY-MM-DD; today in UTC by default): the discount or surcharge that the policy of each document would apply, without registering anything. Query `ids`: JSON array of at most 100 document ids, to settle only those. Query `asOfs`: non-empty JSON array of at most 50 dates, to settle one document on each date; it needs exactly one id in `ids`. Requires customers.currentAccounts.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string
$as_of = 'as_of_example'; // string | Date YYYY-MM-DD; defaults to today
$as_ofs = 'as_ofs_example'; // string | JSON array of up to 50 dates; needs exactly one id in `ids`
$ids = 'ids_example'; // string | JSON array of document ids to settle

try {
    $result = $apiInstance->getCurrentAccountSettlement($tenant_id, $customer_id, $currency_id, $as_of, $as_ofs, $ids);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->getCurrentAccountSettlement: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |
| **as_of** | **string**| Date YYYY-MM-DD; defaults to today | [optional] |
| **as_ofs** | **string**| JSON array of up to 50 dates; needs exactly one id in &#x60;ids&#x60; | [optional] |
| **ids** | **string**| JSON array of document ids to settle | [optional] |

### Return type

[**\Grada\TimciApi\Model\GetCurrentAccountSettlement200Response**](../Model/GetCurrentAccountSettlement200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCurrentAccountAllocations()`

```php
listCurrentAccountAllocations($tenant_id, $customer_id, $currency_id, $range): \Grada\TimciApi\Model\CurrentAccountAllocationPage
```

List the allocations of a current account

Allocations of collections, credits and debits to documents in one currency. Requires customers.currentAccounts.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string
$range = 'range_example'; // string | JSON `[start,end]`, zero based and inclusive; the total comes back in `Content-Range`

try {
    $result = $apiInstance->listCurrentAccountAllocations($tenant_id, $customer_id, $currency_id, $range);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->listCurrentAccountAllocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |
| **range** | **string**| JSON &#x60;[start,end]&#x60;, zero based and inclusive; the total comes back in &#x60;Content-Range&#x60; | [optional] |

### Return type

[**\Grada\TimciApi\Model\CurrentAccountAllocationPage**](../Model/CurrentAccountAllocationPage.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCurrentAccountMovements()`

```php
listCurrentAccountMovements($tenant_id, $customer_id, $currency_id, $range): \Grada\TimciApi\Model\CurrentAccountMovementPage
```

List the movements of a current account

Movements of the current account in one currency, paged with `range` (JSON array, default `[0,24]`). Requires customers.currentAccounts.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string
$range = 'range_example'; // string | JSON `[start,end]`, zero based and inclusive; the total comes back in `Content-Range`

try {
    $result = $apiInstance->listCurrentAccountMovements($tenant_id, $customer_id, $currency_id, $range);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->listCurrentAccountMovements: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |
| **range** | **string**| JSON &#x60;[start,end]&#x60;, zero based and inclusive; the total comes back in &#x60;Content-Range&#x60; | [optional] |

### Return type

[**\Grada\TimciApi\Model\CurrentAccountMovementPage**](../Model/CurrentAccountMovementPage.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCustomerCurrentAccounts()`

```php
listCustomerCurrentAccounts($tenant_id, $customer_id): \Grada\TimciApi\Model\ListCustomerCurrentAccounts200ResponseInner[]
```

List the current accounts of a customer

Current accounts of the customer, one per currency. Requires customers.currentAccounts.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string

try {
    $result = $apiInstance->listCustomerCurrentAccounts($tenant_id, $customer_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->listCustomerCurrentAccounts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\ListCustomerCurrentAccounts200ResponseInner[]**](../Model/ListCustomerCurrentAccounts200ResponseInner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `previewAllocationEffects()`

```php
previewAllocationEffects($tenant_id, $customer_id, $currency_id, $preview_allocation_effects_request): \Grada\TimciApi\Model\PreviewAllocationEffects200Response
```

What a cash amount per document would do if it were saved

No side effects. Same rule as the save: cash a document does not accept is rejected with the same error, and a document that is not available (voided, of another customer or currency, a policy adjustment note, or missing) answers 400 ALLOCATION_TARGET_UNAVAILABLE with its blockers. Repeated documents add up.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string
$preview_allocation_effects_request = new \Grada\TimciApi\Model\PreviewAllocationEffectsRequest(); // \Grada\TimciApi\Model\PreviewAllocationEffectsRequest

try {
    $result = $apiInstance->previewAllocationEffects($tenant_id, $customer_id, $currency_id, $preview_allocation_effects_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->previewAllocationEffects: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |
| **preview_allocation_effects_request** | [**\Grada\TimciApi\Model\PreviewAllocationEffectsRequest**](../Model/PreviewAllocationEffectsRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\PreviewAllocationEffects200Response**](../Model/PreviewAllocationEffects200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `proposeAllocations()`

```php
proposeAllocations($tenant_id, $customer_id, $currency_id, $propose_allocations_request): \Grada\TimciApi\Model\ProposeAllocations200Response
```

FIFO proposal of the allocations of a new or edited collection, credit or debit

No side effects. Amounts are cash. Each line says the nominal it settles, whether it closes, the most it accepts and the note it emits. Saving the lines unchanged gives exactly this result.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrentAccountsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$customer_id = 'customer_id_example'; // string
$currency_id = 'currency_id_example'; // string
$propose_allocations_request = new \Grada\TimciApi\Model\ProposeAllocationsRequest(); // \Grada\TimciApi\Model\ProposeAllocationsRequest

try {
    $result = $apiInstance->proposeAllocations($tenant_id, $customer_id, $currency_id, $propose_allocations_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrentAccountsApi->proposeAllocations: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **customer_id** | **string**|  | |
| **currency_id** | **string**|  | |
| **propose_allocations_request** | [**\Grada\TimciApi\Model\ProposeAllocationsRequest**](../Model/ProposeAllocationsRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\ProposeAllocations200Response**](../Model/ProposeAllocations200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
