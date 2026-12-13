# DemandDocumentStatus

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**id** | **string** |  | [optional]
**order** | **int** | 1&#39;den başlar. | [optional]
**title** | **string** |  | [optional]
**doc_kind** | **string** | Bilinen değerler: CONTRACT, KVKK_NOTICE, KVKK_CONSENT, PREINFO, PRICE_LIST, OTHER. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın. | [optional]
**is_required** | **bool** |  | [optional]
**signature_required** | **bool** |  | [optional]
**assigned_party_ids** | **string[]** |  | [optional]
**template_document_id** | **string** | Belgenin türediği şablon belgesinin kimliği; şablondan gelmeyen belgede &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz. | [optional]
**version** | **int** | Bu sözleşmedeki belgenin, şablon belgesinin hangi sürümünden türediği. Bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz. | [optional]
**current_version** | **int** | Şablon belgesinin şu anki sürümü; belge şablondan kaldırıldıysa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz. | [optional]
**latest_completed_version** | **int** | Bu belgenin sözleşme zincirinde tamamlanmış (imzalanmış) en yüksek sürümü; bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz. | [optional]
**update_available** | **bool** | &#x60;current_version&#x60;, &#x60;latest_completed_version&#x60; değerinden büyükse &#x60;true&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz. | [optional]
**progress** | [**\Imzala\Client\Model\DocumentProgress**](DocumentProgress.md) |  | [optional]
**sealing** | [**\Imzala\Client\Model\DocumentSealing**](DocumentSealing.md) |  | [optional]
**decisions** | [**\Imzala\Client\Model\DocumentPartyDecision[]**](DocumentPartyDecision.md) |  | [optional]

[[Back to Model list]](../../README.md#models) [[Back to API list]](../../README.md#endpoints) [[Back to README]](../../README.md)
