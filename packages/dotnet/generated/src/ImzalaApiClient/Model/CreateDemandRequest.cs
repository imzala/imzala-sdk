/*
 * imzala External API
 *
 * imzala.org dış API'si — şablondan sözleşme oluşturma ve takip.  **Sürüm:** 1.18.10 · **Son güncelleme:** 2026-12-04  ## Auth Tüm istekler `X-API-Key` header'ı gerektirir. API key dashboard üzerinden oluşturulur: **API & Geliştirici** sayfası (https://app.imzala.org/developer) veya **Hesap Ayarları -> API Anahtarları**.  ## Workspace (organizasyon) Organizasyon içinde oluşturulmuş bir API anahtarı kendi organizasyonuna bağlıdır: `X-Workspace-Id` başlığı gönderilmezse anahtarın organizasyonu otomatik uygulanır; gönderilirse anahtarın organizasyonuyla aynı olmalıdır (aksi halde 403 `WORKSPACE_MISMATCH`). Kişisel anahtarlar için bu başlık gerekmez.  ## Multi-Party Variables (parti-bazlı ve ortak field'lar) `POST /api/v1/demands` payload'ında iki tip \"variables\" alanı vardır:  - `party_mapping[i].variables` — **bu partiye ait** field'lar   (örn. Kira sözleşmesinde Kiraya Veren'in `address`, `iban` field'ları) - `variables` (root) — **partilerden bağımsız** field'lar   (örn. `kira_baslangic_tarihi`, `kira_bedeli`)  Resolution sırası: 1. Item'ın template_party_id'si var ve o parti slug'ı göndermişse → uygula 2. Yoksa root `variables`'tan ara → varsa uygula 3. Yoksa atla  Dashboard'daki **API Kullanımı** tab'ı (`/sablonlar/<id>`) hangi field'in hangi gruba gittiğini gösterir. Veya yeni `GET /api/v1/templates/{id}/usage` endpoint'i aynı bilgiyi JSON olarak döner.  ## Sessiz Başarısızlık Yok `POST /api/v1/demands` cevabında `variables_ignored` array'ı, gönderdiğiniz ama şablonda eşleşmeyen slug'ları listeler. Boş olmadığında yazım hatası yapmışsınız demektir — log'ta veya dashboard'da kontrol edin.  ## Onaylayan (onay adımı) Şablonda bir taraf **Onaylayan** olarak işaretlenmişse, o şablondan oluşturulan sözleşmede bu taraf belgeyi imzalamaz, onaylar. Onaylayan içeren sözleşmelerde davetler iki aşamada gönderilir: - Sözleşme oluşturulurken (`POST /api/v1/demands`,   `POST /api/v1/demands/bulk`) ve `POST /api/v1/demands/{demandId}/dispatch`   çağrıldığında önce yalnızca onay bekleyen onaylayanlar davet edilir.   Sıralı sözleşmede (`ordered: true`) onaylayanlar da kendi sıralarıyla   davet edilir. - İmzacılar, tüm onaylayanlar onayladıktan sonra otomatik olarak davet   edilir. - Bir onaylayan sözleşmeyi reddederse imzacılar davet edilmez;   `dispatch` çağrısı da kimseye davet göndermez. - Onay vermiş bir onaylayan `dispatch` ile yeniden davet edilmez.  Onaylayan içermeyen sözleşmelerde davet davranışı değişmez.  **Kredi:** Sözleşmede bilgileri girilmiş en az bir imzacı varsa, taraf listesindeki sıraya göre ilk 3 onaylayan için kredi düşülmez; 4. ve sonraki onaylayanlar için yalnız doğrulama yöntemlerinin kredisi düşülür (imza ve koruma seviyesi kredisi düşülmez). Bilgileri girilmiş imzacı yoksa (boş bırakılan imzacı satırları sayılmaz) onaylayanlar imzacı gibi ücretlendirilir. Kural API ve toplu gönderimle oluşturulan sözleşmelerde de geçerlidir. Doğrulamasını başlatmış ya da tamamlamış bir tarafın iletişim ve kimlik bilgileri ile rolü değiştirilemez ve taraf sözleşmeden çıkarılamaz; yanlış kişiyse sözleşmeyi iptal edip yeniden gönderin. Yeniden gönderim kredi kullanır. Kural, 22 Ekim 2026'daki güncellemeden sonra gönderilen sözleşmelerde uygulanır; daha önce gönderilmiş sözleşmeler eski kurala tabidir. Bu sözleşmelerin tutarı değişmez ve `credits` alanı tahsil edilen tutarı gösterir. Daha önce oluşturulmuş ancak gönderilmemiş taslaklarda onaylayan için ayrılmış kredi gönderimde yeni kurala göre düzeltilir. Yanıtlardaki `credits` alanları ve kredi ön kontrolü aynı kuralla hesaplanır.  ## Takip numarası (`external_ref`) Sözleşmeye kendi sisteminizdeki kayıt numarasını (ör. sipariş no) ekleyebilirsiniz: `POST /demands`, `POST /demands/upload` ve `POST /demands/bulk` (satır başına `rows[i].external_ref`) ile oluştururken ya da sonradan `PATCH /demands/{id}/external-ref` ile. Değer sözleşme detayında, listede ve webhook yüklerinde döner; listede `?external_ref=` ile tam eşleşme filtrelenir.  Takip numarası benzersiz değildir: aynı değer birden çok sözleşmede olabilir. `idempotency_key` / `Idempotency-Key` ile karıştırmayın; o anahtar her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller. Webhook alıcısında tekrar işlemeyi olay `id`'si ile önleyin, `external_ref` ile değil. Kimlik numarası, e-posta veya telefon yazmayın.  ## Rate Limit - Varsayılan: API anahtarı başına **60 istek/dakika**. Aşımda `429` döner ve   gövdede `code: \"RATE_LIMIT_EXCEEDED\"` bulunur. - `Retry-After` başlığı kaç saniye beklemeniz gerektiğini bildirir; gövdedeki   `retry_after_seconds` alanı aynı değeri taşır. - Limit bilgisi standart `RateLimit-*` yanıt başlıklarıyla gelir   (`X-RateLimit-*` **değil**): `RateLimit-Limit`, `RateLimit-Remaining`,   `RateLimit-Reset`, `RateLimit-Policy`. - Anahtar başına limit yükseltilebilir; ihtiyacınız varsa bize yazın. - Bazı uçlarda daha sıkı, uç-bazlı limitler ayrıca geçerlidir:    | Uç | Limit |   |- -- -|- -- -- --|   | `POST /api/v1/timestamps` | 10 istek/dakika |   | `POST /api/v1/demands/bulk` | 5 istek/dakika |   | `POST /api/v1/demands/{id}/embed-session` | 5 istek/dakika |   | `POST /api/v1/field-templates/{id}/preview-layout` | 5 istek/dakika |  ## Hatalar Standart HTTP kodları: 400 (geçersiz veri), 401 (auth), 403 (yetki), 404 (yok), 429 (rate limit), 500 (sunucu)  `403 AI_TOOL_ACCESS_DISABLED`: organizasyon yöneticisi, organizasyonun yapay zekâ araçlarıyla erişimini kapatmıştır. Bu kontrol resmî İmzala MCP istemcisini (`User-Agent` başlığı `imzala-mcp/` ile başlayan istekler) tanır ve yalnız organizasyon çalışma alanını hedefleyen isteklerde uygulanır. Yanıt gövdesi:  ```json {   \"error\": \"AI_TOOL_ACCESS_DISABLED\",   \"code\": \"AI_TOOL_ACCESS_DISABLED\",   \"message\": \"Kurumunuz yapay zekâ araçlarının erişimini kapattı.\" } ```  ## Loglar Tüm API istekleriniz dashboard'da `Geliştirici -> Etkinlik Logu` sayfasında görünür (request body, response body, headers, status code, süre). 30 gün retention.  ## Hatırlatma Sistemi İmzalanmamış taraflara hatırlatma SMS/e-posta'sı **iki yolla** gönderilir:  **1. Otomatik (scheduled) hatırlatmalar — şablona/sözleşmeye gömülü**  Şablon (Template) seviyesinde `reminder_settings` (interval saatleri, max sayısı, kanallar) tanımlayabilirsiniz. Şablondan demand oluştururken bu değerler yeni sözleşmenin `ReminderConfig` satırına otomatik kopyalanır ve BullMQ worker'ı zamanı geldiğinde sessiz şekilde hatırlatır.  - Dashboard editörden ayarlanır: `app.imzala.org/sablonlar/<id>/duzenle`   → **Sözleşme Ayarları** → **Otomatik Hatırlatma** + **Hatırlatma Kanalı** - Veya `POST /api/v1/demands` çağrısında body'de `reminder_settings`   alanıyla **bu sözleşme için override** edebilirsiniz (şablon default'unu   ezer, sadece bu demand'a uygulanır) - Default: `{enabled: true, intervals_hours: [48], max_reminders: 1, channels: [\"email\"]}`  **2. Manuel (anlık) hatırlatma — tetikleme endpoint'i**  `POST /api/v1/demands/{id}/reminders` ile **şu an** SMS/e-posta hatırlatması gönderebilirsiniz. Anti-spam: Aynı sözleşme için son hatırlatmadan 5 dakika geçmemişse 429 `RATE_LIMITED` döner; `force: true` ile override edilebilir.  **Kişi başına sert sınırlar (override edilemez):** - Bir kişiye en fazla 3 SMS reminder gönderilebilir (otomatik scheduled +   manuel trigger toplam). - Bir kişiye en fazla 3 e-posta reminder gönderilebilir. - Sınıra ulaşan kişi response'un `details[]` listesinde   `skipped` olarak görünür (`reason: \"party_sms_cap_reached (3)\"` veya   `\"party_email_cap_reached (3)\"`); diğer kişilere gönderim devam eder. - `force: true` bu kişi-başı sınırları override etmez. - Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan   onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş   taraflar ve bir onaylayan reddettiyse tüm taraflar `details[]` içinde   `skipped` olarak `reason: \"party_not_eligible\"` ile döner.  ```bash # Default — SMS + e-posta birlikte (parti eligibility'sine göre) curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" -d '{}'  # Sadece SMS, anti-spam override curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{\"channels\": [\"sms\"], \"force\": true}' ```  Detay için **Reminders** tag'i altındaki endpoint'e bakın.  ## Webhooks imzala olay gerçekleştiğinde (sözleşme tamamlandı, taraf imzaladı vb.) sizin belirlediğiniz HTTPS URL'ye `POST` ile JSON payload gönderir. Webhook'lar dashboard'dan yönetilir: **Ayarlar -> Webhook'lar** (https://app.imzala.org/settings/webhooks). API üzerinden CRUD desteklenmez.  ### Workspace kapsamı - **Organizasyon webhook'u** (org workspace'inde oluşturulduysa) → o   organizasyon altındaki TÜM üyelerin event'lerinde tetiklenir - **Kişisel webhook** (kişisel workspace'te) → sadece sizin kendi   event'lerinizde tetiklenir  ### Olay tipleri (12) | Olay | Tetikleyici | |- -- -- -|- -- -- -- -- -- --| | `demand.created` | Yeni sözleşme oluşturuldu | | `demand.dispatched` | Sözleşme imzaya gönderildi | | `demand.completed` | Tüm taraflar imzaladı | | `demand.expired` | Sözleşme süresi doldu | | `party.signed` | Bir taraf imzaladı | | `party.viewed` | Bir taraf imza sayfasını ilk kez açtı | | `party.rejected` | Bir taraf reddetti | | `kyc.completed` | Kimlik doğrulama başarıyla tamamlandı | | `kyc.failed` | Kimlik doğrulama başarısız sonuçlandı | | `contract.expiring` | Takip edilen sözleşme bitiş tarihine yaklaşıyor | | `contract.ended` | Takip edilen sözleşmenin platformdaki bitiş tarihi geçti | | `contract.advanced` | Otomatik yenilenen sözleşmenin takip edilen bitişi ileri alındı |  > **Not (contract.\\* olayları):** Bunlar platformun **takip amaçlı** > kayıtlarıdır; sözleşmenin hukuken yenilendiğini veya sona erdiğini > BELİRTMEZ. Detay için `ContractTerm` şemasına ve `state` alanına bakın.  ### Header'lar Her istekte aşağıdaki header'lar gönderilir:  ``` Content-Type: application/json User-Agent: Imzala-Webhook/1.0 X-Imzala-Event: <olay tipi, örn. demand.completed> X-Imzala-Delivery: <delivery UUID — idempotency key> X-Imzala-Signature-256: sha256=<HMAC-SHA256 hex> ```  ### Payload zarfı Tüm olaylar aynı zarfı kullanır:  ```json {   \"id\": \"evt_abc123...\",   \"type\": \"demand.completed\",   \"created_at\": \"2026-05-07T08:30:00.000Z\",   \"data\": { \"...olay-özel alanlar...\" } } ```  - `id` — `evt_<32-hex>`. Idempotency için kullanın (DB'de unique key). - `type`: yukarıdaki 12 olay tipinden biri (lowercase). - `created_at` — olay zamanı (ISO 8601 UTC). - `data` — her olaya özel (aşağıda her olay için ayrı şema).  ### İmza doğrulama (HMAC-SHA256) Webhook oluşturduğunuzda dashboard size `whsec_<64-hex>` formatında bir secret döner — **sadece bir kez gösterilir**, güvenli yere kaydedin.  Her isteğin ham gövdesi (body) bu secret ile HMAC-SHA256 imzalanır ve `X-Imzala-Signature-256: sha256=<hex>` header'ında gönderilir. Doğrulama Node.js örneği:  ```js const crypto = require('crypto');  function verify(rawBody, header, secret) {   const expected = 'sha256=' + crypto     .createHmac('sha256', secret)     .update(rawBody, 'utf8')     .digest('hex');   return crypto.timingSafeEqual(     Buffer.from(header || '', 'utf8'),     Buffer.from(expected, 'utf8')   ); }  // Express app.post('/webhook', express.raw({ type: 'application/json' }), (req, res) => {   const sig = req.header('X-Imzala-Signature-256');   if (!verify(req.body, sig, process.env.IMZALA_WEBHOOK_SECRET)) {     return res.status(401).send('invalid signature');   }   const event = JSON.parse(req.body.toString('utf8'));   // ... event'i kuyruğa koy ve hemen 2xx dön   res.status(200).send('ok'); }); ```  > **Önemli:** Body'yi parse etmeden ham byte üzerinden imzalayın. Çoğu > framework (Express, FastAPI vs.) \"raw body\" middleware'i sağlar.  ### Yeniden deneme politikası - **Başarı:** HTTP 2xx — delivery `SENT` olarak işaretlenir. - **Başarısızlık:** 2xx dışı veya bağlantı hatası — yeniden denenir. - **Per-attempt timeout:** 10 saniye (yapılandırılabilir env: `WEBHOOK_TIMEOUT_MS`). - **Maksimum deneme:** 6 (ilk + 5 retry). - **Backoff (exponential):** 30s → 2dk → 10dk → 30dk → 2sa. - **Tükenirse:** delivery `DEAD_LETTER` olur, dashboard'dan manuel   \"Tekrar Gönder\" mümkün.  Endpoint'iniz **10 saniyeden kısa sürede 2xx dönmelidir**. Ağır işleri (DB yazma, e-posta vs.) async kuyruğa atın.  ### Idempotency Aynı olay birden fazla kez gönderilebilir (network retry, manuel redeliver, backfill). Receiver tarafında **`payload.id`** unique olduğu için bunu DB'de tek seferlik kayıt için kullanın:  ```sql CREATE TABLE imzala_webhook_seen (   event_id TEXT PRIMARY KEY,   received_at TIMESTAMPTZ DEFAULT now() ); - - INSERT ... ON CONFLICT DO NOTHING; sonuç 0 satır ise zaten gördük → skip ```  ### Backfill flag Geçmiş olayları yeniden tetiklemek (örn. webhook bug fix'inden sonra kayıp event'leri yakalamak) için bazı payload'larda `data._backfill: true` bayrağı bulunur. Bu durumda receiver:  - Loglama için kayıt edebilir - Side-effect tetikleyicilerini (ödeme, e-posta gönderme, vs.) **atlamalı** - `id` zaten görülmüşse normal flow'a devam edebilir  ```js if (event.data._backfill === true) {   await logReplay(event);   return res.status(200).send('replay accepted'); } ```  ### Manuel yeniden gönderim Dashboard'da `Ayarlar -> Webhook'lar -> <webhook> -> Teslim Geçmişi`:  - Her satırda **Tekrar Gönder** butonu (PENDING dışında her statü için) - Üstte **Son 5'i Tekrar Gönder** toplu butonu (max 50 değiştirilebilir) - Yeni delivery kaydı oluşur, orijinali bozmaz (audit trail korunur)  ### En iyi pratikler 1. Aynı `id`'yi tekrar görürseniz işlemi atla (idempotency). 2. İmzayı **timing-safe compare** ile doğrula (string equality değil). 3. 10sn'den hızlı 2xx dön; ağır işi kuyruğa at. 4. `_backfill: true` payload'larda side-effect'leri atla. 5. `X-Imzala-Delivery` UUID'sini log'la — destek talebinde bizimkiyle    eşleşmesini kolaylaştırır. 6. HTTPS endpoint kullan; secret'i env var'da sakla, koda gömme.
 *
 * The version of the OpenAPI document: 1.18.10
 * Contact: destek@imzala.org
 * Generated by: https://github.com/openapitools/openapi-generator.git
 */


