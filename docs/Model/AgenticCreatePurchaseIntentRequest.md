# AgenticCreatePurchaseIntentRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensPaymentInformation**](Iccv1tokensPaymentInformation.md) |  | 
**deviceInformation** | [**\CyberSource\Model\Iccv1tokensDeviceInformation**](Iccv1tokensDeviceInformation.md) |  | 
**assuranceData** | [**\CyberSource\Model\Iccv1tokensAssuranceData[]**](Iccv1tokensAssuranceData.md) | (Required) At least one entry must be provided. Your integration must populate these values; they are not populated automatically (for example, by the payment iframe). A FIDO (Passkey) assertion is valid for 8 minutes. If it has expired, re-authenticate the consumer with Passkey to obtain a new assertion before calling this operation. | 
**mandates** | [**\CyberSource\Model\Iccv1instructionsMandates[]**](Iccv1instructionsMandates.md) | (Required) Mandate data. | 
**buyerInformation** | [**\CyberSource\Model\Iccv1tokensBuyerInformation**](Iccv1tokensBuyerInformation.md) |  | [optional] 
**consumer** | [**\CyberSource\Model\Iccv1autofillConsumer**](Iccv1autofillConsumer.md) |  | [optional] 
**isRecurring** | **bool** | (Optional) Indicates whether the transaction is recurring. Default value is false. | [optional] 
**consumerPrompt** | **string** | (Optional) Recap - A summary or condensed version of user prompts that leads to the purchase. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


