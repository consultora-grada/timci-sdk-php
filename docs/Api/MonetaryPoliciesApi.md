# Grada\TimciApi\MonetaryPoliciesApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getMonetaryPolicy()**](MonetaryPoliciesApi.md#getMonetaryPolicy) | **GET** /v1/tenants/{tenantId}/entities/{entityId}/monetary-policies/{id} | Get a monetary policy |
| [**listMonetaryPolicies()**](MonetaryPoliciesApi.md#listMonetaryPolicies) | **GET** /v1/tenants/{tenantId}/entities/{entityId}/monetary-policies | List monetary policies |
| [**listMonetaryPolicyKinds()**](MonetaryPoliciesApi.md#listMonetaryPolicyKinds) | **GET** /v1/tenants/{tenantId}/monetary-policy-kinds | List the monetary policy kinds |


## `getMonetaryPolicy()`

```php
getMonetaryPolicy($tenant_id, $entity_id, $id): \Grada\TimciApi\Model\MonetaryPolicy
```

Get a monetary policy

Get monetary policy by id.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\MonetaryPoliciesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$entity_id = 'entity_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getMonetaryPolicy($tenant_id, $entity_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MonetaryPoliciesApi->getMonetaryPolicy: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **entity_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\MonetaryPolicy**](../Model/MonetaryPolicy.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMonetaryPolicies()`

```php
listMonetaryPolicies($tenant_id, $entity_id, $sort, $range, $filter, $include_inactive): \Grada\TimciApi\Model\MonetaryPolicy[]
```

List monetary policies

List monetary policies for the entity. With menu.allEntities: all entities (optional filter.entityId); without it: only the path entity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\MonetaryPoliciesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$entity_id = 'entity_id_example'; // string
$sort = 'sort_example'; // string | JSON `[\"field\",\"ASC\"|\"DESC\"]`
$range = 'range_example'; // string | JSON `[start,end]`, zero based and inclusive; the total comes back in `Content-Range`
$filter = 'filter_example'; // string | JSON object with the filters of the resource
$include_inactive = True; // bool | Also list deactivated policies

try {
    $result = $apiInstance->listMonetaryPolicies($tenant_id, $entity_id, $sort, $range, $filter, $include_inactive);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MonetaryPoliciesApi->listMonetaryPolicies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **entity_id** | **string**|  | |
| **sort** | **string**| JSON &#x60;[\&quot;field\&quot;,\&quot;ASC\&quot;|\&quot;DESC\&quot;]&#x60; | [optional] |
| **range** | **string**| JSON &#x60;[start,end]&#x60;, zero based and inclusive; the total comes back in &#x60;Content-Range&#x60; | [optional] |
| **filter** | **string**| JSON object with the filters of the resource | [optional] |
| **include_inactive** | **bool**| Also list deactivated policies | [optional] |

### Return type

[**\Grada\TimciApi\Model\MonetaryPolicy[]**](../Model/MonetaryPolicy.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listMonetaryPolicyKinds()`

```php
listMonetaryPolicyKinds($tenant_id, $capability): \Grada\TimciApi\Model\ListMonetaryPolicyKinds200ResponseInner[]
```

List the monetary policy kinds

List monetary policy kind catalog.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\MonetaryPoliciesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$capability = 'capability_example'; // string | Only the kinds that have this capability

try {
    $result = $apiInstance->listMonetaryPolicyKinds($tenant_id, $capability);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling MonetaryPoliciesApi->listMonetaryPolicyKinds: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **capability** | **string**| Only the kinds that have this capability | [optional] |

### Return type

[**\Grada\TimciApi\Model\ListMonetaryPolicyKinds200ResponseInner[]**](../Model/ListMonetaryPolicyKinds200ResponseInner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
