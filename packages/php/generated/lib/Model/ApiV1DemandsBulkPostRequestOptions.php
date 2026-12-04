<?php
/**
 * ApiV1DemandsBulkPostRequestOptions
 *
 * PHP version 8.1
 *
 * @category Class
 * @package  Imzala\Client
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */

/**
 * imzala External API
 *
 * imzala.org dış API'si — şablondan sözleşme oluşturma ve takip.  **Sürüm:** 1.18.10 · **Son güncelleme:** 2026-12-04  ## Auth Tüm istekler `X-API-Key` header'ı gerektirir. API key dashboard üzerinden oluşturulur: **API & Geliştirici** sayfası (https://app.imzala.org/developer) veya **Hesap Ayarları -> API Anahtarları**.  ## Workspace (organizasyon) Organizasyon içinde oluşturulmuş bir API anahtarı kendi organizasyonuna bağlıdır: `X-Workspace-Id` başlığı gönderilmezse anahtarın organizasyonu otomatik uygulanır; gönderilirse anahtarın organizasyonuyla aynı olmalıdır (aksi halde 403 `WORKSPACE_MISMATCH`). Kişisel anahtarlar için bu başlık gerekmez.  ## Multi-Party Variables (parti-bazlı ve ortak field'lar) `POST /api/v1/demands` payload'ında iki tip \"variables\" alanı vardır:  - `party_mapping[i].variables` — **bu partiye ait** field'lar   (örn. Kira sözleşmesinde Kiraya Veren'in `address`, `iban` field'ları) - `variables` (root) — **partilerden bağımsız** field'lar   (örn. `kira_baslangic_tarihi`, `kira_bedeli`)  Resolution sırası: 1. Item'ın template_party_id'si var ve o parti slug'ı göndermişse → uygula 2. Yoksa root `variables`'tan ara → varsa uygula 3. Yoksa atla  Dashboard'daki **API Kullanımı** tab'ı (`/sablonlar/<id>`) hangi field'in hangi gruba gittiğini gösterir. Veya yeni `GET /api/v1/templates/{id}/usage` endpoint'i aynı bilgiyi JSON olarak döner.  ## Sessiz Başarısızlık Yok `POST /api/v1/demands` cevabında `variables_ignored` array'ı, gönderdiğiniz ama şablonda eşleşmeyen slug'ları listeler. Boş olmadığında yazım hatası yapmışsınız demektir — log'ta veya dashboard'da kontrol edin.  ## Onaylayan (onay adımı) Şablonda bir taraf **Onaylayan** olarak işaretlenmişse, o şablondan oluşturulan sözleşmede bu taraf belgeyi imzalamaz, onaylar. Onaylayan içeren sözleşmelerde davetler iki aşamada gönderilir: - Sözleşme oluşturulurken (`POST /api/v1/demands`,   `POST /api/v1/demands/bulk`) ve `POST /api/v1/demands/{demandId}/dispatch`   çağrıldığında önce yalnızca onay bekleyen onaylayanlar davet edilir.   Sıralı sözleşmede (`ordered: true`) onaylayanlar da kendi sıralarıyla   davet edilir. - İmzacılar, tüm onaylayanlar onayladıktan sonra otomatik olarak davet   edilir. - Bir onaylayan sözleşmeyi reddederse imzacılar davet edilmez;   `dispatch` çağrısı da kimseye davet göndermez. - Onay vermiş bir onaylayan `dispatch` ile yeniden davet edilmez.  Onaylayan içermeyen sözleşmelerde davet davranışı değişmez.  **Kredi:** Sözleşmede bilgileri girilmiş en az bir imzacı varsa, taraf listesindeki sıraya göre ilk 3 onaylayan için kredi düşülmez; 4. ve sonraki onaylayanlar için yalnız doğrulama yöntemlerinin kredisi düşülür (imza ve koruma seviyesi kredisi düşülmez). Bilgileri girilmiş imzacı yoksa (boş bırakılan imzacı satırları sayılmaz) onaylayanlar imzacı gibi ücretlendirilir. Kural API ve toplu gönderimle oluşturulan sözleşmelerde de geçerlidir. Doğrulamasını başlatmış ya da tamamlamış bir tarafın iletişim ve kimlik bilgileri ile rolü değiştirilemez ve taraf sözleşmeden çıkarılamaz; yanlış kişiyse sözleşmeyi iptal edip yeniden gönderin. Yeniden gönderim kredi kullanır. Kural, 22 Ekim 2026'daki güncellemeden sonra gönderilen sözleşmelerde uygulanır; daha önce gönderilmiş sözleşmeler eski kurala tabidir. Bu sözleşmelerin tutarı değişmez ve `credits` alanı tahsil edilen tutarı gösterir. Daha önce oluşturulmuş ancak gönderilmemiş taslaklarda onaylayan için ayrılmış kredi gönderimde yeni kurala göre düzeltilir. Yanıtlardaki `credits` alanları ve kredi ön kontrolü aynı kuralla hesaplanır.  ## Takip numarası (`external_ref`) Sözleşmeye kendi sisteminizdeki kayıt numarasını (ör. sipariş no) ekleyebilirsiniz: `POST /demands`, `POST /demands/upload` ve `POST /demands/bulk` (satır başına `rows[i].external_ref`) ile oluştururken ya da sonradan `PATCH /demands/{id}/external-ref` ile. Değer sözleşme detayında, listede ve webhook yüklerinde döner; listede `?external_ref=` ile tam eşleşme filtrelenir.  Takip numarası benzersiz değildir: aynı değer birden çok sözleşmede olabilir. `idempotency_key` / `Idempotency-Key` ile karıştırmayın; o anahtar her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller. Webhook alıcısında tekrar işlemeyi olay `id`'si ile önleyin, `external_ref` ile değil. Kimlik numarası, e-posta veya telefon yazmayın.  ## Rate Limit - Varsayılan: API anahtarı başına **60 istek/dakika**. Aşımda `429` döner ve   gövdede `code: \"RATE_LIMIT_EXCEEDED\"` bulunur. - `Retry-After` başlığı kaç saniye beklemeniz gerektiğini bildirir; gövdedeki   `retry_after_seconds` alanı aynı değeri taşır. - Limit bilgisi standart `RateLimit-*` yanıt başlıklarıyla gelir   (`X-RateLimit-*` **değil**): `RateLimit-Limit`, `RateLimit-Remaining`,   `RateLimit-Reset`, `RateLimit-Policy`. - Anahtar başına limit yükseltilebilir; ihtiyacınız varsa bize yazın. - Bazı uçlarda daha sıkı, uç-bazlı limitler ayrıca geçerlidir:    | Uç | Limit |   |----|-------|   | `POST /api/v1/timestamps` | 10 istek/dakika |   | `POST /api/v1/demands/bulk` | 5 istek/dakika |   | `POST /api/v1/demands/{id}/embed-session` | 5 istek/dakika |   | `POST /api/v1/field-templates/{id}/preview-layout` | 5 istek/dakika |  ## Hatalar Standart HTTP kodları: 400 (geçersiz veri), 401 (auth), 403 (yetki), 404 (yok), 429 (rate limit), 500 (sunucu)  `403 AI_TOOL_ACCESS_DISABLED`: organizasyon yöneticisi, organizasyonun yapay zekâ araçlarıyla erişimini kapatmıştır. Bu kontrol resmî İmzala MCP istemcisini (`User-Agent` başlığı `imzala-mcp/` ile başlayan istekler) tanır ve yalnız organizasyon çalışma alanını hedefleyen isteklerde uygulanır. Yanıt gövdesi:  ```json {   \"error\": \"AI_TOOL_ACCESS_DISABLED\",   \"code\": \"AI_TOOL_ACCESS_DISABLED\",   \"message\": \"Kurumunuz yapay zekâ araçlarının erişimini kapattı.\" } ```  ## Loglar Tüm API istekleriniz dashboard'da `Geliştirici -> Etkinlik Logu` sayfasında görünür (request body, response body, headers, status code, süre). 30 gün retention.  ## Hatırlatma Sistemi İmzalanmamış taraflara hatırlatma SMS/e-posta'sı **iki yolla** gönderilir:  **1. Otomatik (scheduled) hatırlatmalar — şablona/sözleşmeye gömülü**  Şablon (Template) seviyesinde `reminder_settings` (interval saatleri, max sayısı, kanallar) tanımlayabilirsiniz. Şablondan demand oluştururken bu değerler yeni sözleşmenin `ReminderConfig` satırına otomatik kopyalanır ve BullMQ worker'ı zamanı geldiğinde sessiz şekilde hatırlatır.  - Dashboard editörden ayarlanır: `app.imzala.org/sablonlar/<id>/duzenle`   → **Sözleşme Ayarları** → **Otomatik Hatırlatma** + **Hatırlatma Kanalı** - Veya `POST /api/v1/demands` çağrısında body'de `reminder_settings`   alanıyla **bu sözleşme için override** edebilirsiniz (şablon default'unu   ezer, sadece bu demand'a uygulanır) - Default: `{enabled: true, intervals_hours: [48], max_reminders: 1, channels: [\"email\"]}`  **2. Manuel (anlık) hatırlatma — tetikleme endpoint'i**  `POST /api/v1/demands/{id}/reminders` ile **şu an** SMS/e-posta hatırlatması gönderebilirsiniz. Anti-spam: Aynı sözleşme için son hatırlatmadan 5 dakika geçmemişse 429 `RATE_LIMITED` döner; `force: true` ile override edilebilir.  **Kişi başına sert sınırlar (override edilemez):** - Bir kişiye en fazla 3 SMS reminder gönderilebilir (otomatik scheduled +   manuel trigger toplam). - Bir kişiye en fazla 3 e-posta reminder gönderilebilir. - Sınıra ulaşan kişi response'un `details[]` listesinde   `skipped` olarak görünür (`reason: \"party_sms_cap_reached (3)\"` veya   `\"party_email_cap_reached (3)\"`); diğer kişilere gönderim devam eder. - `force: true` bu kişi-başı sınırları override etmez. - Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan   onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş   taraflar ve bir onaylayan reddettiyse tüm taraflar `details[]` içinde   `skipped` olarak `reason: \"party_not_eligible\"` ile döner.  ```bash # Default — SMS + e-posta birlikte (parti eligibility'sine göre) curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" -d '{}'  # Sadece SMS, anti-spam override curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{\"channels\": [\"sms\"], \"force\": true}' ```  Detay için **Reminders** tag'i altındaki endpoint'e bakın.  ## Webhooks imzala olay gerçekleştiğinde (sözleşme tamamlandı, taraf imzaladı vb.) sizin belirlediğiniz HTTPS URL'ye `POST` ile JSON payload gönderir. Webhook'lar dashboard'dan yönetilir: **Ayarlar -> Webhook'lar** (https://app.imzala.org/settings/webhooks). API üzerinden CRUD desteklenmez.  ### Workspace kapsamı - **Organizasyon webhook'u** (org workspace'inde oluşturulduysa) → o   organizasyon altındaki TÜM üyelerin event'lerinde tetiklenir - **Kişisel webhook** (kişisel workspace'te) → sadece sizin kendi   event'lerinizde tetiklenir  ### Olay tipleri (12) | Olay | Tetikleyici | |------|-------------| | `demand.created` | Yeni sözleşme oluşturuldu | | `demand.dispatched` | Sözleşme imzaya gönderildi | | `demand.completed` | Tüm taraflar imzaladı | | `demand.expired` | Sözleşme süresi doldu | | `party.signed` | Bir taraf imzaladı | | `party.viewed` | Bir taraf imza sayfasını ilk kez açtı | | `party.rejected` | Bir taraf reddetti | | `kyc.completed` | Kimlik doğrulama başarıyla tamamlandı | | `kyc.failed` | Kimlik doğrulama başarısız sonuçlandı | | `contract.expiring` | Takip edilen sözleşme bitiş tarihine yaklaşıyor | | `contract.ended` | Takip edilen sözleşmenin platformdaki bitiş tarihi geçti | | `contract.advanced` | Otomatik yenilenen sözleşmenin takip edilen bitişi ileri alındı |  > **Not (contract.\\* olayları):** Bunlar platformun **takip amaçlı** > kayıtlarıdır; sözleşmenin hukuken yenilendiğini veya sona erdiğini > BELİRTMEZ. Detay için `ContractTerm` şemasına ve `state` alanına bakın.  ### Header'lar Her istekte aşağıdaki header'lar gönderilir:  ``` Content-Type: application/json User-Agent: Imzala-Webhook/1.0 X-Imzala-Event: <olay tipi, örn. demand.completed> X-Imzala-Delivery: <delivery UUID — idempotency key> X-Imzala-Signature-256: sha256=<HMAC-SHA256 hex> ```  ### Payload zarfı Tüm olaylar aynı zarfı kullanır:  ```json {   \"id\": \"evt_abc123...\",   \"type\": \"demand.completed\",   \"created_at\": \"2026-05-07T08:30:00.000Z\",   \"data\": { \"...olay-özel alanlar...\" } } ```  - `id` — `evt_<32-hex>`. Idempotency için kullanın (DB'de unique key). - `type`: yukarıdaki 12 olay tipinden biri (lowercase). - `created_at` — olay zamanı (ISO 8601 UTC). - `data` — her olaya özel (aşağıda her olay için ayrı şema).  ### İmza doğrulama (HMAC-SHA256) Webhook oluşturduğunuzda dashboard size `whsec_<64-hex>` formatında bir secret döner — **sadece bir kez gösterilir**, güvenli yere kaydedin.  Her isteğin ham gövdesi (body) bu secret ile HMAC-SHA256 imzalanır ve `X-Imzala-Signature-256: sha256=<hex>` header'ında gönderilir. Doğrulama Node.js örneği:  ```js const crypto = require('crypto');  function verify(rawBody, header, secret) {   const expected = 'sha256=' + crypto     .createHmac('sha256', secret)     .update(rawBody, 'utf8')     .digest('hex');   return crypto.timingSafeEqual(     Buffer.from(header || '', 'utf8'),     Buffer.from(expected, 'utf8')   ); }  // Express app.post('/webhook', express.raw({ type: 'application/json' }), (req, res) => {   const sig = req.header('X-Imzala-Signature-256');   if (!verify(req.body, sig, process.env.IMZALA_WEBHOOK_SECRET)) {     return res.status(401).send('invalid signature');   }   const event = JSON.parse(req.body.toString('utf8'));   // ... event'i kuyruğa koy ve hemen 2xx dön   res.status(200).send('ok'); }); ```  > **Önemli:** Body'yi parse etmeden ham byte üzerinden imzalayın. Çoğu > framework (Express, FastAPI vs.) \"raw body\" middleware'i sağlar.  ### Yeniden deneme politikası - **Başarı:** HTTP 2xx — delivery `SENT` olarak işaretlenir. - **Başarısızlık:** 2xx dışı veya bağlantı hatası — yeniden denenir. - **Per-attempt timeout:** 10 saniye (yapılandırılabilir env: `WEBHOOK_TIMEOUT_MS`). - **Maksimum deneme:** 6 (ilk + 5 retry). - **Backoff (exponential):** 30s → 2dk → 10dk → 30dk → 2sa. - **Tükenirse:** delivery `DEAD_LETTER` olur, dashboard'dan manuel   \"Tekrar Gönder\" mümkün.  Endpoint'iniz **10 saniyeden kısa sürede 2xx dönmelidir**. Ağır işleri (DB yazma, e-posta vs.) async kuyruğa atın.  ### Idempotency Aynı olay birden fazla kez gönderilebilir (network retry, manuel redeliver, backfill). Receiver tarafında **`payload.id`** unique olduğu için bunu DB'de tek seferlik kayıt için kullanın:  ```sql CREATE TABLE imzala_webhook_seen (   event_id TEXT PRIMARY KEY,   received_at TIMESTAMPTZ DEFAULT now() ); -- INSERT ... ON CONFLICT DO NOTHING; sonuç 0 satır ise zaten gördük → skip ```  ### Backfill flag Geçmiş olayları yeniden tetiklemek (örn. webhook bug fix'inden sonra kayıp event'leri yakalamak) için bazı payload'larda `data._backfill: true` bayrağı bulunur. Bu durumda receiver:  - Loglama için kayıt edebilir - Side-effect tetikleyicilerini (ödeme, e-posta gönderme, vs.) **atlamalı** - `id` zaten görülmüşse normal flow'a devam edebilir  ```js if (event.data._backfill === true) {   await logReplay(event);   return res.status(200).send('replay accepted'); } ```  ### Manuel yeniden gönderim Dashboard'da `Ayarlar -> Webhook'lar -> <webhook> -> Teslim Geçmişi`:  - Her satırda **Tekrar Gönder** butonu (PENDING dışında her statü için) - Üstte **Son 5'i Tekrar Gönder** toplu butonu (max 50 değiştirilebilir) - Yeni delivery kaydı oluşur, orijinali bozmaz (audit trail korunur)  ### En iyi pratikler 1. Aynı `id`'yi tekrar görürseniz işlemi atla (idempotency). 2. İmzayı **timing-safe compare** ile doğrula (string equality değil). 3. 10sn'den hızlı 2xx dön; ağır işi kuyruğa at. 4. `_backfill: true` payload'larda side-effect'leri atla. 5. `X-Imzala-Delivery` UUID'sini log'la — destek talebinde bizimkiyle    eşleşmesini kolaylaştırır. 6. HTTPS endpoint kullan; secret'i env var'da sakla, koda gömme.
 *
 * The version of the OpenAPI document: 1.18.10
 * Contact: destek@imzala.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.23.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Imzala\Client\Model;

use \ArrayAccess;
use \Imzala\Client\ObjectSerializer;

/**
 * ApiV1DemandsBulkPostRequestOptions Class Doc Comment
 *
 * @category Class
 * @description Tüm satırlara uygulanan batch-seviye seçenekler (opsiyonel)
 * @package  Imzala\Client
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 * @implements \ArrayAccess<string, mixed>
 */
