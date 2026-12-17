# Grada\TimciApi\PriceListsApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**activatePriceList()**](PriceListsApi.md#activatePriceList) | **POST** /v1/tenants/{tenantId}/price-lists/{id}/activate | Activate a price list |
| [**createPriceList()**](PriceListsApi.md#createPriceList) | **POST** /v1/tenants/{tenantId}/entities/{entityId}/price-lists | Create a price list |
| [**deactivatePriceList()**](PriceListsApi.md#deactivatePriceList) | **POST** /v1/tenants/{tenantId}/price-lists/{id}/deactivate | Deactivate a price list |
| [**getPriceList()**](PriceListsApi.md#getPriceList) | **GET** /v1/tenants/{tenantId}/price-lists/{id} | Get a price list |
| [**listPriceLists()**](PriceListsApi.md#listPriceLists) | **GET** /v1/tenants/{tenantId}/entities/{entityId}/price-lists | List price lists |
| [**updatePriceList()**](PriceListsApi.md#updatePriceList) | **PUT** /v1/tenants/{tenantId}/price-lists/{id} | Update a price list |


## `activatePriceList()`

```php
activatePriceList($tenant_id, $id, $idempotency_key)
```

Activate a price list

Activate price list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $apiInstance->activatePriceList($tenant_id, $id, $idempotency_key);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->activatePriceList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `createPriceList()`

```php
createPriceList($tenant_id, $entity_id, $idempotency_key, $create_price_list_request): \Grada\TimciApi\Model\CreatedResource
```

Create a price list

Create price list for the entity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$entity_id = 'entity_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$create_price_list_request = new \Grada\TimciApi\Model\CreatePriceListRequest(); // \Grada\TimciApi\Model\CreatePriceListRequest

try {
    $result = $apiInstance->createPriceList($tenant_id, $entity_id, $idempotency_key, $create_price_list_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->createPriceList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **entity_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **create_price_list_request** | [**\Grada\TimciApi\Model\CreatePriceListRequest**](../Model/CreatePriceListRequest.md)|  | |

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

## `deactivatePriceList()`

```php
deactivatePriceList($tenant_id, $id, $idempotency_key)
```

Deactivate a price list

Deactivate price list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $apiInstance->deactivatePriceList($tenant_id, $id, $idempotency_key);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->deactivatePriceList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

### Return type

void (empty response body)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getPriceList()`

```php
getPriceList($tenant_id, $id): \Grada\TimciApi\Model\PriceList
```

Get a price list

Get price list by id.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getPriceList($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->getPriceList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\PriceList**](../Model/PriceList.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listPriceLists()`

```php
listPriceLists($tenant_id, $entity_id, $sort, $range, $filter): \Grada\TimciApi\Model\PriceList[]
```

List price lists

List price lists of the entity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$entity_id = 'entity_id_example'; // string
$sort = 'sort_example'; // string
$range = 'range_example'; // string
$filter = 'filter_example'; // string

try {
    $result = $apiInstance->listPriceLists($tenant_id, $entity_id, $sort, $range, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->listPriceLists: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **entity_id** | **string**|  | |
| **sort** | **string**|  | [optional] |
| **range** | **string**|  | [optional] |
| **filter** | **string**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\PriceList[]**](../Model/PriceList.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePriceList()`

```php
updatePriceList($tenant_id, $id, $idempotency_key, $update_price_list_request): \Grada\TimciApi\Model\PriceList
```

Update a price list

Update price list.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\PriceListsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$update_price_list_request = new \Grada\TimciApi\Model\UpdatePriceListRequest(); // \Grada\TimciApi\Model\UpdatePriceListRequest

try {
    $result = $apiInstance->updatePriceList($tenant_id, $id, $idempotency_key, $update_price_list_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling PriceListsApi->updatePriceList: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **update_price_list_request** | [**\Grada\TimciApi\Model\UpdatePriceListRequest**](../Model/UpdatePriceListRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\PriceList**](../Model/PriceList.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
