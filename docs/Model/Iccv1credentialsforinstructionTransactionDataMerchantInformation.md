# Iccv1credentialsforinstructionTransactionDataMerchantInformation

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**merchantId** | **string** | (Optional) Identifier of the merchant, when known. | [optional] 
**merchantName** | **string** | (Required) Merchant name. Required for the Network&#39;s system to facilitate authentication. Maximum length 40 characters. There is no separate merchantDescriptor.name field — provide the merchant name only here. | 
**merchantDescriptor** | [**\CyberSource\Model\IccMerchantDescriptor**](IccMerchantDescriptor.md) |  | 
**domainName** | **string** | (Optional) Merchant&#39;s top-level domain. | [optional] 
**language** | **string** | (Optional) Merchant&#39;s preferred locale. For example [\&quot;en_US\&quot;,\&quot;fr_CA\&quot;] — [ISO 639-1 code] [ISO 3166-1 alpha-2 country code]. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