class ApiV1DemandsBulkPostRequestOptions implements ModelInterface, ArrayAccess, \JsonSerializable
{
    public const DISCRIMINATOR = null;

    /**
     * The original name of the model.
     *
     * @var string
     */
    protected static $openAPIModelName = '_api_v1_demands_bulk_post_request_options';

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @var string[]
     */
    protected static $openAPITypes = [
        'document_collection_enabled' => 'bool',
        'document_collection_template_id' => 'string',
        'document_collection_timing' => 'string',
        'document_collection_block_signing' => 'bool',
        'dispatch_notifications' => 'bool',
        'ordered' => 'bool',
        'sms_content' => 'string',
        'language' => 'string',
        'enable_qes' => 'bool',
        'qes_pades_level' => 'string',
        'eidas_timestamp' => 'bool',
        'allowed_signature_variants' => 'string[]',
        'require_id_photo' => 'bool',
        'require_liveness_check' => 'bool'
    ];

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @var string[]
     * @phpstan-var array<string, string|null>
     * @psalm-var array<string, string|null>
     */
    protected static $openAPIFormats = [
        'document_collection_enabled' => null,
        'document_collection_template_id' => 'uuid',
        'document_collection_timing' => null,
        'document_collection_block_signing' => null,
        'dispatch_notifications' => null,
        'ordered' => null,
        'sms_content' => null,
        'language' => null,
        'enable_qes' => null,
        'qes_pades_level' => null,
        'eidas_timestamp' => null,
        'allowed_signature_variants' => null,
        'require_id_photo' => null,
        'require_liveness_check' => null
    ];

