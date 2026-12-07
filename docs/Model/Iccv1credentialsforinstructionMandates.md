# Iccv1credentialsforinstructionMandates

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**mandateId** | **string** | (Required) Unique identifier for this mandate within this request. Generate a new mandateId for each new or changed mandate; do not reuse one. | 
**preferredMerchantName** | **string** | (Optional) User merchant preference. | [optional] 
**merchantCategory** | **string** | (Optional) Merchant category description. | [optional] 
**declineThreshold** | [**\CyberSource\Model\Iccv1instructionsDeclineThreshold**](Iccv1instructionsDeclineThreshold.md) |  | 
**recurringPaymentInformation** | [**\CyberSource\Model\Iccv1instructionsRecurringPaymentInformation**](Iccv1instructionsRecurringPaymentInformation.md) |  | [optional] 
**effectiveUntilTime** | **string** | (Required) UTC time in Unix epoch seconds, maximum 12 characters. The maximum allowed duration varies by region.   Must be a future time. If it is in the past, the request is rejected with HTTP 400 and the message \&quot;effectiveUntilTime must be a future time\&quot;; send a future value and retry. | 
**quantity** | **string** | (Optional) Quantity of the product. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


