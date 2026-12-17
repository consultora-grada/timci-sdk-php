# # UpdateDebitRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**entity_id** | **string** | Defaults to the tenant of the path | [optional]
**customer_id** | **string** | UUID | [optional]
**currency_id** | **string** | UUID | [optional]
**transaction_date** | **\DateTime** | YYYY-MM-DD | [optional]
**amount** | **string** | Plain decimal, at most 2 decimals, greater than zero | [optional]
**concept** | **string** |  | [optional]
**due_date** | **\DateTime** | YYYY-MM-DD | [optional]
**price_list_id** | **string** | UUID | [optional]
**payment_option_id** | **string** | UUID | [optional]
**monetary_policy_id** | **string** | UUID | [optional]
**fx_rate** | **string** | Rate to the base currency; the register call fixes it | [optional]
**fx_rate_as_of** | **string** | Date of the rate | [optional]
**fx_rate_manual** | **bool** |  | [optional]
**hold_from_auto_allocation** | **bool** | Credit and collection: skip this source when a new sale is auto-allocated | [optional]
**tax_attributes** | [**Null<string,string>**](.md) | Tax attributes by key (for example &#x60;iva_rate&#x60;), as strings | [optional]
**items** | [**\Grada\TimciApi\Model\CommercialTransactionItemInput[]**](CommercialTransactionItemInput.md) |  | [optional]
**allocations** | [**\Grada\TimciApi\Model\AllocationInput[]**](AllocationInput.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