    /**
     * Array of nullable properties. Used for (de)serialization
     *
     * @var boolean[]
     */
    protected static array $openAPINullables = [
        'document_collection_enabled' => true,
        'document_collection_template_id' => true,
        'document_collection_timing' => true,
        'document_collection_block_signing' => true,
        'dispatch_notifications' => false,
        'ordered' => false,
        'sms_content' => false,
        'language' => false,
        'enable_qes' => false,
        'qes_pades_level' => false,
        'eidas_timestamp' => false,
        'allowed_signature_variants' => true,
        'require_id_photo' => false,
        'require_liveness_check' => false
    ];

    /**
     * If a nullable field gets set to null, insert it here
     *
     * @var boolean[]
     */
    protected array $openAPINullablesSetToNull = [];

    /**
     * Array of property to type mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPITypes()
    {
        return self::$openAPITypes;
    }

    /**
     * Array of property to format mappings. Used for (de)serialization
     *
     * @return array
     */
    public static function openAPIFormats()
    {
        return self::$openAPIFormats;
    }

    /**
     * Array of nullable properties
     *
     * @return array
     */
    protected static function openAPINullables(): array
    {
        return self::$openAPINullables;
    }

    /**
     * Array of nullable field names deliberately set to null
     *
     * @return boolean[]
     */
    private function getOpenAPINullablesSetToNull(): array
    {
        return $this->openAPINullablesSetToNull;
    }

