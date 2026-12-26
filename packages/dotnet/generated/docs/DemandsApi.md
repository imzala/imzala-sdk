# ImzalaApiClient.Api.DemandsApi

All URIs are relative to *https://api-prd.imzala.org*

| Method | HTTP request | Description |
|--------|--------------|-------------|
| [**ApiV1DemandsBulkPost**](DemandsApi.md#apiv1demandsbulkpost) | **POST** /api/v1/demands/bulk | Toplu sözleşme oluştur (tek şablondan N alıcı) |
| [**ApiV1DemandsDemandIdDispatchPost**](DemandsApi.md#apiv1demandsdemandiddispatchpost) | **POST** /api/v1/demands/{demandId}/dispatch | Zarfı imzaya gönder (yayınla + davet) |
| [**ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPut**](DemandsApi.md#apiv1demandsdemandiddocumentsdocidassignmentsput) | **PUT** /api/v1/demands/{demandId}/documents/{docId}/assignments | Belgeye imzacı ata (tam-küme replace) |
| [**ApiV1DemandsDemandIdDocumentsDocIdDelete**](DemandsApi.md#apiv1demandsdemandiddocumentsdociddelete) | **DELETE** /api/v1/demands/{demandId}/documents/{docId} | Belgeyi zarftan sil |
| [**ApiV1DemandsDemandIdDocumentsDocIdPatch**](DemandsApi.md#apiv1demandsdemandiddocumentsdocidpatch) | **PATCH** /api/v1/demands/{demandId}/documents/{docId} | Belge metadata güncelle |
| [**ApiV1DemandsDemandIdDocumentsGet**](DemandsApi.md#apiv1demandsdemandiddocumentsget) | **GET** /api/v1/demands/{demandId}/documents | Zarf belge listesi |
| [**ApiV1DemandsDemandIdDocumentsOrderPut**](DemandsApi.md#apiv1demandsdemandiddocumentsorderput) | **PUT** /api/v1/demands/{demandId}/documents/order | Zarftaki belgelerin sırasını değiştir |
| [**ApiV1DemandsDemandIdDocumentsPost**](DemandsApi.md#apiv1demandsdemandiddocumentspost) | **POST** /api/v1/demands/{demandId}/documents | Zarfa metadata-only belge ekle |
| [**ApiV1DemandsDemandIdDocumentsUploadPost**](DemandsApi.md#apiv1demandsdemandiddocumentsuploadpost) | **POST** /api/v1/demands/{demandId}/documents/upload | Zarfa dosya yükle (belge başına tek dosya) |
| [**ApiV1DemandsGet**](DemandsApi.md#apiv1demandsget) | **GET** /api/v1/demands | Sözleşme listesi (counts-only, PII&#39;siz) |
| [**ApiV1DemandsIdArchivePost**](DemandsApi.md#apiv1demandsidarchivepost) | **POST** /api/v1/demands/{id}/archive | Sözleşmeyi arşivle |
| [**ApiV1DemandsIdBelgeDocumentIdPdfGet**](DemandsApi.md#apiv1demandsidbelgedocumentidpdfget) | **GET** /api/v1/demands/{id}/belge/{document_id}/pdf | Belge-özgü imzalı PDF (çok-belgeli zarf) |
| [**ApiV1DemandsIdCancelPost**](DemandsApi.md#apiv1demandsidcancelpost) | **POST** /api/v1/demands/{id}/cancel | Sözleşme iptal (void) |
| [**ApiV1DemandsIdCertificateGet**](DemandsApi.md#apiv1demandsidcertificateget) | **GET** /api/v1/demands/{id}/certificate | Tamamlanma sertifikası (PAdES B-T) |
| [**ApiV1DemandsIdDelete**](DemandsApi.md#apiv1demandsiddelete) | **DELETE** /api/v1/demands/{id} | Sözleşme sil (yalnızca tamamlanmamış) |
| [**ApiV1DemandsIdEmbedSessionPost**](DemandsApi.md#apiv1demandsidembedsessionpost) | **POST** /api/v1/demands/{id}/embed-session | Gömülü imza oturumu başlat (embed token mint) |
| [**ApiV1DemandsIdExternalRefPatch**](DemandsApi.md#apiv1demandsidexternalrefpatch) | **PATCH** /api/v1/demands/{id}/external-ref | Sözleşme takip numarasını güncelle |
| [**ApiV1DemandsIdGet**](DemandsApi.md#apiv1demandsidget) | **GET** /api/v1/demands/{id} | Sözleşme durumu + imza ilerlemesi |
| [**ApiV1DemandsIdItemsItemIdStampPatch**](DemandsApi.md#apiv1demandsiditemsitemidstamppatch) | **PATCH** /api/v1/demands/{id}/items/{itemId}/stamp | Kaşe alanını doldur (kısmi güncelleme) |
| [**ApiV1DemandsIdItemsPost**](DemandsApi.md#apiv1demandsiditemspost) | **POST** /api/v1/demands/{id}/items | Sözleşmeye alan yerleştir (replace) |
| [**ApiV1DemandsIdPartiesPartyIdResendPost**](DemandsApi.md#apiv1demandsidpartiespartyidresendpost) | **POST** /api/v1/demands/{id}/parties/{partyId}/resend | Tekil tarafa imza davetini tekrar gönder |
| [**ApiV1DemandsIdPdfGet**](DemandsApi.md#apiv1demandsidpdfget) | **GET** /api/v1/demands/{id}/pdf | İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme) |
| [**ApiV1DemandsIdTermPatch**](DemandsApi.md#apiv1demandsidtermpatch) | **PATCH** /api/v1/demands/{id}/term | Sözleşme süre/yenileme takibini güncelle |
| [**ApiV1DemandsIdTimelineGet**](DemandsApi.md#apiv1demandsidtimelineget) | **GET** /api/v1/demands/{id}/timeline | İmza denetim izi (maskeli) |
| [**ApiV1DemandsIdUnarchivePost**](DemandsApi.md#apiv1demandsidunarchivepost) | **POST** /api/v1/demands/{id}/unarchive | Sözleşmeyi arşivden çıkar |
| [**ApiV1DemandsPost**](DemandsApi.md#apiv1demandspost) | **POST** /api/v1/demands | Sözleşme oluştur (şablondan) |
| [**ApiV1DemandsUploadPost**](DemandsApi.md#apiv1demandsuploadpost) | **POST** /api/v1/demands/upload | Dosya upload ile sözleşme oluştur (şablonsuz) |
| [**ApiV1FieldTemplatesIdPreviewLayoutPost**](DemandsApi.md#apiv1fieldtemplatesidpreviewlayoutpost) | **POST** /api/v1/field-templates/{id}/preview-layout | Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener |

<a id="apiv1demandsbulkpost"></a>
# **ApiV1DemandsBulkPost**
> ApiV1DemandsBulkPost200Response ApiV1DemandsBulkPost (ApiV1DemandsBulkPostRequest apiV1DemandsBulkPostRequest, Guid? xWorkspaceId = null)

Toplu sözleşme oluştur (tek şablondan N alıcı)

Tek şablondan en fazla 10 alıcıya AYRI AYRI sözleşme oluşturur ve her birine imza daveti gönderir (DocuSign \"bulk send\" modeli). Her satır bağımsız bir sözleşmedir; satır-başı kısmi başarı raporlanır.  **Onaylayan:** Şablonda Onaylayan olarak işaretlenmiş taraf varsa her satırda önce yalnızca onay bekleyen onaylayanlar davet edilir; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir, bir onaylayan reddederse imzacılar davet edilmez.  **Davranış:** - `rows` en fazla 10 (aşarsa 400 `BULK_MAX_10`). Daha büyük listeler   istemci tarafında 10'arlı parçalara bölünür. - Kredi: sabit \"1 satır = 1 kredi\" değildir, her satırın maliyeti   `POST /demands` ile AYNI formülle hesaplanır (imza sınıfı taban   ücreti + doğrulama yöntemi ek maliyetleri + PAdES seviye ek   maliyeti, imzacı sayısıyla çarpılır; `eidas_timestamp` seçilirse   satır başına +1 kredi eklenir). Şablon çok-belgeli bir zarf   tanımlıyorsa imzacı başına maliyet o imzacıya ATANMIŞ belge   sayısına göre hesaplanır ve belge sayısına göre azalan birim   fiyatlı bir indirim uygulanır (1 belge %0, 2 belge %30, 3 ve üzeri   %50, imzacı başına ayrı yukarı yuvarlanır; bkz. `POST /demands`   \"Kredi (çok belgeli zarf)\" bölümü). PAdES seviye eki yalnız QES'te   uygulanır: B-LT +0, **B-LTA +1** (`PAdES_BASELINE_T` kabul edilir ve   B-LT olarak işlenir, ücreti aynıdır). Doğrulama yöntemlerinden   `ocr_id` ve `liveness` +1 kredi, diğerleri 0'dır. `options`   batch-seviye geçerlidir ve şablon varsayılanını ezer. İstek başında N satırın   toplam maliyeti için yeterlilik kontrol edilir (yetersizse 402,   hiçbir sözleşme yaratılmaz); ayrıca her satır kendi maliyeti için   tekrar kontrol edilir; kredi satır oluşturma sırasında   tükenirse o satır `failed` (`error: \"INSUFFICIENT_CREDITS\"`)   olarak işaretlenir, batch devam eder. Nadir bir yarışta (satır   oluşturulduktan hemen sonra kredi mutabakatı reddederse) o satır   yine `failed` döner ama sözleşme zaten oluşturulmuş taslak   olarak kalır (`demand_id` response'ta bulunur, davet   gönderilmemiştir); mutabakat kredi-dışı bir hatayla düşerse satır   `failed` (`error: \"RECONCILE_FAILED\"`) döner, sözleşme yine taslağa   düşer. Gönderim öncesi kontroller beklenmedik bir hatayla düşerse   satır `failed` (`error: \"DISPATCH_PREPARATION_FAILED\"`, `demand_id`)   döner, sözleşme taslağa düşer ve kredi düşülmez. - Atamasız imzacı: çok belgeli şablonda eşlenen bir taraf hiçbir   belgeye atanmamışsa (ve `options.dispatch_notifications` `false`   DEĞİLSE) o satır `failed` (`error: \"PARTY_WITHOUT_DOCUMENTS\"`)   döner; kontrol satır oluşturulmadan ÖNCE (`demand_id` YOK) veya   oluşturulduktan hemen SONRA (sözleşme taslağa düşer, `demand_id` +   `party_ids` döner) çalışabilir. Diğer satırlar etkilenmez. - Belge seçimi satır başınadır: `rows[i].documents` (`POST /demands`   ile aynı şema). `options.documents` gönderilirse 400   `INVALID_DOCUMENT_SELECTION`. Satırın seçim hatası o satırı `failed`   yapar (`error`: `INVALID_DOCUMENT_SELECTION` + `details`, ya da   `PARTY_WITHOUT_DOCUMENTS` + `template_party_ids`); diğer satırlar   etkilenmez. - Belge başına değişkenler (`document_variables`) bu uçta   desteklenmez; yalnız `POST /demands` ile gönderilir. Satırda (kökte   ya da `party_mapping[i]` içinde) gönderilirse o satır `failed`   (`error: \"INVALID_DOCUMENT_VARIABLES\"`, `details.reason:   \"unsupported_endpoint\"`, `details.path`) döner ve oluşturulmaz;   `options.document_variables` gönderilirse 400   `INVALID_DOCUMENT_VARIABLES` döner, hiçbir satır oluşturulmaz. - Şablon sahipliği istek başında bir kez doğrulanır (workspace-scoped;   başka workspace'in şablonu 404). - Kısmi başarı normaldir: batch tamamlanınca HTTP 200 döner (bazı   satırlar `failed` olsa bile). Yalnızca ön-kontrol redleri   (cap/kredi/sahiplik/Belge Toplama politikası) 400/402/404/503 döner.   Belge Toplama reddi HTTP 200 results[].failed sonucu değildir. - `X-Workspace-Id` header'ı ile organizasyon workspace'i seçilebilir.  Belge Toplama ayarları, açıkça verilen ve tamamen devralınan seçimler oluşturma, kredi işlemleri ve davetlerden önce doğrulanır. Etkin toplama şablonsuzsa 400 `DOCUMENT_COLLECTION_TEMPLATE_REQUIRED` döner. Seçili şablonda `SOURCE_AND_FIELDS` politikası doğrulama gerektirir; `NONE` doğrulama kapalıyken de kullanılabilir. Geçerli doğrulama politikası hizmette açık değilse 503 `DOCUMENT_VERIFICATION_DISABLED` döner; politika sessizce değiştirilmez. Bu durumda seçimi/politikayı veya hizmet kullanılabilirliğini düzeltin; isteği otomatik tekrarlamayın.  Rate limit: 5 istek/dakika (API key başına).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsBulkPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var apiV1DemandsBulkPostRequest = new ApiV1DemandsBulkPostRequest(); // ApiV1DemandsBulkPostRequest |
            var xWorkspaceId = "xWorkspaceId_example";  // Guid? | Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   `WORKSPACE_MISMATCH` döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (`Not a member of this organization`).  (optional)

            try
            {
                // Toplu sözleşme oluştur (tek şablondan N alıcı)
                ApiV1DemandsBulkPost200Response result = apiInstance.ApiV1DemandsBulkPost(apiV1DemandsBulkPostRequest, xWorkspaceId);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsBulkPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsBulkPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Toplu sözleşme oluştur (tek şablondan N alıcı)
    ApiResponse<ApiV1DemandsBulkPost200Response> response = apiInstance.ApiV1DemandsBulkPostWithHttpInfo(apiV1DemandsBulkPostRequest, xWorkspaceId);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsBulkPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **apiV1DemandsBulkPostRequest** | [**ApiV1DemandsBulkPostRequest**](ApiV1DemandsBulkPostRequest.md) |  |  |
| **xWorkspaceId** | **Guid?** | Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;).  | [optional]  |

### Return type

[**ApiV1DemandsBulkPost200Response**](ApiV1DemandsBulkPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Batch tamamlandı (kısmi başarı dahil). &#x60;results&#x60; giriş sırasında, her satır &#x60;row_index&#x60; ile eşlenir.  |  -  |
| **400** | Geçersiz istek. Olası kodlar: &#x60;BULK_MAX_10&#x60; (&#x60;rows&#x60; 10&#39;dan fazla), boş &#x60;rows&#x60;, eksik &#x60;template_id&#x60;, &#x60;INVALID_DOCUMENT_SELECTION&#x60; (&#x60;options.documents&#x60; gönderildi; belge seçimi satır başınadır, bkz. &#x60;rows[i].documents&#x60;), &#x60;INVALID_DOCUMENT_VARIABLES&#x60; (&#x60;options.document_variables&#x60; gönderildi; bu uçta desteklenmez, &#x60;details.reason: \&quot;unsupported_endpoint\&quot;&#x60;), &#x60;INVALID_PADES_LEVEL&#x60; (&#x60;options.qes_pades_level&#x60; satılabilir seviyelerden biri değil), &#x60;FIELD_LAYOUT_TEMPLATE_NOT_SENDABLE&#x60; (verilen kimlik bir Alan Şablonuna ait). AB nitelikli zaman damgası hesabınızda kapalıyken &#x60;eidas_timestamp&#x60; gönderilirse de 400 döner.  &#x60;EXTERNAL_REF_INVALID&#x60;: &#x60;options.external_ref&#x60; gönderildi. Takip numarası satır başınadır (&#x60;rows[i].external_ref&#x60;); hiçbir satır oluşturulmaz. Satırdaki geçersiz takip numarası yalnız o satırı &#x60;failed&#x60; yapar (&#x60;error&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;).  &#x60;SIGNATURE_VARIANTS_PHONE_ONLY&#x60;: &#x60;options.allowed_signature_variants&#x60; yalnız &#x60;phone&#x60; içeriyor. &#x60;SIGNATURE_VARIANTS_PHONE_DRAW_EXCLUSIVE&#x60;: &#x60;phone_draw&#x60; başka bir yöntemle birlikte gönderildi. Batch-seviye kontrol olduğu için hiçbir satır oluşturulmaz. Belge Toplama ön kontrolü: &#x60;INVALID_DOCUMENT_COLLECTION_TIMING&#x60;, &#x60;INVALID_DOCUMENT_COLLECTION_FLAG&#x60;, &#x60;DOCUMENT_COLLECTION_TEMPLATE_REQUIRED&#x60;. Seçili şablonun kalem politikası geçersizse &#x60;code&#x60; daima &#x60;VERIFICATION_CONTEXT_REQUIRED&#x60;, &#x60;error&#x60; ise kaynak makine kodudur: &#x60;DOCUMENT_TYPE_INVALID&#x60; (tür null veya &#x60;TR_RESIDENCE&#x60; değil), &#x60;VERIFICATION_POLICY_INVALID&#x60; (politika &#x60;NONE&#x60; veya &#x60;SOURCE_AND_FIELDS&#x60; değil), &#x60;VERIFICATION_INSTRUCTION_INVALID&#x60; (alıcı/amaç metin değil, çok uzun veya kontrol/gizli yön karakteri içeriyor), &#x60;VERIFICATION_CONTEXT_REQUIRED&#x60; (doğrulama için tür ya da açık alıcı/amaç eksik), &#x60;VERIFICATION_POLICY_CONFLICT&#x60; (&#x60;NONE&#x60; ile dolu alıcı/amaç). Bu zarfta &#x60;error&#x60; insan-okur metin değildir. Hiçbir sözleşme oluşturulmaz.  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **402** | INSUFFICIENT_CREDITS: N satırın toplam tahmini maliyeti için yeterli kredi yok (ön kontrol; hiçbir sözleşme yaratılmadı). Satır bazlı yetersiz kredi durumları burada DEĞİL, 200 yanıtı içindeki &#x60;results[].status: \&quot;failed\&quot;&#x60; altında döner.  |  -  |
| **403** | INSUFFICIENT_SCOPE (demands:write yok) veya SMS_CUSTOMIZATION_NOT_ALLOWED |  -  |
| **404** | Şablon bulunamadı veya bu çalışma alanına ait değil. DOCUMENT_COLLECTION_TEMPLATE_NOT_FOUND: Belge Toplama seçimi bulunamadı, arşivli, kapsam dışı veya kimlik metin değil. Bu durumlar aynı kodu kullanır; hiçbir sözleşme oluşturulmaz.  |  -  |
| **409** | &#x60;QES_NOT_SUPPORTED_MULTI_DOCUMENT&#x60;: güvenli elektronik imza birden çok belge içeren zarflarda henüz desteklenmiyor.  |  -  |
| **429** | İstek limiti aşıldı (API anahtarı başına 5 toplu istek/dakika) |  -  |
| **503** | DOCUMENT_VERIFICATION_DISABLED: seçili veya devralınan şablonun doğrulama politikası şu anda kullanılamıyor. Oluşturma, kredi işlemleri ve davetlerden önce reddedilir; otomatik tekrar yerine şablon seçimi/politikası veya hizmet kullanılabilirliği düzeltilir.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddispatchpost"></a>
# **ApiV1DemandsDemandIdDispatchPost**
> ApiV1DemandsDemandIdDispatchPost200Response ApiV1DemandsDemandIdDispatchPost (Guid demandId, ApiV1DemandsDemandIdDispatchPostRequest? apiV1DemandsDemandIdDispatchPostRequest = null)

Zarfı imzaya gönder (yayınla + davet)

Sözleşmeyi imzaya gönderir: kredi mutabakatı yapar, `DRAFT` ise sözleşmeyi `PENDING`'e alır ve tarafları imza daveti (SMS/e-posta/ WhatsApp) ile bilgilendirir.  **Onaylayan:** Sözleşmede Onaylayan varsa bu uç önce yalnızca onay bekleyen onaylayanları davet eder; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir. Bir onaylayan reddettiyse bu uç kimseye davet göndermez; onay vermiş onaylayan yeniden davet edilmez.  🔴 **Bu uçta yukarıdaki `/documents*` ailesinin bayrak kapısı (`ENVELOPE_DECISION_ENFORCE`) YOKTUR** (bilinçli): gönderim tek-belgeli zarflarda da anlamlıdır; o bayrak yalnız çok-belgeli zarf YARATIMINI kapatan bir anahtardır.  **İki aşamalı akış örneği:** bir sözleşme önce sessizce hazırlanabilir: `dispatch_notifications: false` ile oluşturulur, ardından `POST .../documents` / `POST .../documents/upload` ile belgeler eklenir (bu iki uç kimseye bildirim GÖNDERMEZ; `send_invitations` gibi bir parametreleri bile yoktur): çağıran hazır olduğunda TEK bu uçla yayına alıp davetleri gönderir. **Bu uç çağrılana kadar** birden çok belgeli bir zarfın oluşturma yanıtındaki `signing_url`'leri ÇALIŞMAZ (imzacı için 410; `POST .../parties/{partyId}/resend` ve `POST .../reminders` için 409 `ENVELOPE_NOT_DISPATCHED` döner); belge uçları (`/documents*`) ise gönderim beklemeden kullanılabilir.  **Kredi:** tek tahsilat noktası burasıdır (`reconcileDemandSigningCost`). Belge CRUD/yükleme uçları kredi düşmez. Mutabakat **idempotent**tir: sözleşme zaten yayınlanmışsa (`dispatched: false` döner) fark 0 olduğu için tekrar tahsilat YAPILMAZ, ama son gönderimden 30 saniye sonra gelen istekte davet fazı yine çalışır (bkz. `v1ResendRateLimiter`, `/parties/{partyId}/resend` ile AYNI dakika-bazlı freni paylaşır).  **Tekrarlanan istek:** aynı sözleşmeye 30 saniye içinde gelen ikinci gönderim isteği yeni davet üretmez. Eşzamanlı iki istekte davet yalnız birinden gider; bu durumda yanıtlardan biri `dispatched: true` ile birlikte `invitations.sent: 0` dönebilir. Bu yanıtta `invitations.suppressed: true` olur; davetler diğer istekte gönderilir.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDispatchPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var apiV1DemandsDemandIdDispatchPostRequest = new ApiV1DemandsDemandIdDispatchPostRequest?(); // ApiV1DemandsDemandIdDispatchPostRequest? |  (optional)

            try
            {
                // Zarfı imzaya gönder (yayınla + davet)
                ApiV1DemandsDemandIdDispatchPost200Response result = apiInstance.ApiV1DemandsDemandIdDispatchPost(demandId, apiV1DemandsDemandIdDispatchPostRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDispatchPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDispatchPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Zarfı imzaya gönder (yayınla + davet)
    ApiResponse<ApiV1DemandsDemandIdDispatchPost200Response> response = apiInstance.ApiV1DemandsDemandIdDispatchPostWithHttpInfo(demandId, apiV1DemandsDemandIdDispatchPostRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDispatchPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **apiV1DemandsDemandIdDispatchPostRequest** | [**ApiV1DemandsDemandIdDispatchPostRequest?**](ApiV1DemandsDemandIdDispatchPostRequest?.md) |  | [optional]  |

### Return type

[**ApiV1DemandsDemandIdDispatchPost200Response**](ApiV1DemandsDemandIdDispatchPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Yayına alındı (veya zaten yayındaydı) + davet sonucu |  -  |
| **400** | &#x60;INVALID_SEND_INVITATIONS&#x60;: tanınmayan &#x60;send_invitations&#x60; değeri. |  -  |
| **402** | Kredi mutabakatı başarısız: sözleşme yayına GEÇMEZ, davet gönderilmez. &#x60;INSUFFICIENT_CREDITS&#x60;: hesabın/organizasyonun kredisi yetmiyor. &#x60;MEMBER_LIMIT_EXCEEDED&#x60;: organizasyon üyesinin aylık kredi limiti aşıldı (kredi havuzunda bakiye olsa bile).  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;DEMAND_EXPIRED&#x60;: sözleşmenin imza süresi geçmiş. &#x60;DEMAND_NOT_DISPATCHABLE&#x60;: tamamlanmış/iptal edilmiş sözleşme tekrar yayınlanamaz. &#x60;DISPATCH_NO_PARTIES&#x60;: sözleşmede hiç imzacı taraf yok. Zarf tamamlanamayacağı için yayına ALINMAZ; kredi dokunulmaz, statü değişmez, &#x60;demand.dispatched&#x60; olayı yayılmaz. Önce &#x60;POST /demands/{demandId}/parties&#x60; ile taraf ekleyin. &#x60;DISPATCH_TOO_MANY&#x60;: taraf sayısı 20&#39;yi aşıyor. İstek hiçbir yan etki bırakmadan reddedilir (kredi düşmez, sözleşme yayına geçmez); sözleşmeyi tarafları azaltarak gönderin veya davetleri &#x60;/parties/{partyId}/resend&#x60; ile tek tek yollayın. &#x60;PARTY_WITHOUT_DOCUMENTS&#x60;: çok belgeli zarfta eşlenen bir taraf hiçbir belgeye atanmamış. Kredi ve iddiadan ÖNCE, yan etkisiz kontrol edilir (kredi dokunulmaz, statü değişmez, davet gitmez); gövdede atamasız taraf id&#39;leri &#x60;party_ids&#x60; içinde döner. &#x60;PUT .../documents/{docId}/assignments&#x60; ile atamayı tamamlayıp tekrar deneyin. &#x60;PARTY_PHONE_MISSING&#x60;: sözleşmede telefon doğrulaması açık, ancak bir imzacının telefon numarası yok ya da numara geçersiz. Kredi ve iddiadan ÖNCE, yan etkisiz kontrol edilir (kredi dokunulmaz, statü değişmez, davet gitmez); gövdede &#x60;party_ids&#x60; döner. Numaraları tamamlayıp tekrar deneyin ya da telefon doğrulamasını kapatın. &#x60;DOCUMENT_COLLECTION_PARTY_REQUIRED&#x60;: imzadan önce zorunlu belge toplama açık, ancak belge istenecek hiçbir SIGNER seçilmemiş. En az bir imzacıda &#x60;collect_documents&#x3D;true&#x60; seçip tekrar deneyin. Ön kontrol kredi mutabakatından önce yapılır. Eşzamanlı değişiklik kilitli gönderim aşamasında da kontrol edilir; bu durumda yayın damgası geri alınır ve davet gönderilmez. &#x60;ENVELOPE_CHANGED_DURING_DISPATCH&#x60;: kredi mutabakatı ile gönderim iddiası arasında zarf değiştirildi (ör. eşzamanlı bir istek belge/atama ekledi). Sunucu bunu kilit altında bir kez kendiliğinden yeniden dener; ikinci denemede de olursa bu kod döner. Sözleşme yayına GEÇMEDİ; istek güvenle tekrarlanabilir. Aşağıdaki dört kod yalnız panelde ekip incelemesi (Ekiple incele) kullanılan sözleşmelerde döner. Ön kontrol kredi mutabakatından önce yapılır ve kilitli gönderim aşamasında yinelenir; hiçbirinde sözleşme yayına geçmez ve davet gönderilmez. Durum giderilmeden aynı istek tekrarlanırsa aynı kod döner. &#x60;REVIEW_OPEN&#x60;: sözleşmede açık bir ekip incelemesi var. İnceleme panelde kapatılana kadar sözleşme gönderilemez. &#x60;REVIEW_CHANGED_AFTER_CLOSE&#x60;: inceleme kapalıdır, ancak zorunlu inceleyicisi olan inceleme kapandıktan sonra belgeler değişti (belge eklendi, değiştirildi, kaldırıldı ya da sayfaları değişti). &#x60;REVIEW_OPEN&#x60;&#39;dan farkı, incelemenin açık olmamasıdır. Göndermek için panelde incelemeyi yeniden başlatıp kapatın. &#x60;REVIEW_DISPATCH_ACK_REQUIRED&#x60;: zorunlu inceleyicisi olmayan inceleme kapandıktan sonra belgeler değişti. Değişen belgelerle göndermek için değişikliğin panelde açıkça onaylanması gerekir; bu onay API üzerinden verilemez. Onaydan sonra aynı istek tekrarlanabilir. &#x60;REVIEW_HASH_MISSING&#x60;: bir belgenin içerik özeti alınamadığı için incelemede onaylanan hâliyle karşılaştırılamıyor. Belge görsel olarak yüklendiyse bu durum kalıcıdır: belgeyi kaldırıp PDF olarak yükleyin. Diğer durumlarda birkaç dakika sonra tekrar deneyin.  |  -  |
| **429** | Tekrar-gönderim hız sınırı aşıldı: bu uç &#x60;/parties/{partyId}/resend&#x60; ile AYNI anahtar-bazlı freni paylaşır.  &#x60;TOO_MANY_REQUESTS&#x60;: API anahtarı başına saatte 300 istek. Gövdede &#x60;retry_after_seconds&#x60; döner.  |  -  |
| **500** | &#x60;RECONCILE_FAILED&#x60;: kredi mutabakatı beklenmedik bir hatayla düştü. Sözleşme yayına GEÇMEZ ve davet gönderilmez; istek güvenle tekrarlanabilir (mutabakat idempotenttir).  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsdocidassignmentsput"></a>
# **ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPut**
> ApiV1DemandsDemandIdDocumentsPost201Response ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPut (Guid demandId, Guid docId, ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest)

Belgeye imzacı ata (tam-küme replace)

Belgeye atanmış imzacı kümesini **tam olarak** `party_ids` ile değiştirir (eski atamalar silinir, yenileri yazılır). `party_ids` boş olamaz ve sözleşmenin kendi taraflarına ait olmak zorundadır (400 `INVALID_PARTY_ID`: çapraz-sözleşme id kabul edilmez).  Zaten karar vermiş (onaylamış/reddetmiş) bir imzacının ataması kaldırılamaz (400 `ASSIGNMENT_HAS_DECISION`).  Açık rıza (`KVKK_CONSENT`) belgesi yalnız bir imzacıya atanabilir (400 `CONSENT_SINGLE_PARTY`): her imzacının rızasını ayrı bir belgeyle alın, böylece imzacılar birbirinin kararını görmez.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var docId = "docId_example";  // Guid |
            var apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest = new ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest(); // ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest |

            try
            {
                // Belgeye imzacı ata (tam-küme replace)
                ApiV1DemandsDemandIdDocumentsPost201Response result = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPut(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPut: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Belgeye imzacı ata (tam-küme replace)
    ApiResponse<ApiV1DemandsDemandIdDocumentsPost201Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **docId** | **Guid** |  |  |
| **apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest** | [**ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest**](ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest.md) |  |  |

### Return type

[**ApiV1DemandsDemandIdDocumentsPost201Response**](ApiV1DemandsDemandIdDocumentsPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Atama güncellendi |  -  |
| **400** | &#x60;ASSIGNMENT_EMPTY&#x60;: &#x60;party_ids&#x60; eksik/boş. &#x60;INVALID_PARTY_ID&#x60;: bu sözleşmeye ait olmayan taraf id&#39;si. &#x60;ASSIGNMENT_HAS_DECISION&#x60;: karar vermiş bir imzacının ataması kaldırılamaz. &#x60;CONSENT_SINGLE_PARTY&#x60;: açık rıza belgesi birden çok imzacıya atanamaz.  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60; / &#x60;DEMAND_NOT_EDITABLE&#x60; / &#x60;SIGNING_ALREADY_STARTED&#x60; / &#x60;ENVELOPE_ALREADY_DISPATCHED&#x60;. |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsdociddelete"></a>
# **ApiV1DemandsDemandIdDocumentsDocIdDelete**
> ApiV1TemplatesIdDelete200Response ApiV1DemandsDemandIdDocumentsDocIdDelete (Guid demandId, Guid docId)

Belgeyi zarftan sil

Belgeyi (sayfaları + içerikleriyle birlikte) siler; kalan belgeler 1..N'e yeniden sıralanır. **Zarftaki son belge silinemez** (400 `CANNOT_DELETE_LAST_DOCUMENT`): zarf hiç boş kalamaz.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsDocIdDeleteExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var docId = "docId_example";  // Guid |

            try
            {
                // Belgeyi zarftan sil
                ApiV1TemplatesIdDelete200Response result = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdDelete(demandId, docId);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdDelete: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Belgeyi zarftan sil
    ApiResponse<ApiV1TemplatesIdDelete200Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo(demandId, docId);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **docId** | **Guid** |  |  |

### Return type

[**ApiV1TemplatesIdDelete200Response**](ApiV1TemplatesIdDelete200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Silindi |  -  |
| **400** | &#x60;CANNOT_DELETE_LAST_DOCUMENT&#x60;: zarftaki son belge. &#x60;DOCUMENT_HAS_SIGNED_CONTENT&#x60;: imza/içerik girilmiş belge silinemez. &#x60;DOCUMENT_HAS_DECISIONS&#x60;: bu belge için onay/red kararı verilmiş.  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60; / &#x60;DEMAND_NOT_EDITABLE&#x60; / &#x60;SIGNING_ALREADY_STARTED&#x60; / &#x60;ENVELOPE_ALREADY_DISPATCHED&#x60;. &#x60;REVIEW_OPEN&#x60;: sözleşmede panelde açık bir ekip incelemesi var; bkz. &#x60;POST /demands/{demandId}/documents&#x60;.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsdocidpatch"></a>
# **ApiV1DemandsDemandIdDocumentsDocIdPatch**
> ApiV1DemandsDemandIdDocumentsPost201Response ApiV1DemandsDemandIdDocumentsDocIdPatch (Guid demandId, Guid docId, ApiV1DemandsDemandIdDocumentsDocIdPatchRequest apiV1DemandsDemandIdDocumentsDocIdPatchRequest)

Belge metadata güncelle

Belgenin yalnız metadata alanlarını (title/doc_kind/is_required/ signature_required) günceller: **kısmi güncelleme**: gövdede gönderilmeyen alanlar değişmez. İmzacı ataması AYRI bir uçtur (`PUT .../assignments`).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsDocIdPatchExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var docId = "docId_example";  // Guid |
            var apiV1DemandsDemandIdDocumentsDocIdPatchRequest = new ApiV1DemandsDemandIdDocumentsDocIdPatchRequest(); // ApiV1DemandsDemandIdDocumentsDocIdPatchRequest |

            try
            {
                // Belge metadata güncelle
                ApiV1DemandsDemandIdDocumentsPost201Response result = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdPatch(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdPatchRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdPatch: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Belge metadata güncelle
    ApiResponse<ApiV1DemandsDemandIdDocumentsPost201Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdPatchRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **docId** | **Guid** |  |  |
| **apiV1DemandsDemandIdDocumentsDocIdPatchRequest** | [**ApiV1DemandsDemandIdDocumentsDocIdPatchRequest**](ApiV1DemandsDemandIdDocumentsDocIdPatchRequest.md) |  |  |

### Return type

[**ApiV1DemandsDemandIdDocumentsPost201Response**](ApiV1DemandsDemandIdDocumentsPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Güncellendi |  -  |
| **400** | &#x60;VALIDATION_FAIL&#x60; (başlık boş) · &#x60;INVALID_DOC_KIND&#x60; · &#x60;CONSENT_CANNOT_BE_REQUIRED&#x60; / &#x60;PREINFO_MUST_BE_REQUIRED&#x60;: yamadan SONRA etkin &#x60;doc_kind&#x60;+&#x60;is_required&#x60; çiftine göre kontrol edilir (tek alanı yamalayıp kuralı atlatmak mümkün değildir). &#x60;CONSENT_SINGLE_PARTY&#x60;: birden çok imzacıya atanmış belge açık rıza belgesine çevrilemez.  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60; / &#x60;DEMAND_NOT_EDITABLE&#x60; / &#x60;SIGNING_ALREADY_STARTED&#x60;. &#x60;REVIEW_OPEN&#x60;: sözleşmede panelde açık bir ekip incelemesi var; bkz. &#x60;POST /demands/{demandId}/documents&#x60;.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsget"></a>
# **ApiV1DemandsDemandIdDocumentsGet**
> ApiV1DemandsDemandIdDocumentsGet200Response ApiV1DemandsDemandIdDocumentsGet (Guid demandId, string? view = null)

Zarf belge listesi

Çok-belgeli imza zarfının belge listesini döner.  🔴 Bu uç ve aşağıdaki tüm `/documents*` + `/documents/{docId}*` + `/documents/{docId}/assignments` uçları `ENVELOPE_DECISION_ENFORCE` bayrağı **arkasındadır**; bayrak kapalıyken **409 `ENVELOPE_MULTI_DOC_DISABLED`** döner. Bu, dashboard'un davranışından BİLEREK daha katıdır: dashboard yalnız yazma uçlarını kapatır, burada okuma da kapalıdır: kademeli açılış tamamlanmadan dış API çağıranına kararsız/tek-belgeye-indirgenmiş bir zarf durumu hiç gösterilmez.  Belge uçları **kredi düşmez**; tahsilat yalnızca `POST /demands/{demandId}/dispatch` çağrıldığında yapılır.  Varsayılan yanıt daraltılmış özet şeklidir. `?view=wizard` verilirse tam şekil döner (`EnvelopeDocument` şemasındaki alan notlarına bakın).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var view = "wizard";  // string? | `wizard` → tam DTO (`assigned_party_ids` + `decision_count` dahil). (optional)

            try
            {
                // Zarf belge listesi
                ApiV1DemandsDemandIdDocumentsGet200Response result = apiInstance.ApiV1DemandsDemandIdDocumentsGet(demandId, view);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Zarf belge listesi
    ApiResponse<ApiV1DemandsDemandIdDocumentsGet200Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsGetWithHttpInfo(demandId, view);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **view** | **string?** | &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). | [optional]  |

### Return type

[**ApiV1DemandsDemandIdDocumentsGet200Response**](ApiV1DemandsDemandIdDocumentsGet200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Belge listesi |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60;: çok-belgeli zarf yüzeyi bu hesap için henüz kapalı. |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsorderput"></a>
# **ApiV1DemandsDemandIdDocumentsOrderPut**
> ApiV1DemandsDemandIdDocumentsGet200Response ApiV1DemandsDemandIdDocumentsOrderPut (Guid demandId, ApiV1DemandsDemandIdDocumentsOrderPutRequest apiV1DemandsDemandIdDocumentsOrderPutRequest)

Zarftaki belgelerin sırasını değiştir

Zarftaki TÜM belgelerin sırasını tek istekte yeniden atar. `document_ids` zarftaki **mevcut belge kümesiyle birebir aynı** (aynı eleman sayısı, farklı sıra) olmak zorundadır: eksik/fazla/yabancı id **400 `ORDER_SET_MISMATCH`** döner.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsOrderPutExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var apiV1DemandsDemandIdDocumentsOrderPutRequest = new ApiV1DemandsDemandIdDocumentsOrderPutRequest(); // ApiV1DemandsDemandIdDocumentsOrderPutRequest |

            try
            {
                // Zarftaki belgelerin sırasını değiştir
                ApiV1DemandsDemandIdDocumentsGet200Response result = apiInstance.ApiV1DemandsDemandIdDocumentsOrderPut(demandId, apiV1DemandsDemandIdDocumentsOrderPutRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsOrderPut: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Zarftaki belgelerin sırasını değiştir
    ApiResponse<ApiV1DemandsDemandIdDocumentsGet200Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo(demandId, apiV1DemandsDemandIdDocumentsOrderPutRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **apiV1DemandsDemandIdDocumentsOrderPutRequest** | [**ApiV1DemandsDemandIdDocumentsOrderPutRequest**](ApiV1DemandsDemandIdDocumentsOrderPutRequest.md) |  |  |

### Return type

[**ApiV1DemandsDemandIdDocumentsGet200Response**](ApiV1DemandsDemandIdDocumentsGet200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Yeni sıra uygulandı |  -  |
| **400** | &#x60;ORDER_SET_MISMATCH&#x60;: gönderilen id kümesi zarftaki belgelerle eşleşmiyor. |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60; / &#x60;DEMAND_NOT_EDITABLE&#x60; / &#x60;SIGNING_ALREADY_STARTED&#x60; / &#x60;ENVELOPE_ALREADY_DISPATCHED&#x60;. &#x60;REVIEW_OPEN&#x60;: sözleşmede panelde açık bir ekip incelemesi var; bkz. &#x60;POST /demands/{demandId}/documents&#x60;.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentspost"></a>
# **ApiV1DemandsDemandIdDocumentsPost**
> ApiV1DemandsDemandIdDocumentsPost201Response ApiV1DemandsDemandIdDocumentsPost (Guid demandId, ApiV1DemandsDemandIdDocumentsPostRequest apiV1DemandsDemandIdDocumentsPostRequest)

Zarfa metadata-only belge ekle

Zarfa dosyasız (yalnız metadata) yeni bir belge satırı ekler; sıra numarası otomatik atanır (mevcut belge sayısı + 1). Dosyalı yükleme AYRI bir uçtur: `POST /demands/{demandId}/documents/upload`.  Belge uçları kredi düşmez; tahsilat `POST /dispatch`'te yapılır.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var apiV1DemandsDemandIdDocumentsPostRequest = new ApiV1DemandsDemandIdDocumentsPostRequest(); // ApiV1DemandsDemandIdDocumentsPostRequest |

            try
            {
                // Zarfa metadata-only belge ekle
                ApiV1DemandsDemandIdDocumentsPost201Response result = apiInstance.ApiV1DemandsDemandIdDocumentsPost(demandId, apiV1DemandsDemandIdDocumentsPostRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Zarfa metadata-only belge ekle
    ApiResponse<ApiV1DemandsDemandIdDocumentsPost201Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsPostWithHttpInfo(demandId, apiV1DemandsDemandIdDocumentsPostRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **apiV1DemandsDemandIdDocumentsPostRequest** | [**ApiV1DemandsDemandIdDocumentsPostRequest**](ApiV1DemandsDemandIdDocumentsPostRequest.md) |  |  |

### Return type

[**ApiV1DemandsDemandIdDocumentsPost201Response**](ApiV1DemandsDemandIdDocumentsPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | Belge oluşturuldu |  -  |
| **400** | &#x60;VALIDATION_FAIL&#x60;: başlık boş. &#x60;INVALID_DOC_KIND&#x60;: geçersiz &#x60;doc_kind&#x60;. &#x60;CONSENT_CANNOT_BE_REQUIRED&#x60; / &#x60;PREINFO_MUST_BE_REQUIRED&#x60;: yukarı bakın. &#x60;DOCUMENT_LIMIT_EXCEEDED&#x60;: zarf başına en fazla 20 belge. &#x60;QES_NOT_SUPPORTED_MULTI_DOCUMENT&#x60;: NES/Mobil İmza açık (&#x60;enable_qes&#x60;) bir sözleşmede ikinci belge eklenemez.  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60;: bayrak kapalı. &#x60;DEMAND_NOT_EDITABLE&#x60;: sözleşme düzenlemeye açık değil (iptal/ süresi geçmiş/bulunamadı). &#x60;SIGNING_ALREADY_STARTED&#x60;: imza süreci başlamış zarfın belge listesi değiştirilemez (biri görüntülemiş/imzalamış/karar vermiş). &#x60;ENVELOPE_ALREADY_DISPATCHED&#x60;: sözleşme gönderilmiş (yayına alınmış veya en az bir tarafa davet gitmiş); gönderilmiş bir zarfa belge eklenemez. &#x60;REVIEW_OPEN&#x60;: sözleşmede panelde açık bir ekip incelemesi (Ekiple incele) var. İnceleme kapanana kadar zarfın belgeleri eklenemez, değiştirilemez, silinemez ve sırası değiştirilemez. İnceleme panelde kapatıldıktan sonra tekrar deneyin.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsdemandiddocumentsuploadpost"></a>
# **ApiV1DemandsDemandIdDocumentsUploadPost**
> ApiV1DemandsDemandIdDocumentsPost201Response ApiV1DemandsDemandIdDocumentsUploadPost (Guid demandId, FileParameter file, string idempotencyKey, string title, string? docKind = null, string? isRequired = null)

Zarfa dosya yükle (belge başına tek dosya)

Zarfa **belge başına tek dosya** yükler. Aynı sözleşmeye birden çok belge eklemek için bu uç birden çok kez çağrılır: tek istekte N belge YASAKTIR.  `idempotency_key` **zorunludur** (gövde alanı; `Idempotency-Key` HEADER'ı ile KARIŞTIRILMAZ, ayrı bir mekanizmadır). Aynı `(demandId, idempotency_key)` çifti ile tekrar çağrı **409 `IDEMPOTENT_REPLAY`** döner ve **yeni belge YARATILMAZ**; yanıt gövdesinde daha önce yüklenen belgenin DTO'su döner.  Belge uçları kredi düşmez; tahsilat `POST /dispatch`'te yapılır.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsDemandIdDocumentsUploadPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var demandId = "demandId_example";  // Guid |
            var file = new System.IO.MemoryStream(System.IO.File.ReadAllBytes("/path/to/file.txt"));  // FileParameter | PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya.
            var idempotencyKey = "idempotencyKey_example";  // string | Zorunlu tekrar-koruma anahtarı.
            var title = "title_example";  // string |
            var docKind = "CONTRACT";  // string? |  (optional)  (default to OTHER)
            var isRequired = "true";  // string? | Multipart alanı: string olarak gönderilir. (optional)  (default to true)

            try
            {
                // Zarfa dosya yükle (belge başına tek dosya)
                ApiV1DemandsDemandIdDocumentsPost201Response result = apiInstance.ApiV1DemandsDemandIdDocumentsUploadPost(demandId, file, idempotencyKey, title, docKind, isRequired);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsUploadPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Zarfa dosya yükle (belge başına tek dosya)
    ApiResponse<ApiV1DemandsDemandIdDocumentsPost201Response> response = apiInstance.ApiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo(demandId, file, idempotencyKey, title, docKind, isRequired);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **demandId** | **Guid** |  |  |
| **file** | **FileParameter****FileParameter** | PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. |  |
| **idempotencyKey** | **string** | Zorunlu tekrar-koruma anahtarı. |  |
| **title** | **string** |  |  |
| **docKind** | **string?** |  | [optional] [default to OTHER] |
| **isRequired** | **string?** | Multipart alanı: string olarak gönderilir. | [optional] [default to true] |

### Return type

[**ApiV1DemandsDemandIdDocumentsPost201Response**](ApiV1DemandsDemandIdDocumentsPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: multipart/form-data
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Belge yüklendi |  -  |
| **400** | &#x60;VALIDATION_FAIL&#x60; (dosya/idempotency_key/başlık eksik) veya &#x60;INVALID_DOC_KIND&#x60;. |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60;: bayrak kapalı. &#x60;IDEMPOTENT_REPLAY&#x60;: aynı &#x60;idempotency_key&#x60; daha önce kullanıldı, yeni belge yaratılmaz (gövdede mevcut belgenin &#x60;document&#x60;&#39;ı döner). &#x60;DEMAND_NOT_EDITABLE&#x60; / &#x60;SIGNING_ALREADY_STARTED&#x60; / &#x60;ENVELOPE_ALREADY_DISPATCHED&#x60;: bkz. yukarıdaki uç. &#x60;REVIEW_OPEN&#x60;: sözleşmede panelde açık bir ekip incelemesi var; bkz. yukarıdaki uç.  |  -  |
| **413** | &#x60;FILE_TOO_LARGE&#x60;: 90 MB sınırı. |  -  |
| **415** | Desteklenmeyen dosya türü. |  -  |
| **422** | &#x60;IMAGE_DECODE_FAILED&#x60;: görsel çözümlenemedi. |  -  |
| **429** | &#x60;TOO_MANY_REQUESTS&#x60;: API anahtarı başına dakikada 30 istek sınırı aşıldı (&#x60;/demands/upload&#x60; sınırından ayrı sayılır). Gövdede &#x60;retry_after_seconds&#x60; döner. Aynı hesapla eşzamanlı yükleme sınırı aşıldığında da bu kod döner (&#x60;Retry-After&#x60; başlığıyla).  |  -  |
| **503** | &#x60;RENDER_BUSY&#x60;: sayfa görselleri hazırlanırken sunucu şu an yoğun; istek işlenmeden reddedildi, sözleşme veya belge oluşturulmadı ve kredi düşülmedi. &#x60;Retry-After&#x60; başlığındaki süre (saniye) sonra aynı isteği tekrarlayın.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsget"></a>
# **ApiV1DemandsGet**
> ApiV1DemandsGet200Response ApiV1DemandsGet (string? status = null, string? q = null, DateOnly? from = null, DateOnly? to = null, Guid? templateId = null, string? externalRef = null, int? page = null, int? limit = null, string? sort = null, string? archived = null)

Sözleşme listesi (counts-only, PII'siz)

Workspace + rol farkındalıklı sözleşme listesi. KVKK veri minimizasyonu: yalnızca sözleşme başlığı/durumu + imzacı SAYILARI döner (`parties_total`, `parties_signed`). Taraf adı/e-posta/telefon ve ham IP/cihaz/TC/konum HİÇ döndürülmez: taraf detayı için `GET /demands/{id}`.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var status = "DRAFT";  // string? |  (optional)
            var q = "q_example";  // string? | Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. `CODECK-2026-042`) veya takip numarasında (`external_ref`, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
            var from = DateOnly.Parse("2013-10-20");  // DateOnly? |  (optional)
            var to = DateOnly.Parse("2013-10-20");  // DateOnly? |  (optional)
            var templateId = "templateId_example";  // Guid? |  (optional)
            var externalRef = SIP-2026-00042;  // string? | Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için `q`). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. `external_ref[contains]=`) `400 EXTERNAL_REF_INVALID`, 255 karakteri aşan değer `400 EXTERNAL_REF_TOO_LONG` döner.  (optional)
            var page = 1;  // int? |  (optional)  (default to 1)
            var limit = 20;  // int? | Sayfa boyutu (page_size ile aynı) (optional)  (default to 20)
            var sort = "sort_example";  // string? | alan:yön (ör. createdAt:desc) (optional)
            var archived = "exclude";  // string? | Arşiv durumu filtresi. `exclude`: yalnız arşivsiz sözleşmeler. `only`: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan `include`: tüm sözleşmeler (arşivli ve arşivsiz).  (optional)

            try
            {
                // Sözleşme listesi (counts-only, PII'siz)
                ApiV1DemandsGet200Response result = apiInstance.ApiV1DemandsGet(status, q, from, to, templateId, externalRef, page, limit, sort, archived);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme listesi (counts-only, PII'siz)
    ApiResponse<ApiV1DemandsGet200Response> response = apiInstance.ApiV1DemandsGetWithHttpInfo(status, q, from, to, templateId, externalRef, page, limit, sort, archived);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **status** | **string?** |  | [optional]  |
| **q** | **string?** | Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. | [optional]  |
| **from** | **DateOnly?** |  | [optional]  |
| **to** | **DateOnly?** |  | [optional]  |
| **templateId** | **Guid?** |  | [optional]  |
| **externalRef** | **string?** | Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner.  | [optional]  |
| **page** | **int?** |  | [optional] [default to 1] |
| **limit** | **int?** | Sayfa boyutu (page_size ile aynı) | [optional] [default to 20] |
| **sort** | **string?** | alan:yön (ör. createdAt:desc) | [optional]  |
| **archived** | **string?** | Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz).  | [optional]  |

### Return type

[**ApiV1DemandsGet200Response**](ApiV1DemandsGet200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Başarılı |  -  |
| **400** | Geçersiz filtre. &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60; (bkz. &#x60;external_ref&#x60; parametresi), diğer geçersiz filtrelerde &#x60;INVALID_FILTER&#x60;; &#x60;param&#x60; reddedilen parametreyi gösterir.  |  -  |
| **401** | API key geçersiz veya eksik |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidarchivepost"></a>
# **ApiV1DemandsIdArchivePost**
> ApiV1DemandsIdArchivePost200Response ApiV1DemandsIdArchivePost (Guid id)

Sözleşmeyi arşivle

Arşiv sözleşmenin `status`'unu DEĞİŞTİRMEZ; yalnız `archived_at` damgası ekler ve arşivlenen sözleşmeyi salt-okunur yapar (`PATCH .../term` gibi mutasyonlar 409 `DEMAND_ARCHIVED` ile reddedilir; `GET` uçları etkilenmez). Yalnız tamamlanmış, iptal edilmiş veya süresi dolmuş sözleşmeler arşivlenebilir. Arşivlemede sözleşmeye bağlı açık belge talepleri kapanır: yükleme bekleyen ve karar bekleyen talepler iptal edilir, bağlantıları geçersizleşir. Yüklenmiş belgeler ve kimlik belgesi kopyaları silinmez, saklama süreleri değişmez. Arşivden çıkarmak talepleri yeniden açmaz. Zaten arşivliyse idempotent (200, mevcut `archived_at` ile).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdArchivePostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // Sözleşmeyi arşivle
                ApiV1DemandsIdArchivePost200Response result = apiInstance.ApiV1DemandsIdArchivePost(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdArchivePost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdArchivePostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşmeyi arşivle
    ApiResponse<ApiV1DemandsIdArchivePost200Response> response = apiInstance.ApiV1DemandsIdArchivePostWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdArchivePostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**ApiV1DemandsIdArchivePost200Response**](ApiV1DemandsIdArchivePost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Arşivlendi (veya zaten arşivliydi) |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | &#x60;DEMAND_NOT_ARCHIVABLE&#x60;: sözleşme henüz tamamlanmadı/iptal edilmedi/süresi dolmadı. &#x60;DEMAND_REJECTED_CANCEL_FIRST&#x60;: sözleşme reddedilmiş ve imza bekliyor; önce &#x60;POST .../cancel&#x60; ile iptal edin.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidbelgedocumentidpdfget"></a>
# **ApiV1DemandsIdBelgeDocumentIdPdfGet**
> FileParameter ApiV1DemandsIdBelgeDocumentIdPdfGet (Guid id, Guid documentId)

Belge-özgü imzalı PDF (çok-belgeli zarf)

Çok-belgeli zarfta TEK bir belgenin imzalı PDF'ini indirir. Zarf-geneli `/demands/{id}/pdf` ucunun belge-kırılımlı ikizidir; scope ve ownership kapıları birebir aynıdır, belge aidiyeti ayrıca sözleşmeye AND'lenir (başka zarfın belgesi istenirse 404).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdBelgeDocumentIdPdfGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var documentId = "documentId_example";  // Guid | Zarftaki belgenin kimliği.

            try
            {
                // Belge-özgü imzalı PDF (çok-belgeli zarf)
                FileParameter result = apiInstance.ApiV1DemandsIdBelgeDocumentIdPdfGet(id, documentId);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdBelgeDocumentIdPdfGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Belge-özgü imzalı PDF (çok-belgeli zarf)
    ApiResponse<FileParameter> response = apiInstance.ApiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo(id, documentId);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **documentId** | **Guid** | Zarftaki belgenin kimliği. |  |

### Return type

[**FileParameter**](FileParameter.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/pdf, application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Belgenin imzalı PDF&#39;i |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidcancelpost"></a>
# **ApiV1DemandsIdCancelPost**
> ApiV1DemandsIdCancelPost200Response ApiV1DemandsIdCancelPost (Guid id, ApiV1DemandsIdCancelPostRequest? apiV1DemandsIdCancelPostRequest = null)

Sözleşme iptal (void)

Bekleyen bir sözleşmeyi iptal eder (status=CANCELLED). Tamamlanmış (409) veya zaten iptal edilmiş (409) sözleşme iptal edilemez. Bekleyen hatırlatmalar iptal edilir. Koşullar sağlanırsa, imza bekleyen ve toplu olmayan sözleşmede gönderimde düşülen kredi iade edilir: hiçbir taraf imzalamamış ya da onaylamamış olmalı ve bekleyen bir mobil imza isteği bulunmamalıdır. Tamamlanmış ücretli doğrulama adımlarının kredisi iadeden düşülür.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdCancelPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var apiV1DemandsIdCancelPostRequest = new ApiV1DemandsIdCancelPostRequest?(); // ApiV1DemandsIdCancelPostRequest? |  (optional)

            try
            {
                // Sözleşme iptal (void)
                ApiV1DemandsIdCancelPost200Response result = apiInstance.ApiV1DemandsIdCancelPost(id, apiV1DemandsIdCancelPostRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdCancelPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdCancelPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme iptal (void)
    ApiResponse<ApiV1DemandsIdCancelPost200Response> response = apiInstance.ApiV1DemandsIdCancelPostWithHttpInfo(id, apiV1DemandsIdCancelPostRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdCancelPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **apiV1DemandsIdCancelPostRequest** | [**ApiV1DemandsIdCancelPostRequest?**](ApiV1DemandsIdCancelPostRequest?.md) |  | [optional]  |

### Return type

[**ApiV1DemandsIdCancelPost200Response**](ApiV1DemandsIdCancelPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | İptal edildi |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | Tamamlanmış/iptal edilmiş sözleşme |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidcertificateget"></a>
# **ApiV1DemandsIdCertificateGet**
> FileParameter ApiV1DemandsIdCertificateGet (Guid id, string? lang = null)

Tamamlanma sertifikası (PAdES B-T)

Sözleşmenin tamamlanma/denetim sertifikasını (imza denetim izi + zaman damgası özeti, PAdES B-T mühürlü) PDF olarak döner. Yalnızca COMPLETED sözleşmeler için üretilir (aksi 409).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdCertificateGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var lang = "lang_example";  // string? | tr | en (optional)

            try
            {
                // Tamamlanma sertifikası (PAdES B-T)
                FileParameter result = apiInstance.ApiV1DemandsIdCertificateGet(id, lang);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdCertificateGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdCertificateGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Tamamlanma sertifikası (PAdES B-T)
    ApiResponse<FileParameter> response = apiInstance.ApiV1DemandsIdCertificateGetWithHttpInfo(id, lang);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdCertificateGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **lang** | **string?** | tr | en | [optional]  |

### Return type

[**FileParameter**](FileParameter.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/pdf, application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Sertifika PDF |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | Sözleşme henüz tamamlanmadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsiddelete"></a>
# **ApiV1DemandsIdDelete**
> ApiV1TemplatesIdDelete200Response ApiV1DemandsIdDelete (Guid id)

Sözleşme sil (yalnızca tamamlanmamış)

Tamamlanmamış sözleşmeyi ve ilişkili tüm verilerini siler. Sözleşmeye bağlı belge talepleri, bağlantıları, taraflardan toplanan belgeler ve kimlik belgesi kopyaları da silinir; bu işlem geri alınamaz. 🔴 Tamamlanmış (COMPLETED) sözleşme API'den SİLİNEMEZ (imzalı belge + denetim izi kaybı geri alınamaz) → 409 `DEMAND_COMPLETED`. Arşivlenmiş sözleşme de silinemez → 409 `DEMAND_ARCHIVED`; önce `POST /api/v1/demands/{id}/unarchive` ile arşivden çıkarın. Koşullar sağlanırsa, imza bekleyen ve toplu olmayan sözleşme silindiğinde gönderimde düşülen kredi iade edilir: hiçbir taraf imzalamamış ya da onaylamamış olmalı ve bekleyen bir mobil imza isteği bulunmamalıdır. Tamamlanmış ücretli doğrulama adımlarının kredisi iadeden düşülür.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdDeleteExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // Sözleşme sil (yalnızca tamamlanmamış)
                ApiV1TemplatesIdDelete200Response result = apiInstance.ApiV1DemandsIdDelete(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdDelete: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdDeleteWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme sil (yalnızca tamamlanmamış)
    ApiResponse<ApiV1TemplatesIdDelete200Response> response = apiInstance.ApiV1DemandsIdDeleteWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdDeleteWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**ApiV1TemplatesIdDelete200Response**](ApiV1TemplatesIdDelete200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Silindi |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | Tamamlanmış (&#x60;DEMAND_COMPLETED&#x60;) veya arşivlenmiş (&#x60;DEMAND_ARCHIVED&#x60;) sözleşme silinemez |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidembedsessionpost"></a>
# **ApiV1DemandsIdEmbedSessionPost**
> ApiV1DemandsIdEmbedSessionPost200Response ApiV1DemandsIdEmbedSessionPost (Guid id, ApiV1DemandsIdEmbedSessionPostRequest apiV1DemandsIdEmbedSessionPostRequest)

Gömülü imza oturumu başlat (embed token mint)

Belirtilen sözleşmedeki bir taraf için kısa ömürlü, tek kullanımlık gömülü imza token'ı üretir. Dönen `embed_url` bir `<iframe>` içine yerleştirilerek tarafın kendi uygulamanız içinden imzalaması sağlanır.  **İmza sınıfı:** Bu akışla atılan dijital imza, 5070 sayılı Elektronik İmza Kanunu m.3 anlamında elektronik imzadır; güvenli elektronik imza değildir ve AB hukuku bakımından gelişmiş veya nitelikli imza olarak sunulmaz. Telefon doğrulaması, T.C. kimlik numarası kontrolü veya biyometrik adımlar gibi ek doğrulamalar imzanın delil değerini güçlendirir; imzayı gelişmiş ya da güvenli elektronik imzaya dönüştürmez. Güvenli elektronik imza gerekiyorsa bu akış yerine nitelikli elektronik sertifika ile imzalama akışını kullanın.  **Token özellikleri:** - Tek kullanımlık: imza sayfası açıldığında token tüketilir. - Kısa ömürlü: `expires_at` alanında belirtilen sürede geçersiz olur. - `embed_allowed_origins` kısıtı: API anahtarına tanımlanmış   izin verilen origin'ler dışından `<iframe>` açılamaz (409 döner).  **Güvenlik katmanları:** - B1: Sözleşme sahiplik kontrolü (workspace-aware IDOR koruması) - B3: Çapraz sözleşme taraf IDOR koruması (party.demand_id doğrulaması) - K:  Taraf-eylem kapısı (zaten imzalamış veya reddetmiş tarafa token üretilmez)  **Workspace izolasyonu:** `X-Workspace-Id` header'ıyla yalnızca çağıran organizasyonun sözleşmelerine erişilebilir; başka workspace'in sözleşmesi için 404 döner (IDOR koruması). Kurum çalışma alanında sözleşme düzenleme ile aynı rol kuralı geçerlidir: OWNER ve ADMIN kurumun tüm sözleşmeleri için, MEMBER yalnız kendi oluşturduğu sözleşmeler için oturum alır. Erişim yoksa 404 döner.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdEmbedSessionPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid | Sözleşme (demand) ID
            var apiV1DemandsIdEmbedSessionPostRequest = new ApiV1DemandsIdEmbedSessionPostRequest(); // ApiV1DemandsIdEmbedSessionPostRequest |

            try
            {
                // Gömülü imza oturumu başlat (embed token mint)
                ApiV1DemandsIdEmbedSessionPost200Response result = apiInstance.ApiV1DemandsIdEmbedSessionPost(id, apiV1DemandsIdEmbedSessionPostRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdEmbedSessionPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdEmbedSessionPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Gömülü imza oturumu başlat (embed token mint)
    ApiResponse<ApiV1DemandsIdEmbedSessionPost200Response> response = apiInstance.ApiV1DemandsIdEmbedSessionPostWithHttpInfo(id, apiV1DemandsIdEmbedSessionPostRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdEmbedSessionPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** | Sözleşme (demand) ID |  |
| **apiV1DemandsIdEmbedSessionPostRequest** | [**ApiV1DemandsIdEmbedSessionPostRequest**](ApiV1DemandsIdEmbedSessionPostRequest.md) |  |  |

### Return type

[**ApiV1DemandsIdEmbedSessionPost200Response**](ApiV1DemandsIdEmbedSessionPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Token üretildi |  -  |
| **400** | &#x60;party_id&#x60; eksik veya geçersiz format. &#x60;INVALID_LOCALE&#x60; (&#x60;code&#x60; alanında): &#x60;locale&#x60; &#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60; değil.  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **403** | **INSUFFICIENT_SCOPE**: API key&#39;in &#x60;demands&#x60; scope&#39;u yok veya gömülü imza özelliği bu API anahtarı için devre dışı.  |  -  |
| **404** | Sözleşme veya taraf bulunamadı. İki durum ayrıştırılmaz (IDOR koruması): - &#x60;Sözleşme bulunamadı&#x60;: demand bu workspace&#39;te yok - &#x60;Taraf bulunamadı&#x60;: party_id bu demand&#39;e ait değil  |  -  |
| **409** | Token üretilemez. Olası nedenler: - &#x60;Bu taraf zaten imzaladı&#x60;: taraf imzalamış - &#x60;Bu taraf imzayı reddetti&#x60;: taraf reddetmiş - &#x60;embed_allowed_origins tanımlı değil&#x60;: API anahtarında izin verilen   origin listesi boş; dashboard&#39;dan API anahtarı düzenleyerek ekleyin.  |  -  |
| **429** | Rate limit aşıldı (per API key + demand + party kombinasyonu) |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidexternalrefpatch"></a>
# **ApiV1DemandsIdExternalRefPatch**
> ApiV1DemandsIdExternalRefPatch200Response ApiV1DemandsIdExternalRefPatch (Guid id, ApiV1DemandsIdExternalRefPatchRequest apiV1DemandsIdExternalRefPatchRequest)

Sözleşme takip numarasını güncelle

Sözleşmenin takip numarasını (`external_ref`) değiştirir; `null` ya da boş dize göndermek numarayı temizler. Gövde yalnız `external_ref` anahtarını içerir; başka anahtar gönderilirse `400 EXTERNAL_REF_INVALID`.  Tamamlanmış, iptal edilmiş veya arşivlenmiş sözleşmede de güncellenebilir; belge içeriğini, imzaları ve imzalı PDF'i değiştirmez. Aynı değer yeniden gönderilirse istek değişiklik yapmadan başarılı döner.  Erişim, sözleşme detayıyla aynı rol kuralını izler: OWNER ve ADMIN kurumun tüm sözleşmelerini, MEMBER yalnız kendi oluşturduğu sözleşmeleri günceller. Erişim yoksa 404 döner.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdExternalRefPatchExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var apiV1DemandsIdExternalRefPatchRequest = new ApiV1DemandsIdExternalRefPatchRequest(); // ApiV1DemandsIdExternalRefPatchRequest |

            try
            {
                // Sözleşme takip numarasını güncelle
                ApiV1DemandsIdExternalRefPatch200Response result = apiInstance.ApiV1DemandsIdExternalRefPatch(id, apiV1DemandsIdExternalRefPatchRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdExternalRefPatch: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdExternalRefPatchWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme takip numarasını güncelle
    ApiResponse<ApiV1DemandsIdExternalRefPatch200Response> response = apiInstance.ApiV1DemandsIdExternalRefPatchWithHttpInfo(id, apiV1DemandsIdExternalRefPatchRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdExternalRefPatchWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **apiV1DemandsIdExternalRefPatchRequest** | [**ApiV1DemandsIdExternalRefPatchRequest**](ApiV1DemandsIdExternalRefPatchRequest.md) |  |  |

### Return type

[**ApiV1DemandsIdExternalRefPatch200Response**](ApiV1DemandsIdExternalRefPatch200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Güncellendi |  -  |
| **400** | &#x60;EXTERNAL_REF_INVALID&#x60;: gövde nesne değil, &#x60;external_ref&#x60; eksik, gövdede başka anahtar var ya da değer geçersiz (metin değil; satır sonu, sekme, kontrol veya görünmez yön karakteri içeriyor). &#x60;EXTERNAL_REF_TOO_LONG&#x60;: değer 255 karakteri aşıyor. Hata mesajı gönderdiğiniz değeri içermez.  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidget"></a>
# **ApiV1DemandsIdGet**
> ApiV1DemandsIdGet200Response ApiV1DemandsIdGet (Guid id)

Sözleşme durumu + imza ilerlemesi

Kurum çalışma alanında erişim, sözleşme listesi ile aynı rol kuralını izler: OWNER ve ADMIN kurumun tüm sözleşmelerini, MEMBER yalnız kendi oluşturduğu sözleşmeleri görür. Erişim yoksa 404 döner.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // Sözleşme durumu + imza ilerlemesi
                ApiV1DemandsIdGet200Response result = apiInstance.ApiV1DemandsIdGet(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme durumu + imza ilerlemesi
    ApiResponse<ApiV1DemandsIdGet200Response> response = apiInstance.ApiV1DemandsIdGetWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**ApiV1DemandsIdGet200Response**](ApiV1DemandsIdGet200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Başarılı |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsiditemsitemidstamppatch"></a>
# **ApiV1DemandsIdItemsItemIdStampPatch**
> PatchStampItemResponse ApiV1DemandsIdItemsItemIdStampPatch (Guid id, int itemId, PatchStampItemRequest patchStampItemRequest)

Kaşe alanını doldur (kısmi güncelleme)

Sözleşmedeki var olan TEK bir kaşe alanını yapılandırılmış veriyle doldurur. `POST /api/v1/demands/{id}/items` tüm alanları yeniden yazar; bu uç ise yalnız belirtilen kaşeye dokunur, diğer alanlar değişmez.  Kaşe alanının kimliği (`itemId`) `GET /api/v1/demands/{id}` yanıtındaki `stamp_items[].item_id` alanından alınır.  ### Kısmi güncelleme kuralları  - `stamp_data` içinde gönderilen alan yazılır (baştaki/sondaki boşluk kırpılır). - `null` veya boş string gönderilen alan kaldırılır. - Gönderilmeyen alan olduğu gibi korunur. - Bilinmeyen alan veya string olmayan değer `400 INVALID_STAMP_DATA` döner.  ### Kaşe kaynağına göre davranış  - `FILLER_PROVIDES`: veri imzalayanın kaşesine önceden doldurulur;   zorunlu kaşe bu veriyle karşılanmış sayılır. İmzalayan imza   sayfasında bu değeri görür ve imzalamadan önce düzenleyebilir;   düzenlerse onun verisi kaydedilir. Kayıtta verinin gönderen   tarafından mı imzalayan tarafından mı girildiği ayrıca tutulur. - `INLINE`: kaşe verisi güncellenir. - `FROM_SAVED`: veri artık kayıtlı kaşeyle aynı olmadığı için kaşe   `INLINE` olur. Görsel kaşe (logo) varsa korunur ve belgede logo gösterilir.  ### Durum kontrolü  Yalnız `DRAFT` ve `PENDING` sözleşmeler güncellenebilir. Taraflardan biri imzaladıysa veya bir belge için karar verdiyse kaşe değiştirilemez.  ### Erişim  Kurum çalışma alanında OWNER ve ADMIN kurumun tüm sözleşmelerinde, MEMBER yalnız kendi oluşturduğu sözleşmelerde kaşe doldurabilir. Erişim yoksa `404 DEMAND_NOT_FOUND` döner.  ### Örnek  ```bash curl -X PATCH https://api-prd.imzala.org/api/v1/demands/$DEMAND_ID/items/$STAMP_ITEM_ID/stamp \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{     \"stamp_data\": {       \"companyName\": \"Örnek Ltd.\",       \"taxNumber\": \"1234567890\",       \"taxOffice\": \"Kadıköy\",       \"companyPhone\": \"+905551112233\"     }   }' ```

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdItemsItemIdStampPatchExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var itemId = 56;  // int | Kaşe alanının kimliği (`stamp_items[].item_id`)
            var patchStampItemRequest = new PatchStampItemRequest(); // PatchStampItemRequest |

            try
            {
                // Kaşe alanını doldur (kısmi güncelleme)
                PatchStampItemResponse result = apiInstance.ApiV1DemandsIdItemsItemIdStampPatch(id, itemId, patchStampItemRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdItemsItemIdStampPatch: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdItemsItemIdStampPatchWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Kaşe alanını doldur (kısmi güncelleme)
    ApiResponse<PatchStampItemResponse> response = apiInstance.ApiV1DemandsIdItemsItemIdStampPatchWithHttpInfo(id, itemId, patchStampItemRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdItemsItemIdStampPatchWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **itemId** | **int** | Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) |  |
| **patchStampItemRequest** | [**PatchStampItemRequest**](PatchStampItemRequest.md) |  |  |

### Return type

[**PatchStampItemResponse**](PatchStampItemResponse.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Kaşe alanı güncellendi |  -  |
| **400** | Olası &#x60;error&#x60; değerleri: - &#x60;INVALID_ITEM_ID&#x60;: &#x60;itemId&#x60; pozitif tam sayı değil - &#x60;VALIDATION_ERROR&#x60;: gövde nesne değil, bilinmeyen gövde alanı veya geçersiz &#x60;document_id&#x60; - &#x60;INVALID_STAMP_DATA&#x60;: &#x60;stamp_data&#x60; boş, bilinmeyen alan veya string/null olmayan değer içeriyor - &#x60;NOT_A_STAMP_ITEM&#x60;: alan kaşe değil  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **403** | &#x60;DEMAND_NOT_EDITABLE&#x60;: sözleşme &#x60;DRAFT&#x60;/&#x60;PENDING&#x60; değil. &#x60;INSUFFICIENT_SCOPE&#x60;: API anahtarında &#x60;demands:write&#x60; yok.  |  -  |
| **404** | &#x60;DEMAND_NOT_FOUND&#x60;: sözleşme bu workspace&#39;te yok. &#x60;ITEM_NOT_FOUND&#x60;: alan bu sözleşmede (veya verilen &#x60;document_id&#x60; belgesinde) yok.  |  -  |
| **409** | &#x60;DEMAND_PARTIALLY_SIGNED&#x60;: taraflardan biri imzaladı veya karar verdi.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsiditemspost"></a>
# **ApiV1DemandsIdItemsPost**
> UpsertItemsResponse ApiV1DemandsIdItemsPost (Guid id, UpsertItemsRequest upsertItemsRequest)

Sözleşmeye alan yerleştir (replace)

Sözleşmenin sayfalarına imza ve form alanlarını koordinatlarıyla yerleştirir. Tipik kullanım: `POST /api/v1/demands/upload` ile demand yarat (`dispatch_notifications=false` ile auto-dispatch'i ertele) → bu endpoint ile alanları yerleştir → dashboard üzerinden ya da `POST /api/v1/demands/{id}/reminders` ile gönderim başlat.  ### Replace mode  Endpoint **replace** semantiği taşır: - `page_ids` **omitted** → demand'in TÜM mevcut item'ları silinir,   body'dekiler yaratılır (full replace). - `page_ids: [N, M, ...]` → sadece bu sayfaların item'ları silinir,   diğer sayfalardaki item'lar korunur. Body'deki `items[].page_id`   değerleri `page_ids` listesinde olmalıdır.  ### Item type'ları  | `item_type` | `party_id` zorunlu? | `config` örneği | |- -- -- -- -- -- --|- -- -- -- -- -- -- -- -- -- --|- -- -- -- -- -- -- -- --| | `signature` | ✅ | (yok) veya `{ requireFirstSignatureOtp: true }` | | `text` | ❌ | `{ default_content }` | | `dynamic_text` | ✅ | `{ defaultSource: \"{{signer.full_name}}\" }` | | `cells` | ✅ | `{ cellCount: 11, defaultSource: \"{{signer.government_id}}\" }` | | `date` | ✅ | `{ defaultSource, defaultValue }` | | `dropdown` | ✅ | `{ options: [{label,value}], defaultValue }` | | `checkbox` | ✅ | `{ checkedByDefault: false }` | | `radio` | ✅ | `{ options: [{label,value}], defaultValue }` | | `stamp` | Yalnız `source: FILLER_PROVIDES` ise (zorunlu kaşede şart) | `{ source: \"INLINE\", stampData: { companyName: \"Örnek Ltd.\", taxNumber: \"1234567890\" } }` |  ### Kaşe (`stamp`) alanı  - `config.source`: `INLINE` (varsayılan, kaşe verisi gönderenden gelir),   `FROM_SAVED` (kayıtlı kaşeden kopya) veya `FILLER_PROVIDES` (kaşeyi   `party_id` ile belirtilen imzalayan doldurur). - `config.stampData`: yapılandırılmış kaşe verisi. İzinli alanlar:   `companyName`, `personalName`, `address`, `companyAddress`,   `personalAddress`, `taxNumber`, `taxOffice`, `idNumber`, `phone`,   `companyPhone`, `personalPhone`, `email` (hepsi string). Bilinmeyen alan   veya string olmayan değer `400 INVALID_STAMP_DATA` döner. Eski   dokümandaki data URL string biçimi geriye dönük uyum için hâlâ kabul   edilir, ancak belgede kaşe olarak çizilmez; yapılandırılmış nesneyi kullanın. - `config.isRequired: true` yalnız `FILLER_PROVIDES` kaşede anlamlıdır:   imzalayan kaşeyi doldurmadan imzalayamaz. Zorunlu kaşenin `party_id`'si   olmak zorundadır; çok belgeli zarfta taraf, kaşenin bulunduğu belgeye   atanmış olmalıdır. - Var olan tek bir kaşeyi diğer alanlara dokunmadan doldurmak için bu   uç yerine `PATCH /api/v1/demands/{id}/items/{itemId}/stamp` kullanın.  ### Sistem değişkenleri (dynamic_text/cells/date `config.defaultSource`)  `{{signer.first_name}}`, `{{signer.last_name}}`, `{{signer.full_name}}`, `{{signer.email}}`, `{{signer.phone}}`, `{{signer.government_id}}`, `{{signer.birth_date}}`, `{{signer.sign_date}}`, `{{signer.company_name}}`, `{{signer.tax_number}}`, `{{signer.tax_office}}`, `{{signer.company_address}}`, `{{signer.company_district}}`, `{{signer.company_city}}`, `{{contract.title}}`, `{{sender.full_name}}`, `{{current.date}}`, `{{current.datetime}}`.  ### Workspace izolasyonu  X-API-Key middleware demand'i workspace'e göre filtreler; başka workspace'in demand'ine item ekleyemezsiniz (404 döner). Kurum çalışma alanında OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere alan yerleştirebilir. Erişim yoksa 404 döner.  ### Status kontrolü  Sadece `PENDING` demand edit edilebilir. `COMPLETED`, `EXPIRED`, `REJECTED` için 403.  ### Örnek  ```bash curl -X POST https://api-prd.imzala.org/api/v1/demands/$DEMAND_ID/items \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{     \"items\": [       {         \"page_id\": 12345,         \"party_id\": \"f47ac10b-58cc-4372-a567-0e02b2c3d479\",         \"item_type\": \"signature\",         \"position_x\": 0.5, \"position_y\": 0.85,         \"width\": 0.2, \"height\": 0.05,         \"is_required\": true       },       {         \"page_id\": 12345,         \"party_id\": \"f47ac10b-58cc-4372-a567-0e02b2c3d479\",         \"item_type\": \"cells\",         \"position_x\": 0.1, \"position_y\": 0.5,         \"width\": 0.4, \"height\": 0.04,         \"slug\": \"tc\",         \"config\": { \"cellCount\": 11, \"defaultSource\": \"{{signer.government_id}}\" }       }     ]   }' ```

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdItemsPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var upsertItemsRequest = new UpsertItemsRequest(); // UpsertItemsRequest |

            try
            {
                // Sözleşmeye alan yerleştir (replace)
                UpsertItemsResponse result = apiInstance.ApiV1DemandsIdItemsPost(id, upsertItemsRequest);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdItemsPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdItemsPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşmeye alan yerleştir (replace)
    ApiResponse<UpsertItemsResponse> response = apiInstance.ApiV1DemandsIdItemsPostWithHttpInfo(id, upsertItemsRequest);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdItemsPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **upsertItemsRequest** | [**UpsertItemsRequest**](UpsertItemsRequest.md) |  |  |

### Return type

[**UpsertItemsResponse**](UpsertItemsResponse.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Alanlar yerleştirildi |  -  |
| **400** | Validation hatası. Olası &#x60;error&#x60; değerleri: - &#x60;INVALID_ITEMS_BODY&#x60;: items array değil - &#x60;VALIDATION_ERROR&#x60;: position bounds, slug regex, party-required - &#x60;INVALID_PAGE_ID&#x60;: page_id demand&#39;e ait değil veya page_ids&#39;te yok - &#x60;INVALID_PARTY_ID&#x60;: party_id demand&#39;e ait değil - &#x60;PARTY_NOT_ASSIGNED_TO_DOCUMENT&#x60;: kaşeyi dolduracak taraf, kaşenin belgesine atanmamış - &#x60;INVALID_STAMP_DATA&#x60;: &#x60;config.stampData&#x60; bilinmeyen alan veya string olmayan değer içeriyor - &#x60;PAGE_ID_REQUIRED&#x60;: bir öğede tam sayı &#x60;page_id&#x60; yok - &#x60;INVALID_ITEM_TYPE&#x60;: desteklenmeyen &#x60;item_type&#x60; (mesaj izinli türleri listeler)  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **403** | &#x60;DEMAND_NOT_EDITABLE&#x60;: demand status ≠ &#x60;PENDING&#x60; (COMPLETED, EXPIRED, REJECTED edit edilemez).  |  -  |
| **404** | &#x60;DEMAND_NOT_FOUND&#x60;: demand bu workspace&#39;te yok (cross-workspace IDOR koruması).  |  -  |
| **409** | &#x60;DUPLICATE_SIGNATURE_FIELD&#x60;: aynı &#x60;(page_id, party_id, position_x, position_y)&#x60; tuple&#39;ında ikinci &#x60;signature&#x60; alanı yaratıldı. DB-level partial unique constraint engelledi. Pozisyonu değiştirip tekrar deneyin.  &#x60;APPROVER_CANNOT_HAVE_FIELDS&#x60;: bir öğe onaylayan (&#x60;APPROVER&#x60;) rolündeki tarafa bağlanmak istendi. Onay bir imza değildir; onaylayana imza, doldurulacak alan veya imzalayanın dolduracağı kaşe (&#x60;FILLER_PROVIDES&#x60;) atanamaz. Hiçbir alan yazılmaz; &#x60;details[].index&#x60; reddedilen öğeleri gösterir. Bu alanları imzalayan bir tarafa atayın.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidpartiespartyidresendpost"></a>
# **ApiV1DemandsIdPartiesPartyIdResendPost**
> ApiV1DemandsIdPartiesPartyIdResendPost200Response ApiV1DemandsIdPartiesPartyIdResendPost (Guid id, Guid partyId)

Tekil tarafa imza davetini tekrar gönder

Belirtilen tarafa imza davetini (SMS/e-posta/WhatsApp, sözleşme ayarına göre) tekrar gönderir. İmzalamış/reddetmiş tarafa, onayını vermiş onaylayana, açık düzeltme talebi olan tarafa veya sıralı imzada sırası gelmemiş tarafa gönderilemez (409). Sıralı imzada onaylayanın onayı o adımı tamamlar; sıra bir sonraki tarafa geçer.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdPartiesPartyIdResendPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var partyId = "partyId_example";  // Guid |

            try
            {
                // Tekil tarafa imza davetini tekrar gönder
                ApiV1DemandsIdPartiesPartyIdResendPost200Response result = apiInstance.ApiV1DemandsIdPartiesPartyIdResendPost(id, partyId);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdPartiesPartyIdResendPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Tekil tarafa imza davetini tekrar gönder
    ApiResponse<ApiV1DemandsIdPartiesPartyIdResendPost200Response> response = apiInstance.ApiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo(id, partyId);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **partyId** | **Guid** |  |  |

### Return type

[**ApiV1DemandsIdPartiesPartyIdResendPost200Response**](ApiV1DemandsIdPartiesPartyIdResendPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Gönderildi |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | Tekrar gönderim yapılamaz. &#x60;error&#x60; insan-okur mesajı taşır. - İmzalamış veya reddetmiş taraf (&#x60;code&#x60; alanı yok) - &#x60;CHANGE_REQUEST_PENDING&#x60;: tarafın açık bir düzeltme talebi var;   talep çözüldükten sonra tekrar gönderilebilir - &#x60;PARTY_NOT_ELIGIBLE&#x60;: tarafa şu an davet gönderilemez. Şu   durumlarda döner: taraf zaten onay vermiş bir onaylayan   olduğunda, sözleşme bir onaylayanın reddiyle durdurulduğunda,   onaylayan katmanının onayı tamamlanmadan imzacıya gönderim   denendiğinde veya sıralı imzada henüz bu tarafın sırası   gelmediğinde. - &#x60;DEMAND_NOT_DISPATCHED&#x60;: sözleşme henüz imzaya gönderilmedi (taslak) - &#x60;DEMAND_NOT_DISPATCHABLE&#x60;: sözleşme tamamlanmış veya iptal edilmiş - &#x60;DEMAND_EXPIRED&#x60;: sözleşmenin imza süresi geçmiş - &#x60;ENVELOPE_NOT_DISPATCHED&#x60;: çok belgeli zarf henüz gönderilmedi.   Önce &#x60;POST /demands/{id}/dispatch&#x60; çağırın; tek belgeli ve   gönderilmiş sözleşmelerde bu kod hiç dönmez.  |  -  |
| **429** | İki ayrı sınır vardır.  &#x60;TOO_MANY_REQUESTS&#x60;: API anahtarı başına saatte 300 istek (dispatch ucuyla ortak sınır). Gövdede &#x60;retry_after_seconds&#x60; döner.  &#x60;RECIPIENT_RESEND_LIMIT&#x60;: aynı alıcıya saatte en fazla 3, günde en fazla 10 davet tekrarı gönderilebilir.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidpdfget"></a>
# **ApiV1DemandsIdPdfGet**
> FileParameter ApiV1DemandsIdPdfGet (Guid id)

İmzalı sözleşme PDF'i (auth'lu indirme)

Tamamlanmış sözleşmenin imzalı PDF'ini indirir. Public `/sonuc/{id}/pdf`'in aksine API key ownership'i zorunludur.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdPdfGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // İmzalı sözleşme PDF'i (auth'lu indirme)
                FileParameter result = apiInstance.ApiV1DemandsIdPdfGet(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdPdfGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdPdfGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // İmzalı sözleşme PDF'i (auth'lu indirme)
    ApiResponse<FileParameter> response = apiInstance.ApiV1DemandsIdPdfGetWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdPdfGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**FileParameter**](FileParameter.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/pdf, application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | PDF |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidtermpatch"></a>
# **ApiV1DemandsIdTermPatch**
> ApiV1DemandsIdTermPatch200Response ApiV1DemandsIdTermPatch (Guid id, ContractTermInput contractTermInput)

Sözleşme süre/yenileme takibini güncelle

Kısmi güncelleme: yalnız gövdede gönderilen `ContractTermInput` anahtarları değiştirilir; bir anahtarı `null` göndermek o alanı temizler. Dashboard'daki sözleşme detay sayfasıyla AYNI çekirdek kuralı uygular.  Bitişi etkileyen bir alan (`term_start_mode`, `term_start_date`, `term_duration_months`, `term_fixed_end_date`) kayıttakinden farklı bir DEĞERLE gönderilirse `term_end_date` bilinen başlangıçtan yeniden hesaplanır; aynı değerle gelen alan no-op'tur (otomatik olarak ileri alınmış bitiş korunur).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdTermPatchExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |
            var contractTermInput = new ContractTermInput(); // ContractTermInput |

            try
            {
                // Sözleşme süre/yenileme takibini güncelle
                ApiV1DemandsIdTermPatch200Response result = apiInstance.ApiV1DemandsIdTermPatch(id, contractTermInput);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdTermPatch: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdTermPatchWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme süre/yenileme takibini güncelle
    ApiResponse<ApiV1DemandsIdTermPatch200Response> response = apiInstance.ApiV1DemandsIdTermPatchWithHttpInfo(id, contractTermInput);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdTermPatchWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |
| **contractTermInput** | [**ContractTermInput**](ContractTermInput.md) |  |  |

### Return type

[**ApiV1DemandsIdTermPatch200Response**](ApiV1DemandsIdTermPatch200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Güncellendi |  -  |
| **400** | &#x60;TERM_INVALID&#x60;: geçersiz veya çelişkili alan kombinasyonu, ya da gövdede hiç term alanı yok. &#x60;field&#x60; hangi anahtarın reddedildiğini gösterir (gövde boşsa &#x60;null&#x60;).  |  -  |
| **404** | Kayıt bulunamadı |  -  |
| **409** | Arşivlenmiş sözleşme değiştirilemez (&#x60;DEMAND_ARCHIVED&#x60;); önce &#x60;POST .../unarchive&#x60; çağırın. |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidtimelineget"></a>
# **ApiV1DemandsIdTimelineGet**
> ApiV1DemandsIdTimelineGet200Response ApiV1DemandsIdTimelineGet (Guid id)

İmza denetim izi (maskeli)

Sözleşmenin imza denetim izini (görüntüleme/imza/red olayları) döner. KVKK: IP `ip_masked` (son oktet maskeli), actor e-postası maskeli; ham IP/cihaz asla döndürülmez.  `event_type` değerleri: `CREATED`, `SENT`, `VIEWED`, `FIELDS_FILLED`, `COMMENT_ADDED`, `SIGNED`, `APPROVED`, `REJECTED`, `TIMESTAMPED`, `COMPLETED`, `OTP_SENT` (SMS doğrulama kodu gönderildi), `OTP_VERIFIED` (SMS doğrulama kodu doğrulandı), `OTP_LOCKED` (deneme sınırı doldu), `MOBILE_SIGNATURE_CAPTURED` (imza QR kod ile telefonda çizildi; bu olayın `ip_masked` ve `device_label` alanları telefona aittir), `REAPPROVAL_REQUIRED` (gönderen açık bir değişiklik talebi sırasında sözleşme içeriğini güncelledi, önceki onaylar sıfırlandı ve onaylayanların yeniden onay vermesi gerekiyor), `DOCUMENT_REVIEW` (belge kontrolcüsü taraf, diğer bir tarafın yüklediği belgeyi açtı ya da kabul/ret kararı verdi; ya da gönderen bir tarafın belge kontrolcüsü ayarını açtı veya kapattı), `DOCUMENT_UPLOADED` (taraf istenen bir belgeyi yükledi ya da kurum tarafın belgelerine belge ekledi), `DOCUMENT_REMOVED` (kurum, tarafın belgelerine kendi eklediği bir belgeyi kaldırdı), `DOCUMENT_APPROVED` (tarafın yüklediği belge kabul edildi), `DOCUMENT_REJECTED` (tarafın yüklediği belge kabul edilmedi), `DOCUMENT_NOTICE_SENT` (belge kararı bildirimi tarafa SMS ya da e-posta ile gönderildi; gönderim, sağlayıcıya iletildiğini gösterir, teslim edildiğini göstermez), `REJECTION_REOPENED` (gönderen kurum, tarafın reddettiği sözleşmeyi aynı metinle yeniden imzasına gönderdi; önceki `REJECTED` olayı yerinde kalır), `SIGNING_ATTEMPT_REJECTED` (tarafın imza denemesi imza yöntemi kontrolünde reddedildi ve imza kaydedilmedi; ör. kullanılan imza yöntemi sözleşmede izinli değil ya da telefonda çizilen imza doğrulanamadı. Sözleşme `PENDING` kalır, taraf yeniden deneyebilir. Aynı taraf ve aynı neden için 10 dakikada en fazla bir olay yazılır; `comment_text` kısa açıklamayı taşır), `DELIVERY_RULE_CHANGED` (belgenin tamamlanınca teslim hedeflerine ekleme ya da çıkarma yapıldı). Liste ileride genişleyebilir; tanımadığınız değeri yok saymanız önerilir.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdTimelineGetExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // İmza denetim izi (maskeli)
                ApiV1DemandsIdTimelineGet200Response result = apiInstance.ApiV1DemandsIdTimelineGet(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdTimelineGet: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdTimelineGetWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // İmza denetim izi (maskeli)
    ApiResponse<ApiV1DemandsIdTimelineGet200Response> response = apiInstance.ApiV1DemandsIdTimelineGetWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdTimelineGetWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**ApiV1DemandsIdTimelineGet200Response**](ApiV1DemandsIdTimelineGet200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Başarılı |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsidunarchivepost"></a>
# **ApiV1DemandsIdUnarchivePost**
> ApiV1DemandsIdUnarchivePost200Response ApiV1DemandsIdUnarchivePost (Guid id)

Sözleşmeyi arşivden çıkar

`archived_at`'i temizler; sözleşme yeniden mutasyona açılır. Zaten arşivsizse idempotent (200, `archived_at: null`).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsIdUnarchivePostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid |

            try
            {
                // Sözleşmeyi arşivden çıkar
                ApiV1DemandsIdUnarchivePost200Response result = apiInstance.ApiV1DemandsIdUnarchivePost(id);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdUnarchivePost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsIdUnarchivePostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşmeyi arşivden çıkar
    ApiResponse<ApiV1DemandsIdUnarchivePost200Response> response = apiInstance.ApiV1DemandsIdUnarchivePostWithHttpInfo(id);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsIdUnarchivePostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** |  |  |

### Return type

[**ApiV1DemandsIdUnarchivePost200Response**](ApiV1DemandsIdUnarchivePost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: Not defined
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Arşivden çıkarıldı (veya zaten arşivsizdi) |  -  |
| **404** | Kayıt bulunamadı |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandspost"></a>
# **ApiV1DemandsPost**
> ApiV1DemandsPost201Response ApiV1DemandsPost (CreateDemandRequest createDemandRequest, string? idempotencyKey = null)

Sözleşme oluştur (şablondan)

Belirtilen şablondan yeni bir sözleşme oluşturur, taraf bilgilerini kaydeder, dynamic field'ları `variables` payload'undan doldurur ve imzalama URL'lerini döner.  **Onaylayan:** Şablonda Onaylayan olarak işaretlenmiş taraf varsa oluşturma anında yalnızca onay bekleyen onaylayanlar davet edilir; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir, bir onaylayan reddederse imzacılar davet edilmez. Ayrıntı: açıklamadaki \"Onaylayan (onay adımı)\" bölümü.  **Variable resolution:** - Item'ın `template_party_id` non-null → `party_mapping[i].variables`'ta   o slug var ise oradan uygulanır - Yoksa root `variables`'tan fallback - Hiçbiri yoksa item boş kalır (signer manuel doldurabilir,   `editable: true` ise)  **Validation:** - `party_mapping[i].variables` ve root `variables` object olmalı - Variable value'ları `string | number | boolean | null` olmalı   (object/array reject) - `template_party_id` party_mapping içinde unique olmalı  **Kredi (çok belgeli zarf):** Şablon çok-belgeli bir zarf tanımlıyorsa (her belge farklı imzacı(lar)a atanabilir), imzacı başına kredi o imzacıya ATANMIŞ belge sayısına göre hesaplanır ve belge sayısına göre azalan birim fiyatlı bir indirim uygulanır: 1 belge %0, 2 belge %30, 3 ve üzeri %50 (indirim imzacı başına ayrı hesaplanır ve yukarı yuvarlanır). AB nitelikli zaman damgası (`eidas_timestamp`) seçiliyse aynı indirim zarftaki farklı belge sayısına göre toplam üzerinden uygulanır. Tek belgeli şablonlarda tutar eski formülle bayt-aynıdır. Onaylayan rolündeki tarafın kredisi için bkz. \"Onaylayan\".  **Atamasız imzacı:** `dispatch_notifications` `false` gönderilmediği sürece, eşlenen bir taraf şablonun hiçbir belgesine atanmamışsa sözleşme HİÇ oluşturulmaz (409 `PARTY_WITHOUT_DOCUMENTS`). Bu kontrolü atlamak için `dispatch_notifications: false` gönderip belge atamalarını `PUT .../documents/{docId}/assignments` ile düzelttikten sonra `POST .../dispatch` ile gönderin (o uç aynı kapıyı yeniden uygular).  **Açık rıza belgesi:** Açık rıza (`KVKK_CONSENT`) belgesi her imzacının kendi kararı için ayrı bir belgedir. Şablonda böyle bir belge birden çok role atanmışsa, sözleşme oluşturulurken eşlediğiniz her rol için ayrı bir kopya açılır ve her kopya yalnız o imzacıya atanır; imzacılar birbirinin rıza kararını görmez. Kopyanın başlığına rol etiketi eklenir (ör. \"Açık Rıza Beyanı (Başvuran 2)\"), kopyada yalnız o rolün alanları ve role bağlı olmayan alanlar yer alır. Şablon değişmez. Belge bazlı değişkenler (`document_variables`) rıza belgesinin tüm kopyalarına uygulanır. Kredi hesabında kopyalar ayrı belge sayılır; imzacı başına belge sayısı değişmez.  Belge Toplama ayarları, açıkça verilen ve tamamen devralınan seçimler oluşturma, kredi işlemleri ve davetlerden önce doğrulanır. Etkin toplama şablonsuzsa 400 `DOCUMENT_COLLECTION_TEMPLATE_REQUIRED` döner. Seçili şablonda `SOURCE_AND_FIELDS` politikası doğrulama gerektirir; `NONE` doğrulama kapalıyken de kullanılabilir. Geçerli doğrulama politikası hizmette açık değilse 503 `DOCUMENT_VERIFICATION_DISABLED` döner; politika sessizce değiştirilmez. Bu durumda seçimi/politikayı veya hizmet kullanılabilirliğini düzeltin; isteği otomatik tekrarlamayın.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var createDemandRequest = new CreateDemandRequest(); // CreateDemandRequest |
            var idempotencyKey = "idempotencyKey_example";  // string? | Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme `reused: true` + `created_at` ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse `409 IDEMPOTENCY_KEY_REUSED` döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; `dispatch`, `variables_applied`, `field_layout` gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki `idempotency_key` alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE `400 INVALID_IDEMPOTENCY_KEY`.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII.  (optional)

            try
            {
                // Sözleşme oluştur (şablondan)
                ApiV1DemandsPost201Response result = apiInstance.ApiV1DemandsPost(createDemandRequest, idempotencyKey);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Sözleşme oluştur (şablondan)
    ApiResponse<ApiV1DemandsPost201Response> response = apiInstance.ApiV1DemandsPostWithHttpInfo(createDemandRequest, idempotencyKey);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **createDemandRequest** | [**CreateDemandRequest**](CreateDemandRequest.md) |  |  |
| **idempotencyKey** | **string?** | Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII.  | [optional]  |

### Return type

[**ApiV1DemandsPost201Response**](ApiV1DemandsPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: application/json
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | Sözleşme oluşturuldu |  -  |
| **400** | Geçersiz istek. Örnek hatalar: - \&quot;template_id gerekli\&quot; - \&quot;party_mapping gerekli (en az 1 taraf)\&quot; - \&quot;party_mapping[0].first_name ve last_name gerekli\&quot; - \&quot;party_mapping[0].email veya phone gerekli\&quot; - \&quot;party_mapping[0].variables object olmalı\&quot; - \&quot;party_mapping[0].variables.adres value&#39;su string|number|boolean|null olmali\&quot; - \&quot;variables object olmalı\&quot; - \&quot;template_party_id duplicate&#39;i bulundu: &lt;id&gt;\&quot;  &#x60;INVALID_EXPIRY_DATE&#x60;: &#x60;expiry_date&#x60; çözümlenemiyor veya takvimde olmayan bir gün (ör. &#x60;2026-02-30&#x60;). Bu hatada &#x60;error&#x60; insan-okur mesajı, &#x60;code&#x60; alanı makinece okunur kodu taşır.  &#x60;INVALID_LOCALE&#x60;: &#x60;party_mapping[i].locale&#x60; &#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60; değil. &#x60;error&#x60; hatalı alanın yolunu taşır; sözleşme oluşturulmaz, kredi düşülmez.  &#x60;INVALID_PHONE_VERIFICATION&#x60;: &#x60;party_mapping[i].require_phone_verification&#x60; &#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60; değil. Sözleşme oluşturulmaz, kredi düşülmez.  &#x60;PHONE_REQUIRED_FOR_VERIFICATION&#x60;: &#x60;party_mapping[i].require_phone_verification&#x60; &#x60;true&#x60; ama tarafın &#x60;phone&#x60; alanı boş. Telefon doğrulaması açık tarafa SMS ile kod gönderilebilmesi için numara gerekir. Sözleşme oluşturulmaz, kredi düşülmez. Alan gönderilmeyen tarafta bu kontrol yapılmaz.  &#x60;CONSENT_SINGLE_PARTY&#x60;: açık rıza belgesi her imzacı için ayrı açıldığında zarf 20 belge sınırını aşıyor. Daha az rol eşleyin ya da şablondaki rıza belgelerini tek role atayın. Sözleşme oluşturulmaz, kredi düşülmez.  &#x60;INVALID_DOCUMENT_SELECTION&#x60;: belge seçimi hatası; &#x60;details.reason&#x60; şu değerlerden biridir: &#x60;shape&#x60; (biçim: nesne değil, bilinmeyen alan, kimlik metin değil, 20&#39;den fazla kimlik), &#x60;unknown_document&#x60; (kimlik bu şablonun belgesi değil), &#x60;conflict&#x60; (aynı kimlik iki listede), &#x60;empty&#x60; (seçim sonucunda belge kalmadı). Biçim hataları kredi kontrolünden önce, şablona bağlı hatalar şablon erişim kontrolünden sonra ve kredi kontrolünden önce döner.  &#x60;INVALID_DOCUMENT_VARIABLES&#x60;: &#x60;document_variables&#x60; hatası; &#x60;details.reason&#x60; şu değerlerden biridir: &#x60;shape&#x60; (biçim: nesne değil, değer string|number|boolean|null değil, boş ya da ayrılmış anahtar, 20&#39;den fazla belge), &#x60;unknown_document&#x60; (kimlik bu şablonun belgesi değil), &#x60;unselected_document&#x60; (belge bu istekte gönderilmiyor; &#x60;documents.include&#x60; ile ekleyin). &#x60;details.path&#x60; hatalı alanı (&#x60;document_variables&#x60; ya da &#x60;party_mapping[i].document_variables&#x60;), &#x60;details.document_ids&#x60; yalnız gönderdiğiniz kimlikleri taşır. Biçim hataları kredi kontrolünden önce, şablona bağlı hatalar şablon erişim kontrolünden sonra döner; hiçbirinde sözleşme oluşturulmaz.  &#x60;SIGNATURE_VARIANTS_PHONE_ONLY&#x60;: &#x60;allowed_signature_variants&#x60; yalnız &#x60;phone&#x60; içeriyor. Telefonda çizim tek başına seçilemez; listede en az bir &#x60;phone&#x60; olmayan yöntem bırakın.  &#x60;SIGNATURE_VARIANTS_PHONE_DRAW_EXCLUSIVE&#x60;: &#x60;allowed_signature_variants&#x60; içinde &#x60;phone_draw&#x60; başka bir yöntemle birlikte gönderildi. &#x60;phone_draw&#x60; yalnız tek başına kullanılabilir (&#x60;[\&quot;phone_draw\&quot;]&#x60;).  &#x60;TERM_INVALID&#x60;: sözleşme süre/yenileme (&#x60;ContractTermInput&#x60;) alanlarında geçersiz veya çelişkili bir kombinasyon (ör. &#x60;term_fixed_end_date&#x60; ile &#x60;term_duration_months&#x60; birlikte, veya &#x60;renewal_type: AUTO_RENEW&#x60; periyotsuz). &#x60;field&#x60; hangi anahtarın reddedildiğini gösterir.  &#x60;EXTERNAL_REF_INVALID&#x60; / &#x60;EXTERNAL_REF_TOO_LONG&#x60;: &#x60;external_ref&#x60; geçersiz (bkz. &#x60;DemandExternalRef&#x60;). Sözleşme oluşturulmaz, kredi düşülmez. Belge Toplama ön kontrolü: &#x60;INVALID_DOCUMENT_COLLECTION_TIMING&#x60;, &#x60;INVALID_DOCUMENT_COLLECTION_FLAG&#x60;, &#x60;DOCUMENT_COLLECTION_TEMPLATE_REQUIRED&#x60;. Seçili şablonun kalem politikası geçersizse &#x60;code&#x60; daima &#x60;VERIFICATION_CONTEXT_REQUIRED&#x60;, &#x60;error&#x60; ise kaynak makine kodudur: &#x60;DOCUMENT_TYPE_INVALID&#x60; (tür null veya &#x60;TR_RESIDENCE&#x60; değil), &#x60;VERIFICATION_POLICY_INVALID&#x60; (politika &#x60;NONE&#x60; veya &#x60;SOURCE_AND_FIELDS&#x60; değil), &#x60;VERIFICATION_INSTRUCTION_INVALID&#x60; (alıcı/amaç metin değil, çok uzun veya kontrol/gizli yön karakteri içeriyor), &#x60;VERIFICATION_CONTEXT_REQUIRED&#x60; (doğrulama için tür ya da açık alıcı/amaç eksik), &#x60;VERIFICATION_POLICY_CONFLICT&#x60; (&#x60;NONE&#x60; ile dolu alıcı/amaç). Bu zarfta &#x60;error&#x60; insan-okur metin değildir. Hiçbir sözleşme oluşturulmaz.  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **402** | Kredi mutabakatı başarısız: &#x60;INSUFFICIENT_CREDITS&#x60; (bakiye yetersiz) veya &#x60;MEMBER_LIMIT_EXCEEDED&#x60; (organizasyon üyesinin aylık kredi limiti aşıldı, havuzda bakiye olsa bile).  Sözleşme bu noktada ZATEN oluşturulmuştur ve davet gitmemiştir: gövdede &#x60;data.id&#x60; ile aynı sözleşmenin kimliği ve &#x60;data.status: \&quot;DRAFT_UNDISPATCHED\&quot;&#x60; döner. Kredi yükleyip aynı sözleşmeyi &#x60;POST /demands/{id}/dispatch&#x60; ile gönderin; sözleşme silinmez.  |  -  |
| **403** | **SMS_CUSTOMIZATION_NOT_ALLOWED**: Body&#39;de &#x60;sms_content&#x60; alanı dolu gönderildi ama çağıran organizasyon PRO/ENTERPRISE planda değil veya kendi SMS sağlayıcı config&#39;i (sender_name dolu) yok. &#x60;sms_content&#x60; alanını çıkarın veya planınızı yükseltip kendi SMS sağlayıcınızı tanımlayın.  |  -  |
| **404** | Şablon bulunamadı veya bu çalışma alanına ait değil. DOCUMENT_COLLECTION_TEMPLATE_NOT_FOUND: Belge Toplama seçimi bulunamadı, arşivli, kapsam dışı veya kimlik metin değil. Bu durumlar aynı kodu kullanır; hiçbir sözleşme oluşturulmaz.  |  -  |
| **409** | Altı ayrı kod döner.  &#x60;IDEMPOTENCY_KEY_REUSED&#x60;: aynı &#x60;Idempotency-Key&#x60; daha önce FARKLI bir içerikle kullanıldı. Sessizce eski sözleşmeyi döndürmek \&quot;gönderdim sandım\&quot; kazası üretirdi; yeni sözleşme için yeni anahtar gönderin. Gövdede eski sözleşmenin &#x60;demand_id&#x60; alanı döner.  &#x60;IDEMPOTENCY_UNVERIFIABLE&#x60;: bu &#x60;Idempotency-Key&#x60; daha önce bir sözleşme üretti, ancak bu isteğin aynı içerikte olduğu doğrulanamadı. Eski sözleşme sessizce döndürülmez. Gövdedeki &#x60;demand_id&#x60; ile durumu sorgulayın; yeni bir anahtarla körlemesine tekrar denemek ikinci bir sözleşme oluşturur.  &#x60;DUPLICATE_SUSPECTED&#x60;: idempotency anahtarı GÖNDERİLMEDİ ve aynı API anahtarı son 10 dakika içinde aynı içeriği (aynı belge/şablon + aynı taraf kümesi) zaten gönderdi. Gövdede mevcut sözleşmenin &#x60;demand_id&#x60; alanı döner. Kasten tekrarlamak için &#x60;force&#x60; gönderin.  Bu kapı yalnız anahtarsız çağrılarda çalışır: &#x60;Idempotency-Key&#x60; gönderen istemci zaten tekrar-korumalıdır.  &#x60;PARTY_PHONE_MISSING&#x60;: sözleşmede telefon doğrulaması açık, ancak bir imzacının telefon numarası yok ya da numara geçersiz. Kredi düşülmeden reddedilir, sözleşme taslağa düşer; gövdede &#x60;party_ids&#x60; döner. Numaraları tamamlayıp tekrar gönderin ya da telefon doğrulamasını kapatın.  &#x60;PARTY_WITHOUT_DOCUMENTS&#x60;: eşlediğiniz bir tarafa imzalayacak belge düşmüyor. Üç biçimde görünebilir: (a) şablon düzeyinde ön-kontrol (rol hiçbir şablon belgesine atanmamış ve davet gönderilecek) sözleşmeyi HİÇ yaratmadan reddeder, gövdede &#x60;template_party_ids&#x60; (şablon rol kimlikleri) döner; (b) &#x60;documents&#x60; seçiminiz (ya da &#x60;documents&#x60; göndermediyseniz şablonun varsayılan belge kümesi) bir role seçili belge bırakmıyorsa &#x60;dispatch_notifications&#x60; değerinden bağımsız yine yaratmadan reddedilir, gövdede &#x60;template_party_ids&#x60; döner (seçimi değiştirin ya da o rolü eşlemeden çıkarın); (c) oluşturma sonrası aynı kontrol atamasız tarafı bulursa sözleşme TASLAĞA düşürülür ve gövdede &#x60;party_ids&#x60; (imzacı kimlikleri) + &#x60;data.id&#x60; / &#x60;data.status: \&quot;DRAFT_UNDISPATCHED\&quot;&#x60; döner. Hiçbir biçimde kredi düşülmez, davet gönderilmez.  &#x60;TEMPLATE_DOCUMENTS_NOT_READY&#x60;: şablonun belge yapısı henüz hazır değil; &#x60;documents&#x60; ve &#x60;document_variables&#x60; göndermeden deneyin ya da destekle iletişime geçin.  &#x60;DOCUMENT_SOURCE_UNAVAILABLE&#x60;: şablonun ilk belgesini çıkardınız ve kalan ilk belgenin kaynak dosyası yok; ilk belgeyi de gönderin ya da o belgeye dosya yükleyin.  |  -  |
| **500** | &#x60;RECONCILE_FAILED&#x60;: kredi mutabakatı beklenmedik (kredi-dışı) bir hatayla düştü. Sözleşme bu noktada ZATEN oluşturulmuştur ve TASLAĞA düşürülür; gövdede &#x60;data.id&#x60; / &#x60;data.status: \&quot;DRAFT_UNDISPATCHED\&quot;&#x60; döner. Davet gönderilmez. İstek güvenle tekrarlanabilir (mutabakat idempotenttir).  &#x60;DISPATCH_PREPARATION_FAILED&#x60;: sözleşme oluşturuldu ama gönderim öncesi kontrollerde beklenmedik bir hata oluştu. Sözleşme TASLAĞA düşürülür; gövdede &#x60;data.id&#x60; / &#x60;data.status: \&quot;DRAFT_UNDISPATCHED\&quot;&#x60; döner. Kredi düşülmez, davet gönderilmez. Aynı oluşturma isteğini tekrarlamayın; sözleşmeyi &#x60;POST /demands/{demandId}/dispatch&#x60; ile gönderin.  |  -  |
| **503** | DOCUMENT_VERIFICATION_DISABLED: seçili veya devralınan şablonun doğrulama politikası şu anda kullanılamıyor. Oluşturma, kredi işlemleri ve davetlerden önce reddedilir; otomatik tekrar yerine şablon seçimi/politikası veya hizmet kullanılabilirliği düzeltilir.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1demandsuploadpost"></a>
# **ApiV1DemandsUploadPost**
> ApiV1DemandsUploadPost201Response ApiV1DemandsUploadPost (List<FileParameter> files, string parties, string? idempotencyKey = null, string? order = null, string? title = null, string? description = null, Guid? fieldTemplateId = null, string? force = null, string? externalRef = null, string? sendInvitations = null, string? onAnchorMiss = null)

Dosya upload ile sözleşme oluştur (şablonsuz)

Multipart/form-data ile doğrudan dosya yükleyerek sözleşme oluşturur (şablon kullanmadan). Tek PDF/DOC/DOCX/ODT/RTF/TXT veya 1-20 görsel (JPG/PNG/HEIC/TIFF/WEBP) kabul eder; görseller sırayla tek PDF'e birleştirilir, office formatları LibreOffice ile PDF'e çevrilir.

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1DemandsUploadPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var files = new List<FileParameter>(); // List<FileParameter> | 1 belge VEYA 1-20 görsel
            var parties = "parties_example";  // string | JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  `field_template_id` gönderildiğinde her party AYRICA `template_party_id` (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel `locale` (`tr`, `en` veya `null`): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. `PartyMappingInput.locale`). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer `400 INVALID_LOCALE` döner, sözleşme oluşturulmaz.  Opsiyonel `require_phone_verification` (`true`, `false` veya `null`): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. `PartyMappingInput.require_phone_verification`). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer `400 INVALID_PHONE_VERIFICATION` döner; `true` iken `phone` boşsa `400 PHONE_REQUIRED_FOR_VERIFICATION` döner. İki durumda da sözleşme oluşturulmaz.
            var idempotencyKey = "idempotencyKey_example";  // string? | Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme `reused: true` + `created_at` ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse `409 IDEMPOTENCY_KEY_REUSED` döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; `dispatch`, `variables_applied`, `field_layout` gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki `idempotency_key` alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE `400 INVALID_IDEMPOTENCY_KEY`.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII.  (optional)
            var order = "order_example";  // string? | Çoklu görsel sırası (JSON array of indices, örnek \\\"[0,2,1]\\\") (optional)
            var title = "title_example";  // string? | Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS'lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın.  (optional)
            var description = "description_example";  // string? |  (optional)
            var fieldTemplateId = "fieldTemplateId_example";  // Guid? | Alan Şablonu (`kind: FIELD_LAYOUT`) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - `template_id` ile **birlikte gönderilemez**   (400 `FIELD_TEMPLATE_CONFLICT`). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için `POST /api/v1/field-templates/{id}/preview-layout`.  (optional)
            var force = "true";  // string? | Kopya kapısını bilerek geç. Yalnız `Idempotency-Key` GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için.  (optional)
            var externalRef = "externalRef_example";  // string? | Takip numarası; kurallar ve hata kodları için `DemandExternalRef` şemasına bakın (geçersiz değer 400, `code`: `EXTERNAL_REF_INVALID` veya `EXTERNAL_REF_TOO_LONG`; sözleşme oluşturulmaz). Boş değer `null` sayılır.  (optional)
            var sendInvitations = "true";  // string? | `\\\"true\\\"` (veya `\\\"1\\\"`) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca `POST /api/v1/demands/{id}/parties/{partyId}/resend` çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 `INVALID_SEND_INVITATIONS`   döner (fail-closed). - **Açık değerler:** `\\\"true\\\"`, `\\\"1\\\"`, `\\\"all\\\"`, `\\\"email\\\"`, `\\\"sms\\\"`. - **Kapalı değerler:** `\\\"false\\\"`, `\\\"0\\\"`, `\\\"off\\\"`, `\\\"no\\\"`,   `\\\"hayir\\\"`, `\\\"hayır\\\"`. - Davet istenmezse sözleşme düzenlenebilir kalır   (`POST /api/v1/demands/{id}/items`). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek `dispatch_notifications` **değildir**: o   parametre `POST /api/v1/demands` ve `/demands/bulk`   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: `\\\"true\\\"`, `\\\"1\\\"` ve `\\\"all\\\"` tüm kanalları kullanır;   `\\\"email\\\"` yalnız e-posta, `\\\"sms\\\"` telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   `send_sms`/`send_email` bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (`dispatch.error = DISPATCH_TOO_MANY`), tarafları   `resend` ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği `Idempotency-Key`   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı `DUPLICATE_SUSPECTED` yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte `Idempotency-Key` gönderin;   anahtar yoksa yeniden göndermek yerine   `GET /api/v1/demands?...` ile sonucu doğrulayın.  (optional)
            var onAnchorMiss = "block";  // string? | Çapa bulunamadığında ne yapılacağı. Yalnız `field_template_id` ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, `block` uygulanır. - `drop`, yalnız şablonun İLGİLİ TÜM alanları zaten `DROP`   ise uygulanır; aksi halde yok sayılır, `block` uygulanır   ve yanıtta `ON_ANCHOR_MISS_NOT_RELAXED` uyarısı döner. - İmza alanlarında `drop` hiçbir koşulda uygulanmaz. - `fallback` bu API'de **yoktur** (400 `INVALID_ON_ANCHOR_MISS`).  Yanıttaki `data.field_layout.on_anchor_miss` istenen değil, **uygulanan** değeri taşır.  (optional)

            try
            {
                // Dosya upload ile sözleşme oluştur (şablonsuz)
                ApiV1DemandsUploadPost201Response result = apiInstance.ApiV1DemandsUploadPost(files, parties, idempotencyKey, order, title, description, fieldTemplateId, force, externalRef, sendInvitations, onAnchorMiss);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1DemandsUploadPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1DemandsUploadPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Dosya upload ile sözleşme oluştur (şablonsuz)
    ApiResponse<ApiV1DemandsUploadPost201Response> response = apiInstance.ApiV1DemandsUploadPostWithHttpInfo(files, parties, idempotencyKey, order, title, description, fieldTemplateId, force, externalRef, sendInvitations, onAnchorMiss);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1DemandsUploadPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **files** | **List&lt;FileParameter&gt;** | 1 belge VEYA 1-20 görsel |  |
| **parties** | **string** | JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz.  |  |
| **idempotencyKey** | **string?** | Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII.  | [optional]  |
| **order** | **string?** | Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) | [optional]  |
| **title** | **string?** | Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın.  | [optional]  |
| **description** | **string?** |  | [optional]  |
| **fieldTemplateId** | **Guid?** | Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;.  | [optional]  |
| **force** | **string?** | Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için.  | [optional]  |
| **externalRef** | **string?** | Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır.  | [optional]  |
| **sendInvitations** | **string?** | &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın.  | [optional]  |
| **onAnchorMiss** | **string?** | Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır.  | [optional]  |

### Return type

[**ApiV1DemandsUploadPost201Response**](ApiV1DemandsUploadPost201Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: multipart/form-data
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **201** | Sözleşme oluşturuldu |  -  |
| **400** | Geçersiz istek. Örnek hatalar: - \&quot;template_id gerekli\&quot; - \&quot;party_mapping gerekli (en az 1 taraf)\&quot; - \&quot;party_mapping[0].first_name ve last_name gerekli\&quot; - \&quot;party_mapping[0].email veya phone gerekli\&quot; - \&quot;party_mapping[0].variables object olmalı\&quot; - \&quot;party_mapping[0].variables.adres value&#39;su string|number|boolean|null olmali\&quot; - \&quot;variables object olmalı\&quot; - \&quot;template_party_id duplicate&#39;i bulundu: &lt;id&gt;\&quot;  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **402** | Yetersiz kredi: &#x60;INSUFFICIENT_CREDITS&#x60; veya &#x60;MEMBER_LIMIT_EXCEEDED&#x60;. Sözleşme bu noktada ZATEN oluşturulmuştur ve davet gitmemiştir: gövdedeki &#x60;demand_id&#x60; ile aynı sözleşmeyi kredi yükledikten sonra &#x60;POST /demands/{id}/dispatch&#x60; ile gönderebilirsiniz; sözleşme silinmez.  |  -  |
| **403** | Organizasyona bağlı API anahtarı ile uyuşmayan &#x60;X-Workspace-Id&#x60; (&#x60;WORKSPACE_MISMATCH&#x60;). Yalnız &#x60;field_template_id&#x60; yolunda.  |  -  |
| **404** | Alan Şablonu bulunamadı (&#x60;TEMPLATE_NOT_FOUND&#x60;) |  -  |
| **409** | Üç ayrı kod döner.  &#x60;IDEMPOTENCY_KEY_REUSED&#x60;: aynı &#x60;Idempotency-Key&#x60; daha önce FARKLI bir içerikle kullanıldı. Sessizce eski sözleşmeyi döndürmek \&quot;gönderdim sandım\&quot; kazası üretirdi; yeni sözleşme için yeni anahtar gönderin. Gövdede eski sözleşmenin &#x60;demand_id&#x60; alanı döner.  &#x60;IDEMPOTENCY_UNVERIFIABLE&#x60;: bu &#x60;Idempotency-Key&#x60; daha önce bir sözleşme üretti, ancak bu isteğin aynı içerikte olduğu doğrulanamadı. Eski sözleşme sessizce döndürülmez. Gövdedeki &#x60;demand_id&#x60; ile durumu sorgulayın; yeni bir anahtarla körlemesine tekrar denemek ikinci bir sözleşme oluşturur.  &#x60;DUPLICATE_SUSPECTED&#x60;: idempotency anahtarı GÖNDERİLMEDİ ve aynı API anahtarı son 10 dakika içinde aynı içeriği (aynı belge/şablon + aynı taraf kümesi) zaten gönderdi. Gövdede mevcut sözleşmenin &#x60;demand_id&#x60; alanı döner. Kasten tekrarlamak için &#x60;force&#x60; gönderin.  Bu kapı yalnız anahtarsız çağrılarda çalışır: &#x60;Idempotency-Key&#x60; gönderen istemci zaten tekrar-korumalıdır.  |  -  |
| **413** | Dosya boyut limiti aşıldı (FILE_TOO_LARGE) |  -  |
| **415** | &#x60;field_template_id&#x60; yolunda PDF olmayan dosya (&#x60;UNSUPPORTED_FILE_TYPE&#x60;).  |  -  |
| **422** | Görsel okunamadı (&#x60;IMAGE_DECODE_FAILED&#x60;) **veya** alan yerleşimi bu belgeye uygulanamadı (&#x60;FIELD_LAYOUT_UNRESOLVED&#x60;). İkinci durumda sözleşme oluşturulmaz ve kredi düşülmez.  |  -  |
| **429** | &#x60;TOO_MANY_REQUESTS&#x60;: API anahtarı başına dakikada 30 istek sınırı aşıldı. Bu uç yükleme + PDF ayrıştırma yapar ve &#x60;send_invitations&#x60; ile gerçek SMS/e-posta tetikleyebilir; sınır kötüye kullanımın hızını kırmak içindir. Aynı hesapla eşzamanlı yükleme sınırı aşıldığında da bu kod döner (&#x60;Retry-After&#x60; başlığıyla).  |  -  |
| **500** | &#x60;RECONCILE_FAILED&#x60;: kredi mutabakatı beklenmedik (kredi-dışı) bir hatayla düştü. Sözleşme bu noktada ZATEN oluşturulmuştur ve davet gitmemiştir; gövdedeki &#x60;demand_id&#x60; ile durumu sorgulayın. İstek güvenle tekrarlanabilir (mutabakat idempotenttir).  &#x60;DISPATCH_PREPARATION_FAILED&#x60;: sözleşme oluşturuldu ama gönderim öncesi kontrollerde beklenmedik bir hata oluştu. Sözleşme taslağa düşürülür; gövdede &#x60;demand_id&#x60; döner. Kredi düşülmez, davet gönderilmez. Aynı yükleme isteğini tekrarlamayın; sözleşmeyi &#x60;POST /demands/{demandId}/dispatch&#x60; ile gönderin.  |  -  |
| **503** | &#x60;RENDER_BUSY&#x60;: sayfa görselleri hazırlanırken sunucu şu an yoğun; istek işlenmeden reddedildi, sözleşme veya belge oluşturulmadı ve kredi düşülmedi. &#x60;Retry-After&#x60; başlığındaki süre (saniye) sonra aynı isteği tekrarlayın.  |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)

<a id="apiv1fieldtemplatesidpreviewlayoutpost"></a>
# **ApiV1FieldTemplatesIdPreviewLayoutPost**
> ApiV1FieldTemplatesIdPreviewLayoutPost200Response ApiV1FieldTemplatesIdPreviewLayoutPost (Guid id, List<FileParameter> files, string? onAnchorMiss = null)

Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener

Bir Alan Şablonunun (`kind: FIELD_LAYOUT`) yüklediğiniz PDF'e nasıl uygulanacağını, **hiçbir yan etki üretmeden** döner.  🔴 Sözleşme oluşturmaz, kredi düşmez, dosyanızı saklamaz.  ### Neden var  `POST /api/v1/demands/upload` + `field_template_id` çağrısı, alan yerleşimi çözülemezse 422 döner ve hiçbir şey yaratmaz. Bu uç, o çağrıyı yapmadan önce sonucu görmenizi sağlar: hangi alanların nereye yerleşeceğini, hangi çapaların tutmadığını ve belgenin gönderime uygun olup olmadığını.  API'de insan önizleme ekranı olmadığından, yerleşimin doğruluğunu gönderimden önce kontrol etme imkânı bu uçla sunulur; entegrasyonunuzda bu adımı çalıştırmanız önerilir.  ### Durum kodu semantiği  Çözümlenemeyen bir belge de **200** döner (`data.resolvable: false`): kuru koşumun cevabı \"uygulanamaz\"dır, isteğin kendisi başarısız değildir. Belgenin okunamaması (parola korumalı PDF, sayfa tavanı) gerçek bir girdi hatasıdır ve kendi 4xx kodunu döner.  ### Sınırlar  Yalnızca PDF (sihirli bayt doğrulaması), tek dosya, en fazla 90 MB. Bu uç kredi tüketmediği için kullanıcı başına dakikada 5 istekle sınırlıdır (aşımda 429 `RATE_LIMITED`).

### Example
```csharp
using System.Collections.Generic;
using System.Diagnostics;
using System.Net.Http;
using ImzalaApiClient.Api;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace Example
{
    public class ApiV1FieldTemplatesIdPreviewLayoutPostExample
    {
        public static void Main()
        {
            Configuration config = new Configuration();
            config.BasePath = "https://api-prd.imzala.org";
            // Configure API key authorization: ApiKeyAuth
            config.AddApiKey("X-API-Key", "YOUR_API_KEY");
            // Uncomment below to setup prefix (e.g. Bearer) for API key, if needed
            // config.AddApiKeyPrefix("X-API-Key", "Bearer");

            // create instances of HttpClient, HttpClientHandler to be reused later with different Api classes
            HttpClient httpClient = new HttpClient();
            HttpClientHandler httpClientHandler = new HttpClientHandler();
            var apiInstance = new DemandsApi(httpClient, config, httpClientHandler);
            var id = "id_example";  // Guid | Alan Şablonu (FIELD_LAYOUT) kimliği
            var files = new List<FileParameter>(); // List<FileParameter> | Tek PDF belge
            var onAnchorMiss = "block";  // string? | `POST /api/v1/demands/upload` ile aynı semantik (yalnız sıkılaştırır, gönderilmezse `block`).  (optional)

            try
            {
                // Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
                ApiV1FieldTemplatesIdPreviewLayoutPost200Response result = apiInstance.ApiV1FieldTemplatesIdPreviewLayoutPost(id, files, onAnchorMiss);
                Debug.WriteLine(result);
            }
            catch (ApiException  e)
            {
                Debug.Print("Exception when calling DemandsApi.ApiV1FieldTemplatesIdPreviewLayoutPost: " + e.Message);
                Debug.Print("Status Code: " + e.ErrorCode);
                Debug.Print(e.StackTrace);
            }
        }
    }
}
```

#### Using the ApiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo variant
This returns an ApiResponse object which contains the response data, status code and headers.

```csharp
try
{
    // Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
    ApiResponse<ApiV1FieldTemplatesIdPreviewLayoutPost200Response> response = apiInstance.ApiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo(id, files, onAnchorMiss);
    Debug.Write("Status Code: " + response.StatusCode);
    Debug.Write("Response Headers: " + response.Headers);
    Debug.Write("Response Body: " + response.Data);
}
catch (ApiException e)
{
    Debug.Print("Exception when calling DemandsApi.ApiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo: " + e.Message);
    Debug.Print("Status Code: " + e.ErrorCode);
    Debug.Print(e.StackTrace);
}
```

### Parameters

| Name | Type | Description | Notes |
|------|------|-------------|-------|
| **id** | **Guid** | Alan Şablonu (FIELD_LAYOUT) kimliği |  |
| **files** | **List&lt;FileParameter&gt;** | Tek PDF belge |  |
| **onAnchorMiss** | **string?** | &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;).  | [optional]  |

### Return type

[**ApiV1FieldTemplatesIdPreviewLayoutPost200Response**](ApiV1FieldTemplatesIdPreviewLayoutPost200Response.md)

### Authorization

[ApiKeyAuth](../README.md#ApiKeyAuth)

### HTTP request headers

 - **Content-Type**: multipart/form-data
 - **Accept**: application/json


### HTTP response details
| Status code | Description | Response headers |
|-------------|-------------|------------------|
| **200** | Kuru koşum sonucu |  -  |
| **400** | Dosya gönderilmedi (&#x60;FILE_REQUIRED&#x60;) veya &#x60;on_anchor_miss&#x60; geçersiz (&#x60;INVALID_ON_ANCHOR_MISS&#x60;) veya şablon bir Alan Şablonu değil (&#x60;NOT_A_FIELD_LAYOUT_TEMPLATE&#x60;).  |  -  |
| **401** | API key geçersiz veya eksik |  -  |
| **403** | Yetersiz scope (&#x60;INSUFFICIENT_SCOPE&#x60;) veya organizasyona bağlı API anahtarı ile uyuşmayan &#x60;X-Workspace-Id&#x60; (&#x60;WORKSPACE_MISMATCH&#x60;).  |  -  |
| **404** | Alan Şablonu bulunamadı (&#x60;TEMPLATE_NOT_FOUND&#x60;) |  -  |
| **413** | Dosya boyut limiti aşıldı |  -  |
| **415** | PDF olmayan dosya (&#x60;UNSUPPORTED_FILE_TYPE&#x60;) |  -  |
| **422** | Belge okunamadı: parola korumalı PDF (&#x60;ENCRYPTED_PDF&#x60;) veya metin çıkarma süre bütçesi aşıldı (&#x60;TEXT_EXTRACTION_TIMEOUT&#x60;).  |  -  |
| **429** | Dakikalık önizleme sınırı aşıldı (&#x60;RATE_LIMITED&#x60;) veya aynı hesapla eşzamanlı yükleme sınırı aşıldı (&#x60;TOO_MANY_REQUESTS&#x60;, &#x60;Retry-After&#x60; başlığıyla).  |  -  |
| **503** | Sınırlayıcı geçici olarak kullanılamıyor (&#x60;RATE_LIMITER_UNAVAILABLE&#x60;) |  -  |

[[Back to top]](#) [[Back to API list]](../README.md#documentation-for-api-endpoints) [[Back to Model list]](../README.md#documentation-for-models) [[Back to README]](../README.md)
