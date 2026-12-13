

# ContactSummary

Kişi (Contact) public görünümü. İç eşleşme alanları (matched_user_id / match_via / matched_at) ve şifreleme sütunları (*_enc / *_hash) DÂHİL DEĞİLDİR.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  [optional] |
|**firstName** | **String** |  |  [optional] |
|**lastName** | **String** |  |  [optional] |
|**email** | **String** |  |  [optional] |
|**phone** | **String** |  |  [optional] |
|**governmentId** | **String** |  |  [optional] |
|**governmentIdSerial** | **String** |  |  [optional] |
|**jobTitle** | **String** |  |  [optional] |
|**companyId** | **UUID** |  |  [optional] |
|**company** | [**ContactSummaryCompany**](ContactSummaryCompany.md) |  |  [optional] |
|**notes** | **String** |  |  [optional] |
|**addressCountry** | **String** |  |  [optional] |
|**addressCity** | **String** |  |  [optional] |
|**addressDistrict** | **String** |  |  [optional] |
|**addressLine** | **String** |  |  [optional] |
|**archivedAt** | **OffsetDateTime** |  |  [optional] |
|**createdAt** | **OffsetDateTime** |  |  [optional] |
|**updatedAt** | **OffsetDateTime** |  |  [optional] |
|**companies** | [**List&lt;ContactSummaryCompaniesInner&gt;**](ContactSummaryCompaniesInner.md) | Kişinin bağlı olduğu tüm şirketler (salt okunur). Ana şirket önce gelir, diğerleri bağlanma sırasıyla. &#x60;company_id&#x60; / &#x60;company&#x60; ana şirketi göstermeye devam eder. Yalnız API anahtarının çalışma alanındaki şirketler listelenir; arşivlenmiş şirketler de yer alır. Bağ ekleme ve kaldırma bu API&#39;de yoktur.  |  [optional] |
