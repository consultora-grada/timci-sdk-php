# Grada\TimciApi\DocumentTypesApi



All URIs are relative to https://api.timci.global, except if the operation defines another base path.

| Method | HTTP request | Description |
| ------------- | ------------- | ------------- |
| [**getDocumentType()**](DocumentTypesApi.md#getDocumentType) | **GET** /v1/tenants/{tenantId}/document-types/{id} | Get a document type |
| [**listDocumentTypes()**](DocumentTypesApi.md#listDocumentTypes) | **GET** /v1/tenants/{tenantId}/document-types | List document types |


## `getDocumentType()`

```php
getDocumentType($tenant_id, $id): \Grada\TimciApi\Model\DocumentType
```

Get a document type

Get an identity document type. Requires document_types.view.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DocumentTypesApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client(),
    $config
);
$tenant_id = 'tenant_id_example'; // string
$id = 'id_example'; // string

try {
    $result = $apiInstance->getDocumentType($tenant_id, $id);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DocumentTypesApi->getDocumentType: ', $e->getMessage(), PHP_EOL;
}
```

### Parameters

| Name | Type | Description  | Notes |
| ------------- | ------------- | ------------- | ------------- |
| **tenant_id** | **string**|  | |
| **id** | **string**|  | |

### Return type

[**\Grada\TimciApi\Model\DocumentType**](../Model/DocumentType.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)

## `listDocumentTypes()`

```php
listDocumentTypes($tenant_id, $sort, $range, $filter, $include_inactive): \Grada\TimciApi\Model\DocumentType[]
```

List document types

List identity document types (global, not filtered by entity). Requires document_types.list. List route: `sort`, `range` and `filter` are JSON strings; the total goes in the `Content-Range` header. `includeInactive=true` includes inactive ones.

### Example

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');


// Configure Bearer (JWT) authorization: bearerAuth
$config = Grada\TimciApi\Configuration::getDefaultConfiguration()->setAccessToken('YOUR_ACCESS_TOKEN');


$apiInstance = new Grada\TimciApi\Api\DocumentTypesApi(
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
    $result = $apiInstance->listDocumentTypes($tenant_id, $sort, $range, $filter, $include_inactive);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling DocumentTypesApi->listDocumentTypes: ', $e->getMessage(), PHP_EOL;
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

[**\Grada\TimciApi\Model\DocumentType[]**](../Model/DocumentType.md)

### Authorization

[bearerAuth](../../README.md#bearerAuth)

### HTTP request headers

- **Content-Type**: Not defined
- **Accept**: `application/json`

[[Back to top]](#) [[Back to API list]](../../README.md#endpoints)
[[Back to Model list]](../../README.md#models)
[[Back to README]](../../README.md)