using System;
using System.Collections;
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.Linq;
using System.IO;
using System.Runtime.Serialization;
using System.Text;
using System.Text.RegularExpressions;
using Newtonsoft.Json;
using Newtonsoft.Json.Converters;
using Newtonsoft.Json.Linq;
using System.ComponentModel.DataAnnotations;
using FileParameter = ImzalaApiClient.Client.FileParameter;
using OpenAPIDateConverter = ImzalaApiClient.Client.OpenAPIDateConverter;

namespace ImzalaApiClient.Model
{
    /// <summary>
    /// CreateDemandRequest
    /// </summary>
    [DataContract(Name = "CreateDemandRequest")]
    public partial class CreateDemandRequest : IValidatableObject
    {
        /// <summary>
        /// Toplama zamanı; gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Geçersiz değer 400 INVALID_DOCUMENT_COLLECTION_TIMING döner.
        /// </summary>
        /// <value>Toplama zamanı; gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Geçersiz değer 400 INVALID_DOCUMENT_COLLECTION_TIMING döner. </value>
        [JsonConverter(typeof(StringEnumConverter))]
        public enum DocumentCollectionTimingEnum
        {
            /// <summary>
            /// Enum BEFORESIGNING for value: BEFORE_SIGNING
            /// </summary>
            [EnumMember(Value = "BEFORE_SIGNING")]
            BEFORESIGNING = 1,

