# Grada\TimciApi\AccountsReceivableApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getSetupProgress()**](AccountsReceivableApi.md#getSetupProgress) | **GET** /v1/tenants/{tenantId}/setup-progress | Which first steps of the setup the entity has done |


## `getSetupProgress()`

```php
getSetupProgress($tenant_id): \Grada\TimciApi\Model\GetSetupProgress200Response
```

Which first steps of the setup the entity has done

Checklist of four booleans: `hasActiveSellableItem`, `hasActivePriceList` and `hasCustomer` (at least one active), and `monetaryPolicyIsDefaultNone`, which is true while the default monetary policy of the entity is \"none\" or there is none. Requires menu.bi.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\AccountsReceivableApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string

try {
    $result = $apiInstance->getSetupProgress($tenant_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AccountsReceivableApi->getSetupProgress: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\GetSetupProgress200Response**](../Model/GetSetupProgress200Response.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
