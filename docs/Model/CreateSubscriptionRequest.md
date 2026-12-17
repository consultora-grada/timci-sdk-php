# # CreateSubscriptionRequest

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**customer_id** | **string** | UUID |
**currency_id** | **string** | UUID; defaults to the only currency the customer supports | [optional]
**interval_months** | **int** | Months between two billings |
**starts_on** | **\DateTime** | YYYY-MM-DD |
**ends_on** | **\DateTime** | YYYY-MM-DD; null: no end | [optional]
**period_mode** | **string** |  |
**price_list_id** | **string** | UUID |
**monetary_policy_id** | **string** | UUID |
**lines** | [**\Grada\TimciApi\Model\SubscriptionLineInput[]**](SubscriptionLineInput.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
