# Iccv1autofillConsumer

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**consumerId** | **string** | (Required) Reference identifier of the consumer. | 
**emailAddress** | **string** | (Conditional) Consumer email address. At least one of emailAddress or mobileNumber must be provided when the consumer is being enrolled. | [optional] 
**mobileNumber** | [**\CyberSource\Model\Iccv1autofillConsumerMobileNumber**](Iccv1autofillConsumerMobileNumber.md) |  | [optional] 
**countryCode** | **string** | (Optional) ISO 3166-1 alpha-2 consumer country code. | [optional] 
**languageCode** | **string** | (Optional) ISO 639-1 consumer language code. | [optional] 
**consumerIdentities** | [**\CyberSource\Model\Iccv1tokensConsumerIdentity[]**](Iccv1tokensConsumerIdentity.md) | (Optional) Consumer identities (one or more), used to identify the consumer during enrollment. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


