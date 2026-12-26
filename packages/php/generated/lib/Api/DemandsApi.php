<?php
/**
 * DemandsApi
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
 * imzala.org dış API'si: şablondan sözleşme oluşturma ve takip.  **Sürüm:** 1.19.12 · **Son güncelleme:** 2026-12-26  ## Auth Tüm istekler `X-API-Key` header'ı gerektirir. API key dashboard üzerinden oluşturulur: **API & Geliştirici** sayfası (https://app.imzala.org/developer) veya **Hesap Ayarları -> API Anahtarları**.  ## Workspace (organizasyon) Organizasyon içinde oluşturulmuş bir API anahtarı kendi organizasyonuna bağlıdır: `X-Workspace-Id` başlığı gönderilmezse anahtarın organizasyonu otomatik uygulanır; gönderilirse anahtarın organizasyonuyla aynı olmalıdır (aksi halde 403 `WORKSPACE_MISMATCH`). Kişisel anahtarlar için bu başlık gerekmez.  ## Multi-Party Variables (parti-bazlı ve ortak field'lar) `POST /api/v1/demands` payload'ında iki tip \"variables\" alanı vardır:  - `party_mapping[i].variables`: **bu partiye ait** field'lar   (örn. Kira sözleşmesinde Kiraya Veren'in `address`, `iban` field'ları) - `variables` (root): **partilerden bağımsız** field'lar   (örn. `kira_baslangic_tarihi`, `kira_bedeli`)  Resolution sırası: 1. Item'ın template_party_id'si var ve o parti slug'ı göndermişse → uygula 2. Yoksa root `variables`'tan ara → varsa uygula 3. Yoksa atla  Dashboard'daki **API Kullanımı** tab'ı (`/sablonlar/<id>`) hangi field'in hangi gruba gittiğini gösterir. Veya yeni `GET /api/v1/templates/{id}/usage` endpoint'i aynı bilgiyi JSON olarak döner.  ## Sessiz Başarısızlık Yok `POST /api/v1/demands` cevabında `variables_ignored` array'ı, gönderdiğiniz ama şablonda eşleşmeyen slug'ları listeler. Boş olmadığında yazım hatası yapmışsınız demektir: log'ta veya dashboard'da kontrol edin.  ## Onaylayan (onay adımı) Şablonda bir taraf **Onaylayan** olarak işaretlenmişse, o şablondan oluşturulan sözleşmede bu taraf belgeyi imzalamaz, onaylar. Onaylayan içeren sözleşmelerde davetler iki aşamada gönderilir: - Sözleşme oluşturulurken (`POST /api/v1/demands`,   `POST /api/v1/demands/bulk`) ve `POST /api/v1/demands/{demandId}/dispatch`   çağrıldığında önce yalnızca onay bekleyen onaylayanlar davet edilir.   Sıralı sözleşmede (`ordered: true`) onaylayanlar da kendi sıralarıyla   davet edilir. - İmzacılar, tüm onaylayanlar onayladıktan sonra otomatik olarak davet   edilir. - Bir onaylayan sözleşmeyi reddederse imzacılar davet edilmez;   `dispatch` çağrısı da kimseye davet göndermez. - Onay vermiş bir onaylayan `dispatch` ile yeniden davet edilmez.  Onaylayan içermeyen sözleşmelerde davet davranışı değişmez.  **Kredi:** Sözleşmede bilgileri girilmiş en az bir imzacı varsa, taraf listesindeki sıraya göre ilk 3 onaylayan için kredi düşülmez; 4. ve sonraki onaylayanlar için yalnız doğrulama yöntemlerinin kredisi düşülür (imza ve koruma seviyesi kredisi düşülmez). Bilgileri girilmiş imzacı yoksa (boş bırakılan imzacı satırları sayılmaz) onaylayanlar imzacı gibi ücretlendirilir. Kural API ve toplu gönderimle oluşturulan sözleşmelerde de geçerlidir. Doğrulamasını başlatmış ya da tamamlamış bir tarafın iletişim ve kimlik bilgileri ile rolü değiştirilemez ve taraf sözleşmeden çıkarılamaz; yanlış kişiyse sözleşmeyi iptal edip yeniden gönderin. Yeniden gönderim kredi kullanır. Kural, 22 Ekim 2026'daki güncellemeden sonra gönderilen sözleşmelerde uygulanır; daha önce gönderilmiş sözleşmeler eski kurala tabidir. Bu sözleşmelerin tutarı değişmez ve `credits` alanı tahsil edilen tutarı gösterir. Daha önce oluşturulmuş ancak gönderilmemiş taslaklarda onaylayan için ayrılmış kredi gönderimde yeni kurala göre düzeltilir. Yanıtlardaki `credits` alanları ve kredi ön kontrolü aynı kuralla hesaplanır.  ## Takip numarası (`external_ref`) Sözleşmeye kendi sisteminizdeki kayıt numarasını (ör. sipariş no) ekleyebilirsiniz: `POST /demands`, `POST /demands/upload` ve `POST /demands/bulk` (satır başına `rows[i].external_ref`) ile oluştururken ya da sonradan `PATCH /demands/{id}/external-ref` ile. Değer sözleşme detayında, listede ve webhook yüklerinde döner; listede `?external_ref=` ile tam eşleşme filtrelenir.  Takip numarası benzersiz değildir: aynı değer birden çok sözleşmede olabilir. `idempotency_key` / `Idempotency-Key` ile karıştırmayın; o anahtar her oluşturma isteği için benzersizdir ve aynı isteğin iki kez işlenmesini engeller. Webhook alıcısında tekrar işlemeyi olay `id`'si ile önleyin, `external_ref` ile değil. Kimlik numarası, e-posta veya telefon yazmayın.  ## Rate Limit - Varsayılan: API anahtarı başına **60 istek/dakika**. Aşımda `429` döner ve   gövdede `code: \"RATE_LIMIT_EXCEEDED\"` bulunur. - `Retry-After` başlığı kaç saniye beklemeniz gerektiğini bildirir; gövdedeki   `retry_after_seconds` alanı aynı değeri taşır. - Limit bilgisi standart `RateLimit-*` yanıt başlıklarıyla gelir   (`X-RateLimit-*` **değil**): `RateLimit-Limit`, `RateLimit-Remaining`,   `RateLimit-Reset`, `RateLimit-Policy`. - Anahtar başına limit yükseltilebilir; ihtiyacınız varsa bize yazın. - Bazı uçlarda daha sıkı, uç-bazlı limitler ayrıca geçerlidir:    | Uç | Limit |   |----|-------|   | `POST /api/v1/timestamps` | 10 istek/dakika |   | `POST /api/v1/demands/bulk` | 5 istek/dakika |   | `POST /api/v1/demands/{id}/embed-session` | 5 istek/dakika |   | `POST /api/v1/field-templates/{id}/preview-layout` | 5 istek/dakika |  ## Hatalar Standart HTTP kodları: 400 (geçersiz veri), 401 (auth), 403 (yetki), 404 (yok), 429 (rate limit), 500 (sunucu)  `403 AI_TOOL_ACCESS_DISABLED`: organizasyon yöneticisi, organizasyonun yapay zekâ araçlarıyla erişimini kapatmıştır. Bu kontrol resmî İmzala MCP istemcisini (`User-Agent` başlığı `imzala-mcp/` ile başlayan istekler) tanır ve yalnız organizasyon çalışma alanını hedefleyen isteklerde uygulanır. Yanıt gövdesi:  ```json {   \"error\": \"AI_TOOL_ACCESS_DISABLED\",   \"code\": \"AI_TOOL_ACCESS_DISABLED\",   \"message\": \"Kurumunuz yapay zekâ araçlarının erişimini kapattı.\" } ```  ## Loglar Tüm API istekleriniz dashboard'da `Geliştirici -> Etkinlik Logu` sayfasında görünür (request body, response body, headers, status code, süre). 30 gün retention.  ## Hatırlatma Sistemi İmzalanmamış taraflara hatırlatma SMS/e-posta'sı **iki yolla** gönderilir:  **1. Otomatik (scheduled) hatırlatmalar: şablona/sözleşmeye gömülü**  Şablon (Template) seviyesinde `reminder_settings` (interval saatleri, max sayısı, kanallar) tanımlayabilirsiniz. Şablondan demand oluştururken bu değerler yeni sözleşmenin `ReminderConfig` satırına otomatik kopyalanır ve BullMQ worker'ı zamanı geldiğinde sessiz şekilde hatırlatır.  - Dashboard editörden ayarlanır: `app.imzala.org/sablonlar/<id>/duzenle`   → **Sözleşme Ayarları** → **Otomatik Hatırlatma** + **Hatırlatma Kanalı** - Veya `POST /api/v1/demands` çağrısında body'de `reminder_settings`   alanıyla **bu sözleşme için override** edebilirsiniz (şablon default'unu   ezer, sadece bu demand'a uygulanır) - Default: `{enabled: true, intervals_hours: [48], max_reminders: 1, channels: [\"email\"]}`  **2. Manuel (anlık) hatırlatma: tetikleme endpoint'i**  `POST /api/v1/demands/{id}/reminders` ile **şu an** SMS/e-posta hatırlatması gönderebilirsiniz. Anti-spam: Aynı sözleşme için son hatırlatmadan 5 dakika geçmemişse 429 `RATE_LIMITED` döner; `force: true` ile override edilebilir.  **Kişi başına sert sınırlar (override edilemez):** - Bir kişiye en fazla 3 SMS reminder gönderilebilir (otomatik scheduled +   manuel trigger toplam). - Bir kişiye en fazla 3 e-posta reminder gönderilebilir. - Sınıra ulaşan kişi response'un `details[]` listesinde   `skipped` olarak görünür (`reason: \"party_sms_cap_reached (3)\"` veya   `\"party_email_cap_reached (3)\"`); diğer kişilere gönderim devam eder. - `force: true` bu kişi-başı sınırları override etmez. - Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan   onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş   taraflar ve bir onaylayan reddettiyse tüm taraflar `details[]` içinde   `skipped` olarak `reason: \"party_not_eligible\"` ile döner.  ```bash # Default: SMS + e-posta birlikte (parti eligibility'sine göre) curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" -d '{}'  # Sadece SMS, anti-spam override curl -X POST https://api-prd.imzala.org/api/v1/demands/<demand_id>/reminders \\   -H \"X-API-Key: imz_...\" \\   -H \"Content-Type: application/json\" \\   -d '{\"channels\": [\"sms\"], \"force\": true}' ```  Detay için **Reminders** tag'i altındaki endpoint'e bakın.  ## Webhooks imzala olay gerçekleştiğinde (sözleşme tamamlandı, taraf imzaladı vb.) sizin belirlediğiniz HTTPS URL'ye `POST` ile JSON payload gönderir. Webhook'lar dashboard'dan yönetilir: **Ayarlar -> Webhook'lar** (https://app.imzala.org/settings/webhooks). API üzerinden CRUD desteklenmez.  ### Workspace kapsamı - **Organizasyon webhook'u** (org workspace'inde oluşturulduysa) → o   organizasyon altındaki TÜM üyelerin event'lerinde tetiklenir - **Kişisel webhook** (kişisel workspace'te) → sadece sizin kendi   event'lerinizde tetiklenir  ### Olay tipleri (12) | Olay | Tetikleyici | |------|-------------| | `demand.created` | Yeni sözleşme oluşturuldu | | `demand.dispatched` | Sözleşme imzaya gönderildi | | `demand.completed` | Tüm taraflar imzaladı | | `demand.expired` | Sözleşme süresi doldu | | `party.signed` | Bir taraf imzaladı | | `party.viewed` | Bir taraf imza sayfasını ilk kez açtı | | `party.rejected` | Bir taraf reddetti | | `kyc.completed` | Kimlik doğrulama başarıyla tamamlandı | | `kyc.failed` | Kimlik doğrulama başarısız sonuçlandı | | `contract.expiring` | Takip edilen sözleşme bitiş tarihine yaklaşıyor | | `contract.ended` | Takip edilen sözleşmenin platformdaki bitiş tarihi geçti | | `contract.advanced` | Otomatik yenilenen sözleşmenin takip edilen bitişi ileri alındı |  > **Not (contract.\\* olayları):** Bunlar platformun **takip amaçlı** > kayıtlarıdır; sözleşmenin hukuken yenilendiğini veya sona erdiğini > BELİRTMEZ. Detay için `ContractTerm` şemasına ve `state` alanına bakın.  ### Header'lar Her istekte aşağıdaki header'lar gönderilir:  ``` Content-Type: application/json User-Agent: Imzala-Webhook/1.0 X-Imzala-Event: <olay tipi, örn. demand.completed> X-Imzala-Delivery: <delivery UUID: idempotency key> X-Imzala-Signature-256: sha256=<HMAC-SHA256 hex> ```  ### Payload zarfı Tüm olaylar aynı zarfı kullanır:  ```json {   \"id\": \"evt_abc123...\",   \"type\": \"demand.completed\",   \"created_at\": \"2026-05-07T08:30:00.000Z\",   \"data\": { \"...olay-özel alanlar...\" } } ```  - `id`: `evt_<32-hex>`. Idempotency için kullanın (DB'de unique key). - `type`: yukarıdaki 12 olay tipinden biri (lowercase). - `created_at`: olay zamanı (ISO 8601 UTC). - `data`: her olaya özel (aşağıda her olay için ayrı şema).  ### İmza doğrulama (HMAC-SHA256) Webhook oluşturduğunuzda dashboard size `whsec_<64-hex>` formatında bir secret döner: **sadece bir kez gösterilir**, güvenli yere kaydedin.  Her isteğin ham gövdesi (body) bu secret ile HMAC-SHA256 imzalanır ve `X-Imzala-Signature-256: sha256=<hex>` header'ında gönderilir. Doğrulama Node.js örneği:  ```js const crypto = require('crypto');  function verify(rawBody, header, secret) {   const expected = 'sha256=' + crypto     .createHmac('sha256', secret)     .update(rawBody, 'utf8')     .digest('hex');   return crypto.timingSafeEqual(     Buffer.from(header || '', 'utf8'),     Buffer.from(expected, 'utf8')   ); }  // Express app.post('/webhook', express.raw({ type: 'application/json' }), (req, res) => {   const sig = req.header('X-Imzala-Signature-256');   if (!verify(req.body, sig, process.env.IMZALA_WEBHOOK_SECRET)) {     return res.status(401).send('invalid signature');   }   const event = JSON.parse(req.body.toString('utf8'));   // ... event'i kuyruğa koy ve hemen 2xx dön   res.status(200).send('ok'); }); ```  > **Önemli:** Body'yi parse etmeden ham byte üzerinden imzalayın. Çoğu > framework (Express, FastAPI vs.) \"raw body\" middleware'i sağlar.  ### Yeniden deneme politikası - **Başarı:** HTTP 2xx: delivery `SENT` olarak işaretlenir. - **Başarısızlık:** 2xx dışı veya bağlantı hatası: yeniden denenir. - **Per-attempt timeout:** 10 saniye (yapılandırılabilir env: `WEBHOOK_TIMEOUT_MS`). - **Maksimum deneme:** 6 (ilk + 5 retry). - **Backoff (exponential):** 30s → 2dk → 10dk → 30dk → 2sa. - **Tükenirse:** delivery `DEAD_LETTER` olur, dashboard'dan manuel   \"Tekrar Gönder\" mümkün.  Endpoint'iniz **10 saniyeden kısa sürede 2xx dönmelidir**. Ağır işleri (DB yazma, e-posta vs.) async kuyruğa atın.  ### Idempotency Aynı olay birden fazla kez gönderilebilir (network retry, manuel redeliver, backfill). Receiver tarafında **`payload.id`** unique olduğu için bunu DB'de tek seferlik kayıt için kullanın:  ```sql CREATE TABLE imzala_webhook_seen (   event_id TEXT PRIMARY KEY,   received_at TIMESTAMPTZ DEFAULT now() ); -- INSERT ... ON CONFLICT DO NOTHING; sonuç 0 satır ise zaten gördük → skip ```  ### Backfill flag Geçmiş olayları yeniden tetiklemek (örn. webhook bug fix'inden sonra kayıp event'leri yakalamak) için bazı payload'larda `data._backfill: true` bayrağı bulunur. Bu durumda receiver:  - Loglama için kayıt edebilir - Side-effect tetikleyicilerini (ödeme, e-posta gönderme, vs.) **atlamalı** - `id` zaten görülmüşse normal flow'a devam edebilir  ```js if (event.data._backfill === true) {   await logReplay(event);   return res.status(200).send('replay accepted'); } ```  ### Manuel yeniden gönderim Dashboard'da `Ayarlar -> Webhook'lar -> <webhook> -> Teslim Geçmişi`:  - Her satırda **Tekrar Gönder** butonu (PENDING dışında her statü için) - Üstte **Son 5'i Tekrar Gönder** toplu butonu (max 50 değiştirilebilir) - Yeni delivery kaydı oluşur, orijinali bozmaz (audit trail korunur)  ### En iyi pratikler 1. Aynı `id`'yi tekrar görürseniz işlemi atla (idempotency). 2. İmzayı **timing-safe compare** ile doğrula (string equality değil). 3. 10sn'den hızlı 2xx dön; ağır işi kuyruğa at. 4. `_backfill: true` payload'larda side-effect'leri atla. 5. `X-Imzala-Delivery` UUID'sini log'la: destek talebinde bizimkiyle    eşleşmesini kolaylaştırır. 6. HTTPS endpoint kullan; secret'i env var'da sakla, koda gömme.
 *
 * The version of the OpenAPI document: 1.19.12
 * Contact: destek@imzala.org
 * Generated by: https://openapi-generator.tech
 * Generator version: 7.23.0
 */

