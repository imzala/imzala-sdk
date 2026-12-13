# ImzalaApiClient.Model.ContactSummary
Kişi (Contact) public görünümü. İç eşleşme alanları (matched_user_id / match_via / matched_at) ve şifreleme sütunları (*_enc / *_hash) DÂHİL DEĞİLDİR.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | [optional]
**FirstName** | **string** |  | [optional]
**LastName** | **string** |  | [optional]
**Email** | **string** |  | [optional]
**Phone** | **string** |  | [optional]
**GovernmentId** | **string** |  | [optional]
**GovernmentIdSerial** | **string** |  | [optional]
**JobTitle** | **string** |  | [optional]
**CompanyId** | **Guid?** |  | [optional]
**Company** | [**ContactSummaryCompany**](ContactSummaryCompany.md) |  | [optional]
**Notes** | **string** |  | [optional]
**AddressCountry** | **string** |  | [optional]
**AddressCity** | **string** |  | [optional]
**AddressDistrict** | **string** |  | [optional]
**AddressLine** | **string** |  | [optional]
**ArchivedAt** | **DateTime?** |  | [optional]
**CreatedAt** | **DateTime** |  | [optional]
**UpdatedAt** | **DateTime** |  | [optional]
**Companies** | [**List&lt;ContactSummaryCompaniesInner&gt;**](ContactSummaryCompaniesInner.md) | Kişinin bağlı olduğu tüm şirketler (salt okunur). Ana şirket önce gelir, diğerleri bağlanma sırasıyla. &#x60;company_id&#x60; / &#x60;company&#x60; ana şirketi göstermeye devam eder. Yalnız API anahtarının çalışma alanındaki şirketler listelenir; arşivlenmiş şirketler de yer alır. Bağ ekleme ve kaldırma bu API&#39;de yoktur.  | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
