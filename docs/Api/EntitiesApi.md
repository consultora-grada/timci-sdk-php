# Grada\TimciApi\EntitiesApi

Entities: settings and payment options

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**activatePaymentOption()**](EntitiesApi.md#activatePaymentOption) | **PATCH** /v1/tenants/{tenantId}/entities/{id}/payment-options/{paymentOptionId}/activate | Activate a payment option |
| [**deactivatePaymentOption()**](EntitiesApi.md#deactivatePaymentOption) | **PATCH** /v1/tenants/{tenantId}/entities/{id}/payment-options/{paymentOptionId}/deactivate | Deactivate a payment option |
| [**getEntity()**](EntitiesApi.md#getEntity) | **GET** /v1/tenants/{tenantId}/entities/{id} | Get an entity |
| [**listEntities()**](EntitiesApi.md#listEntities) | **GET** /v1/tenants/{tenantId}/entities | List entities |
| [**listEntityOverdueNotificationPolicies()**](EntitiesApi.md#listEntityOverdueNotificationPolicies) | **GET** /v1/tenants/{tenantId}/entities/{id}/overdue-notification-policies | List the overdue notification policies of an entity |
| [**listOverdueNotificationPolicyCatalog()**](EntitiesApi.md#listOverdueNotificationPolicyCatalog) | **GET** /v1/tenants/{tenantId}/overdue-notification-policies/catalog | List the catalog of overdue notification policies |
| [**updateEntity()**](EntitiesApi.md#updateEntity) | **PATCH** /v1/tenants/{tenantId}/entities/{id} | Update an entity |
| [**updatePaymentOption()**](EntitiesApi.md#updatePaymentOption) | **PATCH** /v1/tenants/{tenantId}/entities/{id}/payment-options/{paymentOptionId} | Update a payment option |


## `activatePaymentOption()`

```php
activatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key): \Grada\TimciApi\Model\Entity
```

Activate a payment option

Mark a payment option as active. Requires entities.update. Emits EntityPaymentOptionActivated when the state changes.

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
$payment_option_id = 'payment_option_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $result = $apiInstance->activatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->activatePaymentOption: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **payment_option_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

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

## `deactivatePaymentOption()`

```php
deactivatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key): \Grada\TimciApi\Model\Entity
```

Deactivate a payment option

Mark a payment option as inactive (cannot remove the last active option). Requires entities.update. Emits EntityPaymentOptionDeactivated when the state changes.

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
$payment_option_id = 'payment_option_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.

try {
    $result = $apiInstance->deactivatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->deactivatePaymentOption: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **payment_option_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |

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

## `updateEntity()`

```php
updateEntity($tenant_id, $id, $idempotency_key, $update_entity_request): \Grada\TimciApi\Model\Entity
```

Update an entity

Update entity. Without menu.allEntities only the tenant's entity. Persisted payment options cannot be removed via paymentOptions; use PATCH .../payment-options/:paymentOptionId/deactivate instead.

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
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$update_entity_request = new \Grada\TimciApi\Model\UpdateEntityRequest(); // \Grada\TimciApi\Model\UpdateEntityRequest

try {
    $result = $apiInstance->updateEntity($tenant_id, $id, $idempotency_key, $update_entity_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->updateEntity: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **update_entity_request** | [**\Grada\TimciApi\Model\UpdateEntityRequest**](../Model/UpdateEntityRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\Entity**](../Model/Entity.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `updatePaymentOption()`

```php
updatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key, $update_payment_option_request): \Grada\TimciApi\Model\Entity
```

Update a payment option

Update a payment option by id while preserving its identity. Requires entities.update. Emits EntityPaymentOptionUpdated when the state changes.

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
$payment_option_id = 'payment_option_id_example'; // string
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$update_payment_option_request = new \Grada\TimciApi\Model\UpdatePaymentOptionRequest(); // \Grada\TimciApi\Model\UpdatePaymentOptionRequest

try {
    $result = $apiInstance->updatePaymentOption($tenant_id, $id, $payment_option_id, $idempotency_key, $update_payment_option_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling EntitiesApi->updatePaymentOption: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |
| **payment_option_id** | **string**|  | |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **update_payment_option_request** | [**\Grada\TimciApi\Model\UpdatePaymentOptionRequest**](../Model/UpdatePaymentOptionRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\Entity**](../Model/Entity.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
