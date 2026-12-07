# Iccv1credentialsforinstructionAgentSignatureSignatureInput

## Properties
Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**created** | **string** | (Required) UTC Unix epoch seconds when the signature was generated. | 
**keyId** | **string** | (Required) Identity of the public key used to verify the signature. | 
**alg** | **string** | (Required) Algorithm used to generate or verify the signature.   Possible values:   - &#x60;Ed25519&#x60;   - &#x60;RS256&#x60;   - &#x60;ES256&#x60; | 
**expires** | **string** | (Required) UTC Unix epoch seconds after which the signature is no longer valid. | 
**nonce** | **string** | (Required) A value unique per request, used to prevent replay. | 
**tag** | **string** | (Required) Signature purpose. Use the value documented on the operation you are calling.   Possible values:   - &#x60;credential-request&#x60;   - &#x60;confirmation-request&#x60;   - &#x60;cancel-request&#x60; | 

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)


