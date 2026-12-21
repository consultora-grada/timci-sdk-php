# Grada\TimciApi\CurrenciesApi

Currencies (per tenant)

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getCurrency()**](CurrenciesApi.md#getCurrency) | **GET** /v1/tenants/{tenantId}/currencies/{id} | Get a currency |
| [**listCurrencies()**](CurrenciesApi.md#listCurrencies) | **GET** /v1/tenants/{tenantId}/currencies | List currencies |


## `getCurrency()`

```php
getCurrency($tenant_id, $id): \Grada\TimciApi\Model\Currency
```

Get a currency

Get currency by ID. Requires currencies.view permission in the tenant.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrenciesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getCurrency($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrenciesApi->getCurrency: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\Currency**](../Model/Currency.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCurrencies()`

```php
listCurrencies($tenant_id, $sort, $range, $filter, $include_inactive): \Grada\TimciApi\Model\Currency[]
```

List currencies

List currencies. Requires currencies.list permission. includeInactive=true to include inactive.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CurrenciesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string | JSON array e.g. [\"name\",\"ASC\"]
$range = 'range_example'; // string | JSON array e.g. [0,9]
$filter = 'filter_example'; // string | JSON object e.g. {\"code\":{\"operator\":\"contains\",\"value\":\"USD\"}}
$include_inactive = True; // bool

try {
    $result = $apiInstance->listCurrencies($tenant_id, $sort, $range, $filter, $include_inactive);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CurrenciesApi->listCurrencies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**| JSON array e.g. [\&quot;name\&quot;,\&quot;ASC\&quot;] | [optional] |
| **range** | **string**| JSON array e.g. [0,9] | [optional] |
| **filter** | **string**| JSON object e.g. {\&quot;code\&quot;:{\&quot;operator\&quot;:\&quot;contains\&quot;,\&quot;value\&quot;:\&quot;USD\&quot;}} | [optional] |
| **include_inactive** | **bool**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\Currency[]**](../Model/Currency.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
