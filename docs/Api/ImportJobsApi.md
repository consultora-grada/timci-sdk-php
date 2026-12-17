# Grada\TimciApi\ImportJobsApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getImportJob()**](ImportJobsApi.md#getImportJob) | **GET** /v1/tenants/{tenantId}/import-jobs/{jobId} | Get an import job |
| [**listImportJobRows()**](ImportJobsApi.md#listImportJobRows) | **GET** /v1/tenants/{tenantId}/import-jobs/{jobId}/rows | List the result rows of an import job |
| [**listImportJobs()**](ImportJobsApi.md#listImportJobs) | **GET** /v1/tenants/{tenantId}/import-jobs | List import jobs |


## `getImportJob()`

```php
getImportJob($tenant_id, $job_id): \Grada\TimciApi\Model\ImportJob
```

Get an import job

Get an import job (status and counters; never includes file bytes).

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\ImportJobsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$job_id = 'job_id_example'; // string

try {
    $result = $apiInstance->getImportJob($tenant_id, $job_id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ImportJobsApi->getImportJob: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **job_id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\ImportJob**](../Model/ImportJob.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listImportJobRows()`

```php
listImportJobRows($tenant_id, $job_id, $status, $skip, $take): \Grada\TimciApi\Model\ImportJobRowPage
```

List the result rows of an import job

List result rows of an import job, optionally filtered by status.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\ImportJobsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$job_id = 'job_id_example'; // string
$status = 'status_example'; // string | created, skipped or failed
$skip = 'skip_example'; // string | Rows to skip (integer)
$take = 'take_example'; // string | Rows to return (integer)

try {
    $result = $apiInstance->listImportJobRows($tenant_id, $job_id, $status, $skip, $take);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ImportJobsApi->listImportJobRows: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **job_id** | **string**|  | |
| **status** | **string**| created, skipped or failed | [optional] |
| **skip** | **string**| Rows to skip (integer) | [optional] |
| **take** | **string**| Rows to return (integer) | [optional] |

### Return type

[**\Grada\TimciApi\Model\ImportJobRowPage**](../Model/ImportJobRowPage.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listImportJobs()`

```php
listImportJobs($resource, $tenant_id, $skip, $take): \Grada\TimciApi\Model\ImportJob[]
```

List import jobs

List import jobs for a resource in the tenant entity.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\ImportJobsApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$resource = 'resource_example'; // string | Resource imported, e.g. customers
$tenant_id = 'tenant_id_example'; // string
$skip = 'skip_example'; // string | Rows to skip (integer)
$take = 'take_example'; // string | Rows to return (integer)

try {
    $result = $apiInstance->listImportJobs($resource, $tenant_id, $skip, $take);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling ImportJobsApi->listImportJobs: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **resource** | **string**| Resource imported, e.g. customers | |
| **tenant_id** | **string**|  | |
| **skip** | **string**| Rows to skip (integer) | [optional] |
| **take** | **string**| Rows to return (integer) | [optional] |

### Return type

[**\Grada\TimciApi\Model\ImportJob[]**](../Model/ImportJob.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
