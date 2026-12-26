

# DemandDocumentStatus

Zarftaki tek bir belgenin durumu.

## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  [optional] |
|**order** | **Integer** | 1&#39;den başlar. |  [optional] |
|**title** | **String** |  |  [optional] |
|**docKind** | **String** | Bilinen değerler: CONTRACT, KVKK_NOTICE, KVKK_CONSENT, PREINFO, PRICE_LIST, OTHER. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın. |  [optional] |
|**isRequired** | **Boolean** |  |  [optional] |
|**signatureRequired** | **Boolean** |  |  [optional] |
|**assignedPartyIds** | **List&lt;UUID&gt;** |  |  [optional] |
|**templateDocumentId** | **UUID** | Belgenin türediği şablon belgesinin kimliği; şablondan gelmeyen belgede &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  |  [optional] |
|**version** | **Integer** | Bu sözleşmedeki belgenin, şablon belgesinin hangi sürümünden türediği. Bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  |  [optional] |
|**currentVersion** | **Integer** | Şablon belgesinin şu anki sürümü; belge şablondan kaldırıldıysa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  |  [optional] |
|**latestCompletedVersion** | **Integer** | Bu belgenin sözleşme zincirinde tamamlanmış (imzalanmış) en yüksek sürümü; bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  |  [optional] |
|**updateAvailable** | **Boolean** | &#x60;current_version&#x60;, &#x60;latest_completed_version&#x60; değerinden büyükse &#x60;true&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.  |  [optional] |
|**progress** | [**DocumentProgress**](DocumentProgress.md) |  |  [optional] |
|**sealing** | [**DocumentSealing**](DocumentSealing.md) |  |  [optional] |
|**decisions** | [**List&lt;DocumentPartyDecision&gt;**](DocumentPartyDecision.md) |  |  [optional] |
