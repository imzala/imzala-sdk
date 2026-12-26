# PageItem

Sözleşme sayfasına yerleştirilen alan tanımı. Tüm koordinatlar sayfa boyutuna göre normalize edilmiş [0,1] aralığında. Origin top-left (PDF/canvas standardı).

## Properties

Name | Type | Description | Notes
------------ | ------------- | ------------- | -------------
**page_id** | **number** | AgreementPage.id (&#x60;/upload&#x60; response\&#39;undaki &#x60;pages[].id&#x60;) | [default to undefined]
**party_id** | **string** | &#x60;signature&#x60; ve doldurulabilir alanlar (&#x60;dynamic_text&#x60;, &#x60;cells&#x60;, &#x60;date&#x60;, &#x60;dropdown&#x60;, &#x60;checkbox&#x60;, &#x60;radio&#x60;) için **zorunlu**: alanı dolduracak/imzalayacak partinin id\&#39;si (&#x60;signing_urls[].party_id&#x60;). &#x60;text&#x60; için null. &#x60;stamp&#x60; için yalnız &#x60;config.source: FILLER_PROVIDES&#x60; ise kaşeyi dolduracak taraftır (zorunlu kaşede şart); diğer kaynaklarda yok sayılır.  | [optional] [default to undefined]
**item_type** | **string** | &#x60;contract_number&#x60; (numaratör): sözleşmeye gönderimde verilen kurum tanımlı sözleşme numarası. Salt okunur ve tarafsızdır (&#x60;party_id&#x60; null); değeri sözleşme gönderildikten sonra alanın metnidir. Bu alan API ile oluşturulamaz: &#x60;POST /demands/{id}/items&#x60; isteğindeki &#x60;contract_number&#x60; öğeleri yok sayılır, sözleşmedeki mevcut alan silinmez. Numaratörü seçilmemiş ya da kullanılamayan (silinmiş, arşivlenmiş) bir numaratör alanı içeren sözleşme gönderilemez: oluşturma ve gönderim istekleri kredi düşülmeden 409 &#x60;CONTRACT_NUMBER_SEQUENCE_UNAVAILABLE&#x60; döner. Numaratörün sıradaki numaraları daha önce verilmiş numaralarla çakışıyorsa &#x60;CONTRACT_NUMBER_SEQUENCE_COLLISION&#x60; döner; numaratörün sıradaki değeri ileri alınmalıdır.  Bilinen değerler: signature, text, dynamic_text, cells, date, dropdown, checkbox, radio, stamp, contract_number. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın. | [default to undefined]
**position_x** | **number** | Sayfa genişliğine göre x koordinatı (sol&#x3D;0) | [default to undefined]
**position_y** | **number** | Sayfa yüksekliğine göre y koordinatı (üst&#x3D;0) | [default to undefined]
**width** | **number** |  | [default to undefined]
**height** | **number** |  | [default to undefined]
**is_required** | **boolean** | İmza/alan zorunlu mu: tarafın bu alanı doldurmadan imzalayamadığı | [optional] [default to false]
**slug** | **string** | Alan tanımlayıcı (snake_case, 2-50 karakter). Doldurulabilir alanlar için **önerilir**. &#x60;dynamic_text&#x60;/&#x60;cells&#x60; gibi değişken alanlarda &#x60;config.defaultSource&#x60; ile system değişkenleri (&#x60;{{signer.full_name}}&#x60;, &#x60;{{signer.government_id}}&#x60; vb.) bağlanır.  | [optional] [default to undefined]
**label** | **string** | Kullanıcıya gösterilecek etiket | [optional] [default to undefined]
**config** | **object** | Item type\&#39;a özgü konfigürasyon: - &#x60;dynamic_text&#x60;: &#x60;{ defaultSource, defaultValue }&#x60; - &#x60;cells&#x60;: &#x60;{ cellCount, defaultSource }&#x60; - &#x60;date&#x60;: &#x60;{ defaultSource, defaultValue }&#x60; - &#x60;dropdown&#x60;/&#x60;radio&#x60;: &#x60;{ options: [{label, value}], defaultValue }&#x60; - &#x60;checkbox&#x60;: &#x60;{ checkedByDefault, isRequired, choiceGroup }&#x60;.   &#x60;choiceGroup&#x60; (opsiyonel, 1-64 karakter: harf, rakam, &#x60;_&#x60;, &#x60;-&#x60;)   kutuları \&quot;yalnız biri\&quot; seçeneğine çevirir: aynı sayfada, aynı   tarafa ait ve aynı &#x60;choiceGroup&#x60; değerini taşıyan en az iki   kutudan yalnız biri işaretlenebilir. Üyelerden birinde   &#x60;isRequired: true&#x60; varsa imzacı birini seçmek zorundadır; yoksa   seçim isteğe bağlıdır. Eşi olmayan tek kutu, &#x60;isRequired: true&#x60;   olsa da zorunlu sayılmaz. Gruptaki kutular ön işaretli   (&#x60;defaultValue: \&quot;true\&quot;&#x60;) ya da kilitli (&#x60;editable: false&#x60;)   olamaz; seçimi imzacı yapar. Geçersiz kullanım   &#x60;400 VALIDATION_ERROR&#x60; ile reddedilir. - &#x60;stamp&#x60;: &#x60;{ source, stampData, isRequired }&#x60;: &#x60;source&#x60; &#x3D;   &#x60;INLINE&#x60; | &#x60;FROM_SAVED&#x60; | &#x60;FILLER_PROVIDES&#x60;; &#x60;stampData&#x60; &#x3D;   yapılandırılmış kaşe verisi (bkz. &#x60;StampData&#x60;) - &#x60;signature&#x60;: &#x60;{ requireFirstSignatureOtp: true }&#x60; (opsiyonel,   varsayılan kapalı). Açıksa imzacı, zarftaki İLK imzasını atarken   tarafın telefon numarasına gönderilen SMS kodunu doğrular;   girişteki telefon doğrulama adımı bu taraf için gösterilmez.   Bu taraf için sözleşme içeriği, imza bağlantısına sahip kişi   tarafından kod girilmeden görüntülenebilir. Sözleşmede telefon   doğrulaması da açıksa, imza içermeyen kararlar (ör. isteğe   bağlı bir belgeyi onaylamamak) ayrı bir SMS koduyla   doğrulanır; bu durumda ilk imzada yeniden kod istenir. Yalnız   imzacı tarafa atanmış imza alanında ve geçerli cep telefonu   numarası olan tarafta kullanılabilir. Güvenli elektronik imza,   onaycı ve kendi kendine imza akışlarında desteklenmez; bu   durumda gönderim ya da alan kaydı imza bağlantısı   üretilmeden &#x60;400 FIRST_SIGNATURE_OTP_UNSUPPORTED&#x60; ile   reddedilir. Taraf imzalamaya başladıktan sonra açılamaz.  | [optional] [default to undefined]

## Example

```typescript
import { PageItem } from '@imzala/server-sdk-node';

const instance: PageItem = {
    page_id,
    party_id,
    item_type,
    position_x,
    position_y,
    width,
    height,
    is_required,
    slug,
    label,
    config,
};
```

[[Back to Model list]](../README.md#documentation-for-models) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to README]](../README.md)
