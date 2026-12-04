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
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.Linq;
using System.Net;
using System.Net.Http;
using System.Net.Mime;
using ImzalaApiClient.Client;
using ImzalaApiClient.Model;

namespace ImzalaApiClient.Api
{

    /// <summary>
    /// Represents a collection of functions to interact with the API endpoints
    /// </summary>
    public interface IRemindersApiSync : IApiAccessor
    {
        #region Synchronous Operations
        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara)
        /// </summary>
        /// <remarks>
        /// Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </remarks>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <returns>ApiV1DemandsIdRemindersPost200Response</returns>
        ApiV1DemandsIdRemindersPost200Response ApiV1DemandsIdRemindersPost(Guid id, TriggerReminderRequest? triggerReminderRequest = default);

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara)
        /// </summary>
        /// <remarks>
        /// Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </remarks>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <returns>ApiResponse of ApiV1DemandsIdRemindersPost200Response</returns>
        ApiResponse<ApiV1DemandsIdRemindersPost200Response> ApiV1DemandsIdRemindersPostWithHttpInfo(Guid id, TriggerReminderRequest? triggerReminderRequest = default);
        #endregion Synchronous Operations
    }

    /// <summary>
    /// Represents a collection of functions to interact with the API endpoints
    /// </summary>
    public interface IRemindersApiAsync : IApiAccessor
    {
        #region Asynchronous Operations
        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara)
        /// </summary>
        /// <remarks>
        /// Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </remarks>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <param name="cancellationToken">Cancellation Token to cancel the request.</param>
        /// <returns>Task of ApiV1DemandsIdRemindersPost200Response</returns>
        System.Threading.Tasks.Task<ApiV1DemandsIdRemindersPost200Response> ApiV1DemandsIdRemindersPostAsync(Guid id, TriggerReminderRequest? triggerReminderRequest = default, System.Threading.CancellationToken cancellationToken = default);

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara)
        /// </summary>
        /// <remarks>
        /// Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </remarks>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <param name="cancellationToken">Cancellation Token to cancel the request.</param>
        /// <returns>Task of ApiResponse (ApiV1DemandsIdRemindersPost200Response)</returns>
        System.Threading.Tasks.Task<ApiResponse<ApiV1DemandsIdRemindersPost200Response>> ApiV1DemandsIdRemindersPostWithHttpInfoAsync(Guid id, TriggerReminderRequest? triggerReminderRequest = default, System.Threading.CancellationToken cancellationToken = default);
        #endregion Asynchronous Operations
    }

    /// <summary>
    /// Represents a collection of functions to interact with the API endpoints
    /// </summary>
    public interface IRemindersApi : IRemindersApiSync, IRemindersApiAsync
    {

    }

    /// <summary>
    /// Represents a collection of functions to interact with the API endpoints
    /// </summary>
    public partial class RemindersApi : IDisposable, IRemindersApi
    {
        private ImzalaApiClient.Client.ExceptionFactory _exceptionFactory = (name, response) => null;

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class.
        /// **IMPORTANT** This will also create an instance of HttpClient, which is less than ideal.
        /// It's better to reuse the <see href="https://docs.microsoft.com/en-us/dotnet/architecture/microservices/implement-resilient-applications/use-httpclientfactory-to-implement-resilient-http-requests#issues-with-the-original-httpclient-class-available-in-net">HttpClient and HttpClientHandler</see>.
        /// </summary>
        /// <returns></returns>
        public RemindersApi() : this((string)null)
        {
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class.
        /// **IMPORTANT** This will also create an instance of HttpClient, which is less than ideal.
        /// It's better to reuse the <see href="https://docs.microsoft.com/en-us/dotnet/architecture/microservices/implement-resilient-applications/use-httpclientfactory-to-implement-resilient-http-requests#issues-with-the-original-httpclient-class-available-in-net">HttpClient and HttpClientHandler</see>.
        /// </summary>
        /// <param name="basePath">The target service's base path in URL format.</param>
        /// <exception cref="ArgumentException"></exception>
        /// <returns></returns>
        public RemindersApi(string basePath)
        {
            this.Configuration = ImzalaApiClient.Client.Configuration.MergeConfigurations(
                ImzalaApiClient.Client.GlobalConfiguration.Instance,
                new ImzalaApiClient.Client.Configuration { BasePath = basePath }
            );
            this.ApiClient = new ImzalaApiClient.Client.ApiClient(this.Configuration.BasePath);
            this.Client =  this.ApiClient;
            this.AsynchronousClient = this.ApiClient;
            this.ExceptionFactory = ImzalaApiClient.Client.Configuration.DefaultExceptionFactory;
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class using Configuration object.
        /// **IMPORTANT** This will also create an instance of HttpClient, which is less than ideal.
        /// It's better to reuse the <see href="https://docs.microsoft.com/en-us/dotnet/architecture/microservices/implement-resilient-applications/use-httpclientfactory-to-implement-resilient-http-requests#issues-with-the-original-httpclient-class-available-in-net">HttpClient and HttpClientHandler</see>.
        /// </summary>
        /// <param name="configuration">An instance of Configuration.</param>
        /// <exception cref="ArgumentNullException"></exception>
        /// <returns></returns>
        public RemindersApi(ImzalaApiClient.Client.Configuration configuration)
        {
            if (configuration == null) throw new ArgumentNullException("configuration");

            this.Configuration = ImzalaApiClient.Client.Configuration.MergeConfigurations(
                ImzalaApiClient.Client.GlobalConfiguration.Instance,
                configuration
            );
            this.ApiClient = new ImzalaApiClient.Client.ApiClient(this.Configuration.BasePath);
            this.Client = this.ApiClient;
            this.AsynchronousClient = this.ApiClient;
            ExceptionFactory = ImzalaApiClient.Client.Configuration.DefaultExceptionFactory;
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class.
        /// </summary>
        /// <param name="client">An instance of HttpClient.</param>
        /// <param name="handler">An optional instance of HttpClientHandler that is used by HttpClient.</param>
        /// <exception cref="ArgumentNullException"></exception>
        /// <returns></returns>
        /// <remarks>
        /// Some configuration settings will not be applied without passing an HttpClientHandler.
        /// The features affected are: Setting and Retrieving Cookies, Client Certificates, Proxy settings.
        /// </remarks>
        public RemindersApi(HttpClient client, HttpClientHandler handler = null) : this(client, (string)null, handler)
        {
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class.
        /// </summary>
        /// <param name="client">An instance of HttpClient.</param>
        /// <param name="basePath">The target service's base path in URL format.</param>
        /// <param name="handler">An optional instance of HttpClientHandler that is used by HttpClient.</param>
        /// <exception cref="ArgumentNullException"></exception>
        /// <exception cref="ArgumentException"></exception>
        /// <returns></returns>
        /// <remarks>
        /// Some configuration settings will not be applied without passing an HttpClientHandler.
        /// The features affected are: Setting and Retrieving Cookies, Client Certificates, Proxy settings.
        /// </remarks>
        public RemindersApi(HttpClient client, string basePath, HttpClientHandler handler = null)
        {
            if (client == null) throw new ArgumentNullException("client");

            this.Configuration = ImzalaApiClient.Client.Configuration.MergeConfigurations(
                ImzalaApiClient.Client.GlobalConfiguration.Instance,
                new ImzalaApiClient.Client.Configuration { BasePath = basePath }
            );
            this.ApiClient = new ImzalaApiClient.Client.ApiClient(client, this.Configuration.BasePath, handler);
            this.Client =  this.ApiClient;
            this.AsynchronousClient = this.ApiClient;
            this.ExceptionFactory = ImzalaApiClient.Client.Configuration.DefaultExceptionFactory;
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class using Configuration object.
        /// </summary>
        /// <param name="client">An instance of HttpClient.</param>
        /// <param name="configuration">An instance of Configuration.</param>
        /// <param name="handler">An optional instance of HttpClientHandler that is used by HttpClient.</param>
        /// <exception cref="ArgumentNullException"></exception>
        /// <returns></returns>
        /// <remarks>
        /// Some configuration settings will not be applied without passing an HttpClientHandler.
        /// The features affected are: Setting and Retrieving Cookies, Client Certificates, Proxy settings.
        /// </remarks>
        public RemindersApi(HttpClient client, ImzalaApiClient.Client.Configuration configuration, HttpClientHandler handler = null)
        {
            if (configuration == null) throw new ArgumentNullException("configuration");
            if (client == null) throw new ArgumentNullException("client");

            this.Configuration = ImzalaApiClient.Client.Configuration.MergeConfigurations(
                ImzalaApiClient.Client.GlobalConfiguration.Instance,
                configuration
            );
            this.ApiClient = new ImzalaApiClient.Client.ApiClient(client, this.Configuration.BasePath, handler);
            this.Client = this.ApiClient;
            this.AsynchronousClient = this.ApiClient;
            ExceptionFactory = ImzalaApiClient.Client.Configuration.DefaultExceptionFactory;
        }

        /// <summary>
        /// Initializes a new instance of the <see cref="RemindersApi"/> class
        /// using a Configuration object and client instance.
        /// </summary>
        /// <param name="client">The client interface for synchronous API access.</param>
        /// <param name="asyncClient">The client interface for asynchronous API access.</param>
        /// <param name="configuration">The configuration object.</param>
        /// <exception cref="ArgumentNullException"></exception>
        public RemindersApi(ImzalaApiClient.Client.ISynchronousClient client, ImzalaApiClient.Client.IAsynchronousClient asyncClient, ImzalaApiClient.Client.IReadableConfiguration configuration)
        {
            if (client == null) throw new ArgumentNullException("client");
            if (asyncClient == null) throw new ArgumentNullException("asyncClient");
            if (configuration == null) throw new ArgumentNullException("configuration");

            this.Client = client;
            this.AsynchronousClient = asyncClient;
            this.Configuration = configuration;
            this.ExceptionFactory = ImzalaApiClient.Client.Configuration.DefaultExceptionFactory;
        }

        /// <summary>
        /// Disposes resources if they were created by us
        /// </summary>
        public void Dispose()
        {
            this.ApiClient?.Dispose();
        }

        /// <summary>
        /// Holds the ApiClient if created
        /// </summary>
        public ImzalaApiClient.Client.ApiClient ApiClient { get; set; } = null;

        /// <summary>
        /// The client for accessing this underlying API asynchronously.
        /// </summary>
        public ImzalaApiClient.Client.IAsynchronousClient AsynchronousClient { get; set; }

        /// <summary>
        /// The client for accessing this underlying API synchronously.
        /// </summary>
        public ImzalaApiClient.Client.ISynchronousClient Client { get; set; }

        /// <summary>
        /// Gets the base path of the API client.
        /// </summary>
        /// <value>The base path</value>
        public string GetBasePath()
        {
            return this.Configuration.BasePath;
        }

        /// <summary>
        /// Gets or sets the configuration object
        /// </summary>
        /// <value>An instance of the Configuration</value>
        public ImzalaApiClient.Client.IReadableConfiguration Configuration { get; set; }

        /// <summary>
        /// Provides a factory method hook for the creation of exceptions.
        /// </summary>
        public ImzalaApiClient.Client.ExceptionFactory ExceptionFactory
        {
            get
            {
                if (_exceptionFactory != null && _exceptionFactory.GetInvocationList().Length > 1)
                {
                    throw new InvalidOperationException("Multicast delegate for ExceptionFactory is unsupported.");
                }
                return _exceptionFactory;
            }
            set { _exceptionFactory = value; }
        }

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara) Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </summary>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <returns>ApiV1DemandsIdRemindersPost200Response</returns>
        public ApiV1DemandsIdRemindersPost200Response ApiV1DemandsIdRemindersPost(Guid id, TriggerReminderRequest? triggerReminderRequest = default)
        {
            ImzalaApiClient.Client.ApiResponse<ApiV1DemandsIdRemindersPost200Response> localVarResponse = ApiV1DemandsIdRemindersPostWithHttpInfo(id, triggerReminderRequest);
            return localVarResponse.Data;
        }

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara) Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </summary>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <returns>ApiResponse of ApiV1DemandsIdRemindersPost200Response</returns>
        public ImzalaApiClient.Client.ApiResponse<ApiV1DemandsIdRemindersPost200Response> ApiV1DemandsIdRemindersPostWithHttpInfo(Guid id, TriggerReminderRequest? triggerReminderRequest = default)
        {
            ImzalaApiClient.Client.RequestOptions localVarRequestOptions = new ImzalaApiClient.Client.RequestOptions();

            string[] _contentTypes = new string[] {
                "application/json"
            };

            // to determine the Accept header
            string[] _accepts = new string[] {
                "application/json"
            };

            var localVarContentType = ImzalaApiClient.Client.ClientUtils.SelectHeaderContentType(_contentTypes);
            if (localVarContentType != null) localVarRequestOptions.HeaderParameters.Add("Content-Type", localVarContentType);

            var localVarAccept = ImzalaApiClient.Client.ClientUtils.SelectHeaderAccept(_accepts);
            if (localVarAccept != null) localVarRequestOptions.HeaderParameters.Add("Accept", localVarAccept);

            localVarRequestOptions.PathParameters.Add("id", ImzalaApiClient.Client.ClientUtils.ParameterToString(id)); // path parameter
            localVarRequestOptions.Data = triggerReminderRequest;

            // authentication (ApiKeyAuth) required
            if (!string.IsNullOrEmpty(this.Configuration.GetApiKeyWithPrefix("X-API-Key")))
            {
                localVarRequestOptions.HeaderParameters.Add("X-API-Key", this.Configuration.GetApiKeyWithPrefix("X-API-Key"));
            }

            // make the HTTP request
            var localVarResponse = this.Client.Post<ApiV1DemandsIdRemindersPost200Response>("/api/v1/demands/{id}/reminders", localVarRequestOptions, this.Configuration);

            if (this.ExceptionFactory != null)
            {
                Exception _exception = this.ExceptionFactory("ApiV1DemandsIdRemindersPost", localVarResponse);
                if (_exception != null) throw _exception;
            }

            return localVarResponse;
        }

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara) Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </summary>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <param name="cancellationToken">Cancellation Token to cancel the request.</param>
        /// <returns>Task of ApiV1DemandsIdRemindersPost200Response</returns>
        public async System.Threading.Tasks.Task<ApiV1DemandsIdRemindersPost200Response> ApiV1DemandsIdRemindersPostAsync(Guid id, TriggerReminderRequest? triggerReminderRequest = default, System.Threading.CancellationToken cancellationToken = default)
        {
            ImzalaApiClient.Client.ApiResponse<ApiV1DemandsIdRemindersPost200Response> localVarResponse = await ApiV1DemandsIdRemindersPostWithHttpInfoAsync(id, triggerReminderRequest, cancellationToken).ConfigureAwait(false);
            return localVarResponse.Data;
        }

        /// <summary>
        /// Anlık hatırlatma tetikle (imzalanmamış taraflara) Sözleşmenin **henüz imzalamamış** taraflarına SMS ve/veya e-posta hatırlatması anlık olarak gönderir. Şablon-/sözleşme-seviyesi &#x60;reminder_settings&#x60; ayarından **bağımsız** olarak çalışır — istediğiniz zaman elle tetiklenebilir.  **Kimlere gitmez:** İmzayı reddetmiş, onayını vermiş, açık düzeltme talebi olan, imza alanı olmayan (bilgi tarafı) taraflara ve imza ekranı henüz açılmamış taraflara (sıralı imzada sırası gelmemiş; onay bekleyen bir onaylayan varken imzacılar) hatırlatma gönderilmez; bu taraflar &#x60;details[]&#x60; içinde yer almaz, sayıları &#x60;reminders_ineligible&#x60; alanında döner. Onay bekleyen onaylayan hatırlatma alır. Çok belgeli zarfta bir taraf, zarftaki tüm belgelere kararını verene kadar hatırlatma almaya devam eder.  **Anti-spam koruması:** Aynı sözleşme için son hatırlatmanın üzerinden 5 dakika geçmemişse 429 &#x60;RATE_LIMITED&#x60; döner ve &#x60;Retry-After&#x60; header&#39;ı ile &#x60;retry_after_seconds&#x60; alanı bilgilendirir. Override için body&#39;de &#x60;force: true&#x60; yollayın (yanlışlıkla spam atmamak için kasıtlı kullanın).  **Kişi başına sert sınırlar (override edilemez):** Spam ve gönderici reputasyon koruması için kişi-başına reminder sayısı sınırlıdır:  - **Bir kişiye en fazla 3 SMS reminder** gönderilebilir (otomatik   scheduled + manuel trigger toplam). Sayaç dolu kişi için SMS skip   edilir, &#x60;details[]&#x60; içinde &#x60;reason: \&quot;party_sms_cap_reached (3)\&quot;&#x60; görünür. - **Bir kişiye en fazla 3 e-posta reminder** gönderilebilir. Sayaç   dolu kişi için email skip edilir, &#x60;reason: \&quot;party_email_cap_reached (3)\&quot;&#x60;. - Diğer kişilere gönderim normal şekilde devam eder; tek bir kişinin   sayacı dolu diye tüm çağrı reddedilmez. - &#x60;force: true&#x60; 5dk anti-spam pencereyi override eder ama kişi-başı   cap&#39;i ASLA — sert kural. - Sözleşme başına global cap pratikte yok (&#x60;999&#x60; safety net) — kural   kişi başınadır.  **Davet sırası:** Hatırlatma yalnızca davet sırası gelmiş taraflara gönderilir. Onaylayan onayını beklerken imzacılar, sıralı sözleşmede sırası henüz gelmemiş taraflar ve bir onaylayan reddettiyse tüm taraflar &#x60;details[]&#x60; içinde &#x60;skipped&#x60; olarak &#x60;reason: \&quot;party_not_eligible\&quot;&#x60; ile döner.  Sayım kaynağı: &#x60;ReminderLog&#x60; tablosu (channel + party_id, &#x60;status&#x3D;&#39;SENT&#39;&#x60;). Hem otomatik scheduled (ReminderWorker) hem manuel trigger reminders tek toplamda sayılır.  **Workspace izolasyonu:** &#x60;X-Workspace-Id&#x60; header&#39;ıyla erişilen organizasyonun sözleşmesi olmalıdır; aksi halde 404 &#x60;DEMAND_NOT_FOUND&#x60; (IDOR shield). Kurum çalışma alanında hatırlatma, sözleşme düzenleme izninin kapsamına bağlıdır: varsayılan rol izinlerinde OWNER ve ADMIN kurumun tüm sözleşmelerine, MEMBER yalnız kendi oluşturduğu sözleşmelere hatırlatma gönderebilir; kurumun izin ayarları bu kapsamı değiştirebilir. Erişim yoksa 404 &#x60;DEMAND_NOT_FOUND&#x60; döner.  **Kanal eligibility:** Bir parti için - &#x60;email&#x60; kanalı: &#x60;party.email&#x60; dolu **ve** &#x60;party.send_email&#x3D;true&#x60; **ve**   &#x60;demand.send_email_notifications&#x3D;true&#x60; ise gönderilir - &#x60;sms&#x60; kanalı: &#x60;party.phone&#x60; dolu **ve** &#x60;party.send_sms&#x3D;true&#x60; **ve**   &#x60;demand.send_sms_notifications&#x3D;true&#x60; ise gönderilir  **Mesaj içeriği:** Şablonun &#x60;sms_reminder_message&#x60; alanı (varsa) + &#x60;signer.first_name&#x60; / &#x60;{{name}}&#x60; / &#x60;{{link}}&#x60; gibi sistem değişkenleri substitute edilir. Şablonda yoksa sistem default reminder mesajı kullanılır.
        /// </summary>
        /// <exception cref="ImzalaApiClient.Client.ApiException">Thrown when fails to make API call</exception>
        /// <param name="id">Sözleşme (demand) ID</param>
        /// <param name="triggerReminderRequest"> (optional)</param>
        /// <param name="cancellationToken">Cancellation Token to cancel the request.</param>
        /// <returns>Task of ApiResponse (ApiV1DemandsIdRemindersPost200Response)</returns>
        public async System.Threading.Tasks.Task<ImzalaApiClient.Client.ApiResponse<ApiV1DemandsIdRemindersPost200Response>> ApiV1DemandsIdRemindersPostWithHttpInfoAsync(Guid id, TriggerReminderRequest? triggerReminderRequest = default, System.Threading.CancellationToken cancellationToken = default)
        {

            ImzalaApiClient.Client.RequestOptions localVarRequestOptions = new ImzalaApiClient.Client.RequestOptions();

            string[] _contentTypes = new string[] {
                "application/json"
            };

            // to determine the Accept header
            string[] _accepts = new string[] {
                "application/json"
            };


            var localVarContentType = ImzalaApiClient.Client.ClientUtils.SelectHeaderContentType(_contentTypes);
            if (localVarContentType != null) localVarRequestOptions.HeaderParameters.Add("Content-Type", localVarContentType);

            var localVarAccept = ImzalaApiClient.Client.ClientUtils.SelectHeaderAccept(_accepts);
            if (localVarAccept != null) localVarRequestOptions.HeaderParameters.Add("Accept", localVarAccept);

            localVarRequestOptions.PathParameters.Add("id", ImzalaApiClient.Client.ClientUtils.ParameterToString(id)); // path parameter
            localVarRequestOptions.Data = triggerReminderRequest;

            // authentication (ApiKeyAuth) required
            if (!string.IsNullOrEmpty(this.Configuration.GetApiKeyWithPrefix("X-API-Key")))
            {
                localVarRequestOptions.HeaderParameters.Add("X-API-Key", this.Configuration.GetApiKeyWithPrefix("X-API-Key"));
            }

            // make the HTTP request

            var localVarResponse = await this.AsynchronousClient.PostAsync<ApiV1DemandsIdRemindersPost200Response>("/api/v1/demands/{id}/reminders", localVarRequestOptions, this.Configuration, cancellationToken).ConfigureAwait(false);

            if (this.ExceptionFactory != null)
            {
                Exception _exception = this.ExceptionFactory("ApiV1DemandsIdRemindersPost", localVarResponse);
                if (_exception != null) throw _exception;
            }

            return localVarResponse;
        }

    }
}
