# AgenticConfirmTransactionEventsRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensPaymentInformation**](Iccv1tokensPaymentInformation.md) |  | 
**confirmationData** | [**\CyberSource\Model\Iccv1instructionsinstructionIdconfirmationsConfirmationData[]**](Iccv1instructionsinstructionIdconfirmationsConfirmationData.md) | (Required) Contains Transaction, Order and Payment Confirmation Events. | 
**agent** | [**\CyberSource\Model\Iccv1credentialsforinstructionAgent**](Iccv1credentialsforinstructionAgent.md) |  | [optional] 
**instructionCompleted** | **bool** | (Optional) For purchase intents created with Credentials for instruction only. Set to true to mark the purchase intent COMPLETED and prevent further credential retrievals. Ignored for other purchase intents. Optional even for the VIC V2 bundle API, where the instruction was created by /icc/v1/credentials-for-instruction; when omitted or false, the purchase intent stays ACTIVE. Send true only when no further credential retrievals are needed; it also overrides the mandateReferenceData status values. | [optional] 
**mandatesCompleted** | **bool** | (Optional) For other purchase intents only; ignored for purchase intents created with Credentials for instruction. Set to true to mark all mandates linked to this purchase intent as completed, with your agent treated as the authoritative source for reconciliation. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