    /**
     * Setter - Array of nullable field names deliberately set to null
     *
     * @param boolean[] $openAPINullablesSetToNull
     */
    private function setOpenAPINullablesSetToNull(array $openAPINullablesSetToNull): void
    {
        $this->openAPINullablesSetToNull = $openAPINullablesSetToNull;
    }

    /**
     * Checks if a property is nullable
     *
     * @param string $property
     * @return bool
     */
    public static function isNullable(string $property): bool
    {
        return self::openAPINullables()[$property] ?? false;
    }

    /**
     * Checks if a nullable property is set to null.
     *
     * @param string $property
     * @return bool
     */
    public function isNullableSetToNull(string $property): bool
    {
        return in_array($property, $this->getOpenAPINullablesSetToNull(), true);
    }

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @var string[]
     */
    protected static $attributeMap = [
        'document_collection_enabled' => 'document_collection_enabled',
        'document_collection_template_id' => 'document_collection_template_id',
        'document_collection_timing' => 'document_collection_timing',
        'document_collection_block_signing' => 'document_collection_block_signing',
        'dispatch_notifications' => 'dispatch_notifications',
        'ordered' => 'ordered',
        'sms_content' => 'sms_content',
        'language' => 'language',
        'enable_qes' => 'enable_qes',
        'qes_pades_level' => 'qes_pades_level',
        'eidas_timestamp' => 'eidas_timestamp',
        'allowed_signature_variants' => 'allowed_signature_variants',
        'require_id_photo' => 'require_id_photo',
        'require_liveness_check' => 'require_liveness_check'
    ];

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @var string[]
     */
    protected static $setters = [
        'document_collection_enabled' => 'setDocumentCollectionEnabled',
        'document_collection_template_id' => 'setDocumentCollectionTemplateId',
        'document_collection_timing' => 'setDocumentCollectionTiming',
        'document_collection_block_signing' => 'setDocumentCollectionBlockSigning',
        'dispatch_notifications' => 'setDispatchNotifications',
        'ordered' => 'setOrdered',
        'sms_content' => 'setSmsContent',
        'language' => 'setLanguage',
        'enable_qes' => 'setEnableQes',
        'qes_pades_level' => 'setQesPadesLevel',
        'eidas_timestamp' => 'setEidasTimestamp',
        'allowed_signature_variants' => 'setAllowedSignatureVariants',
        'require_id_photo' => 'setRequireIdPhoto',
        'require_liveness_check' => 'setRequireLivenessCheck'
    ];

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @var string[]
     */
    protected static $getters = [
        'document_collection_enabled' => 'getDocumentCollectionEnabled',
        'document_collection_template_id' => 'getDocumentCollectionTemplateId',
        'document_collection_timing' => 'getDocumentCollectionTiming',
        'document_collection_block_signing' => 'getDocumentCollectionBlockSigning',
        'dispatch_notifications' => 'getDispatchNotifications',
        'ordered' => 'getOrdered',
        'sms_content' => 'getSmsContent',
        'language' => 'getLanguage',
        'enable_qes' => 'getEnableQes',
        'qes_pades_level' => 'getQesPadesLevel',
        'eidas_timestamp' => 'getEidasTimestamp',
        'allowed_signature_variants' => 'getAllowedSignatureVariants',
        'require_id_photo' => 'getRequireIdPhoto',
        'require_liveness_check' => 'getRequireLivenessCheck'
    ];