            /// <summary>
            /// Enum AFTERSIGNING for value: AFTER_SIGNING
            /// </summary>
            [EnumMember(Value = "AFTER_SIGNING")]
            AFTERSIGNING = 2
        }


        /// <summary>
        /// Toplama zamanı; gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Geçersiz değer 400 INVALID_DOCUMENT_COLLECTION_TIMING döner.
        /// </summary>
        /// <value>Toplama zamanı; gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Geçersiz değer 400 INVALID_DOCUMENT_COLLECTION_TIMING döner. </value>
        [DataMember(Name = "document_collection_timing", EmitDefaultValue = true)]
        public DocumentCollectionTimingEnum? DocumentCollectionTiming { get; set; }
        /// <summary>
        /// Defines AllowedSignatureVariants
        /// </summary>
        [JsonConverter(typeof(StringEnumConverter))]
        public enum AllowedSignatureVariantsEnum
        {
            /// <summary>
            /// Enum Draw for value: draw
            /// </summary>
            [EnumMember(Value = "draw")]
            Draw = 1,

            /// <summary>
            /// Enum Type for value: type
            /// </summary>
            [EnumMember(Value = "type")]
            Type = 2,

            /// <summary>
            /// Enum Upload for value: upload
            /// </summary>
            [EnumMember(Value = "upload")]
            Upload = 3,

            /// <summary>
            /// Enum Phone for value: phone
            /// </summary>
            [EnumMember(Value = "phone")]
            Phone = 4,

            /// <summary>
            /// Enum PhoneDraw for value: phone_draw
            /// </summary>
            [EnumMember(Value = "phone_draw")]
            PhoneDraw = 5
        }

        /// <summary>
        /// Sözleşme süre/yenileme takibi. Gönderilmezse şablonun takip politikası kullanılır. Tam alan kümesi ve doğrulama kuralları için &#x60;ContractTermInput&#x60; şemasına bakın (&#x60;PATCH /demands/{id}/term&#x60; ile AYNI alan adları).
        /// </summary>
        /// <value>Sözleşme süre/yenileme takibi. Gönderilmezse şablonun takip politikası kullanılır. Tam alan kümesi ve doğrulama kuralları için &#x60;ContractTermInput&#x60; şemasına bakın (&#x60;PATCH /demands/{id}/term&#x60; ile AYNI alan adları). </value>
        [JsonConverter(typeof(StringEnumConverter))]
        public enum TermStartModeEnum
        {
            /// <summary>
            /// Enum FIXEDDATE for value: FIXED_DATE
            /// </summary>
            [EnumMember(Value = "FIXED_DATE")]
            FIXEDDATE = 1,

            /// <summary>
            /// Enum ONFIRSTSIGNATURE for value: ON_FIRST_SIGNATURE
            /// </summary>
            [EnumMember(Value = "ON_FIRST_SIGNATURE")]
            ONFIRSTSIGNATURE = 2,

            /// <summary>
            /// Enum ONCOMPLETION for value: ON_COMPLETION
            /// </summary>
            [EnumMember(Value = "ON_COMPLETION")]
            ONCOMPLETION = 3
        }


        /// <summary>
        /// Sözleşme süre/yenileme takibi. Gönderilmezse şablonun takip politikası kullanılır. Tam alan kümesi ve doğrulama kuralları için &#x60;ContractTermInput&#x60; şemasına bakın (&#x60;PATCH /demands/{id}/term&#x60; ile AYNI alan adları).
        /// </summary>
        /// <value>Sözleşme süre/yenileme takibi. Gönderilmezse şablonun takip politikası kullanılır. Tam alan kümesi ve doğrulama kuralları için &#x60;ContractTermInput&#x60; şemasına bakın (&#x60;PATCH /demands/{id}/term&#x60; ile AYNI alan adları). </value>
        [DataMember(Name = "term_start_mode", EmitDefaultValue = false)]
        public TermStartModeEnum? TermStartMode { get; set; }
        /// <summary>
        /// Defines RenewalType
        /// </summary>
        [JsonConverter(typeof(StringEnumConverter))]
        public enum RenewalTypeEnum
        {
            /// <summary>
            /// Enum AUTORENEW for value: AUTO_RENEW
            /// </summary>
            [EnumMember(Value = "AUTO_RENEW")]
            AUTORENEW = 1,

            /// <summary>
            /// Enum FIXEDTERM for value: FIXED_TERM
            /// </summary>
            [EnumMember(Value = "FIXED_TERM")]
            FIXEDTERM = 2
        }


