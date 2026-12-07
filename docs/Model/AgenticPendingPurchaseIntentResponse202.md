# AgenticPendingPurchaseIntentResponse202

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | Client Correlation Id used during the tokenization or during FIDO assertion. | 
**instructionId** | **string** | Unique instruction identifier. | [optional] 
**status** | **string** | Purchase status.   Possible values:   - &#x60;PENDING&#x60; - authentication or another listed pending event must be completed before the intent can proceed.   - &#x60;INPROGRESS&#x60; - the intent is still being processed. Obtain the current state by calling Retrieve payment credentials; there is no separate status-check operation.   - &#x60;ACTIVE&#x60; - the purchase intent is active and can be used.   - &#x60;COMPLETED&#x60; - the purchase intent has been fulfilled. Do not submit further transactions against it.   - &#x60;EXPIRED&#x60; - the intent is no longer usable. Create a new purchase intent.   - &#x60;CANCELLED&#x60; - the purchase intent was cancelled. Create a new purchase intent if the consumer still wants to make the purchase. | [optional] 
**pendingEvents** | **string[]** | List of pending events. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


