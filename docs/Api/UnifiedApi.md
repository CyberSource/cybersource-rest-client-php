# CyberSource\UnifiedApi

All URIs are relative to *https://apitest.cybersource.com*

Method | HTTP request | Description
------------- | ------------- | -------------
[**autofillTransaction**](UnifiedApi.md#autofillTransaction) | **POST** /icc/v1/autofill | Autofill transaction
[**credentialsForInstruction**](UnifiedApi.md#credentialsForInstruction) | **POST** /icc/v1/credentials-for-instruction | Credentials for instruction


# **autofillTransaction**
> \CyberSource\Model\AutofillCredentialsResponse200 autofillTransaction($autofillCredentialsRequest)

Autofill transaction

Execute an autofill transaction that combines purchase-intent creation and payment-credential retrieval for an already-enrolled consumer. Use this endpoint instead of chaining Initiate a purchase intent and Retrieve payment credentials when the consumer's card is already enrolled — identify the consumer via buyerInformation.merchantCustomerId, or optionally pass consumer for inline enrollment if the referenced token is not yet enrolled. Provide a payment reference (paymentInformation), device information, assurance data, and transaction data for the merchant/order. Always returns COMPLETED (HTTP 200) with a signed payload; unlike the other Intelligent Commerce operations, this endpoint does not have a PENDING/202 branch.

### Example
```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$api_instance = new CyberSource\Api\UnifiedApi();
$autofillCredentialsRequest = new \CyberSource\Model\AutofillCredentialsRequest(); // \CyberSource\Model\AutofillCredentialsRequest | 

try {
    $result = $api_instance->autofillTransaction($autofillCredentialsRequest);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UnifiedApi->autofillTransaction: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Parameters

Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **autofillCredentialsRequest** | [**\CyberSource\Model\AutofillCredentialsRequest**](../Model/AutofillCredentialsRequest.md)|  |

### Return type

[**\CyberSource\Model\AutofillCredentialsResponse200**](../Model/AutofillCredentialsResponse200.md)

### Authorization

No authorization required

### HTTP request headers

 - **Content-Type**: application/json;charset=utf-8
 - **Accept**: application/hal+json;charset=utf-8

[[Back to top]](#) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to Model list]](../../README.md#documentation-for-models) [[Back to README]](../../README.md)

# **credentialsForInstruction**
> \CyberSource\Model\CredentialsForInstructionResponse200 credentialsForInstruction($agenticCredentialsForInstructionRequest)

Credentials for instruction

Execute a single call that enrolls the consumer and card if needed, creates a purchase intent, and returns payment credentials. Always returns HTTP 200 with status COMPLETED on success; there is no PENDING/202 branch for this endpoint. The instructionId returned is used for Cancel a purchase intent, Retrieve payment credentials, and Confirm transaction events, which each note the rules that apply specifically to purchase intents created with Credentials for instruction. Exactly one transactionData entry and exactly one mandateReferenceData entry are accepted. paymentInformation.transientToken is not accepted on this endpoint.

### Example
```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');

$api_instance = new CyberSource\Api\UnifiedApi();
$agenticCredentialsForInstructionRequest = new \CyberSource\Model\AgenticCredentialsForInstructionRequest(); // \CyberSource\Model\AgenticCredentialsForInstructionRequest | 

try {
    $result = $api_instance->credentialsForInstruction($agenticCredentialsForInstructionRequest);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling UnifiedApi->credentialsForInstruction: ', $e->getMessage(), PHP_EOL;
}
?>
```

### Parameters

Name | Type | Description  | Notes
------------- | ------------- | ------------- | -------------
 **agenticCredentialsForInstructionRequest** | [**\CyberSource\Model\AgenticCredentialsForInstructionRequest**](../Model/AgenticCredentialsForInstructionRequest.md)|  |

### Return type

[**\CyberSource\Model\CredentialsForInstructionResponse200**](../Model/CredentialsForInstructionResponse200.md)

### Authorization

No authorization required

### HTTP request headers

 - **Content-Type**: application/json;charset=utf-8
 - **Accept**: application/hal+json;charset=utf-8

[[Back to top]](#) [[Back to API list]](../../README.md#documentation-for-api-endpoints) [[Back to Model list]](../../README.md#documentation-for-models) [[Back to README]](../../README.md)

