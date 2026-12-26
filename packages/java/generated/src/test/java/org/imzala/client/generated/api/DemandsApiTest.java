/*
 * imzala External API
 * imzala.org dış API'si: şablondan sözleşme oluşturma ve takip.  **Sürüm:** 1.19.13 · **Son güncelleme:** 2026-12-26  ## Auth Tüm istekler `X-API-Key` header'ı gerektirir. API key dashboard üzerinden oluşturulur: **API & Geliştirici** sayfası (https://app.imzala.org/developer) veya **Hesap Ayarları -> API Anahtarları**.  ## Workspace (organizasyon) Organizasyon içinde oluşturulmuş bir API anahtarı kendi organizasyonuna bağlıdır: `X-Workspace-Id` başlığı gönderilmezse anahtarın organizasyonu otomatik uygulanır; gönderilirse anahtarın organizasyonuyla aynı olmalıdır (aksi halde 403 `WORKSPACE_MISMATCH`). Kişisel anahtarlar için bu başlık gerekmez.  ## Multi-Party Variables (parti-bazlı ve ortak field'lar) `POST /api/v1/demands` payload'ında iki tip \"variables\" alanı vardır:  - `party_mapping[i].variables`: **bu partiye ait** field'lar   (örn. Kira sözleşmesinde Kiraya Veren'in `address`, `iban` field'ları) - `variables` (root): **partilerden bağımsız** field'lar   (örn. `kira_baslangic_tarihi`, `kira_bedeli`)  Resolution sırası: 1. Item'ın template_party_id'si var ve o parti slug'ı göndermişse → uygula 2. Yoksa root `variables`'tan ara → varsa uygula 3. Yoksa atla  Dashboard'daki **API Kullanımı** tab'ı (`/sablonlar/<id>`) hangi field'in hangi gruba gittiğini gösterir. Veya yeni `GET /api/v1/templates/{id}/usage` endpoint'i aynı bilgiyi JSON olarak döner.  ## Sessiz Başarısızlık Yok `POST /api/v1/demands` cevabında `variables_ignored` array'ı, gönderdiğiniz ama şablonda eşleşmeyen slug'ları listeler. Boş olmadığında yazım hatası yapmışsınız demektir: log'ta veya dashboard'da kontrol edin.  ## Onaylayan (onay adımı) Şablonda bir taraf **Onaylayan** olarak işaretlenmişse, o şablondan oluşturulan sözleşmede bu taraf belgeyi imzalamaz, onaylar. Onaylayan içeren sözleşmelerde davetler iki aşamada gönderilir: - Sözleşme oluşturulurken (`POST /api/v1/demands`,   `POST /api/v1/demands/bulk`) ve `POST /api/v1/demands/{demandId}/dispatch`   çağrıldığında önce yalnızca onay bekleyen onaylayanlar davet edilir.   Sıralı sözleşmede (`ordered: true`) onaylayanlar da kendi sıralarıyla   davet edilir. - İmzacılar, tüm onaylayanlar onayladıktan sonra otomatik olarak davet   edilir. - Bir onaylayan sözleşmeyi reddederse imzacılar davet edilmez;   `dispatch` çağrısı da kimseye davet göndermez. - Onay vermiş bir onaylayan `dispatch` ile yeniden davet edilmez.  Onaylayan içermeyen sözleşmelerde davet davranışı değişmez.  **Kredi:** Sözleşmede bilgileri girilmiş en az bir imzacı varsa, taraf listesindeki sıraya göre ilk 3 onaylayan için kredi düşülmez; 4. ve sonraki onaylayanlar için yalnız doğrulama yöntemlerinin kredisi düşülür (imza ve koruma seviyesi kredisi düşülmez). Bilgileri girilmiş imzacı yoksa (boş bırakılan imzacı satırları sayılmaz) onaylayanlar imzacı gibi ücretlendirilir. Kural API ve toplu gönderimle oluşturulan sözleşmelerde de geçerlidir. Doğrulamasını başlatmış ya da tamamlamış bir tarafın iletişim ve kimlik bilgileri ile rolü değiştirilemez ve taraf sözleşmeden çıkarılamaz; yanlış kişiyse sözleşmeyi iptal edip yeniden gönderin. Yeniden gönderim kredi kullanır. Kural, 22 Ekim 2026'daki güncellemeden sonra gönderilen sözleşmelerde uygulanır; daha önce gönderilmiş sözleşmeler eski kurala tabidir. Bu sözleşmelerin tutarı değişmez ve `credits` alanı tahsil edilen tutarı gösterir. Daha önce oluşturulmuş ancak gönderilmemiş taslaklarda onaylayan için ayrılmış kredi gönderimde yeni kurala göre düzeltilir. Yanıtlardaki `credits` alanları ve kredi ön kontrolü aynı kuralla hesaplanır.  ## Takip numarası (`external_ref`) Sözleşmeye kendi sisteminizdeki kayıt numarasını (ör. sipariş no) ekleyebilirsiniz: `POST /demands`, `POST /demands/upload` ve `POST /demands/bulk` (satır başına `rows[i].external_ref`) ile oluştururken ya da sonradan `PATCH /demands/{id}/external-ref` ile. Değer sözleşme detayında, listede ve webhook yüklerinde döner; listede `?external_ref=` ile tam eşleşme filtrelenir.  Takip numarası benzersiz değildir: aynı değer birden çok sözleşmede olabilir. `idempotency_key` / `Idempotency-Key` ile karıştırmayın; o anahtar her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller. Webhook alıcısında tekrar işlemeyi olay `id`'si ile önleyin, `external_ref` ile değil. Kimlik numarası, e-posta veya telefon yazmayın.  ## Rate Limit - Varsayılan: API anahtarı başına **60 istek/dakika**. Aşımda `429` döner ve   gövdede `code: \"RATE_LIMIT_EXCEEDED\"` bulunur. - `Retry-After` başlığı kaç saniye beklemeniz gerektiğini bildirir; gövdedeki   `retry_after_seconds` alanı aynı değeri taşır. - Limit bilgisi standart `RateLimit-*` yanıt başlıklarıyla gelir   (`X-RateLimit-*` **değil**): `RateLimit-Limit`, `RateLimit-Remaining`,   `RateLimit-Reset`, `RateLimit-Policy`. - Anahtar başına limit yükseltilebilir; ihtiyacınız varsa bize yazın. - Bazı uçlarda daha sıkı, uç-bazlı limitler ayrıca geçerlidir:    | Uç | Limit |   |----|-------|   | `POST /api/v1/timestamps` | 10 istek/dakika |   | `POST /api/v1/demands/bulk` | 5 istek/dakika |   | `POST /api/v1/demands/{id}/embed-session` | 5 istek/dakika |   | `POST /api/v1/field-templates/{id}/preview-layout` | 5 istek/dakika |  ## Hatalar Standart HTTP kodları: 400 (geçersiz veri), 401 (auth), 403 (yetki), 404 (yok), 429 (rate limit), 500 (sunucu)  `403 AI_TOOL_ACCESS_DISABLED`: organizasyon yöneticisi, organizasyonun yapay zekâ araçlarıyla erişimini kapatmıştır. Bu kontrol resmî İmzala MCP istemcisini (`User-Agent` başlığı `imzala-mcp/` ile başlayan istekler) tanır ve yalnız organizasyon çalışma alanını hedefleyen isteklerde uygulanır. Yanıt gövdesi:  ```json {   \"error\": \"AI_TOOL_ACCESS_DISABLED\",   \"code\": \"AI_TOOL_ACCESS_DISABLED\",   \"message\": \"Kurumunuz yapay zekâ araçlarının erişimini kapattı.\" } ```  ## Loglar Tüm API istekleriniz dashboard'da `Geliştirici -> Etkinlik Logu` sayfasında görünür (request body, response body, headers, status code, süre). 30 gün retention.  ## Hatırlatma Sistemi İmzalanmamış taraflara hatırlatma SMS/e-posta'sı **iki yolla** gönderilir:  **1. Otomatik (scheduled) hatırlatmalar: şablona/sözleşmeye gömülü**  Şablon (Template) seviyesinde `reminder_settings` (interval saatleri, max sayısı, kanallar) tanımlayabilirsiniz. Şablondan demand oluştururken bu değerler yeni sözleşmenin `ReminderConfig` satırına otomatik kopyalanır ve BullMQ worker'ı zamanı geldiğinde sessiz şekilde hatırlatır.  - Dashboard editörden ayarlanır: `app.imzala.org/sablonlar/<id>/duzenle`   → **Sözleşme Ayarları** → **Otomatik Hatırlatma** + **Hatırlatma Kanalı** - Veya `POST /api/v1/demands` çağrısında body'de `reminder_settings`   alanıyla **bu sözleşme için override** edebilirsiniz (şablon default'unu   ezer, sadece bu demand'a uygulanır) - Default: `{enabled: true, intervals_hours: [48], max_reminders: 1, channels: [\"email\"]}`  **2. Manuel (anlık) hatırlatma: tetikleme endpoint'i**  `POST /api/v1/demands/{id}/reminders` ile **şu an** SMS/e-posta hatırlatması gönderebilirsiniz. Anti-spam: Aynı sözleşme için son hatırlatmadan 5 dakika geçmemişse 429 `RATE_LIMITED` döner; `force: true` ile override edilebilir.  **Kişi başına sert sınırlar (override edilemez):** - Bir kişiye en fazla 3 SMS reminder gönderilebilir (otomatik scheduled +   manuel trigger toplam). - Bir kişiye en fazla 3 e-posta reminder gönderilebilir. - Sınıra ulaşan kişi response'un `details[]` listesinde   `skipped` olarak görünür (`reason: \"party_sms_cap_reached (3)\"` veya   `\"party_email_cap_reached (3)\"`); diğer kişilere gönderim devam eder. - `force: true` bu kişi-başı sınırları override etmez. - Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan   onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş   taraflar ve bir onaylayan reddettiyse tüm taraflar `details[]` içinde   `skipped` olarak `reason: \"party_not_eligible\"` ile döner.  ```bash # Default: SMS + e-posta birlikte (parti eligibility'sine göre) curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" -d '{}'  # Sadece SMS, anti-spam override curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{\"channels\": [\"sms\"], \"force\": true}' ```  Detay için **Reminders** tag'i altındaki endpoint'e bakın.  ## Webhooks imzala olay gerçekleştiğinde (sözleşme tamamlandı, taraf imzaladı vb.) sizin belirlediğiniz HTTPS URL'ye `POST` ile JSON payload gönderir. Webhook'lar dashboard'dan yönetilir: **Ayarlar -> Webhook'lar** (https://app.imzala.org/settings/webhooks). API üzerinden CRUD desteklenmez.  ### Workspace kapsamı - **Organizasyon webhook'u** (org workspace'inde oluşturulduysa) → o   organizasyon altındaki TÜM üyelerin event'lerinde tetiklenir - **Kişisel webhook** (kişisel workspace'te) → sadece sizin kendi   event'lerinizde tetiklenir  ### Olay tipleri (12) | Olay | Tetikleyici | |------|-------------| | `demand.created` | Yeni sözleşme oluşturuldu | | `demand.dispatched` | Sözleşme imzaya gönderildi | | `demand.completed` | Tüm taraflar imzaladı | | `demand.expired` | Sözleşme süresi doldu | | `party.signed` | Bir taraf imzaladı | | `party.viewed` | Bir taraf imza sayfasını ilk kez açtı | | `party.rejected` | Bir taraf reddetti | | `kyc.completed` | Kimlik doğrulama başarıyla tamamlandı | | `kyc.failed` | Kimlik doğrulama başarısız sonuçlandı | | `contract.expiring` | Takip edilen sözleşme bitiş tarihine yaklaşıyor | | `contract.ended` | Takip edilen sözleşmenin platformdaki bitiş tarihi geçti | | `contract.advanced` | Otomatik yenilenen sözleşmenin takip edilen bitişi ileri alındı |  > **Not (contract.\\* olayları):** Bunlar platformun **takip amaçlı** > kayıtlarıdır; sözleşmenin hukuken yenilendiğini veya sona erdiğini > BELİRTMEZ. Detay için `ContractTerm` şemasına ve `state` alanına bakın.  ### Header'lar Her istekte aşağıdaki header'lar gönderilir:  ``` Content-Type: application/json User-Agent: Imzala-Webhook/1.0 X-Imzala-Event: <olay tipi, örn. demand.completed> X-Imzala-Delivery: <delivery UUID: idempotency key> X-Imzala-Signature-256: sha256=<HMAC-SHA256 hex> ```  ### Payload zarfı Tüm olaylar aynı zarfı kullanır:  ```json {   \"id\": \"evt_abc123...\",   \"type\": \"demand.completed\",   \"created_at\": \"2026-05-07T08:30:00.000Z\",   \"data\": { \"...olay-özel alanlar...\" } } ```  - `id`: `evt_<32-hex>`. Idempotency için kullanın (DB'de unique key). - `type`: yukarıdaki 12 olay tipinden biri (lowercase). - `created_at`: olay zamanı (ISO 8601 UTC). - `data`: her olaya özel (aşağıda her olay için ayrı şema).  ### İmza doğrulama (HMAC-SHA256) Webhook oluşturduğunuzda dashboard size `whsec_<64-hex>` formatında bir secret döner: **sadece bir kez gösterilir**, güvenli yere kaydedin.  Her isteğin ham gövdesi (body) bu secret ile HMAC-SHA256 imzalanır ve `X-Imzala-Signature-256: sha256=<hex>` header'ında gönderilir. Doğrulama Node.js örneği:  ```js const crypto = require('crypto');  function verify(rawBody, header, secret) {   const expected = 'sha256=' + crypto     .createHmac('sha256', secret)     .update(rawBody, 'utf8')     .digest('hex');   return crypto.timingSafeEqual(     Buffer.from(header || '', 'utf8'),     Buffer.from(expected, 'utf8')   ); }  // Express app.post('/webhook', express.raw({ type: 'application/json' }), (req, res) => {   const sig = req.header('X-Imzala-Signature-256');   if (!verify(req.body, sig, process.env.IMZALA_WEBHOOK_SECRET)) {     return res.status(401).send('invalid signature');   }   const event = JSON.parse(req.body.toString('utf8'));   // ... event'i kuyruğa koy ve hemen 2xx dön   res.status(200).send('ok'); }); ```  > **Önemli:** Body'yi parse etmeden ham byte üzerinden imzalayın. Çoğu > framework (Express, FastAPI vs.) \"raw body\" middleware'i sağlar.  ### Yeniden deneme politikası - **Başarı:** HTTP 2xx: delivery `SENT` olarak işaretlenir. - **Başarısızlık:** 2xx dışı veya bağlantı hatası: yeniden denenir. - **Per-attempt timeout:** 10 saniye (yapılandırılabilir env: `WEBHOOK_TIMEOUT_MS`). - **Maksimum deneme:** 6 (ilk + 5 retry). - **Backoff (exponential):** 30s → 2dk → 10dk → 30dk → 2sa. - **Tükenirse:** delivery `DEAD_LETTER` olur, dashboard'dan manuel   \"Tekrar Gönder\" mümkün.  Endpoint'iniz **10 saniyeden kısa sürede 2xx dönmelidir**. Ağır işleri (DB yazma, e-posta vs.) async kuyruğa atın.  ### Idempotency Aynı olay birden fazla kez gönderilebilir (network retry, manuel redeliver, backfill). Receiver tarafında **`payload.id`** unique olduğu için bunu DB'de tek seferlik kayıt için kullanın:  ```sql CREATE TABLE imzala_webhook_seen (   event_id TEXT PRIMARY KEY,   received_at TIMESTAMPTZ DEFAULT now() ); -- INSERT ... ON CONFLICT DO NOTHING; sonuç 0 satır ise zaten gördük → skip ```  ### Backfill flag Geçmiş olayları yeniden tetiklemek (örn. webhook bug fix'inden sonra kayıp event'leri yakalamak) için bazı payload'larda `data._backfill: true` bayrağı bulunur. Bu durumda receiver:  - Loglama için kayıt edebilir - Side-effect tetikleyicilerini (ödeme, e-posta gönderme, vs.) **atlamalı** - `id` zaten görülmüşse normal flow'a devam edebilir  ```js if (event.data._backfill === true) {   await logReplay(event);   return res.status(200).send('replay accepted'); } ```  ### Manuel yeniden gönderim Dashboard'da `Ayarlar -> Webhook'lar -> <webhook> -> Teslim Geçmişi`:  - Her satırda **Tekrar Gönder** butonu (PENDING dışında her statü için) - Üstte **Son 5'i Tekrar Gönder** toplu butonu (max 50 değiştirilebilir) - Yeni delivery kaydı oluşur, orijinali bozmaz (audit trail korunur)  ### En iyi pratikler 1. Aynı `id`'yi tekrar görürseniz işlemi atla (idempotency). 2. İmzayı **timing-safe compare** ile doğrula (string equality değil). 3. 10sn'den hızlı 2xx dön; ağır işi kuyruğa at. 4. `_backfill: true` payload'larda side-effect'leri atla. 5. `X-Imzala-Delivery` UUID'sini log'la: destek talebinde bizimkiyle    eşleşmesini kolaylaştırır. 6. HTTPS endpoint kullan; secret'i env var'da sakla, koda gömme.
 *
 * The version of the OpenAPI document: 1.19.13
 * Contact: destek@imzala.org
 *
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */


