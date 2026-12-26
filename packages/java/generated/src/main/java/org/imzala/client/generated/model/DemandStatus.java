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
import java.time.OffsetDateTime;
import java.util.ArrayList;
import java.util.Arrays;
import java.util.List;
import java.util.UUID;
import org.imzala.client.generated.model.ContractNumber;
import org.imzala.client.generated.model.ContractTerm;
import org.imzala.client.generated.model.DemandDocumentStatus;
import org.imzala.client.generated.model.DemandStatusPartiesInner;
import org.imzala.client.generated.model.DemandStatusStampItemsInner;
import org.openapitools.jackson.nullable.JsonNullable;
import com.fasterxml.jackson.annotation.JsonIgnore;
import org.openapitools.jackson.nullable.JsonNullable;
import java.util.NoSuchElementException;
import com.fasterxml.jackson.annotation.JsonPropertyOrder;


import org.imzala.client.generated.ApiClient;
/**
 * DemandStatus
 */
@JsonPropertyOrder({
  DemandStatus.JSON_PROPERTY_ID,
  DemandStatus.JSON_PROPERTY_TITLE,
  DemandStatus.JSON_PROPERTY_EXTERNAL_REF,
  DemandStatus.JSON_PROPERTY_STATUS,
  DemandStatus.JSON_PROPERTY_CREATED_AT,
  DemandStatus.JSON_PROPERTY_COMPLETED_AT,
  DemandStatus.JSON_PROPERTY_PARTIES,
  DemandStatus.JSON_PROPERTY_STAMP_ITEMS,
  DemandStatus.JSON_PROPERTY_RESULT_URL,
  DemandStatus.JSON_PROPERTY_PDF_URL,
  DemandStatus.JSON_PROPERTY_DOCUMENTS,
  DemandStatus.JSON_PROPERTY_TERM,
  DemandStatus.JSON_PROPERTY_ARCHIVED_AT,
  DemandStatus.JSON_PROPERTY_TEMPLATE_ID,
  DemandStatus.JSON_PROPERTY_TEMPLATE_VERSION,
  DemandStatus.JSON_PROPERTY_UPDATE_OF_DEMAND_ID,
  DemandStatus.JSON_PROPERTY_UPDATE_ROOT_DEMAND_ID,
  DemandStatus.JSON_PROPERTY_CONTRACT_NUMBERS
})
@javax.annotation.Generated(value = "org.openapitools.codegen.languages.JavaClientCodegen", date = "2026-12-26T20:38:08.983017+03:00[Europe/Istanbul]", comments = "Generator version: 7.23.0")
public class DemandStatus {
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

  public static final String JSON_PROPERTY_CREATED_AT = "created_at";
  @javax.annotation.Nullable
  private OffsetDateTime createdAt;

  public static final String JSON_PROPERTY_COMPLETED_AT = "completed_at";
  private JsonNullable<OffsetDateTime> completedAt = JsonNullable.<OffsetDateTime>undefined();

  public static final String JSON_PROPERTY_PARTIES = "parties";
  @javax.annotation.Nullable
  private List<DemandStatusPartiesInner> parties = new ArrayList<>();

  public static final String JSON_PROPERTY_STAMP_ITEMS = "stamp_items";
  @javax.annotation.Nullable
  private List<DemandStatusStampItemsInner> stampItems = new ArrayList<>();

  public static final String JSON_PROPERTY_RESULT_URL = "result_url";
  @javax.annotation.Nullable
  private URI resultUrl;

  public static final String JSON_PROPERTY_PDF_URL = "pdf_url";
  private JsonNullable<URI> pdfUrl = JsonNullable.<URI>undefined();

  public static final String JSON_PROPERTY_DOCUMENTS = "documents";
  @javax.annotation.Nullable
  private List<DemandDocumentStatus> documents = new ArrayList<>();

  public static final String JSON_PROPERTY_TERM = "term";
  private JsonNullable<ContractTerm> term = JsonNullable.<ContractTerm>undefined();

  public static final String JSON_PROPERTY_ARCHIVED_AT = "archived_at";
  private JsonNullable<OffsetDateTime> archivedAt = JsonNullable.<OffsetDateTime>undefined();

