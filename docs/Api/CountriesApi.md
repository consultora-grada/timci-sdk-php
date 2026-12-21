# Grada\TimciApi\CountriesApi

Countries (per tenant)

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getCountry()**](CountriesApi.md#getCountry) | **GET** /v1/tenants/{tenantId}/countries/{id} | Get a country |
| [**listCountries()**](CountriesApi.md#listCountries) | **GET** /v1/tenants/{tenantId}/countries | List countries |


## `getCountry()`

```php
getCountry($tenant_id, $id): \Grada\TimciApi\Model\Country
```

Get a country

Get country by ID. Requires countries.view permission in the tenant.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CountriesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getCountry($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->getCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\Country**](../Model/Country.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listCountries()`

```php
listCountries($tenant_id, $sort, $range, $filter, $include_inactive): \Grada\TimciApi\Model\Country[]
```

List countries

List countries of the tenant. Requires countries.list permission for that tenant. includeInactive=true to include inactive.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\CountriesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string | JSON array e.g. [\"name\",\"ASC\"]. Audit: createdBy/createdById & updatedBy/updatedById = user UUID; createdByName & updatedByName = display name.
$range = 'range_example'; // string | JSON array e.g. [0,9]
$filter = 'filter_example'; // string | JSON object e.g. {} or {\"name\":\"Spain\"}
$include_inactive = True; // bool

try {
    $result = $apiInstance->listCountries($tenant_id, $sort, $range, $filter, $include_inactive);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->listCountries: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**| JSON array e.g. [\&quot;name\&quot;,\&quot;ASC\&quot;]. Audit: createdBy/createdById &amp; updatedBy/updatedById &#x3D; user UUID; createdByName &amp; updatedByName &#x3D; display name. | [optional] |
| **range** | **string**| JSON array e.g. [0,9] | [optional] |
| **filter** | **string**| JSON object e.g. {} or {\&quot;name\&quot;:\&quot;Spain\&quot;} | [optional] |
| **include_inactive** | **bool**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\Country[]**](../Model/Country.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
