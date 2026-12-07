# AgenticCardEnrollmentResponse202

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | Client Correlation Id used during the tokenization or during FIDO assertion. | 
**status** | **string** | Enrollment status.   Possible values:   - &#x60;PENDING&#x60; - enrollment is not yet complete. Complete the authentication flow indicated by &#x60;pendingEvents&#x60; (for example, a Passkey assertion) to finish enrollment.   - &#x60;EXPIRED&#x60; - the enrollment attempt is no longer usable. Re-enroll the card.   - &#x60;CANCELLED&#x60; - the enrollment attempt was cancelled. Re-enroll the card. | [optional] 
**tokenizedCardId** | **string** | Resolved tokenizedCardId when the enroll request used paymentInformation.transientToken. Not present when the request used another payment reference. Use this value as paymentInformation.tokenizedCard.id in subsequent purchase-intent and credential operations. | [optional] 
**pendingEvents** | **string[]** | Set of events that are pending completion.   Possible values:   - &#x60;PENDING_CARDHOLDER_AUTHENTICATION&#x60; - complete cardholder authentication (for example, a Passkey assertion) to finish enrollment. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


