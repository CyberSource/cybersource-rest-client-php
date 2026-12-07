# AgenticRetrievePaymentCredentialsResponse200TransactionResponseComplete

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**clientCorrelationId** | **string** | Client Correlation Id used during the tokenization or during FIDO assertion. | 
**instructionId** | **string** | Instruction identifier. | 
**status** | **string** | Status of the Retrieve Payment Credentials request.   Possible values:   - &#x60;COMPLETED&#x60; - the signed payload is present and ready for use by the merchant&#39;s payment processor. | [optional] 
**signedPayload** | **string** | Signed payload containing the payment credentials. | [optional] 
**network** | **string** | Card network of the credential. Returned for purchase intents created with Credentials for instruction. | [optional] 
**panLastFour** | **string** | Last four digits of the card number. Returned for purchase intents created with Credentials for instruction. | [optional] 
**panExpirationMonth** | **string** | Card expiration month, 2 digits. Returned for purchase intents created with Credentials for instruction. | [optional] 
**panExpirationYear** | **string** | Card expiration year, 4 digits. Returned for purchase intents created with Credentials for instruction. | [optional] 
**paymentAccountReference** | **string** | Payment Account Reference, returned when available, for purchase intents created with Credentials for instruction. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


