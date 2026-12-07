# Ucv1sessionsPaymentConfigurationsCLICKTOPAYNetworkConfigurationsAdditionalPropertiesDpaTransactionOptions

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**acquirerBIN** | **string** | Acquirer BIN to use for Click to Pay authentication on this network for this transaction, taking precedence over the value in the merchant&#39;s profile. Must be exactly 6 numeric digits.&lt;br&gt;&lt;br&gt;  Optional field. Required if acquirerMerchantId is sent for the same network. | [optional] 
**acquirerMerchantId** | **string** | Acquirer-assigned merchant ID to use for Click to Pay authentication on this network for this transaction. Maximum of 35 characters.&lt;br&gt;&lt;br&gt;  Optional field. Required if acquirerBIN is sent for the same network. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


