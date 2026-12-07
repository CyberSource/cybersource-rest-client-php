# AgenticCredentialsForInstructionRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensPaymentInformation**](Iccv1tokensPaymentInformation.md) |  | 
**deviceInformation** | [**\CyberSource\Model\Iccv1tokensDeviceInformation**](Iccv1tokensDeviceInformation.md) |  | 
**billTo** | [**\CyberSource\Model\Iccv1credentialsforinstructionBillTo**](Iccv1credentialsforinstructionBillTo.md) |  | 
**buyerInformation** | [**\CyberSource\Model\Iccv1credentialsforinstructionBuyerInformation**](Iccv1credentialsforinstructionBuyerInformation.md) |  | 
**consumerIdentities** | [**\CyberSource\Model\Iccv1tokensConsumerIdentity[]**](Iccv1tokensConsumerIdentity.md) | (Required) Consumer identities used to identify the consumer. When the consumer is not yet enrolled, include a USER_NAME identity and at least one EMAIL_ADDRESS or MOBILE_PHONE_NUMBER identity. | 
**assuranceData** | [**\CyberSource\Model\Iccv1credentialsforinstructionAssuranceData[]**](Iccv1credentialsforinstructionAssuranceData.md) | (Required) Identity verification details proving the consumer or device has been authenticated before the payment operation. At least one entry must be provided. | 
**consentData** | [**\CyberSource\Model\Iccv1tokensConsentData[]**](Iccv1tokensConsentData.md) | (Optional) Consent data. | [optional] 
**mandates** | [**\CyberSource\Model\Iccv1credentialsforinstructionMandates[]**](Iccv1credentialsforinstructionMandates.md) | (Required) The consumer&#39;s spending authorizations available for this request. Each transactionData entry references exactly one of these by mandateId. | 
**isRecurring** | **bool** | (Optional) Indicates whether the transaction is recurring. Default value is false. | [optional] 
**purchaseType** | **string** | (Optional) The kind of purchase this request represents.   Possible values:   - &#x60;PURCHASE_HITL&#x60; - a human is in the loop and actively approving this purchase.   - &#x60;PURCHASE_AUTONOMOUS&#x60; (Default) - the agent is making this purchase autonomously on the consumer&#39;s behalf.   - &#x60;PURCHASE_RECURRING&#x60; - this purchase is part of a recurring series; use with mandates whose recurringPaymentInformation is set. | [optional] 
**transactionData** | [**\CyberSource\Model\Iccv1credentialsforinstructionTransactionData[]**](Iccv1credentialsforinstructionTransactionData.md) | (Required) Transaction data for this request. Exactly one entry is accepted; sending more than one is rejected with HTTP 400. | 
**agent** | [**\CyberSource\Model\Iccv1credentialsforinstructionAgent1**](Iccv1credentialsforinstructionAgent1.md) |  | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


