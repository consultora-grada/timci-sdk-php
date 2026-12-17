# Grada\TimciApi\AuthorizationApi

What the current user can do: action codes and organizations

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**listMyActionCodes()**](AuthorizationApi.md#listMyActionCodes) | **GET** /v1/authorization/me/action-codes | List the actions I can perform |
| [**listMyTenants()**](AuthorizationApi.md#listMyTenants) | **GET** /v1/authorization/me/tenants | List my tenants |


## `listMyActionCodes()`

```php
listMyActionCodes(): \Grada\TimciApi\Model\ListMyActionCodes200Response
```

List the actions I can perform

Action codes the user can perform (for menu and UI).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\AuthorizationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listMyActionCodes();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorizationApi->listMyActionCodes: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Grada\TimciApi\Model\ListMyActionCodes200Response**](../Model/ListMyActionCodes200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMyTenants()`

```php
listMyTenants(): \Grada\TimciApi\Model\ListMyTenants200Response
```

List my tenants

Tenants in which the user has a role assigned (active only).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\AuthorizationApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);

try {
    $result = $apiInstance->listMyTenants();
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthorizationApi->listMyTenants: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

This endpoint does not need any parameter.

### Return type

[**\Grada\TimciApi\Model\ListMyTenants200Response**](../Model/ListMyTenants200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
