# Grada\TimciApi\CountriesApi

Countries (per tenant)

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**activateCountry()**](CountriesApi.md#activateCountry) | **PATCH** /v1/tenants/{tenantId}/countries/{id}/activate | Activate a country |
| [**createCountry()**](CountriesApi.md#createCountry) | **POST** /v1/tenants/{tenantId}/countries | Create a country |
| [**deactivateCountry()**](CountriesApi.md#deactivateCountry) | **PATCH** /v1/tenants/{tenantId}/countries/{id}/deactivate | Deactivate a country |
| [**getCountry()**](CountriesApi.md#getCountry) | **GET** /v1/tenants/{tenantId}/countries/{id} | Get a country |
| [**listCountries()**](CountriesApi.md#listCountries) | **GET** /v1/tenants/{tenantId}/countries | List countries |
| [**updateCountry()**](CountriesApi.md#updateCountry) | **PATCH** /v1/tenants/{tenantId}/countries/{id} | Update a country |


## `activateCountry()`

```php
activateCountry($tenant_id, $id, $idempotency_key): mixed
```

Activate a country

Activate a country. Requires countries.activate permission in the tenant.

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
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $result = $apiInstance->activateCountry($tenant_id, $id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->activateCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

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

## `createCountry()`

```php
createCountry($tenant_id, $idempotency_key, $create_country_request): \Grada\TimciApi\Model\CreatedResource
```

Create a country

Create country in tenant. Requires countries.add permission for that tenant.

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
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$create_country_request = new \Grada\TimciApi\Model\CreateCountryRequest(); // \Grada\TimciApi\Model\CreateCountryRequest

try {
    $result = $apiInstance->createCountry($tenant_id, $idempotency_key, $create_country_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->createCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **create_country_request** | [**\Grada\TimciApi\Model\CreateCountryRequest**](../Model/CreateCountryRequest.md)|  | |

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

## `deactivateCountry()`

```php
deactivateCountry($tenant_id, $id, $idempotency_key): mixed
```

Deactivate a country

Deactivate a country. Requires countries.deactivate permission in the tenant.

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
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $result = $apiInstance->deactivateCountry($tenant_id, $id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->deactivateCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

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

## `updateCountry()`

```php
updateCountry($tenant_id, $id, $idempotency_key, $update_country_request): \Grada\TimciApi\Model\Country
```

Update a country

Update a country. Requires countries.update permission in the tenant.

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
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$update_country_request = new \Grada\TimciApi\Model\UpdateCountryRequest(); // \Grada\TimciApi\Model\UpdateCountryRequest

try {
    $result = $apiInstance->updateCountry($tenant_id, $id, $idempotency_key, $update_country_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling CountriesApi->updateCountry: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **update_country_request** | [**\Grada\TimciApi\Model\UpdateCountryRequest**](../Model/UpdateCountryRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\Country**](../Model/Country.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
