/*
 * imzala External API
 * imzala.org dış API'si — şablondan sözleşme oluşturma ve takip.  **Sürüm:** 1.18.10 · **Son güncelleme:** 2026-12-04  ## Auth Tüm istekler `X-API-Key` header'ı gerektirir. API key dashboard üzerinden oluşturulur: **API & Geliştirici** sayfası (https://app.imzala.org/developer) veya **Hesap Ayarları -> API Anahtarları**.  ## Workspace (organizasyon) Organizasyon içinde oluşturulmuş bir API anahtarı kendi organizasyonuna bağlıdır: `X-Workspace-Id` başlığı gönderilmezse anahtarın organizasyonu otomatik uygulanır; gönderilirse anahtarın organizasyonuyla aynı olmalıdır (aksi halde 403 `WORKSPACE_MISMATCH`). Kişisel anahtarlar için bu başlık gerekmez.  ## Multi-Party Variables (parti-bazlı ve ortak field'lar) `POST /api/v1/demands` payload'ında iki tip \"variables\" alanı vardır:  - `party_mapping[i].variables` — **bu partiye ait** field'lar   (örn. Kira sözleşmesinde Kiraya Veren'in `address`, `iban` field'ları) - `variables` (root) — **partilerden bağımsız** field'lar   (örn. `kira_baslangic_tarihi`, `kira_bedeli`)  Resolution sırası: 1. Item'ın template_party_id'si var ve o parti slug'ı göndermişse → uygula 2. Yoksa root `variables`'tan ara → varsa uygula 3. Yoksa atla  Dashboard'daki **API Kullanımı** tab'ı (`/sablonlar/<id>`) hangi field'in hangi gruba gittiğini gösterir. Veya yeni `GET /api/v1/templates/{id}/usage` endpoint'i aynı bilgiyi JSON olarak döner.  ## Sessiz Başarısızlık Yok `POST /api/v1/demands` cevabında `variables_ignored` array'ı, gönderdiğiniz ama şablonda eşleşmeyen slug'ları listeler. Boş olmadığında yazım hatası yapmışsınız demektir — log'ta veya dashboard'da kontrol edin.  ## Onaylayan (onay adımı) Şablonda bir taraf **Onaylayan** olarak işaretlenmişse, o şablondan oluşturulan sözleşmede bu taraf belgeyi imzalamaz, onaylar. Onaylayan içeren sözleşmelerde davetler iki aşamada gönderilir: - Sözleşme oluşturulurken (`POST /api/v1/demands`,   `POST /api/v1/demands/bulk`) ve `POST /api/v1/demands/{demandId}/dispatch`   çağrıldığında önce yalnızca onay bekleyen onaylayanlar davet edilir.   Sıralı sözleşmede (`ordered: true`) onaylayanlar da kendi sıralarıyla   davet edilir. - İmzacılar, tüm onaylayanlar onayladıktan sonra otomatik olarak davet   edilir. - Bir onaylayan sözleşmeyi reddederse imzacılar davet edilmez;   `dispatch` çağrısı da kimseye davet göndermez. - Onay vermiş bir onaylayan `dispatch` ile yeniden davet edilmez.  Onaylayan içermeyen sözleşmelerde davet davranışı değişmez.  **Kredi:** Sözleşmede bilgileri girilmiş en az bir imzacı varsa, taraf listesindeki sıraya göre ilk 3 onaylayan için kredi düşülmez; 4. ve sonraki onaylayanlar için yalnız doğrulama yöntemlerinin kredisi düşülür (imza ve koruma seviyesi kredisi düşülmez). Bilgileri girilmiş imzacı yoksa (boş bırakılan imzacı satırları sayılmaz) onaylayanlar imzacı gibi ücretlendirilir. Kural API ve toplu gönderimle oluşturulan sözleşmelerde de geçerlidir. Doğrulamasını başlatmış ya da tamamlamış bir tarafın iletişim ve kimlik bilgileri ile rolü değiştirilemez ve taraf sözleşmeden çıkarılamaz; yanlış kişiyse sözleşmeyi iptal edip yeniden gönderin. Yeniden gönderim kredi kullanır. Kural, 22 Ekim 2026'daki güncellemeden sonra gönderilen sözleşmelerde uygulanır; daha önce gönderilmiş sözleşmeler eski kurala tabidir. Bu sözleşmelerin tutarı değişmez ve `credits` alanı tahsil edilen tutarı gösterir. Daha önce oluşturulmuş ancak gönderilmemiş taslaklarda onaylayan için ayrılmış kredi gönderimde yeni kurala göre düzeltilir. Yanıtlardaki `credits` alanları ve kredi ön kontrolü aynı kuralla hesaplanır.  ## Takip numarası (`external_ref`) Sözleşmeye kendi sisteminizdeki kayıt numarasını (ör. sipariş no) ekleyebilirsiniz: `POST /demands`, `POST /demands/upload` ve `POST /demands/bulk` (satır başına `rows[i].external_ref`) ile oluştururken ya da sonradan `PATCH /demands/{id}/external-ref` ile. Değer sözleşme detayında, listede ve webhook yüklerinde döner; listede `?external_ref=` ile tam eşleşme filtrelenir.  Takip numarası benzersiz değildir: aynı değer birden çok sözleşmede olabilir. `idempotency_key` / `Idempotency-Key` ile karıştırmayın; o anahtar her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller. Webhook alıcısında tekrar işlemeyi olay `id`'si ile önleyin, `external_ref` ile değil. Kimlik numarası, e-posta veya telefon yazmayın.  ## Rate Limit - Varsayılan: API anahtarı başına **60 istek/dakika**. Aşımda `429` döner ve   gövdede `code: \"RATE_LIMIT_EXCEEDED\"` bulunur. - `Retry-After` başlığı kaç saniye beklemeniz gerektiğini bildirir; gövdedeki   `retry_after_seconds` alanı aynı değeri taşır. - Limit bilgisi standart `RateLimit-*` yanıt başlıklarıyla gelir   (`X-RateLimit-*` **değil**): `RateLimit-Limit`, `RateLimit-Remaining`,   `RateLimit-Reset`, `RateLimit-Policy`. - Anahtar başına limit yükseltilebilir; ihtiyacınız varsa bize yazın. - Bazı uçlarda daha sıkı, uç-bazlı limitler ayrıca geçerlidir:    | Uç | Limit |   |----|-------|   | `POST /api/v1/timestamps` | 10 istek/dakika |   | `POST /api/v1/demands/bulk` | 5 istek/dakika |   | `POST /api/v1/demands/{id}/embed-session` | 5 istek/dakika |   | `POST /api/v1/field-templates/{id}/preview-layout` | 5 istek/dakika |  ## Hatalar Standart HTTP kodları: 400 (geçersiz veri), 401 (auth), 403 (yetki), 404 (yok), 429 (rate limit), 500 (sunucu)  `403 AI_TOOL_ACCESS_DISABLED`: organizasyon yöneticisi, organizasyonun yapay zekâ araçlarıyla erişimini kapatmıştır. Bu kontrol resmî İmzala MCP istemcisini (`User-Agent` başlığı `imzala-mcp/` ile başlayan istekler) tanır ve yalnız organizasyon çalışma alanını hedefleyen isteklerde uygulanır. Yanıt gövdesi:  ```json {   \"error\": \"AI_TOOL_ACCESS_DISABLED\",   \"code\": \"AI_TOOL_ACCESS_DISABLED\",   \"message\": \"Kurumunuz yapay zekâ araçlarının erişimini kapattı.\" } ```  ## Loglar Tüm API istekleriniz dashboard'da `Geliştirici -> Etkinlik Logu` sayfasında görünür (request body, response body, headers, status code, süre). 30 gün retention.  ## Hatırlatma Sistemi İmzalanmamış taraflara hatırlatma SMS/e-posta'sı **iki yolla** gönderilir:  **1. Otomatik (scheduled) hatırlatmalar — şablona/sözleşmeye gömülü**  Şablon (Template) seviyesinde `reminder_settings` (interval saatleri, max sayısı, kanallar) tanımlayabilirsiniz. Şablondan demand oluştururken bu değerler yeni sözleşmenin `ReminderConfig` satırına otomatik kopyalanır ve BullMQ worker'ı zamanı geldiğinde sessiz şekilde hatırlatır.  - Dashboard editörden ayarlanır: `app.imzala.org/sablonlar/<id>/duzenle`   → **Sözleşme Ayarları** → **Otomatik Hatırlatma** + **Hatırlatma Kanalı** - Veya `POST /api/v1/demands` çağrısında body'de `reminder_settings`   alanıyla **bu sözleşme için override** edebilirsiniz (şablon default'unu   ezer, sadece bu demand'a uygulanır) - Default: `{enabled: true, intervals_hours: [48], max_reminders: 1, channels: [\"email\"]}`  **2. Manuel (anlık) hatırlatma — tetikleme endpoint'i**  `POST /api/v1/demands/{id}/reminders` ile **şu an** SMS/e-posta hatırlatması gönderebilirsiniz. Anti-spam: Aynı sözleşme için son hatırlatmadan 5 dakika geçmemişse 429 `RATE_LIMITED` döner; `force: true` ile override edilebilir.  **Kişi başına sert sınırlar (override edilemez):** - Bir kişiye en fazla 3 SMS reminder gönderilebilir (otomatik scheduled +   manuel trigger toplam). - Bir kişiye en fazla 3 e-posta reminder gönderilebilir. - Sınıra ulaşan kişi response'un `details[]` listesinde   `skipped` olarak görünür (`reason: \"party_sms_cap_reached (3)\"` veya   `\"party_email_cap_reached (3)\"`); diğer kişilere gönderim devam eder. - `force: true` bu kişi-başı sınırları override etmez. - Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan   onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş   taraflar ve bir onaylayan reddettiyse tüm taraflar `details[]` içinde   `skipped` olarak `reason: \"party_not_eligible\"` ile döner.  ```bash # Default — SMS + e-posta birlikte (parti eligibility'sine göre) curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" -d '{}'  # Sadece SMS, anti-spam override curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{\"channels\": [\"sms\"], \"force\": true}' ```  Detay için **Reminders** tag'i altındaki endpoint'e bakın.  ## Webhooks imzala olay gerçekleştiğinde (sözleşme tamamlandı, taraf imzaladı vb.) sizin belirlediğiniz HTTPS URL'ye `POST` ile JSON payload gönderir. Webhook'lar dashboard'dan yönetilir: **Ayarlar -> Webhook'lar** (https://app.imzala.org/settings/webhooks). API üzerinden CRUD desteklenmez.  ### Workspace kapsamı - **Organizasyon webhook'u** (org workspace'inde oluşturulduysa) → o   organizasyon altındaki TÜM üyelerin event'lerinde tetiklenir - **Kişisel webhook** (kişisel workspace'te) → sadece sizin kendi   event'lerinizde tetiklenir  ### Olay tipleri (12) | Olay | Tetikleyici | |------|-------------| | `demand.created` | Yeni sözleşme oluşturuldu | | `demand.dispatched` | Sözleşme imzaya gönderildi | | `demand.completed` | Tüm taraflar imzaladı | | `demand.expired` | Sözleşme süresi doldu | | `party.signed` | Bir taraf imzaladı | | `party.viewed` | Bir taraf imza sayfasını ilk kez açtı | | `party.rejected` | Bir taraf reddetti | | `kyc.completed` | Kimlik doğrulama başarıyla tamamlandı | | `kyc.failed` | Kimlik doğrulama başarısız sonuçlandı | | `contract.expiring` | Takip edilen sözleşme bitiş tarihine yaklaşıyor | | `contract.ended` | Takip edilen sözleşmenin platformdaki bitiş tarihi geçti | | `contract.advanced` | Otomatik yenilenen sözleşmenin takip edilen bitişi ileri alındı |  > **Not (contract.\\* olayları):** Bunlar platformun **takip amaçlı** > kayıtlarıdır; sözleşmenin hukuken yenilendiğini veya sona erdiğini > BELİRTMEZ. Detay için `ContractTerm` şemasına ve `state` alanına bakın.  ### Header'lar Her istekte aşağıdaki header'lar gönderilir:  ``` Content-Type: application/json User-Agent: Imzala-Webhook/1.0 X-Imzala-Event: <olay tipi, örn. demand.completed> X-Imzala-Delivery: <delivery UUID — idempotency key> X-Imzala-Signature-256: sha256=<HMAC-SHA256 hex> ```  ### Payload zarfı Tüm olaylar aynı zarfı kullanır:  ```json {   \"id\": \"evt_abc123...\",   \"type\": \"demand.completed\",   \"created_at\": \"2026-05-07T08:30:00.000Z\",   \"data\": { \"...olay-özel alanlar...\" } } ```  - `id` — `evt_<32-hex>`. Idempotency için kullanın (DB'de unique key). - `type`: yukarıdaki 12 olay tipinden biri (lowercase). - `created_at` — olay zamanı (ISO 8601 UTC). - `data` — her olaya özel (aşağıda her olay için ayrı şema).  ### İmza doğrulama (HMAC-SHA256) Webhook oluşturduğunuzda dashboard size `whsec_<64-hex>` formatında bir secret döner — **sadece bir kez gösterilir**, güvenli yere kaydedin.  Her isteğin ham gövdesi (body) bu secret ile HMAC-SHA256 imzalanır ve `X-Imzala-Signature-256: sha256=<hex>` header'ında gönderilir. Doğrulama Node.js örneği:  ```js const crypto = require('crypto');  function verify(rawBody, header, secret) {   const expected = 'sha256=' + crypto     .createHmac('sha256', secret)     .update(rawBody, 'utf8')     .digest('hex');   return crypto.timingSafeEqual(     Buffer.from(header || '', 'utf8'),     Buffer.from(expected, 'utf8')   ); }  // Express app.post('/webhook', express.raw({ type: 'application/json' }), (req, res) => {   const sig = req.header('X-Imzala-Signature-256');   if (!verify(req.body, sig, process.env.IMZALA_WEBHOOK_SECRET)) {     return res.status(401).send('invalid signature');   }   const event = JSON.parse(req.body.toString('utf8'));   // ... event'i kuyruğa koy ve hemen 2xx dön   res.status(200).send('ok'); }); ```  > **Önemli:** Body'yi parse etmeden ham byte üzerinden imzalayın. Çoğu > framework (Express, FastAPI vs.) \"raw body\" middleware'i sağlar.  ### Yeniden deneme politikası - **Başarı:** HTTP 2xx — delivery `SENT` olarak işaretlenir. - **Başarısızlık:** 2xx dışı veya bağlantı hatası — yeniden denenir. - **Per-attempt timeout:** 10 saniye (yapılandırılabilir env: `WEBHOOK_TIMEOUT_MS`). - **Maksimum deneme:** 6 (ilk + 5 retry). - **Backoff (exponential):** 30s → 2dk → 10dk → 30dk → 2sa. - **Tükenirse:** delivery `DEAD_LETTER` olur, dashboard'dan manuel   \"Tekrar Gönder\" mümkün.  Endpoint'iniz **10 saniyeden kısa sürede 2xx dönmelidir**. Ağır işleri (DB yazma, e-posta vs.) async kuyruğa atın.  ### Idempotency Aynı olay birden fazla kez gönderilebilir (network retry, manuel redeliver, backfill). Receiver tarafında **`payload.id`** unique olduğu için bunu DB'de tek seferlik kayıt için kullanın:  ```sql CREATE TABLE imzala_webhook_seen (   event_id TEXT PRIMARY KEY,   received_at TIMESTAMPTZ DEFAULT now() ); -- INSERT ... ON CONFLICT DO NOTHING; sonuç 0 satır ise zaten gördük → skip ```  ### Backfill flag Geçmiş olayları yeniden tetiklemek (örn. webhook bug fix'inden sonra kayıp event'leri yakalamak) için bazı payload'larda `data._backfill: true` bayrağı bulunur. Bu durumda receiver:  - Loglama için kayıt edebilir - Side-effect tetikleyicilerini (ödeme, e-posta gönderme, vs.) **atlamalı** - `id` zaten görülmüşse normal flow'a devam edebilir  ```js if (event.data._backfill === true) {   await logReplay(event);   return res.status(200).send('replay accepted'); } ```  ### Manuel yeniden gönderim Dashboard'da `Ayarlar -> Webhook'lar -> <webhook> -> Teslim Geçmişi`:  - Her satırda **Tekrar Gönder** butonu (PENDING dışında her statü için) - Üstte **Son 5'i Tekrar Gönder** toplu butonu (max 50 değiştirilebilir) - Yeni delivery kaydı oluşur, orijinali bozmaz (audit trail korunur)  ### En iyi pratikler 1. Aynı `id`'yi tekrar görürseniz işlemi atla (idempotency). 2. İmzayı **timing-safe compare** ile doğrula (string equality değil). 3. 10sn'den hızlı 2xx dön; ağır işi kuyruğa at. 4. `_backfill: true` payload'larda side-effect'leri atla. 5. `X-Imzala-Delivery` UUID'sini log'la — destek talebinde bizimkiyle    eşleşmesini kolaylaştırır. 6. HTTPS endpoint kullan; secret'i env var'da sakla, koda gömme.
 *
 * The version of the OpenAPI document: 1.18.10
 * Contact: destek@imzala.org
 *
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */


