# Grada\TimciApi\EntitiesApi

Entities: the entity of your organization and its settings

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getEntity()**](EntitiesApi.md#getEntity) | **GET** /v1/tenants/{tenantId}/entities/{id} | Get an entity |
| [**listEntities()**](EntitiesApi.md#listEntities) | **GET** /v1/tenants/{tenantId}/entities | List entities |
| [**listEntityOverdueNotificationPolicies()**](EntitiesApi.md#listEntityOverdueNotificationPolicies) | **GET** /v1/tenants/{tenantId}/entities/{id}/overdue-notification-policies | List the overdue notification policies of an entity |
| [**listOverdueNotificationPolicyCatalog()**](EntitiesApi.md#listOverdueNotificationPolicyCatalog) | **GET** /v1/tenants/{tenantId}/overdue-notification-policies/catalog | List the catalog of overdue notification policies |


## `getEntity()`

```php
getEntity($tenant_id, $id): \Grada\TimciApi\Model\Entity
```

Get an entity

Get entity by id. Without menu.allEntities only the tenant's entity is allowed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\EntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getEntity($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->getEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\Entity**](../Model/Entity.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEntities()`

```php
listEntities($tenant_id, $sort, $range, $filter, $include_inactive): \Grada\TimciApi\Model\Entity[]
```

List entities

List entities. With menu.allEntities: all; without it: only the tenant's. includeInactive=true to include inactive.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\EntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string
$range = 'range_example'; // string
$filter = 'filter_example'; // string
$include_inactive = True; // bool

try {
    $result = $apiInstance->listEntities($tenant_id, $sort, $range, $filter, $include_inactive);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->listEntities: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**|  | [optional] |
| **range** | **string**|  | [optional] |
| **filter** | **string**|  | [optional] |
| **include_inactive** | **bool**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\Entity[]**](../Model/Entity.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEntityOverdueNotificationPolicies()`

```php
listEntityOverdueNotificationPolicies($tenant_id, $id): \Grada\TimciApi\Model\OverdueNotificationPolicyList
```

List the overdue notification policies of an entity

List overdue notification policies available for this entity. Without menu.allEntities only the tenant's entity is allowed.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\EntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->listEntityOverdueNotificationPolicies($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->listEntityOverdueNotificationPolicies: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\OverdueNotificationPolicyList**](../Model/OverdueNotificationPolicyList.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOverdueNotificationPolicyCatalog()`

```php
listOverdueNotificationPolicyCatalog($tenant_id): \Grada\TimciApi\Model\OverdueNotificationPolicyList
```

List the catalog of overdue notification policies

List all overdue notification policies (global catalog for UI).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\EntitiesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string

try {
    $result = $apiInstance->listOverdueNotificationPolicyCatalog($tenant_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->listOverdueNotificationPolicyCatalog: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\OverdueNotificationPolicyList**](../Model/OverdueNotificationPolicyList.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