        /// <summary>
        /// Gets or Sets RenewalType
        /// </summary>
        [DataMember(Name = "renewal_type", EmitDefaultValue = false)]
        public RenewalTypeEnum? RenewalType { get; set; }
        /// <summary>
        /// Initializes a new instance of the <see cref="CreateDemandRequest" /> class.
        /// </summary>
        [JsonConstructorAttribute]
        protected CreateDemandRequest() { }
        /// <summary>
        /// Initializes a new instance of the <see cref="CreateDemandRequest" /> class.
        /// </summary>
        /// <param name="templateId">GET /api/v1/templates listesinden veya dashboard&#39;dan kopyalayın (required).</param>
        /// <param name="title">Sözleşme başlığı (yoksa template adı kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. .</param>
        /// <param name="description">description.</param>
        /// <param name="idempotencyKey">&#x60;Idempotency-Key&#x60; başlığının gövde karşılığı; başlık ekleyemeyen istemciler için. İkisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;. .</param>
        /// <param name="force">Kopya kapısını bilerek geç. Yalnız idempotency anahtarı GÖNDERİLMEYEN çağrılarda anlamlıdır: aynı şablondan aynı taraflara aynı başlık ve değişkenlerle 10 dakika içinde ikinci bir sözleşmeyi kasten göndermek için. .</param>
        /// <param name="partyMapping">partyMapping (required).</param>
        /// <param name="documents">documents.</param>
        /// <param name="variables">**Root scope** — partilerden bağımsız field&#39;lara gönderilen değerler. Item&#39;ın template_party_id&#39;si NULL ise (partisiz) buradan dolar. Multi-party şablonda kira_baslangic_tarihi gibi paylaşılan field&#39;lar.  **Kaşe alanları:** Değer bir &#x60;StampData&#x60; NESNESİ ise ve slug bir kaşe alanına aitse, sözleşme oluşturulurken o kaşe &#x60;PATCH /api/v1/demands/{id}/items/{itemId}/stamp&#x60; ile aynı kurallarla doldurulur (gönderenin kaşesi yapılandırılmış veriyle; imzalayanın dolduracağı kaşeye düzenlenebilir ön değer). Aynı slug birden fazla belgede geçiyorsa hepsine yazılır; öncelik kuralları &#x60;variables&#x60; ile aynıdır (bkz. &#x60;document_variables&#x60;). Nesne değer yalnız kaşe slug&#39;ına verilebilir: kaşe olmayan ya da gönderilecek belgelerde bulunmayan slug 400 &#x60;INVALID_VARIABLES&#x60; (&#x60;details.reason: object_value_for_non_stamp&#x60;), geçersiz kaşe verisi 400 &#x60;INVALID_STAMP_DATA&#x60; döner; ikisinde de sözleşme oluşturulmaz, kredi düşülmez. Kaşe slug&#39;ına düz metin (string ya da number) gönderilirse firma adı (&#x60;companyName&#x60;) olarak yazılır ve &#x60;variables_applied&#x60; içinde sayılır; alt alanlar (vergi dairesi, vergi no, adres) için nesne gönderin. Düz metin yalnız gönderenin kaşesine (&#x60;INLINE&#x60;) yazılır; imzalayanın dolduracağı ya da kütüphaneden gelen kaşeye, boş değere, &#x60;null&#x60; / boolean değere ve 500 karakteri aşan metne uygulanmaz, bu durumda slug &#x60;variables_ignored&#x60; içinde görünür (istek reddedilmez, metin kırpılmaz). Aynı slug&#39;a hem düz metin hem nesne gelirse nesne kazanır; nesne &#x60;companyName&#x60; taşımıyorsa düz metin firma adı olarak kalır. Bu kurallar toplu uçlarda da geçerlidir. Toplu uçlar nesne değeri desteklemez (400 &#x60;INVALID_VARIABLES&#x60;, &#x60;details.reason: unsupported_endpoint&#x60;). .</param>
        /// <param name="hasTimestamp">TÜBİTAK zaman damgası (default to false).</param>
        /// <param name="dispatchNotifications">&#x60;false&#x60; verilirse sözleşme yalnız oluşturulur, davet gönderilmez; daha sonra &#x60;POST /api/v1/demands/{demandId}/dispatch&#x60; ile gönderilir (çok-belgeli zarf akışında belgeler bu arada eklenir). Varsayılan açık: davetler oluşturma anında gider.  (default to true).</param>
        /// <param name="sendSmsNotifications">sendSmsNotifications (default to true).</param>
        /// <param name="sendEmailNotifications">sendEmailNotifications (default to true).</param>
        /// <param name="smsTitle">SMS gönderici adı (default to &quot;CODECK&quot;).</param>
        /// <param name="smsContent">Custom SMS gövdesi. **Sadece** çağıran organizasyon **PRO veya ENTERPRISE planda** ise ve aktif &#x60;OrganizationSmsConfig&#x60; (sender_name dolu) varsa kabul edilir; aksi halde 403 &#x60;SMS_CUSTOMIZATION_NOT_ALLOWED&#x60; döner.  FREE/BASIC planda olan veya kendi SMS sağlayıcısı tanımlı olmayan müşterilerin marka itibarını korumak için sistem default sağlayıcısı (Codeck NetGSM) ile gönderim yapılır ve özel metin reddedilir. Kendi sağlayıcınızı tanımlamak için Dashboard → Organizasyon → SMS Ayarları sayfasını kullanın.  Boş string / null gönderirseniz \&quot;clear\&quot; olarak yorumlanır (gating&#39;den geçer). .</param>
        /// <param name="emailContent">Custom e-posta gövdesi.</param>
        /// <param name="expiryDate">expiryDate.</param>
        /// <param name="requireTcVerification">requireTcVerification (default to false).</param>
        /// <param name="requireBiometricVerification">requireBiometricVerification (default to false).</param>
        /// <param name="reminderSettings">Bu sözleşme için hatırlatma ayarlarını **şablon default&#39;unu override** ederek belirtir. Yollanmazsa şablonun &#x60;reminder_*&#x60; alanları kullanılır (PUT /api/templates/:id ile dashboard&#39;dan kaydedilen değerler); şablonda da yoksa &#x60;{enabled:true, intervals_hours:[48], max_reminders:1, channels:[\&quot;email\&quot;]}&#x60; default&#39;u uygulanır. Demand oluşumunda &#x60;ReminderConfig&#x60; satırı yaratılır ve BullMQ kuyruğuna scheduled hatırlatmalar yazılır. .</param>
        public CreateDemandRequest(Guid templateId = default, string title = default, string description = default, string idempotencyKey = default, bool force = default, List<PartyMappingInput> partyMapping = default, DocumentSelectionInput documents = default, Dictionary<string, PartyMappingInputVariablesValue> variables = default, bool hasTimestamp = false, bool dispatchNotifications = true, bool sendSmsNotifications = true, bool sendEmailNotifications = true, string smsTitle = @"CODECK", string smsContent = default, string emailContent = default, DateTime expiryDate = default, bool requireTcVerification = false, bool requireBiometricVerification = false, ReminderSettings reminderSettings = default)
        {
            this.TemplateId = templateId;
            // to ensure "partyMapping" is required (not null)
            if (partyMapping == null)
            {
                throw new ArgumentNullException("partyMapping is a required property for CreateDemandRequest and cannot be null");
            }
            this.PartyMapping = partyMapping;
            this.Title = title;
            this.Description = description;
            this.IdempotencyKey = idempotencyKey;
            this.Force = force;
            this.Documents = documents;
            this.Variables = variables;
            this.HasTimestamp = hasTimestamp;
            this.DispatchNotifications = dispatchNotifications;
            this.SendSmsNotifications = sendSmsNotifications;
            this.SendEmailNotifications = sendEmailNotifications;
            // use default value if no "smsTitle" provided
            this.SmsTitle = smsTitle ?? @"CODECK";
            this.SmsContent = smsContent;
            this.EmailContent = emailContent;
            this.ExpiryDate = expiryDate;
            this.RequireTcVerification = requireTcVerification;
            this.RequireBiometricVerification = requireBiometricVerification;
            this.ReminderSettings = reminderSettings;
        }

        /// <summary>
        /// Belge Toplama açılsın mı? Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin değer true ise bir Belge Toplama şablonu gerekir. false devralınan toplamayı kapatır; açıkça verilen document_collection_template_id yine doğrulanır.
        /// </summary>
        /// <value>Belge Toplama açılsın mı? Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin değer true ise bir Belge Toplama şablonu gerekir. false devralınan toplamayı kapatır; açıkça verilen document_collection_template_id yine doğrulanır. </value>
        [DataMember(Name = "document_collection_enabled", EmitDefaultValue = true)]
        public bool? DocumentCollectionEnabled { get; set; }

        /// <summary>
        /// Mevcut Belge Toplama şablonunun kimliği. Gönderilmezse, null veya boş dize ise etkin toplama açıkken sözleşme şablonundaki seçim devralınır. Açıkça verilen dolu kimlik, toplama false olsa da doğrulanır. Seçim aktif ve aynı çalışma alanına ait olmalıdır; bulunamazsa, arşivliyse, kapsam dışıysa veya kimlik metin değilse 404 DOCUMENT_COLLECTION_TEMPLATE_NOT_FOUND döner.
        /// </summary>
        /// <value>Mevcut Belge Toplama şablonunun kimliği. Gönderilmezse, null veya boş dize ise etkin toplama açıkken sözleşme şablonundaki seçim devralınır. Açıkça verilen dolu kimlik, toplama false olsa da doğrulanır. Seçim aktif ve aynı çalışma alanına ait olmalıdır; bulunamazsa, arşivliyse, kapsam dışıysa veya kimlik metin değilse 404 DOCUMENT_COLLECTION_TEMPLATE_NOT_FOUND döner. </value>
        [DataMember(Name = "document_collection_template_id", EmitDefaultValue = true)]
        public Guid? DocumentCollectionTemplateId { get; set; }

