# ContactSummary

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**first_name** | **string** |  | [optional]
**last_name** | **string** |  | [optional]
**email** | **string** |  | [optional]
**phone** | **string** |  | [optional]
**government_id** | **string** |  | [optional]
**government_id_serial** | **string** |  | [optional]
**job_title** | **string** |  | [optional]
**company_id** | **string** |  | [optional]
**company** | [**\Imzala\Client\Model\ContactSummaryCompany**](ContactSummaryCompany.md) |  | [optional]
**notes** | **string** |  | [optional]
**address_country** | **string** |  | [optional]
**address_city** | **string** |  | [optional]
**address_district** | **string** |  | [optional]
**address_line** | **string** |  | [optional]
**archived_at** | **\DateTime** |  | [optional]
**created_at** | **\DateTime** |  | [optional]
**updated_at** | **\DateTime** |  | [optional]
**companies** | [**\Imzala\Client\Model\ContactSummaryCompaniesInner[]**](ContactSummaryCompaniesInner.md) | Kişinin bağlı olduğu tüm şirketler (salt okunur). Ana şirket önce gelir, diğerleri bağlanma sırasıyla. &#x60;company_id&#x60; / &#x60;company&#x60; ana şirketi göstermeye devam eder. Yalnız API anahtarının çalışma alanındaki şirketler listelenir; arşivlenmiş şirketler de yer alır. Bağ ekleme ve kaldırma bu API&#39;de yoktur. | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