  public static final String JSON_PROPERTY_TEMPLATE_ID = "template_id";
  private JsonNullable<UUID> templateId = JsonNullable.<UUID>undefined();

  public static final String JSON_PROPERTY_TEMPLATE_VERSION = "template_version";
  private JsonNullable<Integer> templateVersion = JsonNullable.<Integer>undefined();

  public static final String JSON_PROPERTY_UPDATE_OF_DEMAND_ID = "update_of_demand_id";
  private JsonNullable<UUID> updateOfDemandId = JsonNullable.<UUID>undefined();

  public static final String JSON_PROPERTY_UPDATE_ROOT_DEMAND_ID = "update_root_demand_id";
  private JsonNullable<UUID> updateRootDemandId = JsonNullable.<UUID>undefined();

  public static final String JSON_PROPERTY_CONTRACT_NUMBERS = "contract_numbers";
  @javax.annotation.Nullable
  private List<ContractNumber> contractNumbers = new ArrayList<>();

  public DemandStatus() {
  }

  public DemandStatus id(@javax.annotation.Nullable UUID id) {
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


  public DemandStatus title(@javax.annotation.Nullable String title) {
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


  public DemandStatus externalRef(@javax.annotation.Nullable String externalRef) {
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


  public DemandStatus status(@javax.annotation.Nullable String status) {
    this.status = status;
    return this;
  }

  /**
   * Bilinen değerler: DRAFT, PENDING, COMPLETED, EXPIRED, CANCELLED. Sunucu ileride yeni değer ekleyebilir; bilinmeyen değeri hata saymayın.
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


  public DemandStatus createdAt(@javax.annotation.Nullable OffsetDateTime createdAt) {
    this.createdAt = createdAt;
    return this;
  }

  /**
   * Get createdAt
   * @return createdAt
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_CREATED_AT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public OffsetDateTime getCreatedAt() {
    return createdAt;
  }


  @JsonProperty(value = JSON_PROPERTY_CREATED_AT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setCreatedAt(@javax.annotation.Nullable OffsetDateTime createdAt) {
    this.createdAt = createdAt;
  }


  public DemandStatus completedAt(@javax.annotation.Nullable OffsetDateTime completedAt) {
    this.completedAt = JsonNullable.<OffsetDateTime>of(completedAt);
    return this;
  }

  /**
   * Get completedAt
   * @return completedAt
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public OffsetDateTime getCompletedAt() {
        return completedAt.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_COMPLETED_AT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<OffsetDateTime> getCompletedAt_JsonNullable() {
    return completedAt;
  }

  @JsonProperty(JSON_PROPERTY_COMPLETED_AT)
  public void setCompletedAt_JsonNullable(JsonNullable<OffsetDateTime> completedAt) {
    this.completedAt = completedAt;
  }

  public void setCompletedAt(@javax.annotation.Nullable OffsetDateTime completedAt) {
    this.completedAt = JsonNullable.<OffsetDateTime>of(completedAt);
  }


  public DemandStatus parties(@javax.annotation.Nullable List<DemandStatusPartiesInner> parties) {
    this.parties = parties;
    return this;
  }

  public DemandStatus addPartiesItem(DemandStatusPartiesInner partiesItem) {
    if (this.parties == null) {
      this.parties = new ArrayList<>();
    }
    this.parties.add(partiesItem);
    return this;
  }

  /**
   * Get parties
   * @return parties
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_PARTIES, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<DemandStatusPartiesInner> getParties() {
    return parties;
  }


  @JsonProperty(value = JSON_PROPERTY_PARTIES, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setParties(@javax.annotation.Nullable List<DemandStatusPartiesInner> parties) {
    this.parties = parties;
  }


  public DemandStatus stampItems(@javax.annotation.Nullable List<DemandStatusStampItemsInner> stampItems) {
    this.stampItems = stampItems;
    return this;
  }

  public DemandStatus addStampItemsItem(DemandStatusStampItemsInner stampItemsItem) {
    if (this.stampItems == null) {
      this.stampItems = new ArrayList<>();
    }
    this.stampItems.add(stampItemsItem);
    return this;
  }

  /**
   * Sözleşmedeki kaşe alanları. &#x60;PATCH /api/v1/demands/{id}/items/{itemId}/stamp&#x60; için alan kimliği buradan alınır. Kaşe içeriği bu listede dönmez.
   * @return stampItems
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_STAMP_ITEMS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<DemandStatusStampItemsInner> getStampItems() {
    return stampItems;
  }


  @JsonProperty(value = JSON_PROPERTY_STAMP_ITEMS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setStampItems(@javax.annotation.Nullable List<DemandStatusStampItemsInner> stampItems) {
    this.stampItems = stampItems;
  }


  public DemandStatus resultUrl(@javax.annotation.Nullable URI resultUrl) {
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


  public DemandStatus pdfUrl(@javax.annotation.Nullable URI pdfUrl) {
    this.pdfUrl = JsonNullable.<URI>of(pdfUrl);
    return this;
  }

  /**
   * Sadece status&#x3D;COMPLETED iken dolu. Açık rıza belgesi bu herkese açık bağlantıdan verilmez (zarfın ilk belgesi açık rıza belgesiyse 404 döner); API anahtarıyla &#x60;GET /api/v1/demands/{id}/pdf&#x60; kullanın.
   * @return pdfUrl
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public URI getPdfUrl() {
        return pdfUrl.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_PDF_URL, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<URI> getPdfUrl_JsonNullable() {
    return pdfUrl;
  }

  @JsonProperty(JSON_PROPERTY_PDF_URL)
  public void setPdfUrl_JsonNullable(JsonNullable<URI> pdfUrl) {
    this.pdfUrl = pdfUrl;
  }

  public void setPdfUrl(@javax.annotation.Nullable URI pdfUrl) {
    this.pdfUrl = JsonNullable.<URI>of(pdfUrl);
  }


  public DemandStatus documents(@javax.annotation.Nullable List<DemandDocumentStatus> documents) {
    this.documents = documents;
    return this;
  }

  public DemandStatus addDocumentsItem(DemandDocumentStatus documentsItem) {
    if (this.documents == null) {
      this.documents = new ArrayList<>();
    }
    this.documents.add(documentsItem);
    return this;
  }

  /**
   * Zarftaki belgelerin her biri için ayrı durum, &#x60;order&#x60; sırasıyla. Zarf genelindeki &#x60;status&#x60; alanı değişmez; bu liste hangi belgenin ne zaman tamamlandığını, hangisinin beklediğini, mühür durumunu ve her tarafın belge başına kararını ayrıca gösterir. Belge kaydı bulunmayan eski sözleşmelerde boş dizi döner.
   * @return documents
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_DOCUMENTS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<DemandDocumentStatus> getDocuments() {
    return documents;
  }


  @JsonProperty(value = JSON_PROPERTY_DOCUMENTS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setDocuments(@javax.annotation.Nullable List<DemandDocumentStatus> documents) {
    this.documents = documents;
  }


  public DemandStatus term(@javax.annotation.Nullable ContractTerm term) {
    this.term = JsonNullable.<ContractTerm>of(term);
    return this;
  }

  /**
   * Sözleşmede süre/yenileme takibi tanımlı değilse &#x60;null&#x60;.
   * @return term
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public ContractTerm getTerm() {
        return term.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_TERM, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<ContractTerm> getTerm_JsonNullable() {
    return term;
  }

  @JsonProperty(JSON_PROPERTY_TERM)
  public void setTerm_JsonNullable(JsonNullable<ContractTerm> term) {
    this.term = term;
  }

  public void setTerm(@javax.annotation.Nullable ContractTerm term) {
    this.term = JsonNullable.<ContractTerm>of(term);
  }


  public DemandStatus archivedAt(@javax.annotation.Nullable OffsetDateTime archivedAt) {
    this.archivedAt = JsonNullable.<OffsetDateTime>of(archivedAt);
    return this;
  }

  /**
   * Get archivedAt
   * @return archivedAt
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public OffsetDateTime getArchivedAt() {
        return archivedAt.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_ARCHIVED_AT, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<OffsetDateTime> getArchivedAt_JsonNullable() {
    return archivedAt;
  }

  @JsonProperty(JSON_PROPERTY_ARCHIVED_AT)
  public void setArchivedAt_JsonNullable(JsonNullable<OffsetDateTime> archivedAt) {
    this.archivedAt = archivedAt;
  }

  public void setArchivedAt(@javax.annotation.Nullable OffsetDateTime archivedAt) {
    this.archivedAt = JsonNullable.<OffsetDateTime>of(archivedAt);
  }


  public DemandStatus templateId(@javax.annotation.Nullable UUID templateId) {
    this.templateId = JsonNullable.<UUID>of(templateId);
    return this;
  }

  /**
   * Sözleşmenin oluşturulduğu şablonun kimliği. Şablonsuz sözleşmede &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.
   * @return templateId
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public UUID getTemplateId() {
        return templateId.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_TEMPLATE_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<UUID> getTemplateId_JsonNullable() {
    return templateId;
  }

  @JsonProperty(JSON_PROPERTY_TEMPLATE_ID)
  public void setTemplateId_JsonNullable(JsonNullable<UUID> templateId) {
    this.templateId = templateId;
  }

  public void setTemplateId(@javax.annotation.Nullable UUID templateId) {
    this.templateId = JsonNullable.<UUID>of(templateId);
  }


  public DemandStatus templateVersion(@javax.annotation.Nullable Integer templateVersion) {
    this.templateVersion = JsonNullable.<Integer>of(templateVersion);
    return this;
  }

  /**
   * Sözleşme oluşturulurken şablonun sürüm numarası. Bilinmiyorsa &#x60;null&#x60;. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.
   * @return templateVersion
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public Integer getTemplateVersion() {
        return templateVersion.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_TEMPLATE_VERSION, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<Integer> getTemplateVersion_JsonNullable() {
    return templateVersion;
  }

  @JsonProperty(JSON_PROPERTY_TEMPLATE_VERSION)
  public void setTemplateVersion_JsonNullable(JsonNullable<Integer> templateVersion) {
    this.templateVersion = templateVersion;
  }

  public void setTemplateVersion(@javax.annotation.Nullable Integer templateVersion) {
    this.templateVersion = JsonNullable.<Integer>of(templateVersion);
  }


  public DemandStatus updateOfDemandId(@javax.annotation.Nullable UUID updateOfDemandId) {
    this.updateOfDemandId = JsonNullable.<UUID>of(updateOfDemandId);
    return this;
  }

  /**
   * Bu sözleşme başka bir sözleşmenin güncellenen belgeleri için açıldıysa, doğrudan kaynak aldığı sözleşmenin kimliği; değilse &#x60;null&#x60;. Okuma yetkiniz olmayan bir sözleşmeyi göstermez, bu durumda &#x60;null&#x60; döner. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.
   * @return updateOfDemandId
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public UUID getUpdateOfDemandId() {
        return updateOfDemandId.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_UPDATE_OF_DEMAND_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<UUID> getUpdateOfDemandId_JsonNullable() {
    return updateOfDemandId;
  }

  @JsonProperty(JSON_PROPERTY_UPDATE_OF_DEMAND_ID)
  public void setUpdateOfDemandId_JsonNullable(JsonNullable<UUID> updateOfDemandId) {
    this.updateOfDemandId = updateOfDemandId;
  }

  public void setUpdateOfDemandId(@javax.annotation.Nullable UUID updateOfDemandId) {
    this.updateOfDemandId = JsonNullable.<UUID>of(updateOfDemandId);
  }


  public DemandStatus updateRootDemandId(@javax.annotation.Nullable UUID updateRootDemandId) {
    this.updateRootDemandId = JsonNullable.<UUID>of(updateRootDemandId);
    return this;
  }

  /**
   * Güncelleme zincirinin ilk sözleşmesinin kimliği; zincirde değilse &#x60;null&#x60;. Okuma yetkiniz olmayan bir sözleşmeyi göstermez, bu durumda &#x60;null&#x60; döner. Şablon belge sürümleri hesabınızda açıksa döner; açık değilse alan bulunmaz.
   * @return updateRootDemandId
   */
  @javax.annotation.Nullable
  @JsonIgnore
  public UUID getUpdateRootDemandId() {
        return updateRootDemandId.orElse(null);
  }

  @JsonProperty(value = JSON_PROPERTY_UPDATE_ROOT_DEMAND_ID, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)

  public JsonNullable<UUID> getUpdateRootDemandId_JsonNullable() {
    return updateRootDemandId;
  }

  @JsonProperty(JSON_PROPERTY_UPDATE_ROOT_DEMAND_ID)
  public void setUpdateRootDemandId_JsonNullable(JsonNullable<UUID> updateRootDemandId) {
    this.updateRootDemandId = updateRootDemandId;
  }

  public void setUpdateRootDemandId(@javax.annotation.Nullable UUID updateRootDemandId) {
    this.updateRootDemandId = JsonNullable.<UUID>of(updateRootDemandId);
  }


  public DemandStatus contractNumbers(@javax.annotation.Nullable List<ContractNumber> contractNumbers) {
    this.contractNumbers = contractNumbers;
    return this;
  }

  public DemandStatus addContractNumbersItem(ContractNumber contractNumbersItem) {
    if (this.contractNumbers == null) {
      this.contractNumbers = new ArrayList<>();
    }
    this.contractNumbers.add(contractNumbersItem);
    return this;
  }

  /**
   * Sözleşmeye verilmiş sözleşme numaraları. Numara yoksa boş dizi.
   * @return contractNumbers
   */
  @javax.annotation.Nullable
  @JsonProperty(value = JSON_PROPERTY_CONTRACT_NUMBERS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public List<ContractNumber> getContractNumbers() {
    return contractNumbers;
  }


  @JsonProperty(value = JSON_PROPERTY_CONTRACT_NUMBERS, required = false)
  @JsonInclude(value = JsonInclude.Include.USE_DEFAULTS)
  public void setContractNumbers(@javax.annotation.Nullable List<ContractNumber> contractNumbers) {
    this.contractNumbers = contractNumbers;
  }


  /**
   * Return true if this DemandStatus object is equal to o.
   */
  @Override
  public boolean equals(Object o) {
    if (this == o) {
      return true;
    }
    if (o == null || getClass() != o.getClass()) {
      return false;
    }
    DemandStatus demandStatus = (DemandStatus) o;
    return Objects.equals(this.id, demandStatus.id) &&
        Objects.equals(this.title, demandStatus.title) &&
        equalsNullable(this.externalRef, demandStatus.externalRef) &&
        Objects.equals(this.status, demandStatus.status) &&
        Objects.equals(this.createdAt, demandStatus.createdAt) &&
        equalsNullable(this.completedAt, demandStatus.completedAt) &&
        Objects.equals(this.parties, demandStatus.parties) &&
        Objects.equals(this.stampItems, demandStatus.stampItems) &&
        Objects.equals(this.resultUrl, demandStatus.resultUrl) &&
        equalsNullable(this.pdfUrl, demandStatus.pdfUrl) &&
        Objects.equals(this.documents, demandStatus.documents) &&
        equalsNullable(this.term, demandStatus.term) &&
        equalsNullable(this.archivedAt, demandStatus.archivedAt) &&
        equalsNullable(this.templateId, demandStatus.templateId) &&
        equalsNullable(this.templateVersion, demandStatus.templateVersion) &&
        equalsNullable(this.updateOfDemandId, demandStatus.updateOfDemandId) &&
        equalsNullable(this.updateRootDemandId, demandStatus.updateRootDemandId) &&
        Objects.equals(this.contractNumbers, demandStatus.contractNumbers);
  }

  private static <T> boolean equalsNullable(JsonNullable<T> a, JsonNullable<T> b) {
    return a == b || (a != null && b != null && a.isPresent() && b.isPresent() && Objects.deepEquals(a.get(), b.get()));
  }

  @Override
  public int hashCode() {
    return Objects.hash(id, title, hashCodeNullable(externalRef), status, createdAt, hashCodeNullable(completedAt), parties, stampItems, resultUrl, hashCodeNullable(pdfUrl), documents, hashCodeNullable(term), hashCodeNullable(archivedAt), hashCodeNullable(templateId), hashCodeNullable(templateVersion), hashCodeNullable(updateOfDemandId), hashCodeNullable(updateRootDemandId), contractNumbers);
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
    sb.append("class DemandStatus {\n");
    sb.append("    id: ").append(toIndentedString(id)).append("\n");
    sb.append("    title: ").append(toIndentedString(title)).append("\n");
    sb.append("    externalRef: ").append(toIndentedString(externalRef)).append("\n");
    sb.append("    status: ").append(toIndentedString(status)).append("\n");
    sb.append("    createdAt: ").append(toIndentedString(createdAt)).append("\n");
    sb.append("    completedAt: ").append(toIndentedString(completedAt)).append("\n");
    sb.append("    parties: ").append(toIndentedString(parties)).append("\n");
    sb.append("    stampItems: ").append(toIndentedString(stampItems)).append("\n");
    sb.append("    resultUrl: ").append(toIndentedString(resultUrl)).append("\n");
    sb.append("    pdfUrl: ").append(toIndentedString(pdfUrl)).append("\n");
    sb.append("    documents: ").append(toIndentedString(documents)).append("\n");
    sb.append("    term: ").append(toIndentedString(term)).append("\n");
    sb.append("    archivedAt: ").append(toIndentedString(archivedAt)).append("\n");
    sb.append("    templateId: ").append(toIndentedString(templateId)).append("\n");
    sb.append("    templateVersion: ").append(toIndentedString(templateVersion)).append("\n");
    sb.append("    updateOfDemandId: ").append(toIndentedString(updateOfDemandId)).append("\n");
    sb.append("    updateRootDemandId: ").append(toIndentedString(updateRootDemandId)).append("\n");
    sb.append("    contractNumbers: ").append(toIndentedString(contractNumbers)).append("\n");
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

    // add `created_at` to the URL query string
    if (getCreatedAt() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%screated_at%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getCreatedAt()))));
    }

    // add `completed_at` to the URL query string
    if (getCompletedAt() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%scompleted_at%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getCompletedAt()))));
    }

    // add `parties` to the URL query string
    if (getParties() != null) {
      for (int i = 0; i < getParties().size(); i++) {
        if (getParties().get(i) != null) {
          joiner.add(getParties().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%sparties%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    // add `stamp_items` to the URL query string
    if (getStampItems() != null) {
      for (int i = 0; i < getStampItems().size(); i++) {
        if (getStampItems().get(i) != null) {
          joiner.add(getStampItems().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%sstamp_items%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    // add `result_url` to the URL query string
    if (getResultUrl() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sresult_url%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getResultUrl()))));
    }

    // add `pdf_url` to the URL query string
    if (getPdfUrl() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%spdf_url%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getPdfUrl()))));
    }

    // add `documents` to the URL query string
    if (getDocuments() != null) {
      for (int i = 0; i < getDocuments().size(); i++) {
        if (getDocuments().get(i) != null) {
          joiner.add(getDocuments().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%sdocuments%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    // add `term` to the URL query string
    if (getTerm() != null) {
      joiner.add(getTerm().toUrlQueryString(prefix + "term" + suffix));
    }

    // add `archived_at` to the URL query string
    if (getArchivedAt() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%sarchived_at%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getArchivedAt()))));
    }

    // add `template_id` to the URL query string
    if (getTemplateId() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%stemplate_id%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getTemplateId()))));
    }

    // add `template_version` to the URL query string
    if (getTemplateVersion() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%stemplate_version%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getTemplateVersion()))));
    }

    // add `update_of_demand_id` to the URL query string
    if (getUpdateOfDemandId() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%supdate_of_demand_id%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getUpdateOfDemandId()))));
    }

    // add `update_root_demand_id` to the URL query string
    if (getUpdateRootDemandId() != null) {
      joiner.add(String.format(java.util.Locale.ROOT, "%supdate_root_demand_id%s=%s", prefix, suffix, ApiClient.urlEncode(ApiClient.valueToString(getUpdateRootDemandId()))));
    }

    // add `contract_numbers` to the URL query string
    if (getContractNumbers() != null) {
      for (int i = 0; i < getContractNumbers().size(); i++) {
        if (getContractNumbers().get(i) != null) {
          joiner.add(getContractNumbers().get(i).toUrlQueryString(String.format(java.util.Locale.ROOT, "%scontract_numbers%s%s", prefix, suffix,
          "".equals(suffix) ? "" : String.format(java.util.Locale.ROOT, "%s%d%s", containerPrefix, i, containerSuffix))));
        }
      }
    }

    return joiner.toString();
  }
}

