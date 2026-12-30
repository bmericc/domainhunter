# Changelog

## [2.0.10] - 2026-12-30

### Eklendi
- `dh self-update`: GitHub'daki son sürüm mevcut sürümden yeniyse `dh.phar`
  indirilir, SHA-256 özeti doğrulanır ve yerine konur. `--check` yalnız denetler.

### Düzeltildi
- `dh.phar` içinde Public Suffix List eksikti; `domain:add` "Could not read
  public suffix list" hatasıyla duruyordu.

## [2.0.9] - 2026-12-30

2.0.8 yayımlanmadığı için oradaki değişiklikler de ilk kez bu sürümle çıkıyor.

### Değişti
- Bağımlılıklar güncellendi (`dh.phar`'a girer): `bahricanli/domainhunter`
  1.0.4, `slim/slim` 4.16.3, `slim/psr7` 1.9.0, `php-di/php-di` 7.1.2,
  `nikic/fast-route` 1.4.0 ve `laravel/serializable-closure` 2.2.0.

### Bakım
- GitHub Actions iş akışlarındaki action'lar güncellendi.

## [2.0.8] - 2026-12-01

### Değişti
- `bahricanli/domainhunter` kütüphanesi 1.0.4'e yükseltildi. Bu sürümde
  kütüphane API değişikliği yok; bakım ve CI güvenlik güncellemeleri var.

## [2.0.7] - 2026-12-01

### Güvenlik
- `slim/psr7` 1.8.1'e yükseltildi. İç içe yüklenen dosyaların doğrusal zamanda
  işlenmesine yönelik güvenlik düzeltmesi içerir.

### Değişti
- `vlucas/phpdotenv` 5.8.1'e yükseltildi; iç içe değişken çözümleme ve çok
  satırlı değer işleme iyileştirildi.

### Bakım
- GitHub Actions iş akışları CodeQL Action 4.39.4 ve OpenSSF Scorecard Action
  2.6.0 sürümlerine güncellendi.

## [2.0.6] - 2026-11-18

### Değişti
- Lisans her yerde GPL-3.0-or-later olarak belirtildi: `composer.json` ve
  `COPYING` zaten öyleydi, sekiz dildeki README yalnız "v3.0" diyordu.
- Bağımlılıklar güncellendi (`dh.phar`'a girer): `slim/slim` 4.15.3,
  `vlucas/phpdotenv` 5.8.0 ve onunla gelen `phpoption/phpoption`,
  `graham-campbell/result-type`, `symfony/polyfill-*`.

### Eklendi
- README'lere rozet satırı (testler, OpenSSF Scorecard, son sürüm, test
  edilen PHP sürümleri, lisans, sponsor) ve GitHub Sponsors (`FUNDING.yml`).
- OpenSSF Scorecard ve CodeQL workflow'ları, haftalık Dependabot
  güncellemeleri (GitHub Actions, Composer).

### Güvenlik
- Workflow'lardaki action'lar commit SHA'sına sabitlendi; her workflow en
  üstte salt okunur izinle çalışır, `contents: write` yalnız release ve
  retag job'larında.

## [2.0.5] - 2026-07-21

### Düzeltildi
- CLI'nin `--version`/`-V` bayrağının bastığı sürüm (`bin/dh`, ve onun
  symlink'i `bin/domainhunter`) v2.0.2'den beri `2.0.1` olarak kalmıştı.
  `2.0.5`'e güncellendi.

## [2.0.4] - 2026-07-19

### Eklendi
- Proje ilk kez otomatik testlere kavuştu: PHPUnit test paketi (`tests/`),
  gerçek şemayı taklit eden bellek-içi SQLite fixture'ı ve WHOIS ağ
  çağrısı yapmayan sahte `WhoisService`. `DomainRepository`,
  `DomainHistoryRepository` ve `DomainService` (ekleme/yenileme/değişiklik
  tespiti/uyarı e-postası) kapsanıyor.
- PHP 8.2-8.4 matrisinde testleri çalıştıran GitHub Actions workflow'u.

### Düzeltildi
- `composer.json`'daki `php` gereksinimi `^8.1` idi ama zaten zorunlu olan
  `symfony/console: ^7.0` her sürümünde PHP >=8.2 istiyor; bu tutarsızlık
  daha önce hiç test edilmediği için fark edilmemişti. Gereksinim `^8.2`
  olarak düzeltildi ve `composer.lock` PHP 8.2 tabanına göre yeniden
  kilitlendi (önceki lock, PHP 8.4 gerektiren bazı Symfony bileşenlerini
  içeriyordu ve daha düşük sürümlerde `composer install` başarısız
  oluyordu).

## [2.0.3] - 2026-07-19

### Düzeltildi
- Alt alan adları (`sub.example.com.br` gibi) hem düz hem bileşik TLD'lerde
  hatalı reddediliyordu. Kök neden yine paylaşılan `bahricanli/domainhunter`
  paketindeydi. `bahricanli/domainhunter` v1.0.3'e güncellendi:
  - `DomainParser::parse()` artık alt alan adı etiketlerini atıp her zaman
    doğrudan tescilli alan adına çözümleniyor.
  - Bileşik TLD ayrımı artık elle tutulan bir listeyle tahmin edilmek yerine
    publicsuffix.org'un ICANN bölümünü kullanan gerçek bir Public Suffix List
    algoritmasıyla yapılıyor (ör. `example.com.br` artık doğru şekilde
    `com.br` soneki olarak tanınıyor).
- Kullanıcıya görünen davranışta değişiklik yok (CLI ve web arayüzü aynı
  şekilde çalışır).

## [2.0.2] - 2026-07-14

### Düzeltildi
- `.be` domainleri için WHOIS sorgulama hatalı sonuç veriyordu (registrar
  ve nameserver bilgileri boş geliyor, kayıt tarihi yanlış hesaplanıyordu).
  Kök neden paylaşılan `bahricanli/domainhunter` paketindeydi: `whois.dns.be`
  yanıt formatı genel ayrıştırıcı tarafından desteklenmiyordu ve tarih
  ayrıştırma mantığı bazı formatlarda yılı siliyordu. `bahricanli/domainhunter`
  v1.0.1'e güncellendi.

## [2.0.1] - 2026-07-13

### Değişti
- WHOIS/RDAP sorgulama ve domain-adı ayrıştırma (Punycode/IDN, compound-TLD
  tespiti) ayrı, framework-agnostic bir pakete taşındı:
  [`bahricanli/domainhunter`](https://github.com/bahricanli/laravel-domainhunter).
  Bu mantık artık bu proje ile [app.domainhunter.tr](https://app.domainhunter.tr)
  (Laravel, çok kullanıcılı rewrite) arasında tekrarsız paylaşılıyor.
- `App\Service\WhoisService` ve `App\Service\WhoisResult` kaldırıldı, yerine
  paylaşılan pakedin `BahriCanli\DomainHunter\WhoisService` /
  `WhoisResult` / `DomainParser` sınıfları kullanılıyor.
- Kullanıcıya görünen davranışta değişiklik yok (CLI ve web arayüzü aynı
  şekilde çalışır).

## [2.0.0] - 2026-06-22

Projenin tamamen yeniden yazımı. Orijinal 2011 kodundan geriye yalnızca fikir kaldı.

### Eklendi
- **Slim 4** micro-framework ile web arayüzü (PSR-7/PSR-15)
- **Twig 3** şablon motoru ile modern HTML arayüzü
- **Symfony Console 7** ile tam CLI desteği (`dh` / `domainhunter` binary)
  - `domain:add` — domain ekle (Punycode otomatik dönüşüm)
  - `domain:list` — tablo veya CSV çıktısı, sıralama seçenekleri
  - `domain:refresh` — WHOIS sorgulama ve değişiklik tespiti
  - `domain:delete` — domain silme (`--force` bayrağı ile onaysız)
- **SQLite desteği** — sıfır-konfigürasyon kurulum için varsayılan
- **MySQL desteği** — üretim ortamları için
- **Punycode / IDN desteği** — `türkiye.com.tr` → `xn--trkiye-62a.com.tr` (ext-intl)
- **80+ TLD** — tüm `.tr` alt uzantıları dahil popüler ccTLD ve gTLD'ler
- **PHAR dağıtımı** — `dh.phar` tek dosya olarak CLI'yı çalıştırır
- **phpdotenv** ile `.env` tabanlı yapılandırma
- **PHP-DI 7** dependency injection container (web)
- **Cron scripti** (`bin/cron.php`) ile otomatik WHOIS takibi
- PHAR-aware `.env` ve SQLite yolu tespiti (`Phar::running()`)
- `make phar` ile tek komutla derleme

### Değişti
- `mysql_*` fonksiyonları → PDO (prepared statements)
- PHP 4 tarzı OOP → PHP 8.1 readonly properties, typed properties
- `ereg*` → `preg_*`
- Hardcoded `.com` / `.net` → 80+ TLD dinamik yapısı
- `NOW()` SQL → PHP `date()` (SQLite uyumluluğu için)

### Kaldırıldı
- Tüm eski PHP 4/5 kodu (`adddomain.php`, `cron.php`, `index.php` vb.)
- Düz PHP şablonları
- `config.inc.php` yapılandırma sistemi

---

## [0.1.2] - 2011

İlk sürüm. Sadece `.com` ve `.net` TLD desteği, MySQL, PHP 4 tarzı kod.

Orijinal yazar: Bahri Meriç CANLI