/**
 * NOTE: This class is auto generated by OpenAPI Generator (https://openapi-generator.tech).
 * https://openapi-generator.tech
 * Do not edit the class manually.
 */

namespace Imzala\Client\Api;

use GuzzleHttp\Client;
use GuzzleHttp\ClientInterface;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\MultipartStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Imzala\Client\ApiException;
use Imzala\Client\Configuration;
use Imzala\Client\FormDataProcessor;
use Imzala\Client\HeaderSelector;
use Imzala\Client\ObjectSerializer;

/**
 * DemandsApi Class Doc Comment
 *
 * @category Class
 * @package  Imzala\Client
 * @author   OpenAPI Generator team
 * @link     https://openapi-generator.tech
 */
class DemandsApi
{
    /**
     * @var ClientInterface
     */
    protected $client;

    /**
     * @var Configuration
     */
    protected $config;

    /**
     * @var HeaderSelector
     */
    protected $headerSelector;

    /**
     * @var int Host index
     */
    protected $hostIndex;

    /** @var string[] $contentTypes **/
    public const contentTypes = [
        'apiV1DemandsBulkPost' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDispatchPost' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsDocIdDelete' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsDocIdPatch' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsGet' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsOrderPut' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsPost' => [
            'application/json',
        ],
        'apiV1DemandsDemandIdDocumentsUploadPost' => [
            'multipart/form-data',
        ],
        'apiV1DemandsGet' => [
            'application/json',
        ],
        'apiV1DemandsIdArchivePost' => [
            'application/json',
        ],
        'apiV1DemandsIdBelgeDocumentIdPdfGet' => [
            'application/json',
        ],
        'apiV1DemandsIdCancelPost' => [
            'application/json',
        ],
        'apiV1DemandsIdCertificateGet' => [
            'application/json',
        ],
        'apiV1DemandsIdDelete' => [
            'application/json',
        ],
        'apiV1DemandsIdEmbedSessionPost' => [
            'application/json',
        ],
        'apiV1DemandsIdExternalRefPatch' => [
            'application/json',
        ],
        'apiV1DemandsIdGet' => [
            'application/json',
        ],
        'apiV1DemandsIdItemsItemIdStampPatch' => [
            'application/json',
        ],
        'apiV1DemandsIdItemsPost' => [
            'application/json',
        ],
        'apiV1DemandsIdPartiesPartyIdResendPost' => [
            'application/json',
        ],
        'apiV1DemandsIdPdfGet' => [
            'application/json',
        ],
        'apiV1DemandsIdTermPatch' => [
            'application/json',
        ],
        'apiV1DemandsIdTimelineGet' => [
            'application/json',
        ],
        'apiV1DemandsIdUnarchivePost' => [
            'application/json',
        ],
        'apiV1DemandsPost' => [
            'application/json',
        ],
        'apiV1DemandsUploadPost' => [
            'multipart/form-data',
        ],
        'apiV1FieldTemplatesIdPreviewLayoutPost' => [
            'multipart/form-data',
        ],
    ];

    /**
     * @param ClientInterface $client
     * @param Configuration   $config
     * @param HeaderSelector  $selector
     * @param int             $hostIndex (Optional) host index to select the list of hosts if defined in the OpenAPI spec
     */
    public function __construct(
        ?ClientInterface $client = null,
        ?Configuration $config = null,
        ?HeaderSelector $selector = null,
        int $hostIndex = 0
    ) {
        $this->client = $client ?: new Client();
        $this->config = $config ?: Configuration::getDefaultConfiguration();
        $this->headerSelector = $selector ?: new HeaderSelector();
        $this->hostIndex = $hostIndex;
    }

    /**
     * Set the host index
     *
     * @param int $hostIndex Host index (required)
     */
    public function setHostIndex($hostIndex): void
    {
        $this->hostIndex = $hostIndex;
    }

    /**
     * Get the host index
     *
     * @return int Host index
     */
    public function getHostIndex()
    {
        return $this->hostIndex;
    }

    /**
     * @return Configuration
     */
    public function getConfig()
    {
        return $this->config;
    }

