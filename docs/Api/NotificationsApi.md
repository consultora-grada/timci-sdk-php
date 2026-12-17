# Grada\TimciApi\NotificationsApi

Outbound emails and bounces

All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**acknowledgeEmailBounce()**](NotificationsApi.md#acknowledgeEmailBounce) | **POST** /v1/tenants/{tenantId}/email-bounces/{bounceId}/acknowledge | Acknowledge an email bounce |
| [**getEmailBounce()**](NotificationsApi.md#getEmailBounce) | **GET** /v1/tenants/{tenantId}/email-bounces/{bounceId} | Get email bounce by id |
| [**getOutboundEmail()**](NotificationsApi.md#getOutboundEmail) | **GET** /v1/tenants/{tenantId}/outbound-emails/{messageId} | Get outbound email by id |
| [**listEmailBounces()**](NotificationsApi.md#listEmailBounces) | **GET** /v1/tenants/{tenantId}/email-bounces | List email bounces for tenant |
| [**listOutboundEmailAttempts()**](NotificationsApi.md#listOutboundEmailAttempts) | **GET** /v1/tenants/{tenantId}/outbound-emails/{messageId}/attempts | List SMTP attempts for an outbound email |
| [**listOutboundEmails()**](NotificationsApi.md#listOutboundEmails) | **GET** /v1/tenants/{tenantId}/outbound-emails | List outbound email messages |
| [**retryOutboundEmail()**](NotificationsApi.md#retryOutboundEmail) | **POST** /v1/tenants/{tenantId}/outbound-emails/{messageId}/retry | Retry a failed/cancelled outbound email |
| [**retryOutboundEmails()**](NotificationsApi.md#retryOutboundEmails) | **POST** /v1/tenants/{tenantId}/outbound-emails/retry-batch | Retry multiple outbound emails |


## `acknowledgeEmailBounce()`

```php
acknowledgeEmailBounce($idempotency_key, $tenant_id, $bounce_id): mixed
```

Acknowledge an email bounce

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$bounce_id = 'bounce_id_example'; // string

try {
    $result = $apiInstance->acknowledgeEmailBounce($idempotency_key, $tenant_id, $bounce_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->acknowledgeEmailBounce: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **bounce_id** | **string**|  | |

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

## `getEmailBounce()`

```php
getEmailBounce($tenant_id, $bounce_id): \Grada\TimciApi\Model\EmailBounce
```

Get email bounce by id

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$bounce_id = 'bounce_id_example'; // string

try {
    $result = $apiInstance->getEmailBounce($tenant_id, $bounce_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->getEmailBounce: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **bounce_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\EmailBounce**](../Model/EmailBounce.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `getOutboundEmail()`

```php
getOutboundEmail($tenant_id, $message_id): \Grada\TimciApi\Model\OutboundEmail
```

Get outbound email by id

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$message_id = 'message_id_example'; // string

try {
    $result = $apiInstance->getOutboundEmail($tenant_id, $message_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->getOutboundEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **message_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\OutboundEmail**](../Model/OutboundEmail.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listEmailBounces()`

```php
listEmailBounces($tenant_id, $sort, $range, $filter): \Grada\TimciApi\Model\EmailBounce[]
```

List email bounces for tenant

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string
$range = 'range_example'; // string
$filter = 'filter_example'; // string

try {
    $result = $apiInstance->listEmailBounces($tenant_id, $sort, $range, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->listEmailBounces: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**|  | [optional] |
| **range** | **string**|  | [optional] |
| **filter** | **string**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\EmailBounce[]**](../Model/EmailBounce.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOutboundEmailAttempts()`

```php
listOutboundEmailAttempts($tenant_id, $message_id): \Grada\TimciApi\Model\ListOutboundEmailAttempts200ResponseInner[]
```

List SMTP attempts for an outbound email

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$message_id = 'message_id_example'; // string

try {
    $result = $apiInstance->listOutboundEmailAttempts($tenant_id, $message_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->listOutboundEmailAttempts: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **message_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\ListOutboundEmailAttempts200ResponseInner[]**](../Model/ListOutboundEmailAttempts200ResponseInner.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listOutboundEmails()`

```php
listOutboundEmails($tenant_id, $sort, $range, $filter): \Grada\TimciApi\Model\OutboundEmail[]
```

List outbound email messages

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$sort = 'sort_example'; // string
$range = 'range_example'; // string
$filter = 'filter_example'; // string

try {
    $result = $apiInstance->listOutboundEmails($tenant_id, $sort, $range, $filter);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->listOutboundEmails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **sort** | **string**|  | [optional] |
| **range** | **string**|  | [optional] |
| **filter** | **string**|  | [optional] |

### Return type

[**\Grada\TimciApi\Model\OutboundEmail[]**](../Model/OutboundEmail.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `retryOutboundEmail()`

```php
retryOutboundEmail($idempotency_key, $tenant_id, $message_id): mixed
```

Retry a failed/cancelled outbound email

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$message_id = 'message_id_example'; // string

try {
    $result = $apiInstance->retryOutboundEmail($idempotency_key, $tenant_id, $message_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->retryOutboundEmail: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **message_id** | **string**|  | |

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

## `retryOutboundEmails()`

```php
retryOutboundEmails($idempotency_key, $tenant_id, $outbound_email_ids_request): \Grada\TimciApi\Model\BatchRetryResult
```

Retry multiple outbound emails

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\NotificationsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$idempotency_key = 'idempotency_key_example'; // string | Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries `Idempotent-Replayed: true`.
$tenant_id = 'tenant_id_example'; // string
$outbound_email_ids_request = new \Grada\TimciApi\Model\OutboundEmailIdsRequest(); // \Grada\TimciApi\Model\OutboundEmailIdsRequest

try {
    $result = $apiInstance->retryOutboundEmails($idempotency_key, $tenant_id, $outbound_email_ids_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling NotificationsApi->retryOutboundEmails: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **idempotency_key** | **string**| Required on this write route. A client-generated key (1 to 255 printable ASCII characters, UUID recommended), reused only to retry the same request. Valid 24 hours, per tenant and user. Errors: 400 IDEMPOTENCY_KEY_REQUIRED / IDEMPOTENCY_KEY_INVALID, 422 IDEMPOTENCY_KEY_MISMATCH, 409 IDEMPOTENCY_IN_PROGRESS (retry later with the same key), 409 IDEMPOTENCY_RESPONSE_UNAVAILABLE (do not retry). A replayed response carries &#x60;Idempotent-Replayed: true&#x60;. | |
| **tenant_id** | **string**|  | |
| **outbound_email_ids_request** | [**\Grada\TimciApi\Model\OutboundEmailIdsRequest**](../Model/OutboundEmailIdsRequest.md)|  | |

### Return type

[**\Grada\TimciApi\Model\BatchRetryResult**](../Model/BatchRetryResult.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: `application/json`
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