package org.imzala.client.generated.model;

import java.net.URLEncoder;
import java.nio.charset.StandardCharsets;
import java.util.StringJoiner;
import java.util.Objects;
import java.util.Map;
import java.util.HashMap;
import com.fasterxml.jackson.annotation.JsonInclude;
import com.fasterxml.jackson.annotation.JsonProperty;
import com.fasterxml.jackson.annotation.JsonCreator;
import com.fasterxml.jackson.annotation.JsonTypeName;
import com.fasterxml.jackson.annotation.JsonValue;
import java.net.URI;
import java.util.ArrayList;
import java.util.Arrays;
import java.util.HashMap;
import java.util.List;
import java.util.Map;
import java.util.UUID;
import org.imzala.client.generated.model.CreatedDemandSigningUrlsInner;
import org.imzala.client.generated.model.CreatedDemandStampsAppliedInner;
import org.imzala.client.generated.model.DocumentScopedSlugs;
import org.openapitools.jackson.nullable.JsonNullable;
import com.fasterxml.jackson.annotation.JsonIgnore;
import org.openapitools.jackson.nullable.JsonNullable;
import java.util.NoSuchElementException;
import com.fasterxml.jackson.annotation.JsonPropertyOrder;


import org.imzala.client.generated.ApiClient;
/**
 * CreatedDemand
 */