        /// <summary>
        /// Zorunlu belgeler tamamlanana kadar imzalamayı engelleme ayarı. Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin AFTER_SIGNING zamanında true false olarak normalleştirilir. Boolean alanlara boolean veya null dışında değer verilirse 400 INVALID_DOCUMENT_COLLECTION_FLAG döner.
        /// </summary>
        /// <value>Zorunlu belgeler tamamlanana kadar imzalamayı engelleme ayarı. Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin AFTER_SIGNING zamanında true false olarak normalleştirilir. Boolean alanlara boolean veya null dışında değer verilirse 400 INVALID_DOCUMENT_COLLECTION_FLAG döner. </value>
        [DataMember(Name = "document_collection_block_signing", EmitDefaultValue = true)]
        public bool? DocumentCollectionBlockSigning { get; set; }

        /// <summary>
        /// GET /api/v1/templates listesinden veya dashboard&#39;dan kopyalayın
        /// </summary>
        /// <value>GET /api/v1/templates listesinden veya dashboard&#39;dan kopyalayın</value>
        [DataMember(Name = "template_id", IsRequired = true, EmitDefaultValue = true)]
        public Guid TemplateId { get; set; }

        /// <summary>
        /// Sözleşme başlığı (yoksa template adı kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın.
        /// </summary>
        /// <value>Sözleşme başlığı (yoksa template adı kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. </value>
        [DataMember(Name = "title", EmitDefaultValue = false)]
        public string Title { get; set; }

        /// <summary>
        /// Gets or Sets Description
        /// </summary>
        [DataMember(Name = "description", EmitDefaultValue = false)]
        public string Description { get; set; }

        /// <summary>
        /// Kendi sisteminizdeki kayıt numarası (ör. sipariş no). Benzersiz olması gerekmez; aynı değerle birden çok sözleşme listelenebilir. Kimlik numarası, e-posta veya telefon yazmayın.  En fazla 255 karakter. Baştaki ve sondaki boşluklar kırpılır; boş dize &#x60;null&#x60; sayılır. Metin olmayan değer ya da satır sonu, sekme, kontrol veya görünmez yön karakteri içeren değer &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner; hata mesajı gönderdiğiniz değeri içermez. Eşleşme tam ve büyük/küçük harf duyarlıdır.  &#x60;idempotency_key&#x60; ile farkı: idempotency anahtarı her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller; takip numarası ise tekrar edebilir ve tekrar korumasının yerine geçmez. Aynı &#x60;Idempotency-Key&#x60; ile farklı bir takip numarası gönderilirse istek farklı içerik sayılır (&#x60;409 IDEMPOTENCY_KEY_REUSED&#x60;). Kimlik doğrulama (KYC) uçlarındaki &#x60;external_ref&#x60; alanından farklı olarak benzersizlik kuralı yoktur.  Tanımlı değilse &#x60;null&#x60; döner. Sonradan &#x60;PATCH /api/v1/demands/{id}/external-ref&#x60; ile değiştirilebilir. İmzacılara gösterilmez.
        /// </summary>
        /// <value>Kendi sisteminizdeki kayıt numarası (ör. sipariş no). Benzersiz olması gerekmez; aynı değerle birden çok sözleşme listelenebilir. Kimlik numarası, e-posta veya telefon yazmayın.  En fazla 255 karakter. Baştaki ve sondaki boşluklar kırpılır; boş dize &#x60;null&#x60; sayılır. Metin olmayan değer ya da satır sonu, sekme, kontrol veya görünmez yön karakteri içeren değer &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner; hata mesajı gönderdiğiniz değeri içermez. Eşleşme tam ve büyük/küçük harf duyarlıdır.  &#x60;idempotency_key&#x60; ile farkı: idempotency anahtarı her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller; takip numarası ise tekrar edebilir ve tekrar korumasının yerine geçmez. Aynı &#x60;Idempotency-Key&#x60; ile farklı bir takip numarası gönderilirse istek farklı içerik sayılır (&#x60;409 IDEMPOTENCY_KEY_REUSED&#x60;). Kimlik doğrulama (KYC) uçlarındaki &#x60;external_ref&#x60; alanından farklı olarak benzersizlik kuralı yoktur.  Tanımlı değilse &#x60;null&#x60; döner. Sonradan &#x60;PATCH /api/v1/demands/{id}/external-ref&#x60; ile değiştirilebilir. İmzacılara gösterilmez. </value>
        /*
        <example>SIP-2026-00042</example>
        */
        [DataMember(Name = "external_ref", EmitDefaultValue = true)]
        public string ExternalRef { get; set; }

        /// <summary>
        /// &#x60;Idempotency-Key&#x60; başlığının gövde karşılığı; başlık ekleyemeyen istemciler için. İkisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.
        /// </summary>
        /// <value>&#x60;Idempotency-Key&#x60; başlığının gövde karşılığı; başlık ekleyemeyen istemciler için. İkisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;. </value>
        [DataMember(Name = "idempotency_key", EmitDefaultValue = false)]
        public string IdempotencyKey { get; set; }

        /// <summary>
        /// Kopya kapısını bilerek geç. Yalnız idempotency anahtarı GÖNDERİLMEYEN çağrılarda anlamlıdır: aynı şablondan aynı taraflara aynı başlık ve değişkenlerle 10 dakika içinde ikinci bir sözleşmeyi kasten göndermek için.
        /// </summary>
        /// <value>Kopya kapısını bilerek geç. Yalnız idempotency anahtarı GÖNDERİLMEYEN çağrılarda anlamlıdır: aynı şablondan aynı taraflara aynı başlık ve değişkenlerle 10 dakika içinde ikinci bir sözleşmeyi kasten göndermek için. </value>
        [DataMember(Name = "force", EmitDefaultValue = true)]
        public bool Force { get; set; }

        /// <summary>
        /// Gets or Sets PartyMapping
        /// </summary>
        [DataMember(Name = "party_mapping", IsRequired = true, EmitDefaultValue = true)]
        public List<PartyMappingInput> PartyMapping { get; set; }

        /// <summary>
        /// Gets or Sets Documents
        /// </summary>
        [DataMember(Name = "documents", EmitDefaultValue = false)]
        public DocumentSelectionInput Documents { get; set; }

