# AgenticRetrievePaymentCredentialsRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensPaymentInformation**](Iccv1tokensPaymentInformation.md) |  | 
**transactionData** | [**\CyberSource\Model\Iccv1instructionsinstructionIdcredentialsTransactionData[]**](Iccv1instructionsinstructionIdcredentialsTransactionData.md) | (Required) List of transaction data.   For purchase intents created with Credentials for instruction, exactly one entry is accepted; sending more than one is rejected with HTTP 400. | 
**agent** | [**\CyberSource\Model\Iccv1credentialsforinstructionAgent**](Iccv1credentialsforinstructionAgent.md) |  | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