@JsonPropertyOrder({
  CreatedDemand.JSON_PROPERTY_ID,
  CreatedDemand.JSON_PROPERTY_TITLE,
  CreatedDemand.JSON_PROPERTY_EXTERNAL_REF,
  CreatedDemand.JSON_PROPERTY_STATUS,
  CreatedDemand.JSON_PROPERTY_TEMPLATE_ID,
  CreatedDemand.JSON_PROPERTY_SIGNING_URLS,
  CreatedDemand.JSON_PROPERTY_RESULT_URL,
  CreatedDemand.JSON_PROPERTY_VARIABLES_APPLIED,
  CreatedDemand.JSON_PROPERTY_VARIABLES_APPLIED_ROOT,
  CreatedDemand.JSON_PROPERTY_VARIABLES_APPLIED_BY_PARTY,
  CreatedDemand.JSON_PROPERTY_VARIABLES_IGNORED,
  CreatedDemand.JSON_PROPERTY_STAMPS_APPLIED,
  CreatedDemand.JSON_PROPERTY_VARIABLES_APPLIED_BY_DOCUMENT,
  CreatedDemand.JSON_PROPERTY_VARIABLES_IGNORED_BY_DOCUMENT
})
@javax.annotation.Generated(value = "org.openapitools.codegen.languages.JavaClientCodegen", date = "2026-12-04T19:44:32.899847+03:00[Europe/Istanbul]", comments = "Generator version: 7.23.0")
public class CreatedDemand {
  public static final String JSON_PROPERTY_ID = "id";
  @javax.annotation.Nullable
  private UUID id;

