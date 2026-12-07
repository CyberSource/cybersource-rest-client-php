# Ucv1sessionsDataOrderInformationLineItems

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**productCode** | **string** | Code identifying the product. | [optional] 
**productName** | **string** | Name of the product. | [optional] 
**productSku** | **string** | Stock Keeping Unit identifier | [optional] 
**quantity** | **int** | Quantity of the product | [optional] 
**unitPrice** | **string** | Price per unit | [optional] 
**unitOfMeasure** | **string** | Unit of measure (e.g. EA, KG, LB) | [optional] 
**totalAmount** | **string** | Total amount for the line item | [optional] 
**taxRate** | **string** | The tax rate of an item. Maximum of 2 decimal places. Valid range is 0 or 0.01 to 99.99. | [optional] 
**shippingCountryCode** | **string** | Country where item will be shipped | [optional] 
**taxAmount** | **string** | Tax amount applied | [optional] 
**taxAppliedAfterDiscount** | **string** | Indicates if tax applied after discount | [optional] 
**taxStatusIndicator** | **string** | Tax status indicator | [optional] 
**taxTypeCode** | **string** | Tax type code | [optional] 
**amountIncludesTax** | **bool** | Indicates if amount includes tax | [optional] 
**typeOfSupply** | **string** | Type of supply | [optional] 
**commodityCode** | **string** | Commodity code | [optional] 
**discountAmount** | **string** | Discount amount applied | [optional] 
**discountApplied** | **bool** | Indicates if discount applied | [optional] 
**discountRate** | **string** | Discount rate applied | [optional] 
**invoiceNumber** | **string** | Invoice number for the line item | [optional] 
**taxDetails** | [**\CyberSource\Model\Upv1capturecontextsDataOrderInformationTaxDetails**](Upv1capturecontextsDataOrderInformationTaxDetails.md) |  | [optional] 
**fulfillmentType** | **string** | Fulfillment type | [optional] 
**weight** | **string** | Weight of the product | [optional] 
**weightIdentifier** | **string** | Weight identifier | [optional] 
**weightUnit** | **string** | Unit of weight of the product | [optional] 
**referenceDataCode** | **string** | Reference data code | [optional] 
**referenceDataNumber** | **string** | Reference data number | [optional] 
**unitTaxAmount** | **string** | Unit tax amount | [optional] 
**productDescription** | **string** | Description of the product | [optional] 
**giftCardCurrency** | **string** | Gift card currency | [optional] 
**shippingDestinationTypes** | **string** | Shipping destination types | [optional] 
**shippingPreference** | **string** | Optional field that specifies how the shipping address is handled during PayPal checkout.  Possible values (case-sensitive): - &#x60;GET_FROM_FILE&#x60;: Uses the shipping address available from the customer&#39;s PayPal account. - &#x60;SET_PROVIDED_ADDRESS&#x60;: Uses the shipping address supplied in the &#x60;shipTo&#x60; object. The customer cannot change this address during PayPal checkout. A &#x60;shipTo&#x60; address must be provided when using this value; otherwise, PayPal will not be presented as an available payment option within Unified Checkout. - &#x60;NO_SHIPPING&#x60;: No shipping address is required. Use this value for transactions such as digital goods or services.  **Default behavior**  If &#x60;shippingPreference&#x60; is omitted: - If &#x60;requestShipping&#x60; &#x3D; &#x60;false&#x60;, Unified Checkout uses &#x60;NO_SHIPPING&#x60;. - If &#x60;requestShipping&#x60; is &#x60;true&#x60; and a &#x60;shipTo&#x60; address is provided, Unified Checkout uses &#x60;SET_PROVIDED_ADDRESS&#x60;. - If &#x60;requestShipping&#x60; is &#x60;true&#x60; and no &#x60;shipTo&#x60; address is provided, Unified Checkout uses &#x60;GET_FROM_FILE&#x60;. | [optional] 
**gift** | **bool** | Indicates if item is a gift | [optional] 
**passenger** | [**\CyberSource\Model\Upv1capturecontextsDataOrderInformationPassenger**](Upv1capturecontextsDataOrderInformationPassenger.md) |  | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