package org.imzala.client.generated.api;

import org.imzala.client.generated.ApiException;
import org.imzala.client.generated.model.ApiError;
import org.imzala.client.generated.model.ApiV1DemandsBulkPost200Response;
import org.imzala.client.generated.model.ApiV1DemandsBulkPost400Response;
import org.imzala.client.generated.model.ApiV1DemandsBulkPostRequest;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDispatchPost200Response;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDispatchPostRequest;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsDocIdPatchRequest;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsGet200Response;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsOrderPutRequest;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsPost201Response;
import org.imzala.client.generated.model.ApiV1DemandsDemandIdDocumentsPostRequest;
import org.imzala.client.generated.model.ApiV1DemandsGet200Response;
import org.imzala.client.generated.model.ApiV1DemandsGet400Response;
import org.imzala.client.generated.model.ApiV1DemandsIdArchivePost200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdCancelPost200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdCancelPostRequest;
import org.imzala.client.generated.model.ApiV1DemandsIdDelete409Response;
import org.imzala.client.generated.model.ApiV1DemandsIdEmbedSessionPost200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdEmbedSessionPostRequest;
import org.imzala.client.generated.model.ApiV1DemandsIdExternalRefPatch200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdExternalRefPatchRequest;
import org.imzala.client.generated.model.ApiV1DemandsIdGet200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdPartiesPartyIdResendPost200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdTermPatch200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdTimelineGet200Response;
import org.imzala.client.generated.model.ApiV1DemandsIdUnarchivePost200Response;
import org.imzala.client.generated.model.ApiV1DemandsPost201Response;
import org.imzala.client.generated.model.ApiV1DemandsPost402Response;
import org.imzala.client.generated.model.ApiV1DemandsPost404Response;
import org.imzala.client.generated.model.ApiV1DemandsPost500Response;
import org.imzala.client.generated.model.ApiV1DemandsUploadPost201Response;
import org.imzala.client.generated.model.ApiV1DemandsUploadPost402Response;
import org.imzala.client.generated.model.ApiV1DemandsUploadPost500Response;
import org.imzala.client.generated.model.ApiV1FieldTemplatesIdPreviewLayoutPost200Response;
import org.imzala.client.generated.model.ApiV1TemplatesGet401Response;
import org.imzala.client.generated.model.ApiV1TemplatesIdDelete200Response;
import org.imzala.client.generated.model.ApiV1TemplatesIdGet404Response;
import org.imzala.client.generated.model.CodedError;
import org.imzala.client.generated.model.ContractTermInput;
import org.imzala.client.generated.model.CreateDemandRequest;
import org.imzala.client.generated.model.DemandCreationError;
import org.imzala.client.generated.model.FieldLayoutUnresolved;
import java.io.File;
import java.time.LocalDate;
import org.imzala.client.generated.model.PatchStampItemRequest;
import org.imzala.client.generated.model.PatchStampItemResponse;
import java.util.UUID;
import org.imzala.client.generated.model.UpsertItemsRequest;
import org.imzala.client.generated.model.UpsertItemsResponse;
import org.junit.jupiter.api.Disabled;
import org.junit.jupiter.api.Test;