  public static final String JSON_PROPERTY_TITLE = "title";
  @javax.annotation.Nullable
  private String title;

  public static final String JSON_PROPERTY_EXTERNAL_REF = "external_ref";
  private JsonNullable<String> externalRef = JsonNullable.<String>undefined();

  public static final String JSON_PROPERTY_STATUS = "status";
  @javax.annotation.Nullable
  private String status;

  public static final String JSON_PROPERTY_TEMPLATE_ID = "template_id";
  @javax.annotation.Nullable
  private UUID templateId;

  public static final String JSON_PROPERTY_SIGNING_URLS = "signing_urls";
  @javax.annotation.Nullable
  private List<CreatedDemandSigningUrlsInner> signingUrls = new ArrayList<>();

  public static final String JSON_PROPERTY_RESULT_URL = "result_url";
  @javax.annotation.Nullable
  private URI resultUrl;

  public static final String JSON_PROPERTY_VARIABLES_APPLIED = "variables_applied";
  @javax.annotation.Nullable
  private List<String> variablesApplied = new ArrayList<>();

  public static final String JSON_PROPERTY_VARIABLES_APPLIED_ROOT = "variables_applied_root";
  @javax.annotation.Nullable
  private List<String> variablesAppliedRoot = new ArrayList<>();

  public static final String JSON_PROPERTY_VARIABLES_APPLIED_BY_PARTY = "variables_applied_by_party";
  @javax.annotation.Nullable
  private Map<String, List<String>> variablesAppliedByParty = new HashMap<>();

  public static final String JSON_PROPERTY_VARIABLES_IGNORED = "variables_ignored";
  @javax.annotation.Nullable
  private List<String> variablesIgnored = new ArrayList<>();

  public static final String JSON_PROPERTY_STAMPS_APPLIED = "stamps_applied";
  @javax.annotation.Nullable
  private List<CreatedDemandStampsAppliedInner> stampsApplied = new ArrayList<>();

