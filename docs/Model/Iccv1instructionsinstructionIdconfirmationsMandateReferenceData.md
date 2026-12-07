# Iccv1instructionsinstructionIdconfirmationsMandateReferenceData

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**mandateId** | **string** | (Required) Unique mandate identifier associated with the transaction. | 
**status** | **string** | (Required) Current status of the mandate.   For purchase intents created with Credentials for instruction, possible values:   - &#x60;ACTIVE&#x60;   - &#x60;COMPLETED&#x60; - set this when transactionStatus is APPROVED and the mandate is fulfilled.  For other purchase intents, possible values:   - &#x60;INPROGRESS&#x60;   - &#x60;PENDING&#x60;   - &#x60;FAILED&#x60;   - &#x60;ONHOLD&#x60;   - &#x60;COMPLETED&#x60;   - &#x60;CANCELED&#x60; | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


