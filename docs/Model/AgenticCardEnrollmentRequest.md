# AgenticCardEnrollmentRequest

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | (Required) Client Correlation Id used during the tokenization or during FIDO assertion. You may reuse a value, but if you do, use the same value consistently across all associated ICC calls. | 
**deviceInformation** | [**\CyberSource\Model\Iccv1tokensEnrollDeviceInformation**](Iccv1tokensEnrollDeviceInformation.md) |  | 
**buyerInformation** | [**\CyberSource\Model\Iccv1tokensBuyerInformation**](Iccv1tokensBuyerInformation.md) |  | 
**billTo** | [**\CyberSource\Model\Iccv1tokensBillTo**](Iccv1tokensBillTo.md) |  | 
**consumerIdentity** | [**\CyberSource\Model\Iccv1tokensConsumerIdentity**](Iccv1tokensConsumerIdentity.md) |  | 
**paymentInformation** | [**\CyberSource\Model\Iccv1tokensEnrollPaymentInformation**](Iccv1tokensEnrollPaymentInformation.md) |  | 
**enrollmentReferenceData** | [**\CyberSource\Model\Iccv1tokensEnrollmentReferenceData**](Iccv1tokensEnrollmentReferenceData.md) |  | 
**assuranceData** | [**\CyberSource\Model\Iccv1tokensAssuranceData[]**](Iccv1tokensAssuranceData.md) | (Optional) Assurance data. | [optional] 
**consentData** | [**\CyberSource\Model\Iccv1tokensConsentData[]**](Iccv1tokensConsentData.md) | (Optional) Consent data. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