  public static final String JSON_PROPERTY_VARIABLES_APPLIED_BY_DOCUMENT = "variables_applied_by_document";
  @javax.annotation.Nullable
  private Map<String, DocumentScopedSlugs> variablesAppliedByDocument = new HashMap<>();

  public static final String JSON_PROPERTY_VARIABLES_IGNORED_BY_DOCUMENT = "variables_ignored_by_document";
  @javax.annotation.Nullable
  private Map<String, DocumentScopedSlugs> variablesIgnoredByDocument = new HashMap<>();

  public CreatedDemand() {
  }

  public CreatedDemand id(@javax.annotation.Nullable UUID id) {
    this.id = id;
    return this;
  }

  /**
   * Get id
   * @return id
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public UUID getId() {
    return id;
  }


  @JsonProperty(value = JSON_PROPERTY_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setId(@javax.annotation.Nullable UUID id) {
    this.id = id;
  }


  public CreatedDemand title(@javax.annotation.Nullable String title) {
    this.title = title;
    return this;
  }

  /**
   * Get title
   * @return title
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_TITLE, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public String getTitle() {
    return title;
  }


  @JsonProperty(value = JSON_PROPERTY_TITLE, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setTitle(@javax.annotation.Nullable String title) {
    this.title = title;
  }


  public CreatedDemand externalRef(@javax.annotation.Nullable String externalRef) {
    this.externalRef = JsonNullable.<String>of(externalRef);
    return this;
  }

  /**
   * Kendi sisteminizdeki kayıt numarası (ör. sipariş no). Benzersiz olması gerekmez; aynı değerle birden çok sözleşme listelenebilir. Kimlik numarası, e-posta veya telefon yazmayın.  En fazla 255 karakter. Baştaki ve sondaki boşluklar kırpılır; boş dize &#x60;null&#x60; sayılır. Metin olmayan değer ya da satır sonu, sekme, kontrol veya görünmez yön karakteri içeren değer &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner; hata mesajı gönderdiğiniz değeri içermez. Eşleşme tam ve büyük/küçük harf duyarlıdır.  &#x60;idempotency_key&#x60; ile farkı: idempotency anahtarı her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller; takip numarası ise tekrar edebilir ve tekrar korumasının yerine geçmez. Aynı &#x60;Idempotency-Key&#x60; ile farklı bir takip numarası gönderilirse istek farklı içerik sayılır (&#x60;409 IDEMPOTENCY_KEY_REUSED&#x60;). Kimlik doğrulama (KYC) uçlarındaki &#x60;external_ref&#x60; alanından farklı olarak benzersizlik kuralı yoktur.  Tanımlı değilse &#x60;null&#x60; döner. Sonradan &#x60;PATCH /api/v1/demands/{id}/external-ref&#x60; ile değiştirilebilir. İmzacılara gösterilmez.
   * @return externalRef
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public String getExternalRef() {
        return externalRef.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_EXTERNAL_REF, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<String> getExternalRef_JsonNullable() {
    return externalRef;
  }

  @JsonProperty(JSON_PROPERTY_EXTERNAL_REF)
  public void setExternalRef_JsonNullable(JsonNullable<String> externalRef) {
    this.externalRef = externalRef;
  }

  public void setExternalRef(@javax.annotation.Nullable String externalRef) {
    this.externalRef = JsonNullable.<String>of(externalRef);
  }


  public CreatedDemand status(@javax.annotation.Nullable String status) {
    this.status = status;
    return this;
  }

  /**
   * Bilinen değerler: DRAFT, PENDING. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın.
   * @return status
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_STATUS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public String getStatus() {
    return status;
  }


  @JsonProperty(value = JSON_PROPERTY_STATUS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setStatus(@javax.annotation.Nullable String status) {
    this.status = status;
  }


  public CreatedDemand templateId(@javax.annotation.Nullable UUID templateId) {
    this.templateId = templateId;
    return this;
  }

  /**
   * Get templateId
   * @return templateId
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_TEMPLATE_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public UUID getTemplateId() {
    return templateId;
  }


  @JsonProperty(value = JSON_PROPERTY_TEMPLATE_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setTemplateId(@javax.annotation.Nullable UUID templateId) {
    this.templateId = templateId;
  }


  public CreatedDemand signingUrls(@javax.annotation.Nullable List<CreatedDemandSigningUrlsInner> signingUrls) {
    this.signingUrls = signingUrls;
    return this;
  }

  public CreatedDemand addSigningUrlsItem(CreatedDemandSigningUrlsInner signingUrlsItem) {
    if (this.signingUrls == null) {
      this.signingUrls = new ArrayList<>();
    }
    this.signingUrls.add(signingUrlsItem);
    return this;
  }

  /**
   * Get signingUrls
   * @return signingUrls
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_SIGNING_URLS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<CreatedDemandSigningUrlsInner> getSigningUrls() {
    return signingUrls;
  }


  @JsonProperty(value = JSON_PROPERTY_SIGNING_URLS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setSigningUrls(@javax.annotation.Nullable List<CreatedDemandSigningUrlsInner> signingUrls) {
    this.signingUrls = signingUrls;
  }


  public CreatedDemand resultUrl(@javax.annotation.Nullable URI resultUrl) {
    this.resultUrl = resultUrl;
    return this;
  }

  /**
   * Sonuç sayfası açık rıza belgesini, sayfalarını ve indirme bağlantısını göstermez.
   * @return resultUrl
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_RESULT_URL, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public URI getResultUrl() {
    return resultUrl;
  }


  @JsonProperty(value = JSON_PROPERTY_RESULT_URL, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setResultUrl(@javax.annotation.Nullable URI resultUrl) {
    this.resultUrl = resultUrl;
  }


  public CreatedDemand variablesApplied(@javax.annotation.Nullable List<String> variablesApplied) {
    this.variablesApplied = variablesApplied;
    return this;
  }

  public CreatedDemand addVariablesAppliedItem(String variablesAppliedItem) {
    if (this.variablesApplied == null) {
      this.variablesApplied = new ArrayList<>();
    }
    this.variablesApplied.add(variablesAppliedItem);
    return this;
  }

  /**
   * Uygulanan TÜM slug&#39;ların unique union&#39;ı (sorted). Geriye dönük uyumluluk için korunur — yeni entegrasyonlar variables_applied_root + variables_applied_by_party kullanmalı.
   * @return variablesApplied
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<String> getVariablesApplied() {
    return variablesApplied;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesApplied(@javax.annotation.Nullable List<String> variablesApplied) {
    this.variablesApplied = variablesApplied;
  }


  public CreatedDemand variablesAppliedRoot(@javax.annotation.Nullable List<String> variablesAppliedRoot) {
    this.variablesAppliedRoot = variablesAppliedRoot;
    return this;
  }

  public CreatedDemand addVariablesAppliedRootItem(String variablesAppliedRootItem) {
    if (this.variablesAppliedRoot == null) {
      this.variablesAppliedRoot = new ArrayList<>();
    }
    this.variablesAppliedRoot.add(variablesAppliedRootItem);
    return this;
  }

  /**
   * Root variables&#39;tan uygulanan slug listesi (sorted).
   * @return variablesAppliedRoot
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_ROOT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<String> getVariablesAppliedRoot() {
    return variablesAppliedRoot;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_ROOT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesAppliedRoot(@javax.annotation.Nullable List<String> variablesAppliedRoot) {
    this.variablesAppliedRoot = variablesAppliedRoot;
  }


  public CreatedDemand variablesAppliedByParty(@javax.annotation.Nullable Map<String, List<String>> variablesAppliedByParty) {
    this.variablesAppliedByParty = variablesAppliedByParty;
    return this;
  }

  public CreatedDemand putVariablesAppliedByPartyItem(String key, List<String> variablesAppliedByPartyItem) {
    if (this.variablesAppliedByParty == null) {
      this.variablesAppliedByParty = new HashMap<>();
    }
    this.variablesAppliedByParty.put(key, variablesAppliedByPartyItem);
    return this;
  }

  /**
   * template_party_id → o partiye uygulanan slug listesi (sorted per party).
   * @return variablesAppliedByParty
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_BY_PARTY, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public Map<String, List<String>> getVariablesAppliedByParty() {
    return variablesAppliedByParty;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_BY_PARTY, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesAppliedByParty(@javax.annotation.Nullable Map<String, List<String>> variablesAppliedByParty) {
    this.variablesAppliedByParty = variablesAppliedByParty;
  }


  public CreatedDemand variablesIgnored(@javax.annotation.Nullable List<String> variablesIgnored) {
    this.variablesIgnored = variablesIgnored;
    return this;
  }

  public CreatedDemand addVariablesIgnoredItem(String variablesIgnoredItem) {
    if (this.variablesIgnored == null) {
      this.variablesIgnored = new ArrayList<>();
    }
    this.variablesIgnored.add(variablesIgnoredItem);
    return this;
  }

  /**
   * Gönderdiğiniz AMA hiçbir item&#39;a uygulanmayan slug&#39;lar (unique, sorted). Boş olmayınca yazım hatası yapmışsınız demektir — kontrol edin.
   * @return variablesIgnored
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_IGNORED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<String> getVariablesIgnored() {
    return variablesIgnored;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_IGNORED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesIgnored(@javax.annotation.Nullable List<String> variablesIgnored) {
    this.variablesIgnored = variablesIgnored;
  }


  public CreatedDemand stampsApplied(@javax.annotation.Nullable List<CreatedDemandStampsAppliedInner> stampsApplied) {
    this.stampsApplied = stampsApplied;
    return this;
  }

  public CreatedDemand addStampsAppliedItem(CreatedDemandStampsAppliedInner stampsAppliedItem) {
    if (this.stampsApplied == null) {
      this.stampsApplied = new ArrayList<>();
    }
    this.stampsApplied.add(stampsAppliedItem);
    return this;
  }

  /**
   * Yalnız kaşe slug&#39;ına &#x60;StampData&#x60; nesnesi gönderildiyse döner. Nesne değerle doldurulan kaşe alanları (alan kimliği sözleşmeye aittir, şablona değil).
   * @return stampsApplied
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_STAMPS_APPLIED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<CreatedDemandStampsAppliedInner> getStampsApplied() {
    return stampsApplied;
  }


  @JsonProperty(value = JSON_PROPERTY_STAMPS_APPLIED, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setStampsApplied(@javax.annotation.Nullable List<CreatedDemandStampsAppliedInner> stampsApplied) {
    this.stampsApplied = stampsApplied;
  }


  public CreatedDemand variablesAppliedByDocument(@javax.annotation.Nullable Map<String, DocumentScopedSlugs> variablesAppliedByDocument) {
    this.variablesAppliedByDocument = variablesAppliedByDocument;
    return this;
  }

  public CreatedDemand putVariablesAppliedByDocumentItem(String key, DocumentScopedSlugs variablesAppliedByDocumentItem) {
    if (this.variablesAppliedByDocument == null) {
      this.variablesAppliedByDocument = new HashMap<>();
    }
    this.variablesAppliedByDocument.put(key, variablesAppliedByDocumentItem);
    return this;
  }

  /**
   * Yalnız &#x60;document_variables&#x60; gönderildiyse döner. Belge kimliği → belge kapsamından uygulanan slug&#39;lar: &#x60;_common&#x60; (kök &#x60;document_variables&#x60;) ve &#x60;_by_party&#x60; (template_party_id → slug&#39;lar).
   * @return variablesAppliedByDocument
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_BY_DOCUMENT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public Map<String, DocumentScopedSlugs> getVariablesAppliedByDocument() {
    return variablesAppliedByDocument;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_APPLIED_BY_DOCUMENT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesAppliedByDocument(@javax.annotation.Nullable Map<String, DocumentScopedSlugs> variablesAppliedByDocument) {
    this.variablesAppliedByDocument = variablesAppliedByDocument;
  }


  public CreatedDemand variablesIgnoredByDocument(@javax.annotation.Nullable Map<String, DocumentScopedSlugs> variablesIgnoredByDocument) {
    this.variablesIgnoredByDocument = variablesIgnoredByDocument;
    return this;
  }

  public CreatedDemand putVariablesIgnoredByDocumentItem(String key, DocumentScopedSlugs variablesIgnoredByDocumentItem) {
    if (this.variablesIgnoredByDocument == null) {
      this.variablesIgnoredByDocument = new HashMap<>();
    }
    this.variablesIgnoredByDocument.put(key, variablesIgnoredByDocumentItem);
    return this;
  }

  /**
   * Yalnız &#x60;document_variables&#x60; gönderildiyse döner. Belge kapsamında gönderilip O BELGEDE hiçbir alana yazılmayan slug&#39;lar (aynı biçim).
   * @return variablesIgnoredByDocument
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_VARIABLES_IGNORED_BY_DOCUMENT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public Map<String, DocumentScopedSlugs> getVariablesIgnoredByDocument() {
    return variablesIgnoredByDocument;
  }


  @JsonProperty(value = JSON_PROPERTY_VARIABLES_IGNORED_BY_DOCUMENT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setVariablesIgnoredByDocument(@javax.annotation.Nullable Map<String, DocumentScopedSlugs> variablesIgnoredByDocument) {
    this.variablesIgnoredByDocument = variablesIgnoredByDocument;
  }


  /**
   * Return true if this CreatedDemand object is equal to o.
   */
  @Override
  public boolean equals(Object o) {
    if (this == o) {
      return true;
    }
    if (o == null || getClass() != o.getClass()) {
      return false;
    }
    CreatedDemand createdDemand = (CreatedDemand) o;
    return Objects.equals(this.id, createdDemand.id) &&
        Objects.equals(this.title, createdDemand.title) &&
        equalsNullable(this.externalRef, createdDemand.externalRef) &&
        Objects.equals(this.status, createdDemand.status) &&
        Objects.equals(this.templateId, createdDemand.templateId) &&
        Objects.equals(this.signingUrls, createdDemand.signingUrls) &&
        Objects.equals(this.resultUrl, createdDemand.resultUrl) &&
        Objects.equals(this.variablesApplied, createdDemand.variablesApplied) &&
        Objects.equals(this.variablesAppliedRoot, createdDemand.variablesAppliedRoot) &&
        Objects.equals(this.variablesAppliedByParty, createdDemand.variablesAppliedByParty) &&
        Objects.equals(this.variablesIgnored, createdDemand.variablesIgnored) &&
        Objects.equals(this.stampsApplied, createdDemand.stampsApplied) &&
        Objects.equals(this.variablesAppliedByDocument, createdDemand.variablesAppliedByDocument) &&
        Objects.equals(this.variablesIgnoredByDocument, createdDemand.variablesIgnoredByDocument);
  }

