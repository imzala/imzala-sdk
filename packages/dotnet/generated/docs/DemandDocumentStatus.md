# ImzalaApiClient.Model.DemandDocumentStatus
Zarftaki tek bir belgenin durumu.

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**Id** | **Guid** |  | [optional]
**Order** | **int** | 1&#39;den başlar. | [optional]
**Title** | **string** |  | [optional]
**DocKind** | **string** | Bilinen değerler: CONTRACT, KVKK_NOTICE, KVKK_CONSENT, PREINFO, PRICE_LIST, OTHER. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın. | [optional]
**IsRequired** | **bool** |  | [optional]
**SignatureRequired** | **bool** |  | [optional]
**AssignedPartyIds** | **List&lt;Guid&gt;** |  | [optional]
**TemplateDocumentId** | **Guid?** | Belgenin türediği şablon belgesinin kimliği; şablondan gelmeyen belgede &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  | [optional]
**VarVersion** | **int?** | Bu sözleşmedeki belgenin, şablon belgesinin hangi sürümünden türediği. Bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  | [optional]
**CurrentVersion** | **int?** | Şablon belgesinin şu anki sürümü; belge şablondan kaldırıldıysa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  | [optional]
**LatestCompletedVersion** | **int?** | Bu belgenin sözleşme zincirinde tamamlanmış (imzalanmış) en yüksek sürümü; bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  | [optional]
**UpdateAvailable** | **bool** | &#x60;current_version&#x60;, &#x60;latest_completed_version&#x60; değerinden büyükse &#x60;true&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  | [optional]
**Progress** | [**DocumentProgress**](DocumentProgress.md) |  | [optional]
**Sealing** | [**DocumentSealing**](DocumentSealing.md) |  | [optional]
**Decisions** | [**List&lt;DocumentPartyDecision&gt;**](DocumentPartyDecision.md) |  | [optional]

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
