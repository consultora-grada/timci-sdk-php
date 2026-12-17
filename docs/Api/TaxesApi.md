# Grada\TimciApi\TaxesApi

Tax profile schema and tax calculation

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**calculateTaxes()**](TaxesApi.md#calculateTaxes) | **POST** /v1/tenants/{tenantId}/taxes/calculate | Calculate taxes for document lines |
| [**getCountryTaxProfileSchema()**](TaxesApi.md#getCountryTaxProfileSchema) | **GET** /v1/tenants/{tenantId}/taxes/countries/{countryCode}/profile-schema | Country tax profile schema (attributes, categories, rates) |


## `calculateTaxes()`

```php
calculateTaxes($tenant_id, $calculate_taxes_request): \Grada\TimciApi\Model\CalculateTaxes200Response
```

Calculate taxes for document lines

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\TaxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$calculate_taxes_request = new \Grada\TimciApi\Model\CalculateTaxesRequest(); // \Grada\TimciApi\Model\CalculateTaxesRequest

try {
    $result = $apiInstance->calculateTaxes($tenant_id, $calculate_taxes_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TaxesApi->calculateTaxes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **calculate_taxes_request** | [**\Grada\TimciApi\Model\CalculateTaxesRequest**](../Model/CalculateTaxesRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\CalculateTaxes200Response**](../Model/CalculateTaxes200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getCountryTaxProfileSchema()`

```php
getCountryTaxProfileSchema($tenant_id, $country_code): \Grada\TimciApi\Model\GetCountryTaxProfileSchema200Response
```

Country tax profile schema (attributes, categories, rates)

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\TaxesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$country_code = 'country_code_example'; // string

try {
    $result = $apiInstance->getCountryTaxProfileSchema($tenant_id, $country_code);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling TaxesApi->getCountryTaxProfileSchema: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **country_code** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\GetCountryTaxProfileSchema200Response**](../Model/GetCountryTaxProfileSchema200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
