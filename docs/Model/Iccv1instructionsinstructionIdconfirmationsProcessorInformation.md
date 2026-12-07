# Iccv1instructionsinstructionIdconfirmationsProcessorInformation

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**dynamicDataId** | **string** | (Optional) A unique reference ID that represents the dynamic data associated with a transaction. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**transactionType** | **string** | (Conditional) Type of payment transaction. Required for other purchase intents; ignored for purchase intents created with Credentials for instruction. Purchase intents created with Credentials for instruction are those whose instruction was created by /icc/v1/credentials-for-instruction (the VIC V2 bundle API), which has no transaction type.   Possible values:   - &#39;PURCHASE&#39;   - &#39;AUTHORIZATION&#39;   - &#39;CAPTURE&#39;   - &#39;REFUND&#39;   - &#39;REVERSAL&#39;   - &#39;VERIFICATION&#39;   - &#39;CHARGEBACK&#39;   - &#39;FRAUD&#39; | [optional] 
**transactionStatus** | **string** | (Required) Status of payment transaction   Possible values:   - &#39;APPROVED&#39;   - &#39;DECLINED&#39;   - &#39;PENDING&#39;   - &#39;ERROR&#39;   - &#39;CANCELLED&#39;    For purchase intents created with Credentials for instruction, only &#x60;APPROVED&#x60;, &#x60;DECLINED&#x60;, and &#x60;CANCELLED&#x60; are accepted. | 
**responseCode** | **string** | (Optional) 2 Digit Response code sent directly from the payment processor. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**transactionTimestamp** | **string** | (Required) Date and time of the transaction (UTC time in Epoch format) | 
**approvalCode** | **string** | (Optional) Authorization code. Returned when the processor returns this value. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**retrievalReferenceNumber** | **string** | (Optional) Unique number to identify the transaction. It is used with other data elements to identify and track all messages related to a transaction. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**systemTraceAuditNumber** | **string** | (Optional) System Trace Audit Number. Audit number assigned by the payment network. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**acquirerReferenceNumber** | **string** | (Optional) Acquirer Reference Number. Reference number assigned by the acquirer. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**amountDetail** | [**\CyberSource\Model\IccAmountDetail**](IccAmountDetail.md) |  | [optional] 
**entryMode** | **string** | (Optional) Method of entering payment card information   Possible values:     - &#39;EMV&#39;   - &#39;CONTACTLESS&#39;   - &#39;MANUAL&#39;   - &#39;ECOMMERCE&#39;   - &#39;WALLET&#39;    Ignored for purchase intents created with Credentials for instruction. | [optional] 
**paymentInstrument** | [**\CyberSource\Model\IccPaymentInstrument**](IccPaymentInstrument.md) |  | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