import java.util.ArrayList;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.Set;


/**
 * API tests for DemandsApi
 */
@Disabled
public class DemandsApiTest {

    private final DemandsApi api = new DemandsApi();


    /**
     * Toplu sözleşme oluştur (tek şablondan N alıcı)
     *
     * Tek şablondan en fazla 10 alıcıya AYRI AYRI sözleşme oluşturur ve her birine imza daveti gönderir (DocuSign \&quot;bulk send\&quot; modeli). Her satır bağımsız bir sözleşmedir; satır-başı kısmi başarı raporlanır.  **Onaylayan:** Şablonda Onaylayan olarak işaretlenmiş taraf varsa her satırda önce yalnızca onay bekleyen onaylayanlar davet edilir; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir, bir onaylayan reddederse imzacılar davet edilmez.  **Davranış:** - &#x60;rows&#x60; en fazla 10 (aşarsa 400 &#x60;BULK_MAX_10&#x60;). Daha büyük listeler   istemci tarafında 10&#39;arlı parçalara bölünür. - Kredi: sabit \&quot;1 satır &#x3D; 1 kredi\&quot; değildir, her satırın maliyeti   &#x60;POST /demands&#x60; ile AYNI formülle hesaplanır (imza sınıfı taban   ücreti + doğrulama yöntemi ek maliyetleri + PAdES seviye ek   maliyeti, imzacı sayısıyla çarpılır; &#x60;eidas_timestamp&#x60; seçilirse   satır başına +1 kredi eklenir). Şablon çok-belgeli bir zarf   tanımlıyorsa imzacı başına maliyet o imzacıya ATANMIŞ belge   sayısına göre hesaplanır ve belge sayısına göre azalan birim   fiyatlı bir indirim uygulanır (1 belge %0, 2 belge %30, 3 ve üzeri   %50, imzacı başına ayrı yukarı yuvarlanır; bkz. &#x60;POST /demands&#x60;   \&quot;Kredi (çok belgeli zarf)\&quot; bölümü). PAdES seviye eki yalnız QES&#39;te   uygulanır: B-LT +0, **B-LTA +1** (&#x60;PAdES_BASELINE_T&#x60; kabul edilir ve   B-LT olarak işlenir, ücreti aynıdır). Doğrulama yöntemlerinden   &#x60;ocr_id&#x60; ve &#x60;liveness&#x60; +1 kredi, diğerleri 0&#39;dır. &#x60;options&#x60;   batch-seviye geçerlidir ve şablon varsayılanını ezer. İstek başında N satırın   toplam maliyeti için yeterlilik kontrol edilir (yetersizse 402,   hiçbir sözleşme yaratılmaz); ayrıca her satır kendi maliyeti için   tekrar kontrol edilir; kredi satır oluşturma sırasında   tükenirse o satır &#x60;failed&#x60; (&#x60;error: \&quot;INSUFFICIENT_CREDITS\&quot;&#x60;)   olarak işaretlenir, batch devam eder. Nadir bir yarışta (satır   oluşturulduktan hemen sonra kredi mutabakatı reddederse) o satır   yine &#x60;failed&#x60; döner ama sözleşme zaten oluşturulmuş taslak   olarak kalır (&#x60;demand_id&#x60; response&#39;ta bulunur, davet   gönderilmemiştir); mutabakat kredi-dışı bir hatayla düşerse satır   &#x60;failed&#x60; (&#x60;error: \&quot;RECONCILE_FAILED\&quot;&#x60;) döner, sözleşme yine taslağa   düşer. Gönderim öncesi kontroller beklenmedik bir hatayla düşerse   satır &#x60;failed&#x60; (&#x60;error: \&quot;DISPATCH_PREPARATION_FAILED\&quot;&#x60;, &#x60;demand_id&#x60;)   döner, sözleşme taslağa düşer ve kredi düşülmez. - Atamasız imzacı: çok belgeli şablonda eşlenen bir taraf hiçbir   belgeye atanmamışsa (ve &#x60;options.dispatch_notifications&#x60; &#x60;false&#x60;   DEĞİLSE) o satır &#x60;failed&#x60; (&#x60;error: \&quot;PARTY_WITHOUT_DOCUMENTS\&quot;&#x60;)   döner; kontrol satır oluşturulmadan ÖNCE (&#x60;demand_id&#x60; YOK) veya   oluşturulduktan hemen SONRA (sözleşme taslağa düşer, &#x60;demand_id&#x60; +   &#x60;party_ids&#x60; döner) çalışabilir. Diğer satırlar etkilenmez. - Belge seçimi satır başınadır: &#x60;rows[i].documents&#x60; (&#x60;POST /demands&#x60;   ile aynı şema). &#x60;options.documents&#x60; gönderilirse 400   &#x60;INVALID_DOCUMENT_SELECTION&#x60;. Satırın seçim hatası o satırı &#x60;failed&#x60;   yapar (&#x60;error&#x60;: &#x60;INVALID_DOCUMENT_SELECTION&#x60; + &#x60;details&#x60;, ya da   &#x60;PARTY_WITHOUT_DOCUMENTS&#x60; + &#x60;template_party_ids&#x60;); diğer satırlar   etkilenmez. - Belge başına değişkenler (&#x60;document_variables&#x60;) bu uçta   desteklenmez; yalnız &#x60;POST /demands&#x60; ile gönderilir. Satırda (kökte   ya da &#x60;party_mapping[i]&#x60; içinde) gönderilirse o satır &#x60;failed&#x60;   (&#x60;error: \&quot;INVALID_DOCUMENT_VARIABLES\&quot;&#x60;, &#x60;details.reason:   \&quot;unsupported_endpoint\&quot;&#x60;, &#x60;details.path&#x60;) döner ve oluşturulmaz;   &#x60;options.document_variables&#x60; gönderilirse 400   &#x60;INVALID_DOCUMENT_VARIABLES&#x60; döner, hiçbir satır oluşturulmaz. - Şablon sahipliği istek başında bir kez doğrulanır (workspace-scoped;   başka workspace&#39;in şablonu 404). - Kısmi başarı normaldir: batch tamamlanınca HTTP 200 döner (bazı   satırlar &#x60;failed&#x60; olsa bile). Yalnızca ön-kontrol redleri   (cap/kredi/sahiplik/Belge Toplama politikası) 400/402/404/503 döner.   Belge Toplama reddi HTTP 200 results[].failed sonucu değildir. - &#x60;X-Workspace-Id&#x60; header&#39;ı ile organizasyon workspace&#39;i seçilebilir.  Belge Toplama ayarları, açıkça verilen ve tamamen devralınan seçimler oluşturma, kredi işlemleri ve davetlerden önce doğrulanır. Etkin toplama şablonsuzsa 400 &#x60;DOCUMENT_COLLECTION_TEMPLATE_REQUIRED&#x60; döner. Seçili şablonda &#x60;SOURCE_AND_FIELDS&#x60; politikası doğrulama gerektirir; &#x60;NONE&#x60; doğrulama kapalıyken de kullanılabilir. Geçerli doğrulama politikası hizmette açık değilse 503 &#x60;DOCUMENT_VERIFICATION_DISABLED&#x60; döner; politika sessizce değiştirilmez. Bu durumda seçimi/politikayı veya hizmet kullanılabilirliğini düzeltin; isteği otomatik tekrarlamayın.  Rate limit: 5 istek/dakika (API key başına).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsBulkPostTest() throws ApiException {
        ApiV1DemandsBulkPostRequest apiV1DemandsBulkPostRequest = null;
        UUID xWorkspaceId = null;
        ApiV1DemandsBulkPost200Response response =
        api.apiV1DemandsBulkPost(apiV1DemandsBulkPostRequest, xWorkspaceId);

        // TODO: test validations
    }

    /**
     * Zarfı imzaya gönder (yayınla + davet)
     *
     * Sözleşmeyi imzaya gönderir: kredi mutabakatı yapar, &#x60;DRAFT&#x60; ise sözleşmeyi &#x60;PENDING&#x60;&#39;e alır ve tarafları imza daveti (SMS/e-posta/ WhatsApp) ile bilgilendirir.  **Onaylayan:** Sözleşmede Onaylayan varsa bu uç önce yalnızca onay bekleyen onaylayanları davet eder; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir. Bir onaylayan reddettiyse bu uç kimseye davet göndermez; onay vermiş onaylayan yeniden davet edilmez.  🔴 **Bu uçta yukarıdaki &#x60;/documents*&#x60; ailesinin bayrak kapısı (&#x60;ENVELOPE_DECISION_ENFORCE&#x60;) YOKTUR** (bilinçli): gönderim tek-belgeli zarflarda da anlamlıdır; o bayrak yalnız çok-belgeli zarf YARATIMINI kapatan bir anahtardır.  **İki aşamalı akış örneği:** bir sözleşme önce sessizce hazırlanabilir: &#x60;dispatch_notifications: false&#x60; ile oluşturulur, ardından &#x60;POST .../documents&#x60; / &#x60;POST .../documents/upload&#x60; ile belgeler eklenir (bu iki uç kimseye bildirim GÖNDERMEZ; &#x60;send_invitations&#x60; gibi bir parametreleri bile yoktur): çağıran hazır olduğunda TEK bu uçla yayına alıp davetleri gönderir. **Bu uç çağrılana kadar** birden çok belgeli bir zarfın oluşturma yanıtındaki &#x60;signing_url&#x60;&#39;leri ÇALIŞMAZ (imzacı için 410; &#x60;POST .../parties/{partyId}/resend&#x60; ve &#x60;POST .../reminders&#x60; için 409 &#x60;ENVELOPE_NOT_DISPATCHED&#x60; döner); belge uçları (&#x60;/documents*&#x60;) ise gönderim beklemeden kullanılabilir.  **Kredi:** tek tahsilat noktası burasıdır (&#x60;reconcileDemandSigningCost&#x60;). Belge CRUD/yükleme uçları kredi düşmez. Mutabakat **idempotent**tir: sözleşme zaten yayınlanmışsa (&#x60;dispatched: false&#x60; döner) fark 0 olduğu için tekrar tahsilat YAPILMAZ, ama son gönderimden 30 saniye sonra gelen istekte davet fazı yine çalışır (bkz. &#x60;v1ResendRateLimiter&#x60;, &#x60;/parties/{partyId}/resend&#x60; ile AYNI dakika-bazlı freni paylaşır).  **Tekrarlanan istek:** aynı sözleşmeye 30 saniye içinde gelen ikinci gönderim isteği yeni davet üretmez. Eşzamanlı iki istekte davet yalnız birinden gider; bu durumda yanıtlardan biri &#x60;dispatched: true&#x60; ile birlikte &#x60;invitations.sent: 0&#x60; dönebilir. Bu yanıtta &#x60;invitations.suppressed: true&#x60; olur; davetler diğer istekte gönderilir.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDispatchPostTest() throws ApiException {
        UUID demandId = null;
        ApiV1DemandsDemandIdDispatchPostRequest apiV1DemandsDemandIdDispatchPostRequest = null;
        ApiV1DemandsDemandIdDispatchPost200Response response =
        api.apiV1DemandsDemandIdDispatchPost(demandId, apiV1DemandsDemandIdDispatchPostRequest);

        // TODO: test validations
    }

    /**
     * Belgeye imzacı ata (tam-küme replace)
     *
     * Belgeye atanmış imzacı kümesini **tam olarak** &#x60;party_ids&#x60; ile değiştirir (eski atamalar silinir, yenileri yazılır). &#x60;party_ids&#x60; boş olamaz ve sözleşmenin kendi taraflarına ait olmak zorundadır (400 &#x60;INVALID_PARTY_ID&#x60;: çapraz-sözleşme id kabul edilmez).  Zaten karar vermiş (onaylamış/reddetmiş) bir imzacının ataması kaldırılamaz (400 &#x60;ASSIGNMENT_HAS_DECISION&#x60;).  Açık rıza (&#x60;KVKK_CONSENT&#x60;) belgesi yalnız bir imzacıya atanabilir (400 &#x60;CONSENT_SINGLE_PARTY&#x60;): her imzacının rızasını ayrı bir belgeyle alın, böylece imzacılar birbirinin kararını görmez.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutTest() throws ApiException {
        UUID demandId = null;
        UUID docId = null;
        ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest = null;
        ApiV1DemandsDemandIdDocumentsPost201Response response =
        api.apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest);

        // TODO: test validations
    }

    /**
     * Belgeyi zarftan sil
     *
     * Belgeyi (sayfaları + içerikleriyle birlikte) siler; kalan belgeler 1..N&#39;e yeniden sıralanır. **Zarftaki son belge silinemez** (400 &#x60;CANNOT_DELETE_LAST_DOCUMENT&#x60;): zarf hiç boş kalamaz.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsDocIdDeleteTest() throws ApiException {
        UUID demandId = null;
        UUID docId = null;
        ApiV1TemplatesIdDelete200Response response =
        api.apiV1DemandsDemandIdDocumentsDocIdDelete(demandId, docId);

        // TODO: test validations
    }

    /**
     * Belge metadata güncelle
     *
     * Belgenin yalnız metadata alanlarını (title/doc_kind/is_required/ signature_required) günceller: **kısmi güncelleme**: gövdede gönderilmeyen alanlar değişmez. İmzacı ataması AYRI bir uçtur (&#x60;PUT .../assignments&#x60;).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsDocIdPatchTest() throws ApiException {
        UUID demandId = null;
        UUID docId = null;
        ApiV1DemandsDemandIdDocumentsDocIdPatchRequest apiV1DemandsDemandIdDocumentsDocIdPatchRequest = null;
        ApiV1DemandsDemandIdDocumentsPost201Response response =
        api.apiV1DemandsDemandIdDocumentsDocIdPatch(demandId, docId, apiV1DemandsDemandIdDocumentsDocIdPatchRequest);

        // TODO: test validations
    }

    /**
     * Zarf belge listesi
     *
     * Çok-belgeli imza zarfının belge listesini döner.  🔴 Bu uç ve aşağıdaki tüm &#x60;/documents*&#x60; + &#x60;/documents/{docId}*&#x60; + &#x60;/documents/{docId}/assignments&#x60; uçları &#x60;ENVELOPE_DECISION_ENFORCE&#x60; bayrağı **arkasındadır**; bayrak kapalıyken **409 &#x60;ENVELOPE_MULTI_DOC_DISABLED&#x60;** döner. Bu, dashboard&#39;un davranışından BİLEREK daha katıdır: dashboard yalnız yazma uçlarını kapatır, burada okuma da kapalıdır: kademeli açılış tamamlanmadan dış API çağıranına kararsız/tek-belgeye-indirgenmiş bir zarf durumu hiç gösterilmez.  Belge uçları **kredi düşmez**; tahsilat yalnızca &#x60;POST /demands/{demandId}/dispatch&#x60; çağrıldığında yapılır.  Varsayılan yanıt daraltılmış özet şeklidir. &#x60;?view&#x3D;wizard&#x60; verilirse tam şekil döner (&#x60;EnvelopeDocument&#x60; şemasındaki alan notlarına bakın).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsGetTest() throws ApiException {
        UUID demandId = null;
        String view = null;
        ApiV1DemandsDemandIdDocumentsGet200Response response =
        api.apiV1DemandsDemandIdDocumentsGet(demandId, view);

        // TODO: test validations
    }

    /**
     * Zarftaki belgelerin sırasını değiştir
     *
     * Zarftaki TÜM belgelerin sırasını tek istekte yeniden atar. &#x60;document_ids&#x60; zarftaki **mevcut belge kümesiyle birebir aynı** (aynı eleman sayısı, farklı sıra) olmak zorundadır: eksik/fazla/yabancı id **400 &#x60;ORDER_SET_MISMATCH&#x60;** döner.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsOrderPutTest() throws ApiException {
        UUID demandId = null;
        ApiV1DemandsDemandIdDocumentsOrderPutRequest apiV1DemandsDemandIdDocumentsOrderPutRequest = null;
        ApiV1DemandsDemandIdDocumentsGet200Response response =
        api.apiV1DemandsDemandIdDocumentsOrderPut(demandId, apiV1DemandsDemandIdDocumentsOrderPutRequest);

        // TODO: test validations
    }

    /**
     * Zarfa metadata-only belge ekle
     *
     * Zarfa dosyasız (yalnız metadata) yeni bir belge satırı ekler; sıra numarası otomatik atanır (mevcut belge sayısı + 1). Dosyalı yükleme AYRI bir uçtur: &#x60;POST /demands/{demandId}/documents/upload&#x60;.  Belge uçları kredi düşmez; tahsilat &#x60;POST /dispatch&#x60;&#39;te yapılır.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsPostTest() throws ApiException {
        UUID demandId = null;
        ApiV1DemandsDemandIdDocumentsPostRequest apiV1DemandsDemandIdDocumentsPostRequest = null;
        ApiV1DemandsDemandIdDocumentsPost201Response response =
        api.apiV1DemandsDemandIdDocumentsPost(demandId, apiV1DemandsDemandIdDocumentsPostRequest);

        // TODO: test validations
    }

    /**
     * Zarfa dosya yükle (belge başına tek dosya)
     *
     * Zarfa **belge başına tek dosya** yükler. Aynı sözleşmeye birden çok belge eklemek için bu uç birden çok kez çağrılır: tek istekte N belge YASAKTIR.  &#x60;idempotency_key&#x60; **zorunludur** (gövde alanı; &#x60;Idempotency-Key&#x60; HEADER&#39;ı ile KARIŞTIRILMAZ, ayrı bir mekanizmadır). Aynı &#x60;(demandId, idempotency_key)&#x60; çifti ile tekrar çağrı **409 &#x60;IDEMPOTENT_REPLAY&#x60;** döner ve **yeni belge YARATILMAZ**; yanıt gövdesinde daha önce yüklenen belgenin DTO&#39;su döner.  Belge uçları kredi düşmez; tahsilat &#x60;POST /dispatch&#x60;&#39;te yapılır.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsDemandIdDocumentsUploadPostTest() throws ApiException {
        UUID demandId = null;
        File _file = null;
        String idempotencyKey = null;
        String title = null;
        String docKind = null;
        String isRequired = null;
        ApiV1DemandsDemandIdDocumentsPost201Response response =
        api.apiV1DemandsDemandIdDocumentsUploadPost(demandId, _file, idempotencyKey, title, docKind, isRequired);

        // TODO: test validations
    }

    /**
     * Sözleşme listesi (counts-only, PII&#39;siz)
     *
     * Workspace + rol farkındalıklı sözleşme listesi. KVKK veri minimizasyonu: yalnızca sözleşme başlığı/durumu + imzacı SAYILARI döner (&#x60;parties_total&#x60;, &#x60;parties_signed&#x60;). Taraf adı/e-posta/telefon ve ham IP/cihaz/TC/konum HİÇ döndürülmez: taraf detayı için &#x60;GET /demands/{id}&#x60;.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsGetTest() throws ApiException {
        String status = null;
        String q = null;
        LocalDate from = null;
        LocalDate to = null;
        UUID templateId = null;
        String externalRef = null;
        Integer page = null;
        Integer limit = null;
        String sort = null;
        String archived = null;
        ApiV1DemandsGet200Response response =
        api.apiV1DemandsGet(status, q, from, to, templateId, externalRef, page, limit, sort, archived);

        // TODO: test validations
    }

    /**
     * Sözleşmeyi arşivle
     *
     * Arşiv sözleşmenin &#x60;status&#x60;&#39;unu DEĞİŞTİRMEZ; yalnız &#x60;archived_at&#x60; damgası ekler ve arşivlenen sözleşmeyi salt-okunur yapar (&#x60;PATCH .../term&#x60; gibi mutasyonlar 409 &#x60;DEMAND_ARCHIVED&#x60; ile reddedilir; &#x60;GET&#x60; uçları etkilenmez). Yalnız tamamlanmış, iptal edilmiş veya süresi dolmuş sözleşmeler arşivlenebilir. Arşivlemede sözleşmeye bağlı açık belge talepleri kapanır: yükleme bekleyen ve karar bekleyen talepler iptal edilir, bağlantıları geçersizleşir. Yüklenmiş belgeler ve kimlik belgesi kopyaları silinmez, saklama süreleri değişmez. Arşivden çıkarmak talepleri yeniden açmaz. Zaten arşivliyse idempotent (200, mevcut &#x60;archived_at&#x60; ile).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdArchivePostTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdArchivePost200Response response =
        api.apiV1DemandsIdArchivePost(id);

        // TODO: test validations
    }

    /**
     * Belge-özgü imzalı PDF (çok-belgeli zarf)
     *
     * Çok-belgeli zarfta TEK bir belgenin imzalı PDF&#39;ini indirir. Zarf-geneli &#x60;/demands/{id}/pdf&#x60; ucunun belge-kırılımlı ikizidir; scope ve ownership kapıları birebir aynıdır, belge aidiyeti ayrıca sözleşmeye AND&#39;lenir (başka zarfın belgesi istenirse 404).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdBelgeDocumentIdPdfGetTest() throws ApiException {
        UUID id = null;
        UUID documentId = null;
        File response =
        api.apiV1DemandsIdBelgeDocumentIdPdfGet(id, documentId);

        // TODO: test validations
    }

    /**
     * Sözleşme iptal (void)
     *
     * Bekleyen bir sözleşmeyi iptal eder (status&#x3D;CANCELLED). Tamamlanmış (409) veya zaten iptal edilmiş (409) sözleşme iptal edilemez. Bekleyen hatırlatmalar iptal edilir. Koşullar sağlanırsa, imza bekleyen ve toplu olmayan sözleşmede gönderimde düşülen kredi iade edilir: hiçbir taraf imzalamamış ya da onaylamamış olmalı ve bekleyen bir mobil imza isteği bulunmamalıdır. Tamamlanmış ücretli doğrulama adımlarının kredisi iadeden düşülür.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdCancelPostTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdCancelPostRequest apiV1DemandsIdCancelPostRequest = null;
        ApiV1DemandsIdCancelPost200Response response =
        api.apiV1DemandsIdCancelPost(id, apiV1DemandsIdCancelPostRequest);

        // TODO: test validations
    }

    /**
     * Tamamlanma sertifikası (PAdES B-T)
     *
     * Sözleşmenin tamamlanma/denetim sertifikasını (imza denetim izi + zaman damgası özeti, PAdES B-T mühürlü) PDF olarak döner. Yalnızca COMPLETED sözleşmeler için üretilir (aksi 409).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdCertificateGetTest() throws ApiException {
        UUID id = null;
        String lang = null;
        File response =
        api.apiV1DemandsIdCertificateGet(id, lang);

        // TODO: test validations
    }

    /**
     * Sözleşme sil (yalnızca tamamlanmamış)
     *
     * Tamamlanmamış sözleşmeyi ve ilişkili tüm verilerini siler. Sözleşmeye bağlı belge talepleri, bağlantıları, taraflardan toplanan belgeler ve kimlik belgesi kopyaları da silinir; bu işlem geri alınamaz. 🔴 Tamamlanmış (COMPLETED) sözleşme API&#39;den SİLİNEMEZ (imzalı belge + denetim izi kaybı geri alınamaz) → 409 &#x60;DEMAND_COMPLETED&#x60;. Arşivlenmiş sözleşme de silinemez → 409 &#x60;DEMAND_ARCHIVED&#x60;; önce &#x60;POST /api/v1/demands/{id}/unarchive&#x60; ile arşivden çıkarın. Koşullar sağlanırsa, imza bekleyen ve toplu olmayan sözleşme silindiğinde gönderimde düşülen kredi iade edilir: hiçbir taraf imzalamamış ya da onaylamamış olmalı ve bekleyen bir mobil imza isteği bulunmamalıdır. Tamamlanmış ücretli doğrulama adımlarının kredisi iadeden düşülür.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdDeleteTest() throws ApiException {
        UUID id = null;
        ApiV1TemplatesIdDelete200Response response =
        api.apiV1DemandsIdDelete(id);

        // TODO: test validations
    }

    /**
     * Gömülü imza oturumu başlat (embed token mint)
     *
     * Belirtilen sözleşmedeki bir taraf için kısa ömürlü, tek kullanımlık gömülü imza token&#39;ı üretir. Dönen &#x60;embed_url&#x60; bir &#x60;&lt;iframe&gt;&#x60; içine yerleştirilerek tarafın kendi uygulamanız içinden imzalaması sağlanır.  **İmza sınıfı:** Bu akışla atılan dijital imza, 5070 sayılı Elektronik İmza Kanunu m.3 anlamında elektronik imzadır; güvenli elektronik imza değildir ve AB hukuku bakımından gelişmiş veya nitelikli imza olarak sunulmaz. Telefon doğrulaması, T.C. kimlik numarası kontrolü veya biyometrik adımlar gibi ek doğrulamalar imzanın delil değerini güçlendirir; imzayı gelişmiş ya da güvenli elektronik imzaya dönüştürmez. Güvenli elektronik imza gerekiyorsa bu akış yerine nitelikli elektronik sertifika ile imzalama akışını kullanın.  **Token özellikleri:** - Tek kullanımlık: imza sayfası açıldığında token tüketilir. - Kısa ömürlü: &#x60;expires_at&#x60; alanında belirtilen sürede geçersiz olur. - &#x60;embed_allowed_origins&#x60; kısıtı: API anahtarına tanımlanmış   izin verilen origin&#39;ler dışından &#x60;&lt;iframe&gt;&#x60; açılamaz (409 döner).  **Güvenlik katmanları:** - B1: Sözleşme sahiplik kontrolü (workspace-aware IDOR koruması) - B3: Çapraz sözleşme taraf IDOR koruması (party.demand_id doğrulaması) - K:  Taraf-eylem kapısı (zaten imzalamış veya reddetmiş tarafa token üretilmez)  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla yalnızca çağıran organizasyonun sözleşmelerine erişilebilir; başka workspace&#39;in sözleşmesi için 404 döner (IDOR koruması). Kurum çalışma alanında sözleşme düzenleme ile aynı rol kuralı geçerlidir: OWNER ve ADMIN kurumun tüm sözleşmeleri için, MEMBER yalnız kendi oluşturduğu sözleşmeler için oturum alır. Erişim yoksa 404 döner.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdEmbedSessionPostTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdEmbedSessionPostRequest apiV1DemandsIdEmbedSessionPostRequest = null;
        ApiV1DemandsIdEmbedSessionPost200Response response =
        api.apiV1DemandsIdEmbedSessionPost(id, apiV1DemandsIdEmbedSessionPostRequest);

        // TODO: test validations
    }

    /**
     * Sözleşme takip numarasını güncelle
     *
     * Sözleşmenin takip numarasını (&#x60;external_ref&#x60;) değiştirir; &#x60;null&#x60; ya da boş dize göndermek numarayı temizler. Gövde yalnız &#x60;external_ref&#x60; anahtarını içerir; başka anahtar gönderilirse &#x60;400 EXTERNAL_REF_INVALID&#x60;.  Tamamlanmış, iptal edilmiş veya arşivlenmiş sözleşmede de güncellenebilir; belge içeriğini, imzaları ve imzalı PDF&#39;i değiştirmez. Aynı değer yeniden gönderilirse istek değişiklik yapmadan başarılı döner.  Erişim, sözleşme detayıyla aynı rol kuralını izler: OWNER ve ADMIN kurumun tüm sözleşmelerini, MEMBER yalnız kendi oluşturduğu sözleşmeleri günceller. Erişim yoksa 404 döner.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdExternalRefPatchTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdExternalRefPatchRequest apiV1DemandsIdExternalRefPatchRequest = null;
        ApiV1DemandsIdExternalRefPatch200Response response =
        api.apiV1DemandsIdExternalRefPatch(id, apiV1DemandsIdExternalRefPatchRequest);

        // TODO: test validations
    }

    /**
     * Sözleşme durumu + imza ilerlemesi
     *
     * Kurum çalışma alanında erişim, sözleşme listesi ile aynı rol kuralını izler: OWNER ve ADMIN kurumun tüm sözleşmelerini, MEMBER yalnız kendi oluşturduğu sözleşmeleri görür. Erişim yoksa 404 döner.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdGetTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdGet200Response response =
        api.apiV1DemandsIdGet(id);

        // TODO: test validations
    }

    /**
     * Kaşe alanını doldur (kısmi güncelleme)
     *
     * Sözleşmedeki var olan TEK bir kaşe alanını yapılandırılmış veriyle doldurur. &#x60;POST /api/v1/demands/{id}/items&#x60; tüm alanları yeniden yazar; bu uç ise yalnız belirtilen kaşeye dokunur, diğer alanlar değişmez.  Kaşe alanının kimliği (&#x60;itemId&#x60;) &#x60;GET /api/v1/demands/{id}&#x60; yanıtındaki &#x60;stamp_items[].item_id&#x60; alanından alınır.  ### Kısmi güncelleme kuralları  - &#x60;stamp_data&#x60; içinde gönderilen alan yazılır (baştaki/sondaki boşluk kırpılır). - &#x60;null&#x60; veya boş string gönderilen alan kaldırılır. - Gönderilmeyen alan olduğu gibi korunur. - Bilinmeyen alan veya string olmayan değer &#x60;400 INVALID_STAMP_DATA&#x60; döner.  ### Kaşe kaynağına göre davranış  - &#x60;FILLER_PROVIDES&#x60;: veri imzalayanın kaşesine önceden doldurulur;   zorunlu kaşe bu veriyle karşılanmış sayılır. İmzalayan imza   sayfasında bu değeri görür ve imzalamadan önce düzenleyebilir;   düzenlerse onun verisi kaydedilir. Kayıtta verinin gönderen   tarafından mı imzalayan tarafından mı girildiği ayrıca tutulur. - &#x60;INLINE&#x60;: kaşe verisi güncellenir. - &#x60;FROM_SAVED&#x60;: veri artık kayıtlı kaşeyle aynı olmadığı için kaşe   &#x60;INLINE&#x60; olur. Görsel kaşe (logo) varsa korunur ve belgede logo gösterilir.  ### Durum kontrolü  Yalnız &#x60;DRAFT&#x60; ve &#x60;PENDING&#x60; sözleşmeler güncellenebilir. Taraflardan biri imzaladıysa veya bir belge için karar verdiyse kaşe değiştirilemez.  ### Erişim  Kurum çalışma alanında OWNER ve ADMIN kurumun tüm sözleşmelerinde, MEMBER yalnız kendi oluşturduğu sözleşmelerde kaşe doldurabilir. Erişim yoksa &#x60;404 DEMAND_NOT_FOUND&#x60; döner.  ### Örnek  &#x60;&#x60;&#x60;bash curl -X PATCH https://api-prd.imzala.org/api/v1/demands/$DEMAND_ID/items/$STAMP_ITEM_ID/stamp \\   -H \&quot;X-API-Key: imz_...\&quot; \\   -H \&quot;Content-Type: application/json\&quot; \\   -d &#39;{     \&quot;stamp_data\&quot;: {       \&quot;companyName\&quot;: \&quot;Örnek Ltd.\&quot;,       \&quot;taxNumber\&quot;: \&quot;1234567890\&quot;,       \&quot;taxOffice\&quot;: \&quot;Kadıköy\&quot;,       \&quot;companyPhone\&quot;: \&quot;+905551112233\&quot;     }   }&#39; &#x60;&#x60;&#x60;
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdItemsItemIdStampPatchTest() throws ApiException {
        UUID id = null;
        Integer itemId = null;
        PatchStampItemRequest patchStampItemRequest = null;
        PatchStampItemResponse response =
        api.apiV1DemandsIdItemsItemIdStampPatch(id, itemId, patchStampItemRequest);

        // TODO: test validations
    }

    /**
     * Sözleşmeye alan yerleştir (replace)
     *
     * Sözleşmenin sayfalarına imza ve form alanlarını koordinatlarıyla yerleştirir. Tipik kullanım: &#x60;POST /api/v1/demands/upload&#x60; ile demand yarat (&#x60;dispatch_notifications&#x3D;false&#x60; ile auto-dispatch&#39;i ertele) → bu endpoint ile alanları yerleştir → dashboard üzerinden ya da &#x60;POST /api/v1/demands/{id}/reminders&#x60; ile gönderim başlat.  ### Replace mode  Endpoint **replace** semantiği taşır: - &#x60;page_ids&#x60; **omitted** → demand&#39;in TÜM mevcut item&#39;ları silinir,   body&#39;dekiler yaratılır (full replace). - &#x60;page_ids: [N, M, ...]&#x60; → sadece bu sayfaların item&#39;ları silinir,   diğer sayfalardaki item&#39;lar korunur. Body&#39;deki &#x60;items[].page_id&#x60;   değerleri &#x60;page_ids&#x60; listesinde olmalıdır.  ### Item type&#39;ları  | &#x60;item_type&#x60; | &#x60;party_id&#x60; zorunlu? | &#x60;config&#x60; örneği | |-------------|---------------------|-----------------| | &#x60;signature&#x60; | ✅ | (yok) veya &#x60;{ requireFirstSignatureOtp: true }&#x60; | | &#x60;text&#x60; | ❌ | &#x60;{ default_content }&#x60; | | &#x60;dynamic_text&#x60; | ✅ | &#x60;{ defaultSource: \&quot;{{signer.full_name}}\&quot; }&#x60; | | &#x60;cells&#x60; | ✅ | &#x60;{ cellCount: 11, defaultSource: \&quot;{{signer.government_id}}\&quot; }&#x60; | | &#x60;date&#x60; | ✅ | &#x60;{ defaultSource, defaultValue }&#x60; | | &#x60;dropdown&#x60; | ✅ | &#x60;{ options: [{label,value}], defaultValue }&#x60; | | &#x60;checkbox&#x60; | ✅ | &#x60;{ checkedByDefault: false }&#x60; | | &#x60;radio&#x60; | ✅ | &#x60;{ options: [{label,value}], defaultValue }&#x60; | | &#x60;stamp&#x60; | Yalnız &#x60;source: FILLER_PROVIDES&#x60; ise (zorunlu kaşede şart) | &#x60;{ source: \&quot;INLINE\&quot;, stampData: { companyName: \&quot;Örnek Ltd.\&quot;, taxNumber: \&quot;1234567890\&quot; } }&#x60; |  ### Kaşe (&#x60;stamp&#x60;) alanı  - &#x60;config.source&#x60;: &#x60;INLINE&#x60; (varsayılan, kaşe verisi gönderenden gelir),   &#x60;FROM_SAVED&#x60; (kayıtlı kaşeden kopya) veya &#x60;FILLER_PROVIDES&#x60; (kaşeyi   &#x60;party_id&#x60; ile belirtilen imzalayan doldurur). - &#x60;config.stampData&#x60;: yapılandırılmış kaşe verisi. İzinli alanlar:   &#x60;companyName&#x60;, &#x60;personalName&#x60;, &#x60;address&#x60;, &#x60;companyAddress&#x60;,   &#x60;personalAddress&#x60;, &#x60;taxNumber&#x60;, &#x60;taxOffice&#x60;, &#x60;idNumber&#x60;, &#x60;phone&#x60;,   &#x60;companyPhone&#x60;, &#x60;personalPhone&#x60;, &#x60;email&#x60; (hepsi string). Bilinmeyen alan   veya string olmayan değer &#x60;400 INVALID_STAMP_DATA&#x60; döner. Eski   dokümandaki data URL string biçimi geriye dönük uyum için hâlâ kabul   edilir, ancak belgede kaşe olarak çizilmez; yapılandırılmış nesneyi kullanın. - &#x60;config.isRequired: true&#x60; yalnız &#x60;FILLER_PROVIDES&#x60; kaşede anlamlıdır:   imzalayan kaşeyi doldurmadan imzalayamaz. Zorunlu kaşenin &#x60;party_id&#x60;&#39;si   olmak zorundadır; çok belgeli zarfta taraf, kaşenin bulunduğu belgeye   atanmış olmalıdır. - Var olan tek bir kaşeyi diğer alanlara dokunmadan doldurmak için bu   uç yerine &#x60;PATCH /api/v1/demands/{id}/items/{itemId}/stamp&#x60; kullanın.  ### Sistem değişkenleri (dynamic_text/cells/date &#x60;config.defaultSource&#x60;)  &#x60;{{signer.first_name}}&#x60;, &#x60;{{signer.last_name}}&#x60;, &#x60;{{signer.full_name}}&#x60;, &#x60;{{signer.email}}&#x60;, &#x60;{{signer.phone}}&#x60;, &#x60;{{signer.government_id}}&#x60;, &#x60;{{signer.birth_date}}&#x60;, &#x60;{{signer.sign_date}}&#x60;, &#x60;{{signer.company_name}}&#x60;, &#x60;{{signer.tax_number}}&#x60;, &#x60;{{signer.tax_office}}&#x60;, &#x60;{{signer.company_address}}&#x60;, &#x60;{{signer.company_district}}&#x60;, &#x60;{{signer.company_city}}&#x60;, &#x60;{{contract.title}}&#x60;, &#x60;{{sender.full_name}}&#x60;, &#x60;{{current.date}}&#x60;, &#x60;{{current.datetime}}&#x60;.  ### Workspace izolasyonu  X-API-Key middleware demand&#39;i workspace&#39;e göre filtreler; başka workspace&#39;in demand&#39;ine item ekleyemezsiniz (404 döner). Kurum çalışma alanında OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere alan yerleştirebilir. Erişim yoksa 404 döner.  ### Status kontrolü  Sadece &#x60;PENDING&#x60; demand edit edilebilir. &#x60;COMPLETED&#x60;, &#x60;EXPIRED&#x60;, &#x60;REJECTED&#x60; için 403.  ### Örnek  &#x60;&#x60;&#x60;bash curl -X POST https://api-prd.imzala.org/api/v1/demands/$DEMAND_ID/items \\   -H \&quot;X-API-Key: imz_...\&quot; \\   -H \&quot;Content-Type: application/json\&quot; \\   -d &#39;{     \&quot;items\&quot;: [       {         \&quot;page_id\&quot;: 12345,         \&quot;party_id\&quot;: \&quot;f47ac10b-58cc-4372-a567-0e02b2c3d479\&quot;,         \&quot;item_type\&quot;: \&quot;signature\&quot;,         \&quot;position_x\&quot;: 0.5, \&quot;position_y\&quot;: 0.85,         \&quot;width\&quot;: 0.2, \&quot;height\&quot;: 0.05,         \&quot;is_required\&quot;: true       },       {         \&quot;page_id\&quot;: 12345,         \&quot;party_id\&quot;: \&quot;f47ac10b-58cc-4372-a567-0e02b2c3d479\&quot;,         \&quot;item_type\&quot;: \&quot;cells\&quot;,         \&quot;position_x\&quot;: 0.1, \&quot;position_y\&quot;: 0.5,         \&quot;width\&quot;: 0.4, \&quot;height\&quot;: 0.04,         \&quot;slug\&quot;: \&quot;tc\&quot;,         \&quot;config\&quot;: { \&quot;cellCount\&quot;: 11, \&quot;defaultSource\&quot;: \&quot;{{signer.government_id}}\&quot; }       }     ]   }&#39; &#x60;&#x60;&#x60;
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdItemsPostTest() throws ApiException {
        UUID id = null;
        UpsertItemsRequest upsertItemsRequest = null;
        UpsertItemsResponse response =
        api.apiV1DemandsIdItemsPost(id, upsertItemsRequest);

        // TODO: test validations
    }

    /**
     * Tekil tarafa imza davetini tekrar gönder
     *
     * Belirtilen tarafa imza davetini (SMS/e-posta/WhatsApp, sözleşme ayarına göre) tekrar gönderir. İmzalamış/reddetmiş tarafa, onayını vermiş onaylayana, açık düzeltme talebi olan tarafa veya sıralı imzada sırası gelmemiş tarafa gönderilemez (409). Sıralı imzada onaylayanın onayı o adımı tamamlar; sıra bir sonraki tarafa geçer.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdPartiesPartyIdResendPostTest() throws ApiException {
        UUID id = null;
        UUID partyId = null;
        ApiV1DemandsIdPartiesPartyIdResendPost200Response response =
        api.apiV1DemandsIdPartiesPartyIdResendPost(id, partyId);

        // TODO: test validations
    }

    /**
     * İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme)
     *
     * Tamamlanmış sözleşmenin imzalı PDF&#39;ini indirir. Public &#x60;/sonuc/{id}/pdf&#x60;&#39;in aksine API key ownership&#39;i zorunludur.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdPdfGetTest() throws ApiException {
        UUID id = null;
        File response =
        api.apiV1DemandsIdPdfGet(id);

        // TODO: test validations
    }

    /**
     * Sözleşme süre/yenileme takibini güncelle
     *
     * Kısmi güncelleme: yalnız gövdede gönderilen &#x60;ContractTermInput&#x60; anahtarları değiştirilir; bir anahtarı &#x60;null&#x60; göndermek o alanı temizler. Dashboard&#39;daki sözleşme detay sayfasıyla AYNI çekirdek kuralı uygular.  Bitişi etkileyen bir alan (&#x60;term_start_mode&#x60;, &#x60;term_start_date&#x60;, &#x60;term_duration_months&#x60;, &#x60;term_fixed_end_date&#x60;) kayıttakinden farklı bir DEĞERLE gönderilirse &#x60;term_end_date&#x60; bilinen başlangıçtan yeniden hesaplanır; aynı değerle gelen alan no-op&#39;tur (otomatik olarak ileri alınmış bitiş korunur).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdTermPatchTest() throws ApiException {
        UUID id = null;
        ContractTermInput contractTermInput = null;
        ApiV1DemandsIdTermPatch200Response response =
        api.apiV1DemandsIdTermPatch(id, contractTermInput);

        // TODO: test validations
    }

    /**
     * İmza denetim izi (maskeli)
     *
     * Sözleşmenin imza denetim izini (görüntüleme/imza/red olayları) döner. KVKK: IP &#x60;ip_masked&#x60; (son oktet maskeli), actor e-postası maskeli; ham IP/cihaz asla döndürülmez.  &#x60;event_type&#x60; değerleri: &#x60;CREATED&#x60;, &#x60;SENT&#x60;, &#x60;VIEWED&#x60;, &#x60;FIELDS_FILLED&#x60;, &#x60;COMMENT_ADDED&#x60;, &#x60;SIGNED&#x60;, &#x60;APPROVED&#x60;, &#x60;REJECTED&#x60;, &#x60;TIMESTAMPED&#x60;, &#x60;COMPLETED&#x60;, &#x60;OTP_SENT&#x60; (SMS doğrulama kodu gönderildi), &#x60;OTP_VERIFIED&#x60; (SMS doğrulama kodu doğrulandı), &#x60;OTP_LOCKED&#x60; (deneme sınırı doldu), &#x60;MOBILE_SIGNATURE_CAPTURED&#x60; (imza QR kod ile telefonda çizildi; bu olayın &#x60;ip_masked&#x60; ve &#x60;device_label&#x60; alanları telefona aittir), &#x60;REAPPROVAL_REQUIRED&#x60; (gönderen açık bir değişiklik talebi sırasında sözleşme içeriğini güncelledi, önceki onaylar sıfırlandı ve onaylayanların yeniden onay vermesi gerekiyor), &#x60;DOCUMENT_REVIEW&#x60; (belge kontrolcüsü taraf, diğer bir tarafın yüklediği belgeyi açtı ya da kabul/ret kararı verdi; ya da gönderen bir tarafın belge kontrolcüsü ayarını açtı veya kapattı), &#x60;DOCUMENT_UPLOADED&#x60; (taraf istenen bir belgeyi yükledi ya da kurum tarafın belgelerine belge ekledi), &#x60;DOCUMENT_REMOVED&#x60; (kurum, tarafın belgelerine kendi eklediği bir belgeyi kaldırdı), &#x60;DOCUMENT_APPROVED&#x60; (tarafın yüklediği belge kabul edildi), &#x60;DOCUMENT_REJECTED&#x60; (tarafın yüklediği belge kabul edilmedi), &#x60;DOCUMENT_NOTICE_SENT&#x60; (belge kararı bildirimi tarafa SMS ya da e-posta ile gönderildi; gönderim, sağlayıcıya iletildiğini gösterir, teslim edildiğini göstermez), &#x60;REJECTION_REOPENED&#x60; (gönderen kurum, tarafın reddettiği sözleşmeyi aynı metinle yeniden imzasına gönderdi; önceki &#x60;REJECTED&#x60; olayı yerinde kalır), &#x60;SIGNING_ATTEMPT_REJECTED&#x60; (tarafın imza denemesi imza yöntemi kontrolünde reddedildi ve imza kaydedilmedi; ör. kullanılan imza yöntemi sözleşmede izinli değil ya da telefonda çizilen imza doğrulanamadı. Sözleşme &#x60;PENDING&#x60; kalır, taraf yeniden deneyebilir. Aynı taraf ve aynı neden için 10 dakikada en fazla bir olay yazılır; &#x60;comment_text&#x60; kısa açıklamayı taşır), &#x60;DELIVERY_RULE_CHANGED&#x60; (belgenin tamamlanınca teslim hedeflerine ekleme ya da çıkarma yapıldı; bu özellik henüz genel kullanıma açık değildir, açıldığında bu olay görülebilir). Liste ileride genişleyebilir; tanımadığınız değeri yok saymanız önerilir.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdTimelineGetTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdTimelineGet200Response response =
        api.apiV1DemandsIdTimelineGet(id);

        // TODO: test validations
    }

    /**
     * Sözleşmeyi arşivden çıkar
     *
     * &#x60;archived_at&#x60;&#39;i temizler; sözleşme yeniden mutasyona açılır. Zaten arşivsizse idempotent (200, &#x60;archived_at: null&#x60;).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsIdUnarchivePostTest() throws ApiException {
        UUID id = null;
        ApiV1DemandsIdUnarchivePost200Response response =
        api.apiV1DemandsIdUnarchivePost(id);

        // TODO: test validations
    }

    /**
     * Sözleşme oluştur (şablondan)
     *
     * Belirtilen şablondan yeni bir sözleşme oluşturur, taraf bilgilerini kaydeder, dynamic field&#39;ları &#x60;variables&#x60; payload&#39;undan doldurur ve imzalama URL&#39;lerini döner.  **Onaylayan:** Şablonda Onaylayan olarak işaretlenmiş taraf varsa oluşturma anında yalnızca onay bekleyen onaylayanlar davet edilir; imzacılar tüm onaylayanlar onayladıktan sonra davet edilir, bir onaylayan reddederse imzacılar davet edilmez. Ayrıntı: açıklamadaki \&quot;Onaylayan (onay adımı)\&quot; bölümü.  **Variable resolution:** - Item&#39;ın &#x60;template_party_id&#x60; non-null → &#x60;party_mapping[i].variables&#x60;&#39;ta   o slug var ise oradan uygulanır - Yoksa root &#x60;variables&#x60;&#39;tan fallback - Hiçbiri yoksa item boş kalır (signer manuel doldurabilir,   &#x60;editable: true&#x60; ise)  **Validation:** - &#x60;party_mapping[i].variables&#x60; ve root &#x60;variables&#x60; object olmalı - Variable value&#39;ları &#x60;string | number | boolean | null&#x60; olmalı   (object/array reject) - &#x60;template_party_id&#x60; party_mapping içinde unique olmalı  **Kredi (çok belgeli zarf):** Şablon çok-belgeli bir zarf tanımlıyorsa (her belge farklı imzacı(lar)a atanabilir), imzacı başına kredi o imzacıya ATANMIŞ belge sayısına göre hesaplanır ve belge sayısına göre azalan birim fiyatlı bir indirim uygulanır: 1 belge %0, 2 belge %30, 3 ve üzeri %50 (indirim imzacı başına ayrı hesaplanır ve yukarı yuvarlanır). AB nitelikli zaman damgası (&#x60;eidas_timestamp&#x60;) seçiliyse aynı indirim zarftaki farklı belge sayısına göre toplam üzerinden uygulanır. Tek belgeli şablonlarda tutar eski formülle bayt-aynıdır. Onaylayan rolündeki tarafın kredisi için bkz. \&quot;Onaylayan\&quot;.  **Atamasız imzacı:** &#x60;dispatch_notifications&#x60; &#x60;false&#x60; gönderilmediği sürece, eşlenen bir taraf şablonun hiçbir belgesine atanmamışsa sözleşme HİÇ oluşturulmaz (409 &#x60;PARTY_WITHOUT_DOCUMENTS&#x60;). Bu kontrolü atlamak için &#x60;dispatch_notifications: false&#x60; gönderip belge atamalarını &#x60;PUT .../documents/{docId}/assignments&#x60; ile düzelttikten sonra &#x60;POST .../dispatch&#x60; ile gönderin (o uç aynı kapıyı yeniden uygular).  **Açık rıza belgesi:** Açık rıza (&#x60;KVKK_CONSENT&#x60;) belgesi her imzacının kendi kararı için ayrı bir belgedir. Şablonda böyle bir belge birden çok role atanmışsa, sözleşme oluşturulurken eşlediğiniz her rol için ayrı bir kopya açılır ve her kopya yalnız o imzacıya atanır; imzacılar birbirinin rıza kararını görmez. Kopyanın başlığına rol etiketi eklenir (ör. \&quot;Açık Rıza Beyanı (Başvuran 2)\&quot;), kopyada yalnız o rolün alanları ve role bağlı olmayan alanlar yer alır. Şablon değişmez. Belge bazlı değişkenler (&#x60;document_variables&#x60;) rıza belgesinin tüm kopyalarına uygulanır. Kredi hesabında kopyalar ayrı belge sayılır; imzacı başına belge sayısı değişmez.  Belge Toplama ayarları, açıkça verilen ve tamamen devralınan seçimler oluşturma, kredi işlemleri ve davetlerden önce doğrulanır. Etkin toplama şablonsuzsa 400 &#x60;DOCUMENT_COLLECTION_TEMPLATE_REQUIRED&#x60; döner. Seçili şablonda &#x60;SOURCE_AND_FIELDS&#x60; politikası doğrulama gerektirir; &#x60;NONE&#x60; doğrulama kapalıyken de kullanılabilir. Geçerli doğrulama politikası hizmette açık değilse 503 &#x60;DOCUMENT_VERIFICATION_DISABLED&#x60; döner; politika sessizce değiştirilmez. Bu durumda seçimi/politikayı veya hizmet kullanılabilirliğini düzeltin; isteği otomatik tekrarlamayın.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsPostTest() throws ApiException {
        CreateDemandRequest createDemandRequest = null;
        String idempotencyKey = null;
        ApiV1DemandsPost201Response response =
        api.apiV1DemandsPost(createDemandRequest, idempotencyKey);

        // TODO: test validations
    }

    /**
     * Dosya upload ile sözleşme oluştur (şablonsuz)
     *
     * Multipart/form-data ile doğrudan dosya yükleyerek sözleşme oluşturur (şablon kullanmadan). Tek PDF/DOC/DOCX/ODT/RTF/TXT veya 1-20 görsel (JPG/PNG/HEIC/TIFF/WEBP) kabul eder; görseller sırayla tek PDF&#39;e birleştirilir, office formatları LibreOffice ile PDF&#39;e çevrilir.
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1DemandsUploadPostTest() throws ApiException {
        List<File> files = null;
        String parties = null;
        String idempotencyKey = null;
        String order = null;
        String title = null;
        String description = null;
        UUID fieldTemplateId = null;
        String force = null;
        String externalRef = null;
        String sendInvitations = null;
        String onAnchorMiss = null;
        ApiV1DemandsUploadPost201Response response =
        api.apiV1DemandsUploadPost(files, parties, idempotencyKey, order, title, description, fieldTemplateId, force, externalRef, sendInvitations, onAnchorMiss);

        // TODO: test validations
    }

    /**
     * Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
     *
     * Bir Alan Şablonunun (&#x60;kind: FIELD_LAYOUT&#x60;) yüklediğiniz PDF&#39;e nasıl uygulanacağını, **hiçbir yan etki üretmeden** döner.  🔴 Sözleşme oluşturmaz, kredi düşmez, dosyanızı saklamaz.  ### Neden var  &#x60;POST /api/v1/demands/upload&#x60; + &#x60;field_template_id&#x60; çağrısı, alan yerleşimi çözülemezse 422 döner ve hiçbir şey yaratmaz. Bu uç, o çağrıyı yapmadan önce sonucu görmenizi sağlar: hangi alanların nereye yerleşeceğini, hangi çapaların tutmadığını ve belgenin gönderime uygun olup olmadığını.  API&#39;de insan önizleme ekranı olmadığından, yerleşimin doğruluğunu gönderimden önce kontrol etme imkânı bu uçla sunulur; entegrasyonunuzda bu adımı çalıştırmanız önerilir.  ### Durum kodu semantiği  Çözümlenemeyen bir belge de **200** döner (&#x60;data.resolvable: false&#x60;): kuru koşumun cevabı \&quot;uygulanamaz\&quot;dır, isteğin kendisi başarısız değildir. Belgenin okunamaması (parola korumalı PDF, sayfa tavanı) gerçek bir girdi hatasıdır ve kendi 4xx kodunu döner.  ### Sınırlar  Yalnızca PDF (sihirli bayt doğrulaması), tek dosya, en fazla 90 MB. Bu uç kredi tüketmediği için kullanıcı başına dakikada 5 istekle sınırlıdır (aşımda 429 &#x60;RATE_LIMITED&#x60;).
     *
     * @throws ApiException
     *          if the Api call fails
     */
    @Test
    public void apiV1FieldTemplatesIdPreviewLayoutPostTest() throws ApiException {
        UUID id = null;
        List<File> files = null;
        String onAnchorMiss = null;
        ApiV1FieldTemplatesIdPreviewLayoutPost200Response response =
        api.apiV1FieldTemplatesIdPreviewLayoutPost(id, files, onAnchorMiss);

        // TODO: test validations
    }

}