    /**
     * Array of attributes where the key is the local name,
     * and the value is the original name
     *
     * @return array
     */
    public static function attributeMap()
    {
        return self::$attributeMap;
    }

    /**
     * Array of attributes to setter functions (for deserialization of responses)
     *
     * @return array
     */
    public static function setters()
    {
        return self::$setters;
    }

    /**
     * Array of attributes to getter functions (for serialization of requests)
     *
     * @return array
     */
    public static function getters()
    {
        return self::$getters;
    }

    /**
     * The original name of the model.
     *
     * @return string
     */
    public function getModelName()
    {
        return self::$openAPIModelName;
    }

    public const DOCUMENT_COLLECTION_TIMING_BEFORE_SIGNING = 'BEFORE_SIGNING';
    public const DOCUMENT_COLLECTION_TIMING_AFTER_SIGNING = 'AFTER_SIGNING';
    public const QES_PADES_LEVEL_PAD_ES_BASELINE_T = 'PAdES_BASELINE_T';
    public const QES_PADES_LEVEL_PAD_ES_BASELINE_LT = 'PAdES_BASELINE_LT';
    public const QES_PADES_LEVEL_PAD_ES_BASELINE_LTA = 'PAdES_BASELINE_LTA';
    public const ALLOWED_SIGNATURE_VARIANTS_DRAW = 'draw';
    public const ALLOWED_SIGNATURE_VARIANTS_TYPE = 'type';
    public const ALLOWED_SIGNATURE_VARIANTS_UPLOAD = 'upload';
    public const ALLOWED_SIGNATURE_VARIANTS_PHONE = 'phone';
    public const ALLOWED_SIGNATURE_VARIANTS_PHONE_DRAW = 'phone_draw';

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getDocumentCollectionTimingAllowableValues()
    {
        return [
            self::DOCUMENT_COLLECTION_TIMING_BEFORE_SIGNING,
            self::DOCUMENT_COLLECTION_TIMING_AFTER_SIGNING,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getQesPadesLevelAllowableValues()
    {
        return [
            self::QES_PADES_LEVEL_PAD_ES_BASELINE_T,
            self::QES_PADES_LEVEL_PAD_ES_BASELINE_LT,
            self::QES_PADES_LEVEL_PAD_ES_BASELINE_LTA,
        ];
    }

    /**
     * Gets allowable values of the enum
     *
     * @return string[]
     */
    public function getAllowedSignatureVariantsAllowableValues()
    {
        return [
            self::ALLOWED_SIGNATURE_VARIANTS_DRAW,
            self::ALLOWED_SIGNATURE_VARIANTS_TYPE,
            self::ALLOWED_SIGNATURE_VARIANTS_UPLOAD,
            self::ALLOWED_SIGNATURE_VARIANTS_PHONE,
            self::ALLOWED_SIGNATURE_VARIANTS_PHONE_DRAW,
        ];
    }

    /**
     * Associative array for storing property values
     *
     * @var mixed[]
     */
    protected $container = [];

    /**
     * Constructor
     *
     * @param mixed[]|null $data Associated array of property values
     *                      initializing the model
     */
    public function __construct(?array $data = null)
    {
        $this->setIfExists('document_collection_enabled', $data ?? [], null);
        $this->setIfExists('document_collection_template_id', $data ?? [], null);
        $this->setIfExists('document_collection_timing', $data ?? [], null);
        $this->setIfExists('document_collection_block_signing', $data ?? [], null);
        $this->setIfExists('dispatch_notifications', $data ?? [], true);
        $this->setIfExists('ordered', $data ?? [], null);
        $this->setIfExists('sms_content', $data ?? [], null);
        $this->setIfExists('language', $data ?? [], null);
        $this->setIfExists('enable_qes', $data ?? [], null);
        $this->setIfExists('qes_pades_level', $data ?? [], null);
        $this->setIfExists('eidas_timestamp', $data ?? [], null);
        $this->setIfExists('allowed_signature_variants', $data ?? [], null);
        $this->setIfExists('require_id_photo', $data ?? [], null);
        $this->setIfExists('require_liveness_check', $data ?? [], null);
    }

    /**
     * Sets $this->container[$variableName] to the given data or to the given default Value; if $variableName
     * is nullable and its value is set to null in the $fields array, then mark it as "set to null" in the
     * $this->openAPINullablesSetToNull array
     *
     * @param string $variableName
     * @param array  $fields
     * @param mixed  $defaultValue
     */
    private function setIfExists(string $variableName, array $fields, $defaultValue): void
    {
        if (self::isNullable($variableName) && array_key_exists($variableName, $fields) && is_null($fields[$variableName])) {
            $this->openAPINullablesSetToNull[] = $variableName;
        }

        $this->container[$variableName] = $fields[$variableName] ?? $defaultValue;
    }

    /**
     * Show all the invalid properties with reasons.
     *
     * @return array invalid properties with reasons
     */
    public function listInvalidProperties()
    {
        $invalidProperties = [];

        $allowedValues = $this->getDocumentCollectionTimingAllowableValues();
        if (!is_null($this->container['document_collection_timing']) && !in_array($this->container['document_collection_timing'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'document_collection_timing', must be one of '%s'",
                $this->container['document_collection_timing'],
                implode("', '", $allowedValues)
            );
        }

        $allowedValues = $this->getQesPadesLevelAllowableValues();
        if (!is_null($this->container['qes_pades_level']) && !in_array($this->container['qes_pades_level'], $allowedValues, true)) {
            $invalidProperties[] = sprintf(
                "invalid value '%s' for 'qes_pades_level', must be one of '%s'",
                $this->container['qes_pades_level'],
                implode("', '", $allowedValues)
            );
        }

        if (!is_null($this->container['allowed_signature_variants']) && (count($this->container['allowed_signature_variants']) > 4)) {
            $invalidProperties[] = "invalid value for 'allowed_signature_variants', number of items must be less than or equal to 4.";
        }

        return $invalidProperties;
    }

    /**
     * Validate all the properties in the model
     * return true if all passed
     *
     * @return bool True if all properties are valid
     */
    public function valid()
    {
        return count($this->listInvalidProperties()) === 0;
    }


    /**
     * Gets document_collection_enabled
     *
     * @return bool|null
     */
    public function getDocumentCollectionEnabled()
    {
        return $this->container['document_collection_enabled'];
    }

    /**
     * Sets document_collection_enabled
     *
     * @param bool|null $document_collection_enabled Belge Toplama açılsın mı? Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin değer true ise bir Belge Toplama şablonu gerekir. false devralınan toplamayı kapatır; açıkça verilen document_collection_template_id yine doğrulanır.
     *
     * @return self
     */
    public function setDocumentCollectionEnabled($document_collection_enabled)
    {
        if (is_null($document_collection_enabled)) {
            array_push($this->openAPINullablesSetToNull, 'document_collection_enabled');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('document_collection_enabled', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['document_collection_enabled'] = $document_collection_enabled;

        return $this;
    }

    /**
     * Gets document_collection_template_id
     *
     * @return string|null
     */
    public function getDocumentCollectionTemplateId()
    {
        return $this->container['document_collection_template_id'];
    }

    /**
     * Sets document_collection_template_id
     *
     * @param string|null $document_collection_template_id Mevcut Belge Toplama şablonunun kimliği. Gönderilmezse, null veya boş dize ise etkin toplama açıkken sözleşme şablonundaki seçim devralınır. Açıkça verilen dolu kimlik, toplama false olsa da doğrulanır. Seçim aktif ve aynı çalışma alanına ait olmalıdır; bulunamazsa, arşivliyse, kapsam dışıysa veya kimlik metin değilse 404 DOCUMENT_COLLECTION_TEMPLATE_NOT_FOUND döner.
     *
     * @return self
     */
    public function setDocumentCollectionTemplateId($document_collection_template_id)
    {
        if (is_null($document_collection_template_id)) {
            array_push($this->openAPINullablesSetToNull, 'document_collection_template_id');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('document_collection_template_id', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['document_collection_template_id'] = $document_collection_template_id;

        return $this;
    }

    /**
     * Gets document_collection_timing
     *
     * @return string|null
     */
    public function getDocumentCollectionTiming()
    {
        return $this->container['document_collection_timing'];
    }

    /**
     * Sets document_collection_timing
     *
     * @param string|null $document_collection_timing Toplama zamanı; gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Geçersiz değer 400 INVALID_DOCUMENT_COLLECTION_TIMING döner.
     *
     * @return self
     */
    public function setDocumentCollectionTiming($document_collection_timing)
    {
        if (is_null($document_collection_timing)) {
            array_push($this->openAPINullablesSetToNull, 'document_collection_timing');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('document_collection_timing', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = $this->getDocumentCollectionTimingAllowableValues();
        if (!is_null($document_collection_timing) && !in_array($document_collection_timing, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'document_collection_timing', must be one of '%s'",
                    $document_collection_timing,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['document_collection_timing'] = $document_collection_timing;

        return $this;
    }

    /**
     * Gets document_collection_block_signing
     *
     * @return bool|null
     */
    public function getDocumentCollectionBlockSigning()
    {
        return $this->container['document_collection_block_signing'];
    }

    /**
     * Sets document_collection_block_signing
     *
     * @param bool|null $document_collection_block_signing Zorunlu belgeler tamamlanana kadar imzalamayı engelleme ayarı. Gönderilmezse veya null ise sözleşme şablonunun ayarı devralınır. Etkin AFTER_SIGNING zamanında true false olarak normalleştirilir. Boolean alanlara boolean veya null dışında değer verilirse 400 INVALID_DOCUMENT_COLLECTION_FLAG döner.
     *
     * @return self
     */
    public function setDocumentCollectionBlockSigning($document_collection_block_signing)
    {
        if (is_null($document_collection_block_signing)) {
            array_push($this->openAPINullablesSetToNull, 'document_collection_block_signing');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('document_collection_block_signing', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $this->container['document_collection_block_signing'] = $document_collection_block_signing;

        return $this;
    }

    /**
     * Gets dispatch_notifications
     *
     * @return bool|null
     */
    public function getDispatchNotifications()
    {
        return $this->container['dispatch_notifications'];
    }

    /**
     * Sets dispatch_notifications
     *
     * @param bool|null $dispatch_notifications false ise davet gönderilmez (yalnızca oluşturulur)
     *
     * @return self
     */
    public function setDispatchNotifications($dispatch_notifications)
    {
        if (is_null($dispatch_notifications)) {
            throw new \InvalidArgumentException('non-nullable dispatch_notifications cannot be null');
        }
        $this->container['dispatch_notifications'] = $dispatch_notifications;

        return $this;
    }

    /**
     * Gets ordered
     *
     * @return bool|null
     */
    public function getOrdered()
    {
        return $this->container['ordered'];
    }

    /**
     * Sets ordered
     *
     * @param bool|null $ordered true ise taraflar sırayla imzalar
     *
     * @return self
     */
    public function setOrdered($ordered)
    {
        if (is_null($ordered)) {
            throw new \InvalidArgumentException('non-nullable ordered cannot be null');
        }
        $this->container['ordered'] = $ordered;

        return $this;
    }

    /**
     * Gets sms_content
     *
     * @return string|null
     */
    public function getSmsContent()
    {
        return $this->container['sms_content'];
    }

    /**
     * Sets sms_content
     *
     * @param string|null $sms_content SMS davet metni özelleştirmesi (yalnızca kendi SMS sağlayıcısı olan org'lar)
     *
     * @return self
     */
    public function setSmsContent($sms_content)
    {
        if (is_null($sms_content)) {
            throw new \InvalidArgumentException('non-nullable sms_content cannot be null');
        }
        $this->container['sms_content'] = $sms_content;

        return $this;
    }

    /**
     * Gets language
     *
     * @return string|null
     */
    public function getLanguage()
    {
        return $this->container['language'];
    }

    /**
     * Sets language
     *
     * @param string|null $language language
     *
     * @return self
     */
    public function setLanguage($language)
    {
        if (is_null($language)) {
            throw new \InvalidArgumentException('non-nullable language cannot be null');
        }
        $this->container['language'] = $language;

        return $this;
    }

    /**
     * Gets enable_qes
     *
     * @return bool|null
     */
    public function getEnableQes()
    {
        return $this->container['enable_qes'];
    }

    /**
     * Sets enable_qes
     *
     * @param bool|null $enable_qes 🔴 Faturayı etkiler. Güvenli elektronik imza sınıfı; imzacı başına taban ücret 1 yerine 2 kredi.
     *
     * @return self
     */
    public function setEnableQes($enable_qes)
    {
        if (is_null($enable_qes)) {
            throw new \InvalidArgumentException('non-nullable enable_qes cannot be null');
        }
        $this->container['enable_qes'] = $enable_qes;

        return $this;
    }

    /**
     * Gets qes_pades_level
     *
     * @return string|null
     */
    public function getQesPadesLevel()
    {
        return $this->container['qes_pades_level'];
    }

    /**
     * Sets qes_pades_level
     *
     * @param string|null $qes_pades_level 🔴 Faturayı etkiler. Yalnız enable_qes ile anlamlıdır: B-LT +0, B-LTA +1 kredi (imzacı başına). En düşük seviye B-LT'dir: PAdES_BASELINE_T geriye dönük uyum için kabul edilir, B-LT olarak işlenir ve kaydedilir (ücret farkı yoktur).
     *
     * @return self
     */
    public function setQesPadesLevel($qes_pades_level)
    {
        if (is_null($qes_pades_level)) {
            throw new \InvalidArgumentException('non-nullable qes_pades_level cannot be null');
        }
        $allowedValues = $this->getQesPadesLevelAllowableValues();
        if (!in_array($qes_pades_level, $allowedValues, true)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value '%s' for 'qes_pades_level', must be one of '%s'",
                    $qes_pades_level,
                    implode("', '", $allowedValues)
                )
            );
        }
        $this->container['qes_pades_level'] = $qes_pades_level;

        return $this;
    }

    /**
     * Gets eidas_timestamp
     *
     * @return bool|null
     */
    public function getEidasTimestamp()
    {
        return $this->container['eidas_timestamp'];
    }

    /**
     * Sets eidas_timestamp
     *
     * @param bool|null $eidas_timestamp 🔴 Faturayı etkiler. AB nitelikli zaman damgası; satır (sözleşme) başına +1 kredi.
     *
     * @return self
     */
    public function setEidasTimestamp($eidas_timestamp)
    {
        if (is_null($eidas_timestamp)) {
            throw new \InvalidArgumentException('non-nullable eidas_timestamp cannot be null');
        }
        $this->container['eidas_timestamp'] = $eidas_timestamp;

        return $this;
    }

    /**
     * Gets allowed_signature_variants
     *
     * @return string[]|null
     */
    public function getAllowedSignatureVariants()
    {
        return $this->container['allowed_signature_variants'];
    }

    /**
     * Sets allowed_signature_variants
     *
     * @param string[]|null $allowed_signature_variants Batch-seviye: bu listedeki dijital imza yöntemleri ve sıra TÜM satırlara uygulanır (satır başına ayarlanamaz). Davranışı `POST /api/v1/demands` ile aynıdır: sıra sekme sırasıdır, gönderilmezse şablon, sonra organizasyon ayarı devralınır, boş dizi veya tanınmayan değer yok sayılır. Yalnız `phone` içeren liste tüm batch'i 400 `SIGNATURE_VARIANTS_PHONE_ONLY` ile, `phone_draw`'ı başka bir yöntemle birleştiren liste 400 `SIGNATURE_VARIANTS_PHONE_DRAW_EXCLUSIVE` ile reddeder (hiçbir sözleşme oluşturulmaz).
     *
     * @return self
     */
    public function setAllowedSignatureVariants($allowed_signature_variants)
    {
        if (is_null($allowed_signature_variants)) {
            array_push($this->openAPINullablesSetToNull, 'allowed_signature_variants');
        } else {
            $nullablesSetToNull = $this->getOpenAPINullablesSetToNull();
            $index = array_search('allowed_signature_variants', $nullablesSetToNull);
            if ($index !== FALSE) {
                unset($nullablesSetToNull[$index]);
                $this->setOpenAPINullablesSetToNull($nullablesSetToNull);
            }
        }
        $allowedValues = $this->getAllowedSignatureVariantsAllowableValues();
        if (!is_null($allowed_signature_variants) && array_diff($allowed_signature_variants, $allowedValues)) {
            throw new \InvalidArgumentException(
                sprintf(
                    "Invalid value for 'allowed_signature_variants', must be one of '%s'",
                    implode("', '", $allowedValues)
                )
            );
        }

        if (!is_null($allowed_signature_variants) && (count($allowed_signature_variants) > 4)) {
            throw new \InvalidArgumentException('invalid value for $allowed_signature_variants when calling ApiV1DemandsBulkPostRequestOptions., number of items must be less than or equal to 4.');
        }
        $this->container['allowed_signature_variants'] = $allowed_signature_variants;

        return $this;
    }

    /**
     * Gets require_id_photo
     *
     * @return bool|null
     */
    public function getRequireIdPhoto()
    {
        return $this->container['require_id_photo'];
    }

    /**
     * Sets require_id_photo
     *
     * @param bool|null $require_id_photo 🔴 Faturayı etkiler. Kimlik fotoğrafı doğrulaması; imzacı başına +1 kredi.
     *
     * @return self
     */
    public function setRequireIdPhoto($require_id_photo)
    {
        if (is_null($require_id_photo)) {
            throw new \InvalidArgumentException('non-nullable require_id_photo cannot be null');
        }
        $this->container['require_id_photo'] = $require_id_photo;

        return $this;
    }

    /**
     * Gets require_liveness_check
     *
     * @return bool|null
     */
    public function getRequireLivenessCheck()
    {
        return $this->container['require_liveness_check'];
    }

    /**
     * Sets require_liveness_check
     *
     * @param bool|null $require_liveness_check 🔴 Faturayı etkiler. Canlılık doğrulaması; imzacı başına +1 kredi.
     *
     * @return self
     */
    public function setRequireLivenessCheck($require_liveness_check)
    {
        if (is_null($require_liveness_check)) {
            throw new \InvalidArgumentException('non-nullable require_liveness_check cannot be null');
        }
        $this->container['require_liveness_check'] = $require_liveness_check;

        return $this;
    }
    /**
     * Returns true if offset exists. False otherwise.
     *
     * @param integer|string $offset Offset
     *
     * @return boolean
     */
    public function offsetExists(mixed $offset): bool
    {
        return isset($this->container[$offset]);
    }

    /**
     * Gets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return mixed|null
     */
    #[\ReturnTypeWillChange]
    public function offsetGet(mixed $offset)
    {
        return $this->container[$offset] ?? null;
    }

    /**
     * Sets value based on offset.
     *
     * @param int|null $offset Offset
     * @param mixed    $value  Value to be set
     *
     * @return void
     */
    public function offsetSet($offset, $value): void
    {
        if (is_null($offset)) {
            $this->container[] = $value;
        } else {
            $this->container[$offset] = $value;
        }
    }

    /**
     * Unsets offset.
     *
     * @param integer|string $offset Offset
     *
     * @return void
     */
    public function offsetUnset(mixed $offset): void
    {
        unset($this->container[$offset]);
    }

    /**
     * Serializes the object to a value that can be serialized natively by json_encode().
     * @link https://www.php.net/manual/en/jsonserializable.jsonserialize.php
     *
     * @return mixed Returns data which can be serialized by json_encode(), which is a value
     * of any type other than a resource.
     */
    #[\ReturnTypeWillChange]
    public function jsonSerialize()
    {
       return ObjectSerializer::sanitizeForSerialization($this);
    }

    /**
     * Gets the string presentation of the object
     *
     * @return string
     */
    public function __toString()
    {
        return json_encode(
            ObjectSerializer::sanitizeForSerialization($this),
            JSON_PRETTY_PRINT
        );
    }

    /**
     * Gets a header-safe presentation of the object
     *
     * @return string
     */
    public function toHeaderValue()
    {
        return json_encode(ObjectSerializer::sanitizeForSerialization($this));
    }
}