        /// <summary>
        /// **Root scope** — partilerden bağımsız field&#39;lara gönderilen değerler. Item&#39;ın template_party_id&#39;si NULL ise (partisiz) buradan dolar. Multi-party şablonda kira_baslangic_tarihi gibi paylaşılan field&#39;lar.  **Kaşe alanları:** Değer bir &#x60;StampData&#x60; NESNESİ ise ve slug bir kaşe alanına aitse, sözleşme oluşturulurken o kaşe &#x60;PATCH /api/v1/demands/{id}/items/{itemId}/stamp&#x60; ile aynı kurallarla doldurulur (gönderenin kaşesi yapılandırılmış veriyle; imzalayanın dolduracağı kaşeye düzenlenebilir ön değer). Aynı slug birden fazla belgede geçiyorsa hepsine yazılır; öncelik kuralları &#x60;variables&#x60; ile aynıdır (bkz. &#x60;document_variables&#x60;). Nesne değer yalnız kaşe slug&#39;ına verilebilir: kaşe olmayan ya da gönderilecek belgelerde bulunmayan slug 400 &#x60;INVALID_VARIABLES&#x60; (&#x60;details.reason: object_value_for_non_stamp&#x60;), geçersiz kaşe verisi 400 &#x60;INVALID_STAMP_DATA&#x60; döner; ikisinde de sözleşme oluşturulmaz, kredi düşülmez. Kaşe slug&#39;ına düz metin (string ya da number) gönderilirse firma adı (&#x60;companyName&#x60;) olarak yazılır ve &#x60;variables_applied&#x60; içinde sayılır; alt alanlar (vergi dairesi, vergi no, adres) için nesne gönderin. Düz metin yalnız gönderenin kaşesine (&#x60;INLINE&#x60;) yazılır; imzalayanın dolduracağı ya da kütüphaneden gelen kaşeye, boş değere, &#x60;null&#x60; / boolean değere ve 500 karakteri aşan metne uygulanmaz, bu durumda slug &#x60;variables_ignored&#x60; içinde görünür (istek reddedilmez, metin kırpılmaz). Aynı slug&#39;a hem düz metin hem nesne gelirse nesne kazanır; nesne &#x60;companyName&#x60; taşımıyorsa düz metin firma adı olarak kalır. Bu kurallar toplu uçlarda da geçerlidir. Toplu uçlar nesne değeri desteklemez (400 &#x60;INVALID_VARIABLES&#x60;, &#x60;details.reason: unsupported_endpoint&#x60;).
        /// </summary>
        /// <value>**Root scope** — partilerden bağımsız field&#39;lara gönderilen değerler. Item&#39;ın template_party_id&#39;si NULL ise (partisiz) buradan dolar. Multi-party şablonda kira_baslangic_tarihi gibi paylaşılan field&#39;lar.  **Kaşe alanları:** Değer bir &#x60;StampData&#x60; NESNESİ ise ve slug bir kaşe alanına aitse, sözleşme oluşturulurken o kaşe &#x60;PATCH /api/v1/demands/{id}/items/{itemId}/stamp&#x60; ile aynı kurallarla doldurulur (gönderenin kaşesi yapılandırılmış veriyle; imzalayanın dolduracağı kaşeye düzenlenebilir ön değer). Aynı slug birden fazla belgede geçiyorsa hepsine yazılır; öncelik kuralları &#x60;variables&#x60; ile aynıdır (bkz. &#x60;document_variables&#x60;). Nesne değer yalnız kaşe slug&#39;ına verilebilir: kaşe olmayan ya da gönderilecek belgelerde bulunmayan slug 400 &#x60;INVALID_VARIABLES&#x60; (&#x60;details.reason: object_value_for_non_stamp&#x60;), geçersiz kaşe verisi 400 &#x60;INVALID_STAMP_DATA&#x60; döner; ikisinde de sözleşme oluşturulmaz, kredi düşülmez. Kaşe slug&#39;ına düz metin (string ya da number) gönderilirse firma adı (&#x60;companyName&#x60;) olarak yazılır ve &#x60;variables_applied&#x60; içinde sayılır; alt alanlar (vergi dairesi, vergi no, adres) için nesne gönderin. Düz metin yalnız gönderenin kaşesine (&#x60;INLINE&#x60;) yazılır; imzalayanın dolduracağı ya da kütüphaneden gelen kaşeye, boş değere, &#x60;null&#x60; / boolean değere ve 500 karakteri aşan metne uygulanmaz, bu durumda slug &#x60;variables_ignored&#x60; içinde görünür (istek reddedilmez, metin kırpılmaz). Aynı slug&#39;a hem düz metin hem nesne gelirse nesne kazanır; nesne &#x60;companyName&#x60; taşımıyorsa düz metin firma adı olarak kalır. Bu kurallar toplu uçlarda da geçerlidir. Toplu uçlar nesne değeri desteklemez (400 &#x60;INVALID_VARIABLES&#x60;, &#x60;details.reason: unsupported_endpoint&#x60;). </value>
        /*
        <example>{&quot;kira_baslangic_tarihi&quot;:&quot;2026-10-01&quot;,&quot;firma_kasesi&quot;:{&quot;companyName&quot;:&quot;Örnek Ltd.&quot;,&quot;taxNumber&quot;:&quot;1234567890&quot;,&quot;taxOffice&quot;:&quot;Kadıköy&quot;,&quot;companyAddress&quot;:&quot;Kadıköy, İstanbul&quot;}}</example>
        */
        [DataMember(Name = "variables", EmitDefaultValue = false)]
        public Dictionary<string, PartyMappingInputVariablesValue> Variables { get; set; }

        /// <summary>
        /// Çok belgeli şablonda BELGE BAŞINA ortak değerler (o belgedeki tüm taraflar ve partisiz alanlar için). Opsiyoneldir; göndermezseniz &#x60;variables&#x60; ve &#x60;party_mapping[].variables&#x60; eskisi gibi çalışır.  Öncelik (alan bazında; bir seviyede anahtar yoksa bir alttakine düşer, açıkça gönderilen boş metin ya da null o seviyede kalır): 1. &#x60;party_mapping[i].document_variables[belge][slug]&#x60; 2. &#x60;document_variables[belge][slug]&#x60; 3. &#x60;party_mapping[i].variables[slug]&#x60; 4. &#x60;variables[slug]&#x60;  Şablona ait olmayan ya da bu istekte gönderilmeyen belge kimliği 400 &#x60;INVALID_DOCUMENT_VARIABLES&#x60; ile reddedilir; sözleşme oluşturulmaz, kredi düşülmez, davet gönderilmez.
        /// </summary>
        /// <value>Çok belgeli şablonda BELGE BAŞINA ortak değerler (o belgedeki tüm taraflar ve partisiz alanlar için). Opsiyoneldir; göndermezseniz &#x60;variables&#x60; ve &#x60;party_mapping[].variables&#x60; eskisi gibi çalışır.  Öncelik (alan bazında; bir seviyede anahtar yoksa bir alttakine düşer, açıkça gönderilen boş metin ya da null o seviyede kalır): 1. &#x60;party_mapping[i].document_variables[belge][slug]&#x60; 2. &#x60;document_variables[belge][slug]&#x60; 3. &#x60;party_mapping[i].variables[slug]&#x60; 4. &#x60;variables[slug]&#x60;  Şablona ait olmayan ya da bu istekte gönderilmeyen belge kimliği 400 &#x60;INVALID_DOCUMENT_VARIABLES&#x60; ile reddedilir; sözleşme oluşturulmaz, kredi düşülmez, davet gönderilmez. </value>
        [DataMember(Name = "document_variables", EmitDefaultValue = false)]
        public Dictionary<string, Dictionary<string, PartyMappingInputVariablesValue>> DocumentVariables { get; set; }

        /// <summary>
        /// TÜBİTAK zaman damgası
        /// </summary>
        /// <value>TÜBİTAK zaman damgası</value>
        [DataMember(Name = "has_timestamp", EmitDefaultValue = true)]
        public bool HasTimestamp { get; set; }

