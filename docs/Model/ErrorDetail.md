# # ErrorDetail

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**code** | **string** | Error code for client logic (e.g. NOT_FOUND, VALIDATION) | [optional]
**message** | **string** | Human-readable message | [optional]
**source** | **string** | Field that caused the error (e.g. customers.document_number) or \&quot;*\&quot; if not applicable to a single field | [optional]
**blockers** | [**\Grada\TimciApi\Model\ErrorBlocker[]**](ErrorBlocker.md) | Documents that stop the operation (up to 20): present on VOID_BLOCKED_BY_ALLOCATIONS and ALLOCATION_TARGET_UNAVAILABLE | [optional]
**blockers_total** | **int** | How many blockers there are in all | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
