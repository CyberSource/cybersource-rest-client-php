# Ucv1sessionsDataOrderInformationAmountDetails

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**totalAmount** | **string** | This field defines the total order amount. | [optional] 
**freightAmount** | **string** | Total freight or shipping and handling charges for the order.  When you include this field in your request, you must also include the **totalAmount** field. | [optional] 
**dutyAmount** | **string** | Total charges for any import or export duties included in the order. | [optional] 
**discountAmount** | **string** | Total discount amount applied to the order. | [optional] 
**taxAppliedAfterDiscount** | **string** | Flag that indicates how the merchant manages discounts.  Possible values:   - **0**: no invoice level discount included  - **1**: tax calculated on the postdiscount invoice total  - **2**: tax calculated on the prediscount invoice total | [optional] 
**taxAppliedLevel** | **string** | Flag that indicates how you calculate tax.  Possible values:   - **0**: net prices with tax calculated at line item level  - **1**: net prices with tax calculated at invoice level  - **2**: gross prices with tax provided at line item level  - **3**: gross prices with tax provided at invoice level  - **4**: no tax applies on the invoice for the transaction | [optional] 
**currency** | **string** | This field defines the currency applicable to the order. | [optional] 
**surcharge** | [**\CyberSource\Model\Upv1capturecontextsDataOrderInformationAmountDetailsSurcharge**](Upv1capturecontextsDataOrderInformationAmountDetailsSurcharge.md) |  | [optional] 
**subTotalAmount** | **string** | This field defines the sub total amount applicable to the order. | [optional] 
**serviceFeeAmount** | **string** | This field defines the service fee amount applicable to the order. | [optional] 
**taxAmount** | **string** | This field defines the tax amount applicable to the order. | [optional] 
**taxDetails** | [**\CyberSource\Model\Ucv1sessionsDataOrderInformationAmountDetailsTaxDetails[]**](Ucv1sessionsDataOrderInformationAmountDetailsTaxDetails.md) |  | [optional] 
**insuranceAmount** | **string** | Amount being charged for the insurance fee.&lt;br&gt;&lt;br&gt;  Optional field. | [optional] 
**exchangeRate** | **string** | Exchange rate returned by the DCC service. Includes a decimal point and a maximum of 4 decimal places.&lt;br&gt;&lt;br&gt;  Optional field. | [optional] 
**exchangeRateTimeStamp** | **string** | Time stamp for the exchange rate. This value is returned by the DCC service.&lt;br&gt;&lt;br&gt;  Format: &#x60;YYYYMMDD~HH:MM&#x60; where ~ denotes a space.&lt;br&gt;&lt;br&gt;  Optional field. | [optional] 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