        /// <summary>
        /// İmzacının kullanabileceği dijital imza yöntemleri ve görünme sırası. Dizinin SIRASI imza ekranındaki sekme sırasıdır; listede olmayan yöntem o sözleşmede kapalıdır. Değerler: &#x60;draw&#x60; (parmakla veya fareyle çizerek), &#x60;type&#x60; (adını yazarak), &#x60;upload&#x60; (imza görselini dosya olarak yükleyerek), &#x60;phone&#x60; (telefonda çizerek).  Gönderilmezse (veya &#x60;null&#x60; gönderilirse) şablonun ayarı, şablonda da tanımlı değilse organizasyonun ayarı geçerli olur; hiçbiri tanımlı değilse dört yöntem varsayılan sırayla açıktır.  Bu alan toleranslı okunur: boş dizi, dizi olmayan bir değer veya tanınmayan bir değer gönderilirse alan YOK SAYILIR ve üst katmandan devralınır. Yani boş dizi göndermek \&quot;tüm yöntemleri kapat\&quot; anlamına GELMEZ; en az bir yöntem her zaman açık kalır. Büyük harfli değerler (&#x60;DRAW&#x60;) kabul edilir, tekrar eden değerler teke indirilir.  Yalnız &#x60;phone&#x60; içeren bir liste reddedilir (400 &#x60;SIGNATURE_VARIANTS_PHONE_ONLY&#x60;): telefonda çizim mobil cihazda kullanılamadığı için tek başına bırakılırsa imzacı yöntemsiz kalır. En az bir &#x60;phone&#x60; olmayan yöntem bırakın.  &#x60;phone_draw&#x60; (\&quot;Yalnız telefonda çizerek\&quot;) ayrı bir moddur ve YALNIZ tek başına gönderilir: &#x60;[\&quot;phone_draw\&quot;]&#x60;. Bilgisayardan açan imzacı yalnız QR kod ile telefona yönlendirilir ve imzasını telefonda çizer; telefondan açan imzacı yalnız çizerek imzalar. Başka bir yöntemle birlikte gönderilirse 400 &#x60;SIGNATURE_VARIANTS_PHONE_DRAW_EXCLUSIVE&#x60; döner.  Ayar sözleşme düzeyindedir; imzacı bazında farklılaştırılamaz. &#x60;party_mapping&#x60; girdilerine yazılan böyle bir alan yok sayılır.
        /// </summary>
        /// <value>İmzacının kullanabileceği dijital imza yöntemleri ve görünme sırası. Dizinin SIRASI imza ekranındaki sekme sırasıdır; listede olmayan yöntem o sözleşmede kapalıdır. Değerler: &#x60;draw&#x60; (parmakla veya fareyle çizerek), &#x60;type&#x60; (adını yazarak), &#x60;upload&#x60; (imza görselini dosya olarak yükleyerek), &#x60;phone&#x60; (telefonda çizerek).  Gönderilmezse (veya &#x60;null&#x60; gönderilirse) şablonun ayarı, şablonda da tanımlı değilse organizasyonun ayarı geçerli olur; hiçbiri tanımlı değilse dört yöntem varsayılan sırayla açıktır.  Bu alan toleranslı okunur: boş dizi, dizi olmayan bir değer veya tanınmayan bir değer gönderilirse alan YOK SAYILIR ve üst katmandan devralınır. Yani boş dizi göndermek \&quot;tüm yöntemleri kapat\&quot; anlamına GELMEZ; en az bir yöntem her zaman açık kalır. Büyük harfli değerler (&#x60;DRAW&#x60;) kabul edilir, tekrar eden değerler teke indirilir.  Yalnız &#x60;phone&#x60; içeren bir liste reddedilir (400 &#x60;SIGNATURE_VARIANTS_PHONE_ONLY&#x60;): telefonda çizim mobil cihazda kullanılamadığı için tek başına bırakılırsa imzacı yöntemsiz kalır. En az bir &#x60;phone&#x60; olmayan yöntem bırakın.  &#x60;phone_draw&#x60; (\&quot;Yalnız telefonda çizerek\&quot;) ayrı bir moddur ve YALNIZ tek başına gönderilir: &#x60;[\&quot;phone_draw\&quot;]&#x60;. Bilgisayardan açan imzacı yalnız QR kod ile telefona yönlendirilir ve imzasını telefonda çizer; telefondan açan imzacı yalnız çizerek imzalar. Başka bir yöntemle birlikte gönderilirse 400 &#x60;SIGNATURE_VARIANTS_PHONE_DRAW_EXCLUSIVE&#x60; döner.  Ayar sözleşme düzeyindedir; imzacı bazında farklılaştırılamaz. &#x60;party_mapping&#x60; girdilerine yazılan böyle bir alan yok sayılır. </value>
        /*
        <example>[&quot;type&quot;,&quot;draw&quot;]</example>
        */
        [DataMember(Name = "allowed_signature_variants", EmitDefaultValue = true)]
        public List<CreateDemandRequest.AllowedSignatureVariantsEnum> AllowedSignatureVariants { get; set; }

        /// <summary>
        /// &#x60;false&#x60; verilirse sözleşme yalnız oluşturulur, davet gönderilmez; daha sonra &#x60;POST /api/v1/demands/{demandId}/dispatch&#x60; ile gönderilir (çok-belgeli zarf akışında belgeler bu arada eklenir). Varsayılan açık: davetler oluşturma anında gider.
        /// </summary>
        /// <value>&#x60;false&#x60; verilirse sözleşme yalnız oluşturulur, davet gönderilmez; daha sonra &#x60;POST /api/v1/demands/{demandId}/dispatch&#x60; ile gönderilir (çok-belgeli zarf akışında belgeler bu arada eklenir). Varsayılan açık: davetler oluşturma anında gider. </value>
        [DataMember(Name = "dispatch_notifications", EmitDefaultValue = true)]
        public bool DispatchNotifications { get; set; }

        /// <summary>
        /// Gets or Sets SendSmsNotifications
        /// </summary>
        [DataMember(Name = "send_sms_notifications", EmitDefaultValue = true)]
        public bool SendSmsNotifications { get; set; }

        /// <summary>
        /// Gets or Sets SendEmailNotifications
        /// </summary>
        [DataMember(Name = "send_email_notifications", EmitDefaultValue = true)]
        public bool SendEmailNotifications { get; set; }

        /// <summary>
        /// SMS gönderici adı
        /// </summary>
        /// <value>SMS gönderici adı</value>
        [DataMember(Name = "sms_title", EmitDefaultValue = false)]
        public string SmsTitle { get; set; }

        /// <summary>
        /// Custom SMS gövdesi. **Sadece** çağıran organizasyon **PRO veya ENTERPRISE planda** ise ve aktif &#x60;OrganizationSmsConfig&#x60; (sender_name dolu) varsa kabul edilir; aksi halde 403 &#x60;SMS_CUSTOMIZATION_NOT_ALLOWED&#x60; döner.  FREE/BASIC planda olan veya kendi SMS sağlayıcısı tanımlı olmayan müşterilerin marka itibarını korumak için sistem default sağlayıcısı (Codeck NetGSM) ile gönderim yapılır ve özel metin reddedilir. Kendi sağlayıcınızı tanımlamak için Dashboard → Organizasyon → SMS Ayarları sayfasını kullanın.  Boş string / null gönderirseniz \&quot;clear\&quot; olarak yorumlanır (gating&#39;den geçer).
        /// </summary>
        /// <value>Custom SMS gövdesi. **Sadece** çağıran organizasyon **PRO veya ENTERPRISE planda** ise ve aktif &#x60;OrganizationSmsConfig&#x60; (sender_name dolu) varsa kabul edilir; aksi halde 403 &#x60;SMS_CUSTOMIZATION_NOT_ALLOWED&#x60; döner.  FREE/BASIC planda olan veya kendi SMS sağlayıcısı tanımlı olmayan müşterilerin marka itibarını korumak için sistem default sağlayıcısı (Codeck NetGSM) ile gönderim yapılır ve özel metin reddedilir. Kendi sağlayıcınızı tanımlamak için Dashboard → Organizasyon → SMS Ayarları sayfasını kullanın.  Boş string / null gönderirseniz \&quot;clear\&quot; olarak yorumlanır (gating&#39;den geçer). </value>
        [DataMember(Name = "sms_content", EmitDefaultValue = false)]
        public string SmsContent { get; set; }

        /// <summary>
        /// Custom e-posta gövdesi
        /// </summary>
        /// <value>Custom e-posta gövdesi</value>
        [DataMember(Name = "email_content", EmitDefaultValue = false)]
        public string EmailContent { get; set; }

        /// <summary>
        /// Gets or Sets ExpiryDate
        /// </summary>
        [DataMember(Name = "expiry_date", EmitDefaultValue = false)]
        public DateTime ExpiryDate { get; set; }

        /// <summary>
        /// Gets or Sets RequireTcVerification
        /// </summary>
        [DataMember(Name = "require_tc_verification", EmitDefaultValue = true)]
        public bool RequireTcVerification { get; set; }

        /// <summary>
        /// Gets or Sets RequireBiometricVerification
        /// </summary>
        [DataMember(Name = "require_biometric_verification", EmitDefaultValue = true)]
        public bool RequireBiometricVerification { get; set; }

        /// <summary>
        /// Bu sözleşme için hatırlatma ayarlarını **şablon default&#39;unu override** ederek belirtir. Yollanmazsa şablonun &#x60;reminder_*&#x60; alanları kullanılır (PUT /api/templates/:id ile dashboard&#39;dan kaydedilen değerler); şablonda da yoksa &#x60;{enabled:true, intervals_hours:[48], max_reminders:1, channels:[\&quot;email\&quot;]}&#x60; default&#39;u uygulanır. Demand oluşumunda &#x60;ReminderConfig&#x60; satırı yaratılır ve BullMQ kuyruğuna scheduled hatırlatmalar yazılır.
        /// </summary>
        /// <value>Bu sözleşme için hatırlatma ayarlarını **şablon default&#39;unu override** ederek belirtir. Yollanmazsa şablonun &#x60;reminder_*&#x60; alanları kullanılır (PUT /api/templates/:id ile dashboard&#39;dan kaydedilen değerler); şablonda da yoksa &#x60;{enabled:true, intervals_hours:[48], max_reminders:1, channels:[\&quot;email\&quot;]}&#x60; default&#39;u uygulanır. Demand oluşumunda &#x60;ReminderConfig&#x60; satırı yaratılır ve BullMQ kuyruğuna scheduled hatırlatmalar yazılır. </value>
        [DataMember(Name = "reminder_settings", EmitDefaultValue = false)]
        public ReminderSettings ReminderSettings { get; set; }

