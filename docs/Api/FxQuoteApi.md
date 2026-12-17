# Grada\TimciApi\FxQuoteApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getFxQuote()**](FxQuoteApi.md#getFxQuote) | **GET** /v1/tenants/{tenantId}/fx-quote | Get the exchange rate to propose |


## `getFxQuote()`

```php
getFxQuote($currency_id, $tenant_id, $entity_id): \Grada\TimciApi\Model\GetFxQuote200Response
```

Get the exchange rate to propose

Exchange rate to propose for a new transaction in `currencyId` (optional `entityId`): the rate to the base currency and its date. `sameAsBase` is true when the currency is the base currency. Requires `sales.add`, `debits.add`, `credits.add` or `collections.add`.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\FxQuoteApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$currency_id = 'currency_id_example'; // string
$tenant_id = 'tenant_id_example'; // string
$entity_id = 'entity_id_example'; // string

try {
    $result = $apiInstance->getFxQuote($currency_id, $tenant_id, $entity_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling FxQuoteApi->getFxQuote: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **currency_id** | **string**|  | |
| **tenant_id** | **string**|  | |
| **entity_id** | **string**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\GetFxQuote200Response**](../Model/GetFxQuote200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
