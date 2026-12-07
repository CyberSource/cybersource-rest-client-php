# CredentialsForInstructionResponse200

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | Client Correlation Id used during the tokenization or during FIDO assertion. | 
**instructionId** | **string** | Unique instruction identifier. | 
**status** | **string** | Status of the request. Always COMPLETED for this endpoint.   Possible values:   - &#x60;COMPLETED&#x60; | [optional] 
**signedPayload** | **string** | Signed payload containing the payment credentials. A JWS-signed payload, or an encrypted-and-signed JWE when the merchant has an encryption key configured and encryptionOverride was not set to true. | [optional] 
**network** | **string** | Card network of the credential. | [optional] 
**panLastFour** | **string** | Last four digits of the card number. | [optional] 
**panExpirationMonth** | **string** | Card expiration month, 2 digits. | [optional] 
**panExpirationYear** | **string** | Card expiration year, 4 digits. | [optional] 
**paymentAccountReference** | **string** | Payment Account Reference, returned when available. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