    /**
     * Operation apiV1DemandsBulkPost
     *
     * Toplu sözleşme oluştur (tek şablondan N alıcı)
     *
     * @param  \Imzala\Client\Model\ApiV1DemandsBulkPostRequest $api_v1_demands_bulk_post_request api_v1_demands_bulk_post_request (required)
     * @param  string|null $x_workspace_id Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsBulkPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsBulkPost200Response|\Imzala\Client\Model\ApiV1DemandsBulkPost400Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiV1DemandsPost404Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\DemandCreationError
     */
    public function apiV1DemandsBulkPost($api_v1_demands_bulk_post_request, $x_workspace_id = null, string $contentType = self::contentTypes['apiV1DemandsBulkPost'][0])
    {
        list($response) = $this->apiV1DemandsBulkPostWithHttpInfo($api_v1_demands_bulk_post_request, $x_workspace_id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsBulkPostWithHttpInfo
     *
     * Toplu sözleşme oluştur (tek şablondan N alıcı)
     *
     * @param  \Imzala\Client\Model\ApiV1DemandsBulkPostRequest $api_v1_demands_bulk_post_request (required)
     * @param  string|null $x_workspace_id Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsBulkPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsBulkPost200Response|\Imzala\Client\Model\ApiV1DemandsBulkPost400Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiV1DemandsPost404Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\DemandCreationError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsBulkPostWithHttpInfo($api_v1_demands_bulk_post_request, $x_workspace_id = null, string $contentType = self::contentTypes['apiV1DemandsBulkPost'][0])
    {
        $request = $this->apiV1DemandsBulkPostRequest($api_v1_demands_bulk_post_request, $x_workspace_id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsBulkPost200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsBulkPost400Response',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 402:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsPost404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
                case 429:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
                case 503:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\DemandCreationError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsBulkPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsBulkPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsBulkPost400Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 402:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsPost404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 429:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 503:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\DemandCreationError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsBulkPostAsync
     *
     * Toplu sözleşme oluştur (tek şablondan N alıcı)
     *
     * @param  \Imzala\Client\Model\ApiV1DemandsBulkPostRequest $api_v1_demands_bulk_post_request (required)
     * @param  string|null $x_workspace_id Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsBulkPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsBulkPostAsync($api_v1_demands_bulk_post_request, $x_workspace_id = null, string $contentType = self::contentTypes['apiV1DemandsBulkPost'][0])
    {
        return $this->apiV1DemandsBulkPostAsyncWithHttpInfo($api_v1_demands_bulk_post_request, $x_workspace_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsBulkPostAsyncWithHttpInfo
     *
     * Toplu sözleşme oluştur (tek şablondan N alıcı)
     *
     * @param  \Imzala\Client\Model\ApiV1DemandsBulkPostRequest $api_v1_demands_bulk_post_request (required)
     * @param  string|null $x_workspace_id Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsBulkPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsBulkPostAsyncWithHttpInfo($api_v1_demands_bulk_post_request, $x_workspace_id = null, string $contentType = self::contentTypes['apiV1DemandsBulkPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsBulkPost200Response';
        $request = $this->apiV1DemandsBulkPostRequest($api_v1_demands_bulk_post_request, $x_workspace_id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsBulkPost'
     *
     * @param  \Imzala\Client\Model\ApiV1DemandsBulkPostRequest $api_v1_demands_bulk_post_request (required)
     * @param  string|null $x_workspace_id Organizasyon (workspace) kimliği.  - **Organizasyon anahtarı:** zorunlu değildir; gönderilmezse anahtarın   bağlı olduğu organizasyon otomatik uygulanır. Anahtarın   organizasyonundan farklı bir kimlik gönderilirse 403   &#x60;WORKSPACE_MISMATCH&#x60; döner. - **Kişisel anahtar:** gerekmez. Üyesi olmadığınız bir organizasyon   kimliği gönderilirse 403 döner   (&#x60;Not a member of this organization&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsBulkPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsBulkPostRequest($api_v1_demands_bulk_post_request, $x_workspace_id = null, string $contentType = self::contentTypes['apiV1DemandsBulkPost'][0])
    {

        // verify the required parameter 'api_v1_demands_bulk_post_request' is set
        if ($api_v1_demands_bulk_post_request === null || (is_array($api_v1_demands_bulk_post_request) && count($api_v1_demands_bulk_post_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_bulk_post_request when calling apiV1DemandsBulkPost'
            );
        }



        $resourcePath = '/api/v1/demands/bulk';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;


        // header params
        if ($x_workspace_id !== null) {
            $headerParams['X-Workspace-Id'] = ObjectSerializer::toHeaderValue($x_workspace_id);
        }



        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_bulk_post_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_bulk_post_request));
            } else {
                $httpBody = $api_v1_demands_bulk_post_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDispatchPost
     *
     * Zarfı imzaya gönder (yayınla + davet)
     *
     * @param  string $demand_id demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPostRequest|null $api_v1_demands_demand_id_dispatch_post_request api_v1_demands_demand_id_dispatch_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDispatchPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDispatchPost($demand_id, $api_v1_demands_demand_id_dispatch_post_request = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDispatchPost'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDispatchPostWithHttpInfo($demand_id, $api_v1_demands_demand_id_dispatch_post_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDispatchPostWithHttpInfo
     *
     * Zarfı imzaya gönder (yayınla + davet)
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPostRequest|null $api_v1_demands_demand_id_dispatch_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDispatchPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDispatchPostWithHttpInfo($demand_id, $api_v1_demands_demand_id_dispatch_post_request = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDispatchPost'][0])
    {
        $request = $this->apiV1DemandsDemandIdDispatchPostRequest($demand_id, $api_v1_demands_demand_id_dispatch_post_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDispatchPostAsync
     *
     * Zarfı imzaya gönder (yayınla + davet)
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPostRequest|null $api_v1_demands_demand_id_dispatch_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDispatchPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDispatchPostAsync($demand_id, $api_v1_demands_demand_id_dispatch_post_request = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDispatchPost'][0])
    {
        return $this->apiV1DemandsDemandIdDispatchPostAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_dispatch_post_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDispatchPostAsyncWithHttpInfo
     *
     * Zarfı imzaya gönder (yayınla + davet)
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPostRequest|null $api_v1_demands_demand_id_dispatch_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDispatchPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDispatchPostAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_dispatch_post_request = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDispatchPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPost200Response';
        $request = $this->apiV1DemandsDemandIdDispatchPostRequest($demand_id, $api_v1_demands_demand_id_dispatch_post_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDispatchPost'
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDispatchPostRequest|null $api_v1_demands_demand_id_dispatch_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDispatchPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDispatchPostRequest($demand_id, $api_v1_demands_demand_id_dispatch_post_request = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDispatchPost'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDispatchPost'
            );
        }



        $resourcePath = '/api/v1/demands/{demandId}/dispatch';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_demand_id_dispatch_post_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_demand_id_dispatch_post_request));
            } else {
                $httpBody = $api_v1_demands_demand_id_dispatch_post_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut
     *
     * Belgeye imzacı ata (tam-küme replace)
     *
     * @param  string $demand_id demand_id (required)
     * @param  string $doc_id doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest $api_v1_demands_demand_id_documents_doc_id_assignments_put_request api_v1_demands_demand_id_documents_doc_id_assignments_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo
     *
     * Belgeye imzacı ata (tam-küme replace)
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest $api_v1_demands_demand_id_documents_doc_id_assignments_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutAsync
     *
     * Belgeye imzacı ata (tam-küme replace)
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest $api_v1_demands_demand_id_documents_doc_id_assignments_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutAsync($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutAsyncWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutAsyncWithHttpInfo
     *
     * Belgeye imzacı ata (tam-küme replace)
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest $api_v1_demands_demand_id_documents_doc_id_assignments_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutAsyncWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response';
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest $api_v1_demands_demand_id_documents_doc_id_assignments_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsDocIdAssignmentsPutRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_assignments_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'
            );
        }

        // verify the required parameter 'doc_id' is set
        if ($doc_id === null || (is_array($doc_id) && count($doc_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $doc_id when calling apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'
            );
        }

        // verify the required parameter 'api_v1_demands_demand_id_documents_doc_id_assignments_put_request' is set
        if ($api_v1_demands_demand_id_documents_doc_id_assignments_put_request === null || (is_array($api_v1_demands_demand_id_documents_doc_id_assignments_put_request) && count($api_v1_demands_demand_id_documents_doc_id_assignments_put_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_demand_id_documents_doc_id_assignments_put_request when calling apiV1DemandsDemandIdDocumentsDocIdAssignmentsPut'
            );
        }


        $resourcePath = '/api/v1/demands/{demandId}/documents/{docId}/assignments';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }
        // path params
        if ($doc_id !== null) {
            $resourcePath = str_replace(
                '{docId}',
                ObjectSerializer::toPathValue($doc_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_demand_id_documents_doc_id_assignments_put_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_demand_id_documents_doc_id_assignments_put_request));
            } else {
                $httpBody = $api_v1_demands_demand_id_documents_doc_id_assignments_put_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PUT',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdDelete
     *
     * Belgeyi zarftan sil
     *
     * @param  string $demand_id demand_id (required)
     * @param  string $doc_id doc_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1TemplatesIdDelete200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsDocIdDelete($demand_id, $doc_id, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo($demand_id, $doc_id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo
     *
     * Belgeyi zarftan sil
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1TemplatesIdDelete200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsDocIdDeleteWithHttpInfo($demand_id, $doc_id, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdDeleteRequest($demand_id, $doc_id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdDeleteAsync
     *
     * Belgeyi zarftan sil
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdDeleteAsync($demand_id, $doc_id, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsDocIdDeleteAsyncWithHttpInfo($demand_id, $doc_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdDeleteAsyncWithHttpInfo
     *
     * Belgeyi zarftan sil
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdDeleteAsyncWithHttpInfo($demand_id, $doc_id, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response';
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdDeleteRequest($demand_id, $doc_id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsDocIdDelete'
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsDocIdDeleteRequest($demand_id, $doc_id, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdDelete'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsDocIdDelete'
            );
        }

        // verify the required parameter 'doc_id' is set
        if ($doc_id === null || (is_array($doc_id) && count($doc_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $doc_id when calling apiV1DemandsDemandIdDocumentsDocIdDelete'
            );
        }


        $resourcePath = '/api/v1/demands/{demandId}/documents/{docId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }
        // path params
        if ($doc_id !== null) {
            $resourcePath = str_replace(
                '{docId}',
                ObjectSerializer::toPathValue($doc_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'DELETE',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdPatch
     *
     * Belge metadata güncelle
     *
     * @param  string $demand_id demand_id (required)
     * @param  string $doc_id doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdPatchRequest $api_v1_demands_demand_id_documents_doc_id_patch_request api_v1_demands_demand_id_documents_doc_id_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsDocIdPatch($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo
     *
     * Belge metadata güncelle
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdPatchRequest $api_v1_demands_demand_id_documents_doc_id_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsDocIdPatchWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdPatchRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdPatchAsync
     *
     * Belge metadata güncelle
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdPatchRequest $api_v1_demands_demand_id_documents_doc_id_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdPatchAsync($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsDocIdPatchAsyncWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsDocIdPatchAsyncWithHttpInfo
     *
     * Belge metadata güncelle
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdPatchRequest $api_v1_demands_demand_id_documents_doc_id_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsDocIdPatchAsyncWithHttpInfo($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response';
        $request = $this->apiV1DemandsDemandIdDocumentsDocIdPatchRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsDocIdPatch'
     *
     * @param  string $demand_id (required)
     * @param  string $doc_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsDocIdPatchRequest $api_v1_demands_demand_id_documents_doc_id_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsDocIdPatchRequest($demand_id, $doc_id, $api_v1_demands_demand_id_documents_doc_id_patch_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsDocIdPatch'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsDocIdPatch'
            );
        }

        // verify the required parameter 'doc_id' is set
        if ($doc_id === null || (is_array($doc_id) && count($doc_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $doc_id when calling apiV1DemandsDemandIdDocumentsDocIdPatch'
            );
        }

        // verify the required parameter 'api_v1_demands_demand_id_documents_doc_id_patch_request' is set
        if ($api_v1_demands_demand_id_documents_doc_id_patch_request === null || (is_array($api_v1_demands_demand_id_documents_doc_id_patch_request) && count($api_v1_demands_demand_id_documents_doc_id_patch_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_demand_id_documents_doc_id_patch_request when calling apiV1DemandsDemandIdDocumentsDocIdPatch'
            );
        }


        $resourcePath = '/api/v1/demands/{demandId}/documents/{docId}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }
        // path params
        if ($doc_id !== null) {
            $resourcePath = str_replace(
                '{docId}',
                ObjectSerializer::toPathValue($doc_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_demand_id_documents_doc_id_patch_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_demand_id_documents_doc_id_patch_request));
            } else {
                $httpBody = $api_v1_demands_demand_id_documents_doc_id_patch_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PATCH',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsGet
     *
     * Zarf belge listesi
     *
     * @param  string $demand_id demand_id (required)
     * @param  string|null $view &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsGet($demand_id, $view = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsGet'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsGetWithHttpInfo($demand_id, $view, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsGetWithHttpInfo
     *
     * Zarf belge listesi
     *
     * @param  string $demand_id (required)
     * @param  string|null $view &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsGetWithHttpInfo($demand_id, $view = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsGet'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsGetRequest($demand_id, $view, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsGetAsync
     *
     * Zarf belge listesi
     *
     * @param  string $demand_id (required)
     * @param  string|null $view &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsGetAsync($demand_id, $view = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsGet'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsGetAsyncWithHttpInfo($demand_id, $view, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsGetAsyncWithHttpInfo
     *
     * Zarf belge listesi
     *
     * @param  string $demand_id (required)
     * @param  string|null $view &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsGetAsyncWithHttpInfo($demand_id, $view = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsGet'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response';
        $request = $this->apiV1DemandsDemandIdDocumentsGetRequest($demand_id, $view, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsGet'
     *
     * @param  string $demand_id (required)
     * @param  string|null $view &#x60;wizard&#x60; → tam DTO (&#x60;assigned_party_ids&#x60; + &#x60;decision_count&#x60; dahil). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsGetRequest($demand_id, $view = null, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsGet'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsGet'
            );
        }



        $resourcePath = '/api/v1/demands/{demandId}/documents';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $view,
            'view', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsOrderPut
     *
     * Zarftaki belgelerin sırasını değiştir
     *
     * @param  string $demand_id demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsOrderPutRequest $api_v1_demands_demand_id_documents_order_put_request api_v1_demands_demand_id_documents_order_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsOrderPut($demand_id, $api_v1_demands_demand_id_documents_order_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_order_put_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo
     *
     * Zarftaki belgelerin sırasını değiştir
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsOrderPutRequest $api_v1_demands_demand_id_documents_order_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsOrderPutWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_order_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsOrderPutRequest($demand_id, $api_v1_demands_demand_id_documents_order_put_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsOrderPutAsync
     *
     * Zarftaki belgelerin sırasını değiştir
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsOrderPutRequest $api_v1_demands_demand_id_documents_order_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsOrderPutAsync($demand_id, $api_v1_demands_demand_id_documents_order_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsOrderPutAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_order_put_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsOrderPutAsyncWithHttpInfo
     *
     * Zarftaki belgelerin sırasını değiştir
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsOrderPutRequest $api_v1_demands_demand_id_documents_order_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsOrderPutAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_order_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsGet200Response';
        $request = $this->apiV1DemandsDemandIdDocumentsOrderPutRequest($demand_id, $api_v1_demands_demand_id_documents_order_put_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsOrderPut'
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsOrderPutRequest $api_v1_demands_demand_id_documents_order_put_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsOrderPutRequest($demand_id, $api_v1_demands_demand_id_documents_order_put_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsOrderPut'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsOrderPut'
            );
        }

        // verify the required parameter 'api_v1_demands_demand_id_documents_order_put_request' is set
        if ($api_v1_demands_demand_id_documents_order_put_request === null || (is_array($api_v1_demands_demand_id_documents_order_put_request) && count($api_v1_demands_demand_id_documents_order_put_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_demand_id_documents_order_put_request when calling apiV1DemandsDemandIdDocumentsOrderPut'
            );
        }


        $resourcePath = '/api/v1/demands/{demandId}/documents/order';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_demand_id_documents_order_put_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_demand_id_documents_order_put_request));
            } else {
                $httpBody = $api_v1_demands_demand_id_documents_order_put_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PUT',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsPost
     *
     * Zarfa metadata-only belge ekle
     *
     * @param  string $demand_id demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPostRequest $api_v1_demands_demand_id_documents_post_request api_v1_demands_demand_id_documents_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsDemandIdDocumentsPost($demand_id, $api_v1_demands_demand_id_documents_post_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsPost'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsPostWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_post_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsPostWithHttpInfo
     *
     * Zarfa metadata-only belge ekle
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPostRequest $api_v1_demands_demand_id_documents_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsPostWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_post_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsPost'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsPostRequest($demand_id, $api_v1_demands_demand_id_documents_post_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 201:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 201:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsPostAsync
     *
     * Zarfa metadata-only belge ekle
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPostRequest $api_v1_demands_demand_id_documents_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsPostAsync($demand_id, $api_v1_demands_demand_id_documents_post_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsPost'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsPostAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_post_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsPostAsyncWithHttpInfo
     *
     * Zarfa metadata-only belge ekle
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPostRequest $api_v1_demands_demand_id_documents_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsPostAsyncWithHttpInfo($demand_id, $api_v1_demands_demand_id_documents_post_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response';
        $request = $this->apiV1DemandsDemandIdDocumentsPostRequest($demand_id, $api_v1_demands_demand_id_documents_post_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsPost'
     *
     * @param  string $demand_id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPostRequest $api_v1_demands_demand_id_documents_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsPostRequest($demand_id, $api_v1_demands_demand_id_documents_post_request, string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsPost'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsPost'
            );
        }

        // verify the required parameter 'api_v1_demands_demand_id_documents_post_request' is set
        if ($api_v1_demands_demand_id_documents_post_request === null || (is_array($api_v1_demands_demand_id_documents_post_request) && count($api_v1_demands_demand_id_documents_post_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_demand_id_documents_post_request when calling apiV1DemandsDemandIdDocumentsPost'
            );
        }


        $resourcePath = '/api/v1/demands/{demandId}/documents';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_demand_id_documents_post_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_demand_id_documents_post_request));
            } else {
                $httpBody = $api_v1_demands_demand_id_documents_post_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsUploadPost
     *
     * Zarfa dosya yükle (belge başına tek dosya)
     *
     * @param  string $demand_id demand_id (required)
     * @param  \SplFileObject $file PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. (required)
     * @param  string $idempotency_key Zorunlu tekrar-koruma anahtarı. (required)
     * @param  string $title title (required)
     * @param  string|null $doc_kind doc_kind (optional, default to 'OTHER')
     * @param  string|null $is_required Multipart alanı: string olarak gönderilir. (optional, default to 'true')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiError
     */
    public function apiV1DemandsDemandIdDocumentsUploadPost($demand_id, $file, $idempotency_key, $title, $doc_kind = 'OTHER', $is_required = 'true', string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'][0])
    {
        list($response) = $this->apiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo($demand_id, $file, $idempotency_key, $title, $doc_kind, $is_required, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo
     *
     * Zarfa dosya yükle (belge başına tek dosya)
     *
     * @param  string $demand_id (required)
     * @param  \SplFileObject $file PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. (required)
     * @param  string $idempotency_key Zorunlu tekrar-koruma anahtarı. (required)
     * @param  string $title (required)
     * @param  string|null $doc_kind (optional, default to 'OTHER')
     * @param  string|null $is_required Multipart alanı: string olarak gönderilir. (optional, default to 'true')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsDemandIdDocumentsUploadPostWithHttpInfo($demand_id, $file, $idempotency_key, $title, $doc_kind = 'OTHER', $is_required = 'true', string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'][0])
    {
        $request = $this->apiV1DemandsDemandIdDocumentsUploadPostRequest($demand_id, $file, $idempotency_key, $title, $doc_kind, $is_required, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 503:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 503:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsUploadPostAsync
     *
     * Zarfa dosya yükle (belge başına tek dosya)
     *
     * @param  string $demand_id (required)
     * @param  \SplFileObject $file PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. (required)
     * @param  string $idempotency_key Zorunlu tekrar-koruma anahtarı. (required)
     * @param  string $title (required)
     * @param  string|null $doc_kind (optional, default to 'OTHER')
     * @param  string|null $is_required Multipart alanı: string olarak gönderilir. (optional, default to 'true')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsUploadPostAsync($demand_id, $file, $idempotency_key, $title, $doc_kind = 'OTHER', $is_required = 'true', string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'][0])
    {
        return $this->apiV1DemandsDemandIdDocumentsUploadPostAsyncWithHttpInfo($demand_id, $file, $idempotency_key, $title, $doc_kind, $is_required, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsDemandIdDocumentsUploadPostAsyncWithHttpInfo
     *
     * Zarfa dosya yükle (belge başına tek dosya)
     *
     * @param  string $demand_id (required)
     * @param  \SplFileObject $file PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. (required)
     * @param  string $idempotency_key Zorunlu tekrar-koruma anahtarı. (required)
     * @param  string $title (required)
     * @param  string|null $doc_kind (optional, default to 'OTHER')
     * @param  string|null $is_required Multipart alanı: string olarak gönderilir. (optional, default to 'true')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsDemandIdDocumentsUploadPostAsyncWithHttpInfo($demand_id, $file, $idempotency_key, $title, $doc_kind = 'OTHER', $is_required = 'true', string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsDemandIdDocumentsPost201Response';
        $request = $this->apiV1DemandsDemandIdDocumentsUploadPostRequest($demand_id, $file, $idempotency_key, $title, $doc_kind, $is_required, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsDemandIdDocumentsUploadPost'
     *
     * @param  string $demand_id (required)
     * @param  \SplFileObject $file PDF/DOC/DOCX/ODT/RTF/TXT veya görsel. Tek dosya. (required)
     * @param  string $idempotency_key Zorunlu tekrar-koruma anahtarı. (required)
     * @param  string $title (required)
     * @param  string|null $doc_kind (optional, default to 'OTHER')
     * @param  string|null $is_required Multipart alanı: string olarak gönderilir. (optional, default to 'true')
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsDemandIdDocumentsUploadPostRequest($demand_id, $file, $idempotency_key, $title, $doc_kind = 'OTHER', $is_required = 'true', string $contentType = self::contentTypes['apiV1DemandsDemandIdDocumentsUploadPost'][0])
    {

        // verify the required parameter 'demand_id' is set
        if ($demand_id === null || (is_array($demand_id) && count($demand_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $demand_id when calling apiV1DemandsDemandIdDocumentsUploadPost'
            );
        }

        // verify the required parameter 'file' is set
        if ($file === null || (is_array($file) && count($file) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $file when calling apiV1DemandsDemandIdDocumentsUploadPost'
            );
        }

        // verify the required parameter 'idempotency_key' is set
        if ($idempotency_key === null || (is_array($idempotency_key) && count($idempotency_key) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $idempotency_key when calling apiV1DemandsDemandIdDocumentsUploadPost'
            );
        }

        // verify the required parameter 'title' is set
        if ($title === null || (is_array($title) && count($title) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $title when calling apiV1DemandsDemandIdDocumentsUploadPost'
            );
        }




        $resourcePath = '/api/v1/demands/{demandId}/documents/upload';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($demand_id !== null) {
            $resourcePath = str_replace(
                '{demandId}',
                ObjectSerializer::toPathValue($demand_id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'file' => $file,
            'idempotency_key' => $idempotency_key,
            'title' => $title,
            'doc_kind' => $doc_kind,
            'is_required' => $is_required,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $multipart = true;
        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsGet
     *
     * Sözleşme listesi (counts-only, PII&#39;siz)
     *
     * @param  string|null $status status (optional)
     * @param  string|null $q Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
     * @param  \DateTime|null $from from (optional)
     * @param  \DateTime|null $to to (optional)
     * @param  string|null $template_id template_id (optional)
     * @param  string|null $external_ref Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner. (optional)
     * @param  int|null $page page (optional, default to 1)
     * @param  int|null $limit Sayfa boyutu (page_size ile aynı) (optional, default to 20)
     * @param  string|null $sort alan:yön (ör. createdAt:desc) (optional)
     * @param  string|null $archived Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsGet200Response|\Imzala\Client\Model\ApiV1DemandsGet400Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response
     */
    public function apiV1DemandsGet($status = null, $q = null, $from = null, $to = null, $template_id = null, $external_ref = null, $page = 1, $limit = 20, $sort = null, $archived = null, string $contentType = self::contentTypes['apiV1DemandsGet'][0])
    {
        list($response) = $this->apiV1DemandsGetWithHttpInfo($status, $q, $from, $to, $template_id, $external_ref, $page, $limit, $sort, $archived, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsGetWithHttpInfo
     *
     * Sözleşme listesi (counts-only, PII&#39;siz)
     *
     * @param  string|null $status (optional)
     * @param  string|null $q Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
     * @param  \DateTime|null $from (optional)
     * @param  \DateTime|null $to (optional)
     * @param  string|null $template_id (optional)
     * @param  string|null $external_ref Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner. (optional)
     * @param  int|null $page (optional, default to 1)
     * @param  int|null $limit Sayfa boyutu (page_size ile aynı) (optional, default to 20)
     * @param  string|null $sort alan:yön (ör. createdAt:desc) (optional)
     * @param  string|null $archived Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsGet200Response|\Imzala\Client\Model\ApiV1DemandsGet400Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsGetWithHttpInfo($status = null, $q = null, $from = null, $to = null, $template_id = null, $external_ref = null, $page = 1, $limit = 20, $sort = null, $archived = null, string $contentType = self::contentTypes['apiV1DemandsGet'][0])
    {
        $request = $this->apiV1DemandsGetRequest($status, $q, $from, $to, $template_id, $external_ref, $page, $limit, $sort, $archived, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsGet200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsGet400Response',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsGet200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsGet200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsGet400Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsGetAsync
     *
     * Sözleşme listesi (counts-only, PII&#39;siz)
     *
     * @param  string|null $status (optional)
     * @param  string|null $q Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
     * @param  \DateTime|null $from (optional)
     * @param  \DateTime|null $to (optional)
     * @param  string|null $template_id (optional)
     * @param  string|null $external_ref Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner. (optional)
     * @param  int|null $page (optional, default to 1)
     * @param  int|null $limit Sayfa boyutu (page_size ile aynı) (optional, default to 20)
     * @param  string|null $sort alan:yön (ör. createdAt:desc) (optional)
     * @param  string|null $archived Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsGetAsync($status = null, $q = null, $from = null, $to = null, $template_id = null, $external_ref = null, $page = 1, $limit = 20, $sort = null, $archived = null, string $contentType = self::contentTypes['apiV1DemandsGet'][0])
    {
        return $this->apiV1DemandsGetAsyncWithHttpInfo($status, $q, $from, $to, $template_id, $external_ref, $page, $limit, $sort, $archived, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsGetAsyncWithHttpInfo
     *
     * Sözleşme listesi (counts-only, PII&#39;siz)
     *
     * @param  string|null $status (optional)
     * @param  string|null $q Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
     * @param  \DateTime|null $from (optional)
     * @param  \DateTime|null $to (optional)
     * @param  string|null $template_id (optional)
     * @param  string|null $external_ref Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner. (optional)
     * @param  int|null $page (optional, default to 1)
     * @param  int|null $limit Sayfa boyutu (page_size ile aynı) (optional, default to 20)
     * @param  string|null $sort alan:yön (ör. createdAt:desc) (optional)
     * @param  string|null $archived Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsGetAsyncWithHttpInfo($status = null, $q = null, $from = null, $to = null, $template_id = null, $external_ref = null, $page = 1, $limit = 20, $sort = null, $archived = null, string $contentType = self::contentTypes['apiV1DemandsGet'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsGet200Response';
        $request = $this->apiV1DemandsGetRequest($status, $q, $from, $to, $template_id, $external_ref, $page, $limit, $sort, $archived, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsGet'
     *
     * @param  string|null $status (optional)
     * @param  string|null $q Sözleşme kimliği, başlığı, açıklaması, sözleşme numarası (ör. &#x60;CODECK-2026-042&#x60;) veya takip numarasında (&#x60;external_ref&#x60;, parça eşleşme) arama. Taraf ad, e-posta ve telefon alanlarında ARAMAZ; taraf bilgisi bu uçtan dönmez. (optional)
     * @param  \DateTime|null $from (optional)
     * @param  \DateTime|null $to (optional)
     * @param  string|null $template_id (optional)
     * @param  string|null $external_ref Takip numarasına göre filtre: tam eşleşme, büyük/küçük harf duyarlı (parça arama için &#x60;q&#x60;). Değer kırpılır, boş değer filtre uygulamaz. Aynı değer birden çok sözleşmede olabilir. Tek değer alır: dizi ya da nesne biçimi (ör. &#x60;external_ref[contains]&#x3D;&#x60;) &#x60;400 EXTERNAL_REF_INVALID&#x60;, 255 karakteri aşan değer &#x60;400 EXTERNAL_REF_TOO_LONG&#x60; döner. (optional)
     * @param  int|null $page (optional, default to 1)
     * @param  int|null $limit Sayfa boyutu (page_size ile aynı) (optional, default to 20)
     * @param  string|null $sort alan:yön (ör. createdAt:desc) (optional)
     * @param  string|null $archived Arşiv durumu filtresi. &#x60;exclude&#x60;: yalnız arşivsiz sözleşmeler. &#x60;only&#x60;: yalnız arşivli sözleşmeler. Parametre gönderilmezse varsayılan &#x60;include&#x60;: tüm sözleşmeler (arşivli ve arşivsiz). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsGetRequest($status = null, $q = null, $from = null, $to = null, $template_id = null, $external_ref = null, $page = 1, $limit = 20, $sort = null, $archived = null, string $contentType = self::contentTypes['apiV1DemandsGet'][0])
    {






        if ($external_ref !== null && strlen($external_ref) > 255) {
            throw new \InvalidArgumentException('invalid length for "$external_ref" when calling DemandsApi.apiV1DemandsGet, must be smaller than or equal to 255.');
        }






        $resourcePath = '/api/v1/demands';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $status,
            'status', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $q,
            'q', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $from,
            'from', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $to,
            'to', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $template_id,
            'template_id', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $external_ref,
            'external_ref', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $page,
            'page', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $limit,
            'limit', // param base name
            'integer', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $sort,
            'sort', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);
        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $archived,
            'archived', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);




        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdArchivePost
     *
     * Sözleşmeyi arşivle
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdArchivePost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError
     */
    public function apiV1DemandsIdArchivePost($id, string $contentType = self::contentTypes['apiV1DemandsIdArchivePost'][0])
    {
        list($response) = $this->apiV1DemandsIdArchivePostWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdArchivePostWithHttpInfo
     *
     * Sözleşmeyi arşivle
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdArchivePost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdArchivePostWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdArchivePost'][0])
    {
        $request = $this->apiV1DemandsIdArchivePostRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\CodedError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\CodedError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdArchivePostAsync
     *
     * Sözleşmeyi arşivle
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdArchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdArchivePostAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdArchivePost'][0])
    {
        return $this->apiV1DemandsIdArchivePostAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdArchivePostAsyncWithHttpInfo
     *
     * Sözleşmeyi arşivle
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdArchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdArchivePostAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdArchivePost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdArchivePost200Response';
        $request = $this->apiV1DemandsIdArchivePostRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdArchivePost'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdArchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdArchivePostRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdArchivePost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdArchivePost'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/archive';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdBelgeDocumentIdPdfGet
     *
     * Belge-özgü imzalı PDF (çok-belgeli zarf)
     *
     * @param  string $id id (required)
     * @param  string $document_id Zarftaki belgenin kimliği. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdBelgeDocumentIdPdfGet($id, $document_id, string $contentType = self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'][0])
    {
        list($response) = $this->apiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo($id, $document_id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo
     *
     * Belge-özgü imzalı PDF (çok-belgeli zarf)
     *
     * @param  string $id (required)
     * @param  string $document_id Zarftaki belgenin kimliği. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdBelgeDocumentIdPdfGetWithHttpInfo($id, $document_id, string $contentType = self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'][0])
    {
        $request = $this->apiV1DemandsIdBelgeDocumentIdPdfGetRequest($id, $document_id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\SplFileObject',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\SplFileObject',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\SplFileObject',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdBelgeDocumentIdPdfGetAsync
     *
     * Belge-özgü imzalı PDF (çok-belgeli zarf)
     *
     * @param  string $id (required)
     * @param  string $document_id Zarftaki belgenin kimliği. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdBelgeDocumentIdPdfGetAsync($id, $document_id, string $contentType = self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'][0])
    {
        return $this->apiV1DemandsIdBelgeDocumentIdPdfGetAsyncWithHttpInfo($id, $document_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdBelgeDocumentIdPdfGetAsyncWithHttpInfo
     *
     * Belge-özgü imzalı PDF (çok-belgeli zarf)
     *
     * @param  string $id (required)
     * @param  string $document_id Zarftaki belgenin kimliği. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdBelgeDocumentIdPdfGetAsyncWithHttpInfo($id, $document_id, string $contentType = self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'][0])
    {
        $returnType = '\SplFileObject';
        $request = $this->apiV1DemandsIdBelgeDocumentIdPdfGetRequest($id, $document_id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdBelgeDocumentIdPdfGet'
     *
     * @param  string $id (required)
     * @param  string $document_id Zarftaki belgenin kimliği. (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdBelgeDocumentIdPdfGetRequest($id, $document_id, string $contentType = self::contentTypes['apiV1DemandsIdBelgeDocumentIdPdfGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdBelgeDocumentIdPdfGet'
            );
        }

        // verify the required parameter 'document_id' is set
        if ($document_id === null || (is_array($document_id) && count($document_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $document_id when calling apiV1DemandsIdBelgeDocumentIdPdfGet'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/belge/{document_id}/pdf';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }
        // path params
        if ($document_id !== null) {
            $resourcePath = str_replace(
                '{document_id}',
                ObjectSerializer::toPathValue($document_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/pdf', 'application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdCancelPost
     *
     * Sözleşme iptal (void)
     *
     * @param  string $id id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdCancelPostRequest|null $api_v1_demands_id_cancel_post_request api_v1_demands_id_cancel_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCancelPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdCancelPost($id, $api_v1_demands_id_cancel_post_request = null, string $contentType = self::contentTypes['apiV1DemandsIdCancelPost'][0])
    {
        list($response) = $this->apiV1DemandsIdCancelPostWithHttpInfo($id, $api_v1_demands_id_cancel_post_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdCancelPostWithHttpInfo
     *
     * Sözleşme iptal (void)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdCancelPostRequest|null $api_v1_demands_id_cancel_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCancelPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdCancelPostWithHttpInfo($id, $api_v1_demands_id_cancel_post_request = null, string $contentType = self::contentTypes['apiV1DemandsIdCancelPost'][0])
    {
        $request = $this->apiV1DemandsIdCancelPostRequest($id, $api_v1_demands_id_cancel_post_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdCancelPostAsync
     *
     * Sözleşme iptal (void)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdCancelPostRequest|null $api_v1_demands_id_cancel_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCancelPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdCancelPostAsync($id, $api_v1_demands_id_cancel_post_request = null, string $contentType = self::contentTypes['apiV1DemandsIdCancelPost'][0])
    {
        return $this->apiV1DemandsIdCancelPostAsyncWithHttpInfo($id, $api_v1_demands_id_cancel_post_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdCancelPostAsyncWithHttpInfo
     *
     * Sözleşme iptal (void)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdCancelPostRequest|null $api_v1_demands_id_cancel_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCancelPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdCancelPostAsyncWithHttpInfo($id, $api_v1_demands_id_cancel_post_request = null, string $contentType = self::contentTypes['apiV1DemandsIdCancelPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdCancelPost200Response';
        $request = $this->apiV1DemandsIdCancelPostRequest($id, $api_v1_demands_id_cancel_post_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdCancelPost'
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdCancelPostRequest|null $api_v1_demands_id_cancel_post_request (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCancelPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdCancelPostRequest($id, $api_v1_demands_id_cancel_post_request = null, string $contentType = self::contentTypes['apiV1DemandsIdCancelPost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdCancelPost'
            );
        }



        $resourcePath = '/api/v1/demands/{id}/cancel';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_id_cancel_post_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_id_cancel_post_request));
            } else {
                $httpBody = $api_v1_demands_id_cancel_post_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdCertificateGet
     *
     * Tamamlanma sertifikası (PAdES B-T)
     *
     * @param  string $id id (required)
     * @param  string|null $lang tr | en (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCertificateGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdCertificateGet($id, $lang = null, string $contentType = self::contentTypes['apiV1DemandsIdCertificateGet'][0])
    {
        list($response) = $this->apiV1DemandsIdCertificateGetWithHttpInfo($id, $lang, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdCertificateGetWithHttpInfo
     *
     * Tamamlanma sertifikası (PAdES B-T)
     *
     * @param  string $id (required)
     * @param  string|null $lang tr | en (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCertificateGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdCertificateGetWithHttpInfo($id, $lang = null, string $contentType = self::contentTypes['apiV1DemandsIdCertificateGet'][0])
    {
        $request = $this->apiV1DemandsIdCertificateGetRequest($id, $lang, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\SplFileObject',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\SplFileObject',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\SplFileObject',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdCertificateGetAsync
     *
     * Tamamlanma sertifikası (PAdES B-T)
     *
     * @param  string $id (required)
     * @param  string|null $lang tr | en (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCertificateGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdCertificateGetAsync($id, $lang = null, string $contentType = self::contentTypes['apiV1DemandsIdCertificateGet'][0])
    {
        return $this->apiV1DemandsIdCertificateGetAsyncWithHttpInfo($id, $lang, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdCertificateGetAsyncWithHttpInfo
     *
     * Tamamlanma sertifikası (PAdES B-T)
     *
     * @param  string $id (required)
     * @param  string|null $lang tr | en (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCertificateGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdCertificateGetAsyncWithHttpInfo($id, $lang = null, string $contentType = self::contentTypes['apiV1DemandsIdCertificateGet'][0])
    {
        $returnType = '\SplFileObject';
        $request = $this->apiV1DemandsIdCertificateGetRequest($id, $lang, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdCertificateGet'
     *
     * @param  string $id (required)
     * @param  string|null $lang tr | en (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdCertificateGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdCertificateGetRequest($id, $lang = null, string $contentType = self::contentTypes['apiV1DemandsIdCertificateGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdCertificateGet'
            );
        }



        $resourcePath = '/api/v1/demands/{id}/certificate';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;

        // query params
        $queryParams = array_merge($queryParams, ObjectSerializer::toQueryValue(
            $lang,
            'lang', // param base name
            'string', // openApiType
            'form', // style
            true, // explode
            false // required
        ) ?? []);


        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/pdf', 'application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdDelete
     *
     * Sözleşme sil (yalnızca tamamlanmamış)
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdDelete'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1TemplatesIdDelete200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1DemandsIdDelete409Response
     */
    public function apiV1DemandsIdDelete($id, string $contentType = self::contentTypes['apiV1DemandsIdDelete'][0])
    {
        list($response) = $this->apiV1DemandsIdDeleteWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdDeleteWithHttpInfo
     *
     * Sözleşme sil (yalnızca tamamlanmamış)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdDelete'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1TemplatesIdDelete200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1DemandsIdDelete409Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdDeleteWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdDelete'][0])
    {
        $request = $this->apiV1DemandsIdDeleteRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdDelete409Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdDelete409Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdDeleteAsync
     *
     * Sözleşme sil (yalnızca tamamlanmamış)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdDeleteAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdDelete'][0])
    {
        return $this->apiV1DemandsIdDeleteAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdDeleteAsyncWithHttpInfo
     *
     * Sözleşme sil (yalnızca tamamlanmamış)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdDeleteAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdDelete'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1TemplatesIdDelete200Response';
        $request = $this->apiV1DemandsIdDeleteRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdDelete'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdDelete'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdDeleteRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdDelete'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdDelete'
            );
        }


        $resourcePath = '/api/v1/demands/{id}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'DELETE',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdEmbedSessionPost
     *
     * Gömülü imza oturumu başlat (embed token mint)
     *
     * @param  string $id Sözleşme (demand) ID (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPostRequest $api_v1_demands_id_embed_session_post_request api_v1_demands_id_embed_session_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdEmbedSessionPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiError
     */
    public function apiV1DemandsIdEmbedSessionPost($id, $api_v1_demands_id_embed_session_post_request, string $contentType = self::contentTypes['apiV1DemandsIdEmbedSessionPost'][0])
    {
        list($response) = $this->apiV1DemandsIdEmbedSessionPostWithHttpInfo($id, $api_v1_demands_id_embed_session_post_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdEmbedSessionPostWithHttpInfo
     *
     * Gömülü imza oturumu başlat (embed token mint)
     *
     * @param  string $id Sözleşme (demand) ID (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPostRequest $api_v1_demands_id_embed_session_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdEmbedSessionPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiError|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdEmbedSessionPostWithHttpInfo($id, $api_v1_demands_id_embed_session_post_request, string $contentType = self::contentTypes['apiV1DemandsIdEmbedSessionPost'][0])
    {
        $request = $this->apiV1DemandsIdEmbedSessionPostRequest($id, $api_v1_demands_id_embed_session_post_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 429:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 429:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdEmbedSessionPostAsync
     *
     * Gömülü imza oturumu başlat (embed token mint)
     *
     * @param  string $id Sözleşme (demand) ID (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPostRequest $api_v1_demands_id_embed_session_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdEmbedSessionPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdEmbedSessionPostAsync($id, $api_v1_demands_id_embed_session_post_request, string $contentType = self::contentTypes['apiV1DemandsIdEmbedSessionPost'][0])
    {
        return $this->apiV1DemandsIdEmbedSessionPostAsyncWithHttpInfo($id, $api_v1_demands_id_embed_session_post_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdEmbedSessionPostAsyncWithHttpInfo
     *
     * Gömülü imza oturumu başlat (embed token mint)
     *
     * @param  string $id Sözleşme (demand) ID (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPostRequest $api_v1_demands_id_embed_session_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdEmbedSessionPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdEmbedSessionPostAsyncWithHttpInfo($id, $api_v1_demands_id_embed_session_post_request, string $contentType = self::contentTypes['apiV1DemandsIdEmbedSessionPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPost200Response';
        $request = $this->apiV1DemandsIdEmbedSessionPostRequest($id, $api_v1_demands_id_embed_session_post_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdEmbedSessionPost'
     *
     * @param  string $id Sözleşme (demand) ID (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdEmbedSessionPostRequest $api_v1_demands_id_embed_session_post_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdEmbedSessionPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdEmbedSessionPostRequest($id, $api_v1_demands_id_embed_session_post_request, string $contentType = self::contentTypes['apiV1DemandsIdEmbedSessionPost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdEmbedSessionPost'
            );
        }

        // verify the required parameter 'api_v1_demands_id_embed_session_post_request' is set
        if ($api_v1_demands_id_embed_session_post_request === null || (is_array($api_v1_demands_id_embed_session_post_request) && count($api_v1_demands_id_embed_session_post_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_id_embed_session_post_request when calling apiV1DemandsIdEmbedSessionPost'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/embed-session';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_id_embed_session_post_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_id_embed_session_post_request));
            } else {
                $httpBody = $api_v1_demands_id_embed_session_post_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdExternalRefPatch
     *
     * Sözleşme takip numarasını güncelle
     *
     * @param  string $id id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatchRequest $api_v1_demands_id_external_ref_patch_request api_v1_demands_id_external_ref_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdExternalRefPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response|\Imzala\Client\Model\CodedError|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdExternalRefPatch($id, $api_v1_demands_id_external_ref_patch_request, string $contentType = self::contentTypes['apiV1DemandsIdExternalRefPatch'][0])
    {
        list($response) = $this->apiV1DemandsIdExternalRefPatchWithHttpInfo($id, $api_v1_demands_id_external_ref_patch_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdExternalRefPatchWithHttpInfo
     *
     * Sözleşme takip numarasını güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatchRequest $api_v1_demands_id_external_ref_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdExternalRefPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response|\Imzala\Client\Model\CodedError|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdExternalRefPatchWithHttpInfo($id, $api_v1_demands_id_external_ref_patch_request, string $contentType = self::contentTypes['apiV1DemandsIdExternalRefPatch'][0])
    {
        $request = $this->apiV1DemandsIdExternalRefPatchRequest($id, $api_v1_demands_id_external_ref_patch_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\CodedError',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\CodedError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdExternalRefPatchAsync
     *
     * Sözleşme takip numarasını güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatchRequest $api_v1_demands_id_external_ref_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdExternalRefPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdExternalRefPatchAsync($id, $api_v1_demands_id_external_ref_patch_request, string $contentType = self::contentTypes['apiV1DemandsIdExternalRefPatch'][0])
    {
        return $this->apiV1DemandsIdExternalRefPatchAsyncWithHttpInfo($id, $api_v1_demands_id_external_ref_patch_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdExternalRefPatchAsyncWithHttpInfo
     *
     * Sözleşme takip numarasını güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatchRequest $api_v1_demands_id_external_ref_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdExternalRefPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdExternalRefPatchAsyncWithHttpInfo($id, $api_v1_demands_id_external_ref_patch_request, string $contentType = self::contentTypes['apiV1DemandsIdExternalRefPatch'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdExternalRefPatch200Response';
        $request = $this->apiV1DemandsIdExternalRefPatchRequest($id, $api_v1_demands_id_external_ref_patch_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdExternalRefPatch'
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ApiV1DemandsIdExternalRefPatchRequest $api_v1_demands_id_external_ref_patch_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdExternalRefPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdExternalRefPatchRequest($id, $api_v1_demands_id_external_ref_patch_request, string $contentType = self::contentTypes['apiV1DemandsIdExternalRefPatch'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdExternalRefPatch'
            );
        }

        // verify the required parameter 'api_v1_demands_id_external_ref_patch_request' is set
        if ($api_v1_demands_id_external_ref_patch_request === null || (is_array($api_v1_demands_id_external_ref_patch_request) && count($api_v1_demands_id_external_ref_patch_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $api_v1_demands_id_external_ref_patch_request when calling apiV1DemandsIdExternalRefPatch'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/external-ref';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($api_v1_demands_id_external_ref_patch_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($api_v1_demands_id_external_ref_patch_request));
            } else {
                $httpBody = $api_v1_demands_id_external_ref_patch_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PATCH',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdGet
     *
     * Sözleşme durumu + imza ilerlemesi
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdGet($id, string $contentType = self::contentTypes['apiV1DemandsIdGet'][0])
    {
        list($response) = $this->apiV1DemandsIdGetWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdGetWithHttpInfo
     *
     * Sözleşme durumu + imza ilerlemesi
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdGetWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdGet'][0])
    {
        $request = $this->apiV1DemandsIdGetRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdGet200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdGet200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdGet200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdGetAsync
     *
     * Sözleşme durumu + imza ilerlemesi
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdGetAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdGet'][0])
    {
        return $this->apiV1DemandsIdGetAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdGetAsyncWithHttpInfo
     *
     * Sözleşme durumu + imza ilerlemesi
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdGetAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdGet'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdGet200Response';
        $request = $this->apiV1DemandsIdGetRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdGet'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdGetRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdGet'
            );
        }


        $resourcePath = '/api/v1/demands/{id}';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdItemsItemIdStampPatch
     *
     * Kaşe alanını doldur (kısmi güncelleme)
     *
     * @param  string $id id (required)
     * @param  int $item_id Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) (required)
     * @param  \Imzala\Client\Model\PatchStampItemRequest $patch_stamp_item_request patch_stamp_item_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\PatchStampItemResponse|\Imzala\Client\Model\ApiV1TemplatesGet401Response
     */
    public function apiV1DemandsIdItemsItemIdStampPatch($id, $item_id, $patch_stamp_item_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'][0])
    {
        list($response) = $this->apiV1DemandsIdItemsItemIdStampPatchWithHttpInfo($id, $item_id, $patch_stamp_item_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdItemsItemIdStampPatchWithHttpInfo
     *
     * Kaşe alanını doldur (kısmi güncelleme)
     *
     * @param  string $id (required)
     * @param  int $item_id Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) (required)
     * @param  \Imzala\Client\Model\PatchStampItemRequest $patch_stamp_item_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\PatchStampItemResponse|\Imzala\Client\Model\ApiV1TemplatesGet401Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdItemsItemIdStampPatchWithHttpInfo($id, $item_id, $patch_stamp_item_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'][0])
    {
        $request = $this->apiV1DemandsIdItemsItemIdStampPatchRequest($id, $item_id, $patch_stamp_item_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\PatchStampItemResponse',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\PatchStampItemResponse',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\PatchStampItemResponse',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdItemsItemIdStampPatchAsync
     *
     * Kaşe alanını doldur (kısmi güncelleme)
     *
     * @param  string $id (required)
     * @param  int $item_id Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) (required)
     * @param  \Imzala\Client\Model\PatchStampItemRequest $patch_stamp_item_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdItemsItemIdStampPatchAsync($id, $item_id, $patch_stamp_item_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'][0])
    {
        return $this->apiV1DemandsIdItemsItemIdStampPatchAsyncWithHttpInfo($id, $item_id, $patch_stamp_item_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdItemsItemIdStampPatchAsyncWithHttpInfo
     *
     * Kaşe alanını doldur (kısmi güncelleme)
     *
     * @param  string $id (required)
     * @param  int $item_id Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) (required)
     * @param  \Imzala\Client\Model\PatchStampItemRequest $patch_stamp_item_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdItemsItemIdStampPatchAsyncWithHttpInfo($id, $item_id, $patch_stamp_item_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'][0])
    {
        $returnType = '\Imzala\Client\Model\PatchStampItemResponse';
        $request = $this->apiV1DemandsIdItemsItemIdStampPatchRequest($id, $item_id, $patch_stamp_item_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdItemsItemIdStampPatch'
     *
     * @param  string $id (required)
     * @param  int $item_id Kaşe alanının kimliği (&#x60;stamp_items[].item_id&#x60;) (required)
     * @param  \Imzala\Client\Model\PatchStampItemRequest $patch_stamp_item_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdItemsItemIdStampPatchRequest($id, $item_id, $patch_stamp_item_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsItemIdStampPatch'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdItemsItemIdStampPatch'
            );
        }

        // verify the required parameter 'item_id' is set
        if ($item_id === null || (is_array($item_id) && count($item_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $item_id when calling apiV1DemandsIdItemsItemIdStampPatch'
            );
        }
        if ($item_id < 1) {
            throw new \InvalidArgumentException('invalid value for "$item_id" when calling DemandsApi.apiV1DemandsIdItemsItemIdStampPatch, must be bigger than or equal to 1.');
        }

        // verify the required parameter 'patch_stamp_item_request' is set
        if ($patch_stamp_item_request === null || (is_array($patch_stamp_item_request) && count($patch_stamp_item_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $patch_stamp_item_request when calling apiV1DemandsIdItemsItemIdStampPatch'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/items/{itemId}/stamp';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }
        // path params
        if ($item_id !== null) {
            $resourcePath = str_replace(
                '{itemId}',
                ObjectSerializer::toPathValue($item_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($patch_stamp_item_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($patch_stamp_item_request));
            } else {
                $httpBody = $patch_stamp_item_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PATCH',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdItemsPost
     *
     * Sözleşmeye alan yerleştir (replace)
     *
     * @param  string $id id (required)
     * @param  \Imzala\Client\Model\UpsertItemsRequest $upsert_items_request upsert_items_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\UpsertItemsResponse|\Imzala\Client\Model\ApiV1TemplatesGet401Response
     */
    public function apiV1DemandsIdItemsPost($id, $upsert_items_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsPost'][0])
    {
        list($response) = $this->apiV1DemandsIdItemsPostWithHttpInfo($id, $upsert_items_request, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdItemsPostWithHttpInfo
     *
     * Sözleşmeye alan yerleştir (replace)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\UpsertItemsRequest $upsert_items_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\UpsertItemsResponse|\Imzala\Client\Model\ApiV1TemplatesGet401Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdItemsPostWithHttpInfo($id, $upsert_items_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsPost'][0])
    {
        $request = $this->apiV1DemandsIdItemsPostRequest($id, $upsert_items_request, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\UpsertItemsResponse',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\UpsertItemsResponse',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\UpsertItemsResponse',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdItemsPostAsync
     *
     * Sözleşmeye alan yerleştir (replace)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\UpsertItemsRequest $upsert_items_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdItemsPostAsync($id, $upsert_items_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsPost'][0])
    {
        return $this->apiV1DemandsIdItemsPostAsyncWithHttpInfo($id, $upsert_items_request, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdItemsPostAsyncWithHttpInfo
     *
     * Sözleşmeye alan yerleştir (replace)
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\UpsertItemsRequest $upsert_items_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdItemsPostAsyncWithHttpInfo($id, $upsert_items_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsPost'][0])
    {
        $returnType = '\Imzala\Client\Model\UpsertItemsResponse';
        $request = $this->apiV1DemandsIdItemsPostRequest($id, $upsert_items_request, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdItemsPost'
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\UpsertItemsRequest $upsert_items_request (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdItemsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdItemsPostRequest($id, $upsert_items_request, string $contentType = self::contentTypes['apiV1DemandsIdItemsPost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdItemsPost'
            );
        }

        // verify the required parameter 'upsert_items_request' is set
        if ($upsert_items_request === null || (is_array($upsert_items_request) && count($upsert_items_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $upsert_items_request when calling apiV1DemandsIdItemsPost'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/items';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($upsert_items_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($upsert_items_request));
            } else {
                $httpBody = $upsert_items_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdPartiesPartyIdResendPost
     *
     * Tekil tarafa imza davetini tekrar gönder
     *
     * @param  string $id id (required)
     * @param  string $party_id party_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError
     */
    public function apiV1DemandsIdPartiesPartyIdResendPost($id, $party_id, string $contentType = self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'][0])
    {
        list($response) = $this->apiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo($id, $party_id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo
     *
     * Tekil tarafa imza davetini tekrar gönder
     *
     * @param  string $id (required)
     * @param  string $party_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdPartiesPartyIdResendPostWithHttpInfo($id, $party_id, string $contentType = self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'][0])
    {
        $request = $this->apiV1DemandsIdPartiesPartyIdResendPostRequest($id, $party_id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\CodedError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\CodedError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdPartiesPartyIdResendPostAsync
     *
     * Tekil tarafa imza davetini tekrar gönder
     *
     * @param  string $id (required)
     * @param  string $party_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdPartiesPartyIdResendPostAsync($id, $party_id, string $contentType = self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'][0])
    {
        return $this->apiV1DemandsIdPartiesPartyIdResendPostAsyncWithHttpInfo($id, $party_id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdPartiesPartyIdResendPostAsyncWithHttpInfo
     *
     * Tekil tarafa imza davetini tekrar gönder
     *
     * @param  string $id (required)
     * @param  string $party_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdPartiesPartyIdResendPostAsyncWithHttpInfo($id, $party_id, string $contentType = self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdPartiesPartyIdResendPost200Response';
        $request = $this->apiV1DemandsIdPartiesPartyIdResendPostRequest($id, $party_id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdPartiesPartyIdResendPost'
     *
     * @param  string $id (required)
     * @param  string $party_id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdPartiesPartyIdResendPostRequest($id, $party_id, string $contentType = self::contentTypes['apiV1DemandsIdPartiesPartyIdResendPost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdPartiesPartyIdResendPost'
            );
        }

        // verify the required parameter 'party_id' is set
        if ($party_id === null || (is_array($party_id) && count($party_id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $party_id when calling apiV1DemandsIdPartiesPartyIdResendPost'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/parties/{partyId}/resend';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }
        // path params
        if ($party_id !== null) {
            $resourcePath = str_replace(
                '{partyId}',
                ObjectSerializer::toPathValue($party_id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdPdfGet
     *
     * İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme)
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPdfGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdPdfGet($id, string $contentType = self::contentTypes['apiV1DemandsIdPdfGet'][0])
    {
        list($response) = $this->apiV1DemandsIdPdfGetWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdPdfGetWithHttpInfo
     *
     * İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPdfGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \SplFileObject|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdPdfGetWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdPdfGet'][0])
    {
        $request = $this->apiV1DemandsIdPdfGetRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\SplFileObject',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\SplFileObject',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\SplFileObject',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdPdfGetAsync
     *
     * İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdPdfGetAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdPdfGet'][0])
    {
        return $this->apiV1DemandsIdPdfGetAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdPdfGetAsyncWithHttpInfo
     *
     * İmzalı sözleşme PDF&#39;i (auth&#39;lu indirme)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdPdfGetAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdPdfGet'][0])
    {
        $returnType = '\SplFileObject';
        $request = $this->apiV1DemandsIdPdfGetRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdPdfGet'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdPdfGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdPdfGetRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdPdfGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdPdfGet'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/pdf';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/pdf', 'application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdTermPatch
     *
     * Sözleşme süre/yenileme takibini güncelle
     *
     * @param  string $id id (required)
     * @param  \Imzala\Client\Model\ContractTermInput $contract_term_input contract_term_input (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTermPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response|\Imzala\Client\Model\CodedError|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError
     */
    public function apiV1DemandsIdTermPatch($id, $contract_term_input, string $contentType = self::contentTypes['apiV1DemandsIdTermPatch'][0])
    {
        list($response) = $this->apiV1DemandsIdTermPatchWithHttpInfo($id, $contract_term_input, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdTermPatchWithHttpInfo
     *
     * Sözleşme süre/yenileme takibini güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ContractTermInput $contract_term_input (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTermPatch'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response|\Imzala\Client\Model\CodedError|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\CodedError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdTermPatchWithHttpInfo($id, $contract_term_input, string $contentType = self::contentTypes['apiV1DemandsIdTermPatch'][0])
    {
        $request = $this->apiV1DemandsIdTermPatchRequest($id, $contract_term_input, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\CodedError',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 409:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\CodedError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\CodedError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 409:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\CodedError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdTermPatchAsync
     *
     * Sözleşme süre/yenileme takibini güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ContractTermInput $contract_term_input (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTermPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdTermPatchAsync($id, $contract_term_input, string $contentType = self::contentTypes['apiV1DemandsIdTermPatch'][0])
    {
        return $this->apiV1DemandsIdTermPatchAsyncWithHttpInfo($id, $contract_term_input, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdTermPatchAsyncWithHttpInfo
     *
     * Sözleşme süre/yenileme takibini güncelle
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ContractTermInput $contract_term_input (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTermPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdTermPatchAsyncWithHttpInfo($id, $contract_term_input, string $contentType = self::contentTypes['apiV1DemandsIdTermPatch'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdTermPatch200Response';
        $request = $this->apiV1DemandsIdTermPatchRequest($id, $contract_term_input, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdTermPatch'
     *
     * @param  string $id (required)
     * @param  \Imzala\Client\Model\ContractTermInput $contract_term_input (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTermPatch'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdTermPatchRequest($id, $contract_term_input, string $contentType = self::contentTypes['apiV1DemandsIdTermPatch'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdTermPatch'
            );
        }

        // verify the required parameter 'contract_term_input' is set
        if ($contract_term_input === null || (is_array($contract_term_input) && count($contract_term_input) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $contract_term_input when calling apiV1DemandsIdTermPatch'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/term';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($contract_term_input)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($contract_term_input));
            } else {
                $httpBody = $contract_term_input;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'PATCH',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdTimelineGet
     *
     * İmza denetim izi (maskeli)
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTimelineGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdTimelineGet($id, string $contentType = self::contentTypes['apiV1DemandsIdTimelineGet'][0])
    {
        list($response) = $this->apiV1DemandsIdTimelineGetWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdTimelineGetWithHttpInfo
     *
     * İmza denetim izi (maskeli)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTimelineGet'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdTimelineGetWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdTimelineGet'][0])
    {
        $request = $this->apiV1DemandsIdTimelineGetRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdTimelineGetAsync
     *
     * İmza denetim izi (maskeli)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTimelineGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdTimelineGetAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdTimelineGet'][0])
    {
        return $this->apiV1DemandsIdTimelineGetAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdTimelineGetAsyncWithHttpInfo
     *
     * İmza denetim izi (maskeli)
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTimelineGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdTimelineGetAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdTimelineGet'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdTimelineGet200Response';
        $request = $this->apiV1DemandsIdTimelineGetRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdTimelineGet'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdTimelineGet'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdTimelineGetRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdTimelineGet'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdTimelineGet'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/timeline';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'GET',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsIdUnarchivePost
     *
     * Sözleşmeyi arşivden çıkar
     *
     * @param  string $id id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdUnarchivePost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response
     */
    public function apiV1DemandsIdUnarchivePost($id, string $contentType = self::contentTypes['apiV1DemandsIdUnarchivePost'][0])
    {
        list($response) = $this->apiV1DemandsIdUnarchivePostWithHttpInfo($id, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsIdUnarchivePostWithHttpInfo
     *
     * Sözleşmeyi arşivden çıkar
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdUnarchivePost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsIdUnarchivePostWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdUnarchivePost'][0])
    {
        $request = $this->apiV1DemandsIdUnarchivePostRequest($id, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsIdUnarchivePostAsync
     *
     * Sözleşmeyi arşivden çıkar
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdUnarchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdUnarchivePostAsync($id, string $contentType = self::contentTypes['apiV1DemandsIdUnarchivePost'][0])
    {
        return $this->apiV1DemandsIdUnarchivePostAsyncWithHttpInfo($id, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsIdUnarchivePostAsyncWithHttpInfo
     *
     * Sözleşmeyi arşivden çıkar
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdUnarchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsIdUnarchivePostAsyncWithHttpInfo($id, string $contentType = self::contentTypes['apiV1DemandsIdUnarchivePost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsIdUnarchivePost200Response';
        $request = $this->apiV1DemandsIdUnarchivePostRequest($id, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsIdUnarchivePost'
     *
     * @param  string $id (required)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsIdUnarchivePost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsIdUnarchivePostRequest($id, string $contentType = self::contentTypes['apiV1DemandsIdUnarchivePost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1DemandsIdUnarchivePost'
            );
        }


        $resourcePath = '/api/v1/demands/{id}/unarchive';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }


        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsPost
     *
     * Sözleşme oluştur (şablondan)
     *
     * @param  \Imzala\Client\Model\CreateDemandRequest $create_demand_request create_demand_request (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsPost201Response|\Imzala\Client\Model\DemandCreationError|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsPost402Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsPost404Response|\Imzala\Client\Model\ApiV1DemandsPost500Response|\Imzala\Client\Model\DemandCreationError
     */
    public function apiV1DemandsPost($create_demand_request, $idempotency_key = null, string $contentType = self::contentTypes['apiV1DemandsPost'][0])
    {
        list($response) = $this->apiV1DemandsPostWithHttpInfo($create_demand_request, $idempotency_key, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsPostWithHttpInfo
     *
     * Sözleşme oluştur (şablondan)
     *
     * @param  \Imzala\Client\Model\CreateDemandRequest $create_demand_request (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsPost201Response|\Imzala\Client\Model\DemandCreationError|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsPost402Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsPost404Response|\Imzala\Client\Model\ApiV1DemandsPost500Response|\Imzala\Client\Model\DemandCreationError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsPostWithHttpInfo($create_demand_request, $idempotency_key = null, string $contentType = self::contentTypes['apiV1DemandsPost'][0])
    {
        $request = $this->apiV1DemandsPostRequest($create_demand_request, $idempotency_key, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 201:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsPost201Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\DemandCreationError',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 402:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsPost402Response',
                        $request,
                        $response,
                    );
                case 403:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 404:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsPost404Response',
                        $request,
                        $response,
                    );
                case 500:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsPost500Response',
                        $request,
                        $response,
                    );
                case 503:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\DemandCreationError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 201:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\DemandCreationError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 402:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsPost402Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 403:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 404:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsPost404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 500:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsPost500Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 503:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\DemandCreationError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsPostAsync
     *
     * Sözleşme oluştur (şablondan)
     *
     * @param  \Imzala\Client\Model\CreateDemandRequest $create_demand_request (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsPostAsync($create_demand_request, $idempotency_key = null, string $contentType = self::contentTypes['apiV1DemandsPost'][0])
    {
        return $this->apiV1DemandsPostAsyncWithHttpInfo($create_demand_request, $idempotency_key, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsPostAsyncWithHttpInfo
     *
     * Sözleşme oluştur (şablondan)
     *
     * @param  \Imzala\Client\Model\CreateDemandRequest $create_demand_request (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsPostAsyncWithHttpInfo($create_demand_request, $idempotency_key = null, string $contentType = self::contentTypes['apiV1DemandsPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsPost201Response';
        $request = $this->apiV1DemandsPostRequest($create_demand_request, $idempotency_key, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsPost'
     *
     * @param  \Imzala\Client\Model\CreateDemandRequest $create_demand_request (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsPostRequest($create_demand_request, $idempotency_key = null, string $contentType = self::contentTypes['apiV1DemandsPost'][0])
    {

        // verify the required parameter 'create_demand_request' is set
        if ($create_demand_request === null || (is_array($create_demand_request) && count($create_demand_request) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $create_demand_request when calling apiV1DemandsPost'
            );
        }

        if ($idempotency_key !== null && strlen($idempotency_key) > 255) {
            throw new \InvalidArgumentException('invalid length for "$idempotency_key" when calling DemandsApi.apiV1DemandsPost, must be smaller than or equal to 255.');
        }


        $resourcePath = '/api/v1/demands';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;


        // header params
        if ($idempotency_key !== null) {
            $headerParams['Idempotency-Key'] = ObjectSerializer::toHeaderValue($idempotency_key);
        }



        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (isset($create_demand_request)) {
            if (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the body
                $httpBody = \GuzzleHttp\Utils::jsonEncode(ObjectSerializer::sanitizeForSerialization($create_demand_request));
            } else {
                $httpBody = $create_demand_request;
            }
        } elseif (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1DemandsUploadPost
     *
     * Dosya upload ile sözleşme oluştur (şablonsuz)
     *
     * @param  \SplFileObject[] $files 1 belge VEYA 1-20 görsel (required)
     * @param  string $parties JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz. (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string|null $order Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) (optional)
     * @param  string|null $title Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. (optional)
     * @param  string|null $description description (optional)
     * @param  string|null $field_template_id Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;. (optional)
     * @param  string|null $force Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için. (optional)
     * @param  string|null $external_ref Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır. (optional)
     * @param  string|null $send_invitations &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın. (optional)
     * @param  string|null $on_anchor_miss Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsUploadPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1DemandsUploadPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsUploadPost402Response|\Imzala\Client\Model\FieldLayoutUnresolved|\Imzala\Client\Model\ApiV1DemandsUploadPost500Response|\Imzala\Client\Model\ApiError
     */
    public function apiV1DemandsUploadPost($files, $parties, $idempotency_key = null, $order = null, $title = null, $description = null, $field_template_id = null, $force = null, $external_ref = null, $send_invitations = null, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1DemandsUploadPost'][0])
    {
        list($response) = $this->apiV1DemandsUploadPostWithHttpInfo($files, $parties, $idempotency_key, $order, $title, $description, $field_template_id, $force, $external_ref, $send_invitations, $on_anchor_miss, $contentType);
        return $response;
    }

    /**
     * Operation apiV1DemandsUploadPostWithHttpInfo
     *
     * Dosya upload ile sözleşme oluştur (şablonsuz)
     *
     * @param  \SplFileObject[] $files 1 belge VEYA 1-20 görsel (required)
     * @param  string $parties JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz. (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string|null $order Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) (optional)
     * @param  string|null $title Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. (optional)
     * @param  string|null $description (optional)
     * @param  string|null $field_template_id Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;. (optional)
     * @param  string|null $force Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için. (optional)
     * @param  string|null $external_ref Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır. (optional)
     * @param  string|null $send_invitations &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın. (optional)
     * @param  string|null $on_anchor_miss Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsUploadPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1DemandsUploadPost201Response|\Imzala\Client\Model\ApiV1TemplatesIdGet404Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response|\Imzala\Client\Model\ApiV1DemandsUploadPost402Response|\Imzala\Client\Model\FieldLayoutUnresolved|\Imzala\Client\Model\ApiV1DemandsUploadPost500Response|\Imzala\Client\Model\ApiError, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1DemandsUploadPostWithHttpInfo($files, $parties, $idempotency_key = null, $order = null, $title = null, $description = null, $field_template_id = null, $force = null, $external_ref = null, $send_invitations = null, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1DemandsUploadPost'][0])
    {
        $request = $this->apiV1DemandsUploadPostRequest($files, $parties, $idempotency_key, $order, $title, $description, $field_template_id, $force, $external_ref, $send_invitations, $on_anchor_miss, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 201:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost201Response',
                        $request,
                        $response,
                    );
                case 400:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
                case 402:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost402Response',
                        $request,
                        $response,
                    );
                case 422:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\FieldLayoutUnresolved',
                        $request,
                        $response,
                    );
                case 500:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost500Response',
                        $request,
                        $response,
                    );
                case 503:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiError',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1DemandsUploadPost201Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 201:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost201Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 400:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesIdGet404Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 402:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost402Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 422:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\FieldLayoutUnresolved',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 500:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1DemandsUploadPost500Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 503:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiError',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1DemandsUploadPostAsync
     *
     * Dosya upload ile sözleşme oluştur (şablonsuz)
     *
     * @param  \SplFileObject[] $files 1 belge VEYA 1-20 görsel (required)
     * @param  string $parties JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz. (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string|null $order Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) (optional)
     * @param  string|null $title Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. (optional)
     * @param  string|null $description (optional)
     * @param  string|null $field_template_id Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;. (optional)
     * @param  string|null $force Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için. (optional)
     * @param  string|null $external_ref Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır. (optional)
     * @param  string|null $send_invitations &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın. (optional)
     * @param  string|null $on_anchor_miss Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsUploadPostAsync($files, $parties, $idempotency_key = null, $order = null, $title = null, $description = null, $field_template_id = null, $force = null, $external_ref = null, $send_invitations = null, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1DemandsUploadPost'][0])
    {
        return $this->apiV1DemandsUploadPostAsyncWithHttpInfo($files, $parties, $idempotency_key, $order, $title, $description, $field_template_id, $force, $external_ref, $send_invitations, $on_anchor_miss, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1DemandsUploadPostAsyncWithHttpInfo
     *
     * Dosya upload ile sözleşme oluştur (şablonsuz)
     *
     * @param  \SplFileObject[] $files 1 belge VEYA 1-20 görsel (required)
     * @param  string $parties JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz. (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string|null $order Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) (optional)
     * @param  string|null $title Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. (optional)
     * @param  string|null $description (optional)
     * @param  string|null $field_template_id Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;. (optional)
     * @param  string|null $force Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için. (optional)
     * @param  string|null $external_ref Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır. (optional)
     * @param  string|null $send_invitations &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın. (optional)
     * @param  string|null $on_anchor_miss Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1DemandsUploadPostAsyncWithHttpInfo($files, $parties, $idempotency_key = null, $order = null, $title = null, $description = null, $field_template_id = null, $force = null, $external_ref = null, $send_invitations = null, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1DemandsUploadPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1DemandsUploadPost201Response';
        $request = $this->apiV1DemandsUploadPostRequest($files, $parties, $idempotency_key, $order, $title, $description, $field_template_id, $force, $external_ref, $send_invitations, $on_anchor_miss, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1DemandsUploadPost'
     *
     * @param  \SplFileObject[] $files 1 belge VEYA 1-20 görsel (required)
     * @param  string $parties JSON array of party objects. Her party: first_name, last_name (zorunlu), email VEYA phone (zorunlu).  &#x60;field_template_id&#x60; gönderildiğinde her party AYRICA &#x60;template_party_id&#x60; (Alan Şablonu rolü) taşımak zorundadır ve şablondaki her rol tam olarak bir kez eşlenmelidir.  Opsiyonel &#x60;locale&#x60; (&#x60;tr&#x60;, &#x60;en&#x60; veya &#x60;null&#x60;): imzacının dijital imza sayfasını ve bildirimlerini göreceği dil (bkz. &#x60;PartyMappingInput.locale&#x60;). Alan Şablonu kullanılırken gönderilmezse rolün varsayılan dili uygulanır. Geçersiz değer &#x60;400 INVALID_LOCALE&#x60; döner, sözleşme oluşturulmaz.  Opsiyonel &#x60;require_phone_verification&#x60; (&#x60;true&#x60;, &#x60;false&#x60; veya &#x60;null&#x60;): telefon doğrulamasını yalnız bu taraf için açar ya da kapatır (bkz. &#x60;PartyMappingInput.require_phone_verification&#x60;). Gönderilmezse sözleşmenin telefon doğrulaması ayarı geçerlidir. Sözleşmede telefon doğrulaması açıksa imzalayan taraflar için false etkisizdir. Geçersiz değer &#x60;400 INVALID_PHONE_VERIFICATION&#x60; döner; &#x60;true&#x60; iken &#x60;phone&#x60; boşsa &#x60;400 PHONE_REQUIRED_FOR_VERIFICATION&#x60; döner. İki durumda da sözleşme oluşturulmaz. (required)
     * @param  string|null $idempotency_key Çağıranın kendi referansı (sipariş / dosya numarası olabilir). Aynı API anahtarı + aynı anahtarla gelen İKİNCİ istek yeni sözleşme YARATMAZ: ilk sözleşme &#x60;reused: true&#x60; + &#x60;created_at&#x60; ile döner, kredi düşülmez, davet gönderilmez.  🔴 Anahtar KALICIDIR (süre sınırı yoktur). Numaralandırmanızı yıl döngüsünde tekrar kullanıyorsanız yıl/ön ek ekleyin. Aynı anahtar FARKLI içerikle gelirse &#x60;409 IDEMPOTENCY_KEY_REUSED&#x60; döner.  Tekrar yanıtı ilk yanıtın birebir kopyası DEĞİLDİR: yalnız kalıcı alanlar (kimlik, durum, sayfalar, imza bağlantıları) döner; &#x60;dispatch&#x60;, &#x60;variables_applied&#x60;, &#x60;field_layout&#x60; gibi o isteğin çalışma zamanı çıktıları YOKTUR. Anahtara kişisel veri yazmayın (alan düz metin saklanır).  Multipart uçlarda başlık yerine gövdedeki &#x60;idempotency_key&#x60; alanı da kullanılabilir; ikisi birden gönderilip ÇELİŞİRSE &#x60;400 INVALID_IDEMPOTENCY_KEY&#x60;.  Biçim: 1-255 karakter, boşluksuz yazdırılabilir ASCII. (optional)
     * @param  string|null $order Çoklu görsel sırası (JSON array of indices, örnek \\\&quot;[0,2,1]\\\&quot;) (optional)
     * @param  string|null $title Sözleşme başlığı (boşsa varsayılan bir başlık kullanılır). Başlık, imza davet ve hatırlatma SMS&#39;lerinde imzacının telefon ekranında görünebilir; kişisel veya gizli bilgi yazmayın. (optional)
     * @param  string|null $description (optional)
     * @param  string|null $field_template_id Alan Şablonu (&#x60;kind: FIELD_LAYOUT&#x60;) kimliği. Verilirse yüklenen belgeye şablonun alan yerleşimi uygulanır.  - Yüklenen dosya **PDF olmak zorundadır** (sihirli bayt   doğrulaması; DOCX/ODT/RTF bu yolda kabul edilmez) ve tek   dosya olmalıdır. - &#x60;template_id&#x60; ile **birlikte gönderilemez**   (400 &#x60;FIELD_TEMPLATE_CONFLICT&#x60;). - Çözümleme sözleşme yaratımından ve kredi düşümünden   ÖNCE koşar: 422 dönen bir istek sözleşme yaratmaz, kredi   düşmez. - Ön kontrol için &#x60;POST /api/v1/field-templates/{id}/preview-layout&#x60;. (optional)
     * @param  string|null $force Kopya kapısını bilerek geç. Yalnız &#x60;Idempotency-Key&#x60; GÖNDERİLMEYEN çağrılarda anlamlıdır; aynı belgeyi aynı taraflara kasten ikinci kez göndermek için. (optional)
     * @param  string|null $external_ref Takip numarası; kurallar ve hata kodları için &#x60;DemandExternalRef&#x60; şemasına bakın (geçersiz değer 400, &#x60;code&#x60;: &#x60;EXTERNAL_REF_INVALID&#x60; veya &#x60;EXTERNAL_REF_TOO_LONG&#x60;; sözleşme oluşturulmaz). Boş değer &#x60;null&#x60; sayılır. (optional)
     * @param  string|null $send_invitations &#x60;\\\&quot;true\\\&quot;&#x60; (veya &#x60;\\\&quot;1\\\&quot;&#x60;) verilirse imza davetleri **aynı istekte** gönderilir; taraf başına ayrıca &#x60;POST /api/v1/demands/{id}/parties/{partyId}/resend&#x60; çağırmanız gerekmez.  - **Varsayılan kapalıdır.** Bu uç tarihsel olarak davet   göndermiyordu; mevcut entegrasyonların davranışı   değişmemelidir. Tanınmayan değer 400 &#x60;INVALID_SEND_INVITATIONS&#x60;   döner (fail-closed). - **Açık değerler:** &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60;, &#x60;\\\&quot;all\\\&quot;&#x60;, &#x60;\\\&quot;email\\\&quot;&#x60;, &#x60;\\\&quot;sms\\\&quot;&#x60;. - **Kapalı değerler:** &#x60;\\\&quot;false\\\&quot;&#x60;, &#x60;\\\&quot;0\\\&quot;&#x60;, &#x60;\\\&quot;off\\\&quot;&#x60;, &#x60;\\\&quot;no\\\&quot;&#x60;,   &#x60;\\\&quot;hayir\\\&quot;&#x60;, &#x60;\\\&quot;hayır\\\&quot;&#x60;. - Davet istenmezse sözleşme düzenlenebilir kalır   (&#x60;POST /api/v1/demands/{id}/items&#x60;). Bağlantı ilk   açıldığında sözleşme kilitlenir; alanları bağlantıyı   dağıtmadan önce tamamlayın. - Ad bilerek &#x60;dispatch_notifications&#x60; **değildir**: o   parametre &#x60;POST /api/v1/demands&#x60; ve &#x60;/demands/bulk&#x60;   uçlarında vardır ve orada varsayılanı **açıktır**.   Karıştırılırsa sessizce ters anlam üretir. - Kanal: &#x60;\\\&quot;true\\\&quot;&#x60;, &#x60;\\\&quot;1\\\&quot;&#x60; ve &#x60;\\\&quot;all\\\&quot;&#x60; tüm kanalları kullanır;   &#x60;\\\&quot;email\\\&quot;&#x60; yalnız e-posta, &#x60;\\\&quot;sms\\\&quot;&#x60; telefon kanalları (SMS   ve WhatsApp) gönderir. Değer yalnız **daraltır**:   sözleşmenin bildirim ayarlarında veya tarafın   &#x60;send_sms&#x60;/&#x60;send_email&#x60; bayraklarında kapalı olan bir   kanalı açamaz. Bu uçtan yaratılan sözleşmelerde bu   ayarlar açık doğar. - En çok **20 tarafa** davet gönderilir; üstünde sözleşme   yine oluşur ama davet gönderilmez   (&#x60;dispatch.error &#x3D; DISPATCH_TOO_MANY&#x60;), tarafları   &#x60;resend&#x60; ile çağırın. - 🔴 **Tekrar denemeye dikkat:** isteği &#x60;Idempotency-Key&#x60;   olmadan zaman aşımında körlemesine tekrarlarsanız **yeni   bir sözleşme, yeni kredi ve ikinci bir davet seti**   oluşabilir (kopya kapısı &#x60;DUPLICATE_SUSPECTED&#x60; yalnız aynı   içerikte ve 10 dakika içinde devreye girer). Tekrar   edebileceğiniz her istekte &#x60;Idempotency-Key&#x60; gönderin;   anahtar yoksa yeniden göndermek yerine   &#x60;GET /api/v1/demands?...&#x60; ile sonucu doğrulayın. (optional)
     * @param  string|null $on_anchor_miss Çapa bulunamadığında ne yapılacağı. Yalnız &#x60;field_template_id&#x60; ile anlamlıdır.  Bu parametre şablon ayarını yalnızca **sıkılaştırabilir**: - Gönderilmezse şablon ayarı geçerli değildir, &#x60;block&#x60; uygulanır. - &#x60;drop&#x60;, yalnız şablonun İLGİLİ TÜM alanları zaten &#x60;DROP&#x60;   ise uygulanır; aksi halde yok sayılır, &#x60;block&#x60; uygulanır   ve yanıtta &#x60;ON_ANCHOR_MISS_NOT_RELAXED&#x60; uyarısı döner. - İmza alanlarında &#x60;drop&#x60; hiçbir koşulda uygulanmaz. - &#x60;fallback&#x60; bu API&#39;de **yoktur** (400 &#x60;INVALID_ON_ANCHOR_MISS&#x60;).  Yanıttaki &#x60;data.field_layout.on_anchor_miss&#x60; istenen değil, **uygulanan** değeri taşır. (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1DemandsUploadPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1DemandsUploadPostRequest($files, $parties, $idempotency_key = null, $order = null, $title = null, $description = null, $field_template_id = null, $force = null, $external_ref = null, $send_invitations = null, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1DemandsUploadPost'][0])
    {

        // verify the required parameter 'files' is set
        if ($files === null || (is_array($files) && count($files) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $files when calling apiV1DemandsUploadPost'
            );
        }

        // verify the required parameter 'parties' is set
        if ($parties === null || (is_array($parties) && count($parties) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $parties when calling apiV1DemandsUploadPost'
            );
        }

        if ($idempotency_key !== null && strlen($idempotency_key) > 255) {
            throw new \InvalidArgumentException('invalid length for "$idempotency_key" when calling DemandsApi.apiV1DemandsUploadPost, must be smaller than or equal to 255.');
        }






        if ($external_ref !== null && strlen($external_ref) > 255) {
            throw new \InvalidArgumentException('invalid length for "$external_ref" when calling DemandsApi.apiV1DemandsUploadPost, must be smaller than or equal to 255.');
        }




        $resourcePath = '/api/v1/demands/upload';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;


        // header params
        if ($idempotency_key !== null) {
            $headerParams['Idempotency-Key'] = ObjectSerializer::toHeaderValue($idempotency_key);
        }


        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'files' => $files,
            'order' => $order,
            'title' => $title,
            'description' => $description,
            'parties' => $parties,
            'field_template_id' => $field_template_id,
            'force' => $force,
            'external_ref' => $external_ref,
            'send_invitations' => $send_invitations,
            'on_anchor_miss' => $on_anchor_miss,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $multipart = true;
        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Operation apiV1FieldTemplatesIdPreviewLayoutPost
     *
     * Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
     *
     * @param  string $id Alan Şablonu (FIELD_LAYOUT) kimliği (required)
     * @param  \SplFileObject[] $files Tek PDF belge (required)
     * @param  string|null $on_anchor_miss &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return \Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response
     */
    public function apiV1FieldTemplatesIdPreviewLayoutPost($id, $files, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'][0])
    {
        list($response) = $this->apiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo($id, $files, $on_anchor_miss, $contentType);
        return $response;
    }

    /**
     * Operation apiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo
     *
     * Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
     *
     * @param  string $id Alan Şablonu (FIELD_LAYOUT) kimliği (required)
     * @param  \SplFileObject[] $files Tek PDF belge (required)
     * @param  string|null $on_anchor_miss &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'] to see the possible values for this operation
     *
     * @throws \Imzala\Client\ApiException on non-2xx response or if the response body is not in the expected format
     * @throws \InvalidArgumentException
     * @return array of \Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response|\Imzala\Client\Model\ApiV1TemplatesGet401Response, HTTP status code, HTTP response headers (array of strings)
     */
    public function apiV1FieldTemplatesIdPreviewLayoutPostWithHttpInfo($id, $files, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'][0])
    {
        $request = $this->apiV1FieldTemplatesIdPreviewLayoutPostRequest($id, $files, $on_anchor_miss, $contentType);

        try {
            $options = $this->createHttpClientOption();
            try {
                $response = $this->client->send($request, $options);
            } catch (RequestException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    $e->getResponse() ? $e->getResponse()->getHeaders() : null,
                    $e->getResponse() ? (string) $e->getResponse()->getBody() : null
                );
            } catch (ConnectException $e) {
                throw new ApiException(
                    "[{$e->getCode()}] {$e->getMessage()}",
                    (int) $e->getCode(),
                    null,
                    null
                );
            }

            $statusCode = $response->getStatusCode();


            switch($statusCode) {
                case 200:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response',
                        $request,
                        $response,
                    );
                case 401:
                    return $this->handleResponseWithDataType(
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $request,
                        $response,
                    );
            }



            if ($statusCode < 200 || $statusCode > 299) {
                throw new ApiException(
                    sprintf(
                        '[%d] Error connecting to the API (%s)',
                        $statusCode,
                        (string) $request->getUri()
                    ),
                    $statusCode,
                    $response->getHeaders(),
                    (string) $response->getBody()
                );
            }

            return $this->handleResponseWithDataType(
                '\Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response',
                $request,
                $response,
            );
        } catch (ApiException $e) {
            switch ($e->getCode()) {
                case 200:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
                case 401:
                    $data = ObjectSerializer::deserialize(
                        $e->getResponseBody(),
                        '\Imzala\Client\Model\ApiV1TemplatesGet401Response',
                        $e->getResponseHeaders()
                    );
                    $e->setResponseObject($data);
                    throw $e;
            }


            throw $e;
        }
    }

    /**
     * Operation apiV1FieldTemplatesIdPreviewLayoutPostAsync
     *
     * Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
     *
     * @param  string $id Alan Şablonu (FIELD_LAYOUT) kimliği (required)
     * @param  \SplFileObject[] $files Tek PDF belge (required)
     * @param  string|null $on_anchor_miss &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1FieldTemplatesIdPreviewLayoutPostAsync($id, $files, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'][0])
    {
        return $this->apiV1FieldTemplatesIdPreviewLayoutPostAsyncWithHttpInfo($id, $files, $on_anchor_miss, $contentType)
            ->then(
                function ($response) {
                    return $response[0];
                }
            );
    }

    /**
     * Operation apiV1FieldTemplatesIdPreviewLayoutPostAsyncWithHttpInfo
     *
     * Alan Şablonu yerleşimini bir PDF üzerinde KURU KOŞUM ile dener
     *
     * @param  string $id Alan Şablonu (FIELD_LAYOUT) kimliği (required)
     * @param  \SplFileObject[] $files Tek PDF belge (required)
     * @param  string|null $on_anchor_miss &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Promise\PromiseInterface
     */
    public function apiV1FieldTemplatesIdPreviewLayoutPostAsyncWithHttpInfo($id, $files, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'][0])
    {
        $returnType = '\Imzala\Client\Model\ApiV1FieldTemplatesIdPreviewLayoutPost200Response';
        $request = $this->apiV1FieldTemplatesIdPreviewLayoutPostRequest($id, $files, $on_anchor_miss, $contentType);

        return $this->client
            ->sendAsync($request, $this->createHttpClientOption())
            ->then(
                function ($response) use ($returnType) {
                    if ($returnType === '\SplFileObject') {
                        $content = $response->getBody(); //stream goes to serializer
                    } else {
                        $content = (string) $response->getBody();
                        if ($returnType !== 'string') {
                            $content = json_decode($content);
                        }
                    }

                    return [
                        ObjectSerializer::deserialize($content, $returnType, []),
                        $response->getStatusCode(),
                        $response->getHeaders()
                    ];
                },
                function ($exception) {
                    $response = $exception->getResponse();
                    $statusCode = $response->getStatusCode();
                    throw new ApiException(
                        sprintf(
                            '[%d] Error connecting to the API (%s)',
                            $statusCode,
                            $exception->getRequest()->getUri()
                        ),
                        $statusCode,
                        $response->getHeaders(),
                        (string) $response->getBody()
                    );
                }
            );
    }

    /**
     * Create request for operation 'apiV1FieldTemplatesIdPreviewLayoutPost'
     *
     * @param  string $id Alan Şablonu (FIELD_LAYOUT) kimliği (required)
     * @param  \SplFileObject[] $files Tek PDF belge (required)
     * @param  string|null $on_anchor_miss &#x60;POST /api/v1/demands/upload&#x60; ile aynı semantik (yalnız sıkılaştırır, gönderilmezse &#x60;block&#x60;). (optional)
     * @param  string $contentType The value for the Content-Type header. Check self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'] to see the possible values for this operation
     *
     * @throws \InvalidArgumentException
     * @return \GuzzleHttp\Psr7\Request
     */
    public function apiV1FieldTemplatesIdPreviewLayoutPostRequest($id, $files, $on_anchor_miss = null, string $contentType = self::contentTypes['apiV1FieldTemplatesIdPreviewLayoutPost'][0])
    {

        // verify the required parameter 'id' is set
        if ($id === null || (is_array($id) && count($id) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $id when calling apiV1FieldTemplatesIdPreviewLayoutPost'
            );
        }

        // verify the required parameter 'files' is set
        if ($files === null || (is_array($files) && count($files) === 0)) {
            throw new \InvalidArgumentException(
                'Missing the required parameter $files when calling apiV1FieldTemplatesIdPreviewLayoutPost'
            );
        }



        $resourcePath = '/api/v1/field-templates/{id}/preview-layout';
        $formParams = [];
        $queryParams = [];
        $headerParams = [];
        $httpBody = '';
        $multipart = false;



        // path params
        if ($id !== null) {
            $resourcePath = str_replace(
                '{id}',
                ObjectSerializer::toPathValue($id),
                $resourcePath
            );
        }

        // form params
        $formDataProcessor = new FormDataProcessor();

        $formData = $formDataProcessor->prepare([
            'files' => $files,
            'on_anchor_miss' => $on_anchor_miss,
        ]);

        $formParams = $formDataProcessor->flatten($formData);
        $multipart = $formDataProcessor->has_file;

        $multipart = true;
        $headers = $this->headerSelector->selectHeaders(
            ['application/json', ],
            $contentType,
            $multipart
        );

        // for model (json/xml)
        if (count($formParams) > 0) {
            if ($multipart) {
                $multipartContents = [];
                foreach ($formParams as $formParamName => $formParamValue) {
                    $formParamValueItems = is_array($formParamValue) ? $formParamValue : [$formParamValue];
                    foreach ($formParamValueItems as $formParamValueItem) {
                        $multipartContents[] = [
                            'name' => $formParamName,
                            'contents' => $formParamValueItem
                        ];
                    }
                }
                // for HTTP post (form)
                $httpBody = new MultipartStream($multipartContents);

            } elseif (stripos($headers['Content-Type'], 'application/json') !== false) {
                # if Content-Type contains "application/json", json_encode the form parameters
                $httpBody = \GuzzleHttp\Utils::jsonEncode($formParams);
            } else {
                // for HTTP post (form)
                $httpBody = ObjectSerializer::buildQuery($formParams);
            }
        }

        // this endpoint requires API key authentication
        $apiKey = $this->config->getApiKeyWithPrefix('X-API-Key');
        if ($apiKey !== null) {
            $headers['X-API-Key'] = $apiKey;
        }

        $defaultHeaders = [];
        if ($this->config->getUserAgent()) {
            $defaultHeaders['User-Agent'] = $this->config->getUserAgent();
        }

        $headers = array_merge(
            $defaultHeaders,
            $headerParams,
            $headers
        );

        $operationHost = $this->config->getHost();
        $query = ObjectSerializer::buildQuery($queryParams);
        return new Request(
            'POST',
            $operationHost . $resourcePath . ($query ? "?{$query}" : ''),
            $headers,
            $httpBody
        );
    }

    /**
     * Create http client option
     *
     * @throws \RuntimeException on file opening failure
     * @return array of http client options
     */
    protected function createHttpClientOption()
    {
        $options = [];
        if ($this->config->getDebug()) {
            $options[RequestOptions::DEBUG] = fopen($this->config->getDebugFile(), 'a');
            if (!$options[RequestOptions::DEBUG]) {
                throw new \RuntimeException('Failed to open the debug file: ' . $this->config->getDebugFile());
            }
        }

        if ($this->config->getCertFile()) {
            $options[RequestOptions::CERT] = $this->config->getCertFile();
        }

        if ($this->config->getKeyFile()) {
            $options[RequestOptions::SSL_KEY] = $this->config->getKeyFile();
        }

        return $options;
    }

    private function handleResponseWithDataType(
        string $dataType,
        RequestInterface $request,
        ResponseInterface $response
    ): array {
        if ($dataType === '\SplFileObject') {
            $content = $response->getBody(); //stream goes to serializer
        } else {
            $content = (string) $response->getBody();
            if ($dataType !== 'string') {
                try {
                    $content = json_decode($content, false, 512, JSON_THROW_ON_ERROR);
                } catch (\JsonException $exception) {
                    throw new ApiException(
                        sprintf(
                            'Error JSON decoding server response (%s)',
                            $request->getUri()
                        ),
                        $response->getStatusCode(),
                        $response->getHeaders(),
                        $content
                    );
                }
            }
        }

        return [
            ObjectSerializer::deserialize($content, $dataType, []),
            $response->getStatusCode(),
            $response->getHeaders()
        ];
    }

    private function responseWithinRangeCode(
        string $rangeCode,
        int $statusCode
    ): bool {
        $left = (int) ($rangeCode[0].'00');
        $right = (int) ($rangeCode[0].'99');

        return $statusCode >= $left && $statusCode <= $right;
    }
}
