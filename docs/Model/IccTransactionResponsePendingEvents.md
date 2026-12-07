# IccTransactionResponsePendingEvents

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | Client Correlation Id used during the tokenization or during FIDO assertion. | 
**instructionId** | **string** | Transaction identifier. | 
**status** | **string** | Status of the Retrieve Payment Credentials request. No signedPayload is included for any of these values. When pendingEvents is present, it lists what is outstanding; a DECLINED response may contain only clientCorrelationId, instructionId, and status.   Possible values:   - &#x60;PENDING&#x60; - complete the listed pendingEvents, or re-validate the credential and authentication data (for example, a stale or invalid FIDO value), then call this operation again.   - &#x60;EXPIRED&#x60; - the purchase intent can no longer be used to retrieve credentials. Create a new purchase intent.   - &#x60;CANCELLED&#x60; - the purchase intent can no longer be used to retrieve credentials. Create a new purchase intent.   - &#x60;DECLINED&#x60; - the credential request was declined. If the requested amount exceeds the mandate&#39;s declineThreshold, reduce the amount below the threshold or create a new purchase intent with a higher threshold. If the mandate&#39;s effectiveUntilTime has passed, create a new purchase intent. A DECLINED outcome may alternatively be returned as an error response whose error.reason indicates the decline. | [optional] 
**pendingEvents** | **string[]** | Set of pending events. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


