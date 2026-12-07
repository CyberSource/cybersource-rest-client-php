# AutofillCredentialsRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**agentId** | **string** | (Optional) Visa agent identifier, the agent&#39;s 11-digit Token Requestor ID. When omitted, the Token Requestor ID configured for your client is used. If you are using an open-source agent (OSA), set agentId to 11111111111. | [optional] 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensPaymentInformation**](Iccv1tokensPaymentInformation.md) |  | [optional] 
**deviceInformation** | [**\CyberSource\Model\Iccv1tokensDeviceInformation**](Iccv1tokensDeviceInformation.md) |  | 
**buyerInformation** | [**\CyberSource\Model\Iccv1tokensBuyerInformation**](Iccv1tokensBuyerInformation.md) |  | [optional] 
**consumer** | [**\CyberSource\Model\Iccv1autofillConsumer**](Iccv1autofillConsumer.md) |  | [optional] 
**tokenizedCard** | [**\CyberSource\Model\IccTokenizedCard**](IccTokenizedCard.md) |  | [optional] 
**assuranceData** | [**\CyberSource\Model\Iccv1tokensAssuranceData[]**](Iccv1tokensAssuranceData.md) | (Required) Assurance data. | 
**transactionData** | [**\CyberSource\Model\Iccv1autofillTransactionData**](Iccv1autofillTransactionData.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