        /// <summary>
        /// Yalnız term_start_mode: FIXED_DATE iken kullanılır.
        /// </summary>
        /// <value>Yalnız term_start_mode: FIXED_DATE iken kullanılır.</value>
        [DataMember(Name = "term_start_date", EmitDefaultValue = false)]
        public DateOnly? TermStartDate { get; set; }

        /// <summary>
        /// Gets or Sets TermDurationMonths
        /// </summary>
        [DataMember(Name = "term_duration_months", EmitDefaultValue = false)]
        public int? TermDurationMonths { get; set; }

        /// <summary>
        /// Gets or Sets TermFixedEndDate
        /// </summary>
        [DataMember(Name = "term_fixed_end_date", EmitDefaultValue = false)]
        public DateOnly? TermFixedEndDate { get; set; }

        /// <summary>
        /// AUTO_RENEW gerektirir; verilmezse term_duration_months&#39;tan devralınır.
        /// </summary>
        /// <value>AUTO_RENEW gerektirir; verilmezse term_duration_months&#39;tan devralınır.</value>
        [DataMember(Name = "renewal_period_months", EmitDefaultValue = false)]
        public int? RenewalPeriodMonths { get; set; }

        /// <summary>
        /// Gets or Sets NoticeDays
        /// </summary>
        [DataMember(Name = "notice_days", EmitDefaultValue = false)]
        public int? NoticeDays { get; set; }

        /// <summary>
        /// Gets or Sets ReminderOffsets
        /// </summary>
        [DataMember(Name = "reminder_offsets", EmitDefaultValue = false)]
        public List<int> ReminderOffsets { get; set; }

        /// <summary>
        /// Gets or Sets NotifyCounterparty
        /// </summary>
        [DataMember(Name = "notify_counterparty", EmitDefaultValue = false)]
        public bool NotifyCounterparty { get; set; }

        /// <summary>
        /// Returns the string presentation of the object
        /// </summary>
        /// <returns>String presentation of the object</returns>
        public override string ToString()
        {
            StringBuilder sb = new StringBuilder();
            sb.Append("class CreateDemandRequest {\n");
            sb.Append("  DocumentCollectionEnabled: ").Append(DocumentCollectionEnabled).Append("\n");
            sb.Append("  DocumentCollectionTemplateId: ").Append(DocumentCollectionTemplateId).Append("\n");
            sb.Append("  DocumentCollectionTiming: ").Append(DocumentCollectionTiming).Append("\n");
            sb.Append("  DocumentCollectionBlockSigning: ").Append(DocumentCollectionBlockSigning).Append("\n");
            sb.Append("  TemplateId: ").Append(TemplateId).Append("\n");
            sb.Append("  Title: ").Append(Title).Append("\n");
            sb.Append("  Description: ").Append(Description).Append("\n");
            sb.Append("  ExternalRef: ").Append(ExternalRef).Append("\n");
            sb.Append("  IdempotencyKey: ").Append(IdempotencyKey).Append("\n");
            sb.Append("  Force: ").Append(Force).Append("\n");
            sb.Append("  PartyMapping: ").Append(PartyMapping).Append("\n");
            sb.Append("  Documents: ").Append(Documents).Append("\n");
            sb.Append("  Variables: ").Append(Variables).Append("\n");
            sb.Append("  DocumentVariables: ").Append(DocumentVariables).Append("\n");
            sb.Append("  HasTimestamp: ").Append(HasTimestamp).Append("\n");
            sb.Append("  AllowedSignatureVariants: ").Append(AllowedSignatureVariants).Append("\n");
            sb.Append("  DispatchNotifications: ").Append(DispatchNotifications).Append("\n");
            sb.Append("  SendSmsNotifications: ").Append(SendSmsNotifications).Append("\n");
            sb.Append("  SendEmailNotifications: ").Append(SendEmailNotifications).Append("\n");
            sb.Append("  SmsTitle: ").Append(SmsTitle).Append("\n");
            sb.Append("  SmsContent: ").Append(SmsContent).Append("\n");
            sb.Append("  EmailContent: ").Append(EmailContent).Append("\n");
            sb.Append("  ExpiryDate: ").Append(ExpiryDate).Append("\n");
            sb.Append("  RequireTcVerification: ").Append(RequireTcVerification).Append("\n");
            sb.Append("  RequireBiometricVerification: ").Append(RequireBiometricVerification).Append("\n");
            sb.Append("  ReminderSettings: ").Append(ReminderSettings).Append("\n");
            sb.Append("  TermStartMode: ").Append(TermStartMode).Append("\n");
            sb.Append("  TermStartDate: ").Append(TermStartDate).Append("\n");
            sb.Append("  TermDurationMonths: ").Append(TermDurationMonths).Append("\n");
            sb.Append("  TermFixedEndDate: ").Append(TermFixedEndDate).Append("\n");
            sb.Append("  RenewalType: ").Append(RenewalType).Append("\n");
            sb.Append("  RenewalPeriodMonths: ").Append(RenewalPeriodMonths).Append("\n");
            sb.Append("  NoticeDays: ").Append(NoticeDays).Append("\n");
            sb.Append("  ReminderOffsets: ").Append(ReminderOffsets).Append("\n");
            sb.Append("  NotifyCounterparty: ").Append(NotifyCounterparty).Append("\n");
            sb.Append("}\n");
            return sb.ToString();
        }

        /// <summary>
        /// Returns the JSON string presentation of the object
        /// </summary>
        /// <returns>JSON string presentation of the object</returns>
        public virtual string ToJson()
        {
            return Newtonsoft.Json.JsonConvert.SerializeObject(this, Newtonsoft.Json.Formatting.Indented);
        }

        /// <summary>
        /// To validate all properties of the instance
        /// </summary>
        /// <param name="validationContext">Validation context</param>
        /// <returns>Validation Result</returns>
        IEnumerable<ValidationResult> IValidatableObject.Validate(ValidationContext validationContext)
        {
            // ExternalRef (string) maxLength
            if (this.ExternalRef != null && this.ExternalRef.Length > 255)
            {
                yield return new ValidationResult("Invalid value for ExternalRef, length must be less than 255.", new [] { "ExternalRef" });
            }

            // IdempotencyKey (string) maxLength
            if (this.IdempotencyKey != null && this.IdempotencyKey.Length > 255)
            {
                yield return new ValidationResult("Invalid value for IdempotencyKey, length must be less than 255.", new [] { "IdempotencyKey" });
            }

            // TermDurationMonths (int?) maximum
            if (this.TermDurationMonths > (int?)600)
            {
                yield return new ValidationResult("Invalid value for TermDurationMonths, must be a value less than or equal to 600.", new [] { "TermDurationMonths" });
            }

            // TermDurationMonths (int?) minimum
            if (this.TermDurationMonths < (int?)1)
            {
                yield return new ValidationResult("Invalid value for TermDurationMonths, must be a value greater than or equal to 1.", new [] { "TermDurationMonths" });
            }

            // RenewalPeriodMonths (int?) maximum
            if (this.RenewalPeriodMonths > (int?)600)
            {
                yield return new ValidationResult("Invalid value for RenewalPeriodMonths, must be a value less than or equal to 600.", new [] { "RenewalPeriodMonths" });
            }

            // RenewalPeriodMonths (int?) minimum
            if (this.RenewalPeriodMonths < (int?)1)
            {
                yield return new ValidationResult("Invalid value for RenewalPeriodMonths, must be a value greater than or equal to 1.", new [] { "RenewalPeriodMonths" });
            }

            // NoticeDays (int?) maximum
            if (this.NoticeDays > (int?)3650)
            {
                yield return new ValidationResult("Invalid value for NoticeDays, must be a value less than or equal to 3650.", new [] { "NoticeDays" });
            }

            // NoticeDays (int?) minimum
            if (this.NoticeDays < (int?)0)
            {
                yield return new ValidationResult("Invalid value for NoticeDays, must be a value greater than or equal to 0.", new [] { "NoticeDays" });
            }

            yield break;
        }
    }

}
