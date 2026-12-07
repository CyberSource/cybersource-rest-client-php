# Iccv1tokensAuthenticatedIdentities

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**data** | **string** | (Optional) Data related to the authenticated identity. | [optional] 
**provider** | **string** | (Optional) Provider of the authenticated identity. | [optional] 
**id** | **string** | (Required) This is a distinctive and non-transparent identifier provided by VISA for correlation purposes in the previous, related API.   Field Mapping when authenticationMethodType is &#39;FIDO2&#39;:     - On Success: FidoResponse.identifier   - On Error: AuthContext.identifier | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