  private static <T> boolean equalsNullable(JsonNullable<T> a, JsonNullable<T> b) {
    return a == b || (a != null && b != null && a.isPresent() && b.isPresent() && Objects.deepEquals(a.get(), b.get()));
  }

  @Override
  public int hashCode() {
    return Objects.hash(id, title, hashCodeNullable(externalRef), status, templateId, signingUrls, resultUrl, variablesApplied, variablesAppliedRoot, variablesAppliedByParty, variablesIgnored, stampsApplied, variablesAppliedByDocument, variablesIgnoredByDocument);
  }

  private static <T> int hashCodeNullable(JsonNullable<T> a) {
    if (a == null) {
      return 1;
    }
    return a.isPresent() ? Arrays.deepHashCode(new Object[]{a.get()}) : 31;
  }

  @Override
  public String toString() {
    StringBuilder sb = new StringBuilder();
    sb.append("class CreatedDemand {\n");
    sb.append("    id: ").append(toIndentedString(id)).append("\n");
    sb.append("    title: ").append(toIndentedString(title)).append("\n");
    sb.append("    externalRef: ").append(toIndentedString(externalRef)).append("\n");
    sb.append("    status: ").append(toIndentedString(status)).append("\n");
    sb.append("    templateId: ").append(toIndentedString(templateId)).append("\n");
    sb.append("    signingUrls: ").append(toIndentedString(signingUrls)).append("\n");
    sb.append("    resultUrl: ").append(toIndentedString(resultUrl)).append("\n");
    sb.append("    variablesApplied: ").append(toIndentedString(variablesApplied)).append("\n");
    sb.append("    variablesAppliedRoot: ").append(toIndentedString(variablesAppliedRoot)).append("\n");
    sb.append("    variablesAppliedByParty: ").append(toIndentedString(variablesAppliedByParty)).append("\n");
    sb.append("    variablesIgnored: ").append(toIndentedString(variablesIgnored)).append("\n");
    sb.append("    stampsApplied: ").append(toIndentedString(stampsApplied)).append("\n");
    sb.append("    variablesAppliedByDocument: ").append(toIndentedString(variablesAppliedByDocument)).append("\n");
    sb.append("    variablesIgnoredByDocument: ").append(toIndentedString(variablesIgnoredByDocument)).append("\n");
    sb.append("}");
    return sb.toString();
  }

