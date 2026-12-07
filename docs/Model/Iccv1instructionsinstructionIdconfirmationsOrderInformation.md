# Iccv1instructionsinstructionIdconfirmationsOrderInformation

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**orderId** | **string** | (Optional) Unique identifier for the order. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**orderStatus** | **string** | (Optional) Status of the order. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**orderDate** | **string** | (Optional) Order date (UTC time in Epoch format). Ignored for purchase intents created with Credentials for instruction. | [optional] 
**expectedDeliveryDate** | **string** | (Optional) Expected delivery date for the order (UTC time in Epoch format). Ignored for purchase intents created with Credentials for instruction. | [optional] 
**amountDetail** | [**\CyberSource\Model\IccAmountDetail**](IccAmountDetail.md) |  | 
**shipTo** | [**\CyberSource\Model\Iccv1instructionsinstructionIdcredentialsOrderInformationShipTo**](Iccv1instructionsinstructionIdcredentialsOrderInformationShipTo.md) |  | [optional] 
**shippingDetails** | [**\CyberSource\Model\IccShippingDetails**](IccShippingDetails.md) |  | [optional] 
**trackingId** | **string** | (Optional) Tracking ID for the shipment. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**carrier** | **string** | (Optional) Shipping carrier or provider. Ignored for purchase intents created with Credentials for instruction. | [optional] 
**lineItems** | [**\CyberSource\Model\Iccv1instructionsinstructionIdcredentialsOrderInformationLineItems[]**](Iccv1instructionsinstructionIdcredentialsOrderInformationLineItems.md) | (Optional) Ignored for purchase intents created with Credentials for instruction. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


