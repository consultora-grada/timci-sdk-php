# # UpdateSubscriptionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**customer_id** | **string** | UUID | [optional]
**currency_id** | **string** | UUID; defaults to the only currency the customer supports | [optional]
**interval_months** | **int** | Months between two billings | [optional]
**starts_on** | **\DateTime** | YYYY-MM-DD | [optional]
**ends_on** | **\DateTime** | YYYY-MM-DD; null: no end | [optional]
**period_mode** | **string** |  | [optional]
**price_list_id** | **string** | UUID | [optional]
**monetary_policy_id** | **string** | UUID | [optional]
**lines** | [**\Grada\TimciApi\Model\SubscriptionLineInput[]**](SubscriptionLineInput.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