  /**
   * Convert the given object to string with each line indented by 4 spaces
   * (except the first line).
   */
  private String toIndentedString(Object o) {
    return o == null ? "null" : o.toString().replace("\n", "\n    ");
  }

  /**
   * Convert the instance into URL query string.
   *
   * @return URL query string
   */
  public String toUrlQueryString() {
    return toUrlQueryString(null);
  }

  /**
   * Convert the instance into URL query string.
   *
   * @param prefix prefix of the query string
   * @return URL query string
   */
  public String toUrlQueryString(String prefix) {
    String suffix = "";
    String containerSuffix = "";
    String containerPrefix = "";
    if (prefix == null) {
      // style=form, explode=true, e.g. /pet?name=cat&type=manx
      prefix = "";
    } else {
      // deepObject style e.g. /pet?id[name]=cat&id[type]=manx
      prefix = prefix + "[";
      suffix = "]";
      containerSuffix = "]";
      containerPrefix = "[";
    }

    StringJoiner joiner = new StringJoiner("&");

    // add `id` to the URL query string
    if (getId() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sid%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getId()))));
    }

    // add `title` to the URL query string
    if (getTitle() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%stitle%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getTitle()))));
    }

    // add `external_ref` to the URL query string
    if (getExternalRef() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sexternal_ref%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getExternalRef()))));
    }

    // add `status` to the URL query string
    if (getStatus() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sstatus%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getStatus()))));
    }

    // add `template_id` to the URL query string
    if (getTemplateId() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%stemplate_id%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getTemplateId()))));
    }

    // add `signing_urls` to the URL query string
    if (getSigningUrls() != null) {
      for (int i = 0; i < getSigningUrls().size(); i++) {
        if (getSigningUrls().get(i) != null) {
          joiner.add(getSigningUrls().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%ssigning_urls%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    // add `result_url` to the URL query string
    if (getResultUrl() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sresult_url%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getResultUrl()))));
    }

    // add `variables_applied` to the URL query string
    if (getVariablesApplied() != null) {
      for (int i = 0; i < getVariablesApplied().size(); i++) {
        joiner.add(String.format(java.util.Locale.ROOT, "%svariables_applied%s%s=%s", prefix, suffix,
            "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix),
            ApiClient.urlEncode(ApiClient.valueToString(getVariablesApplied().get(i)))));
      }
    }

    // add `variables_applied_root` to the URL query string
    if (getVariablesAppliedRoot() != null) {
      for (int i = 0; i < getVariablesAppliedRoot().size(); i++) {
        joiner.add(String.format(java.util.Locale.ROOT, "%svariables_applied_root%s%s=%s", prefix, suffix,
            "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix),
            ApiClient.urlEncode(ApiClient.valueToString(getVariablesAppliedRoot().get(i)))));
      }
    }

    // add `variables_applied_by_party` to the URL query string
    if (getVariablesAppliedByParty() != null) {
      for (String _key : getVariablesAppliedByParty().keySet()) {
        joiner.add(String.format(java.util.Locale.ROOT, "%svariables_applied_by_party%s%s=%s", prefix, suffix,
            "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, _key, containerSuffix),
            getVariablesAppliedByParty().get(_key), ApiClient.urlEncode(ApiClient.valueToString(getVariablesAppliedByParty().get(_key)))));
      }
    }

    // add `variables_ignored` to the URL query string
    if (getVariablesIgnored() != null) {
      for (int i = 0; i < getVariablesIgnored().size(); i++) {
        joiner.add(String.format(java.util.Locale.ROOT, "%svariables_ignored%s%s=%s", prefix, suffix,
            "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix),
            ApiClient.urlEncode(ApiClient.valueToString(getVariablesIgnored().get(i)))));
      }
    }

    // add `stamps_applied` to the URL query string
    if (getStampsApplied() != null) {
      for (int i = 0; i < getStampsApplied().size(); i++) {
        if (getStampsApplied().get(i) != null) {
          joiner.add(getStampsApplied().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%sstamps_applied%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    // add `variables_applied_by_document` to the URL query string
    if (getVariablesAppliedByDocument() != null) {
      for (String _key : getVariablesAppliedByDocument().keySet()) {
        if (getVariablesAppliedByDocument().get(_key) != null) {
          joiner.add(getVariablesAppliedByDocument().get(_key).toUrlQueryString(String.format(java.util.Locale.ROOT, "%svariables_applied_by_document%s%s", prefix, suffix,
              "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, _key, containerSuffix))));
        }
      }
    }

    // add `variables_ignored_by_document` to the URL query string
    if (getVariablesIgnoredByDocument() != null) {
      for (String _key : getVariablesIgnoredByDocument().keySet()) {
        if (getVariablesIgnoredByDocument().get(_key) != null) {
          joiner.add(getVariablesIgnoredByDocument().get(_key).toUrlQueryString(String.format(java.util.Locale.ROOT, "%svariables_ignored_by_document%s%s", prefix, suffix,
              "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, _key, containerSuffix))));
        }
      }
    }

    return joiner.toString();
  }
}

