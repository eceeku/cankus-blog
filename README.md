# Cankuş ile Kankuş — Kişisel Blog Sitesi

İzmir Konak Meslek Yüksekokulu · Bilgisayar Programcılığı Programı
**İnternet Programcılığı Dersi — Proje Ödevi**

**Grup Adı:** Cankuş ile Kankuş
**Grup Üyeleri:** Damla Şimşek · Ece Kurucu
**Ders Sorumlusu:** Öznur Ayazoğlu Şimşek

---

## Canlı Ön Yüz

[Güncel canlı siteyi açın](https://eceeku.github.io/cankus-blog/?v=20261221-final) — PHP/MySQL işlemleri için yerel XAMPP kurulumu gereklidir.

![Canlı ana sayfa ekran görüntüsü](ekran-goruntusu.jpg)

## 1. Projenin Amacı

Kullanıcıların kendi düşüncelerini, deneyimlerini ve bilgilerini paylaşabilecekleri
**basit, hızlı ve kullanıcı dostu** bir blog platformu geliştirmek. Sistemde kullanıcılar
kendi içeriklerini oluşturabilir, düzenleyebilir ve kategorilere ayırarak paylaşabilir.

**Asansör cümle:** *"Kullanıcıların kendi blog yazılarını kolayca oluşturup yönetebileceği
basit ve hızlı bir web platformu."*

## 2. Kullanıcı Rolleri

| Rol | Yetkileri |
| --- | --- |
| **Ziyaretçi** | Yazıları görüntüler, kategorilere göre filtreler, siteyi inceler |
| **Üye** | Yazı oluşturur, kendi yazılarını düzenler/siler, profilini günceller |
| **Admin** | Kullanıcıları yönetir, yazıları kontrol eder (silme/düzenleme), sistem yönetimini sağlar |

## 3. Kullanılan Teknolojiler

| Katman | Teknolojiler |
| --- | --- |
| Frontend | Semantik HTML5, CSS3 (Flexbox + CSS Grid + Media Queries), Bootstrap 5, JavaScript (DOM) |
| Backend | PHP 8 (PDO ile hazırlıklı sorgular) |
| Veritabanı | MySQL / MariaDB (utf8mb4) |
| Geliştirme Ortamı | XAMPP, Visual Studio Code |
| Versiyon Kontrol | Git / GitHub |
| Tasarım | Figma (masaüstü + mobil wireframe) |

### Görsel Kimlik

| Öğe | Değer |
| --- | --- |
| Ana renk | `#14B8A6` (turkuvaz) |
| Ana renk (koyu) | `#0D9488` |
| İkincil renk | `#F59E0B` (amber) |
| Zemin rengi | `#F0FDFA` |
| Başlık yazı tipi | Poppins (Google Fonts) |
| Metin yazı tipi | Inter (Google Fonts) |

## 4. Kurulum (XAMPP)

1. Proje klasörünü `C:\xampp\htdocs\cankus-blog` altına kopyalayın.
2. XAMPP Denetim Masası'ndan **Apache** ve **MySQL** servislerini başlatın.
3. Tarayıcıdan `http://localhost/phpmyadmin` adresini açın.
4. **İçe Aktar** sekmesinden `veritabani.sql` dosyasını yükleyin.
   (Bu dosya `cankus_blog` veritabanını, tabloları ve örnek kayıtları oluşturur.)
5. Gerekirse `db.php` içindeki bağlantı bilgilerini düzenleyin:
   ```php
   const DB_HOST = 'localhost';
   const DB_NAME = 'cankus_blog';
   const DB_USER = 'root';
   const DB_PASS = '';
   ```
6. Siteyi açın: `http://localhost/cankus-blog/index.php`

### Demo Hesapları

| Rol | E-posta | Şifre |
| --- | --- | --- |
| Admin | `admin@cankus.local` | `admin123` |
| Üye | `damla@cankus.local` | `damla123` |
| Üye | `ece@cankus.local` | `ece123` |

> Bu örnek hesaplar sadece yerel geliştirme ve ödev demosu içindir. Veritabanında ayrı bcrypt hash değerleri bulunur; gerçek sunucuya geçmeden önce örnek hesapları kaldırın veya şifrelerini değiştirin.

## 5. Proje Dosya Yapısı

```
cankus-blog/
├── index.php              Ana sayfa (hero, son yazılar, kategoriler, nasıl çalışır)
├── yazilar.php            Yazı listesi + JS kategori filtreleme
├── yazi.php               Yazı detay sayfası
├── yazi_ekle.php          Yeni yazı ekleme (canlı önizleme)
├── yazi_duzenle.php       Yazı düzenleme (sahiplik + admin kontrolü)
├── yazi_sil.php           Yazı silme (sahiplik + CSRF kontrolü)
├── kayit.php              Üye kayıt formu
├── giris.php              Giriş formu
├── cikis.php              Oturum kapatma
├── panel.php              Üye paneli (yazılarım, istatistikler)
├── profil.php             Profil güncelleme + şifre değiştirme
├── admin.php              Yönetici paneli (kullanıcı ve yazı yönetimi)
├── kullanici_sil.php      Admin tarafından kullanıcı silme
├── hakkimizda.php         Hakkımızda + SSS akordeonu
├── iletisim.php           İletişim / teklif formu
├── islem.php              Form verisini işleyen PHP dosyası (POST)
├── db.php                 PDO bağlantısı ve yardımcı fonksiyonlar
├── nav.php                Ortak üst menü (navbar) parçası
├── footer.php             Ortak alt bilgi (footer) parçası
├── veritabani.sql         Veritabanı kurulum dosyası
├── kayitlar.txt           Form kayıtları (çalışma anında oluşur)
├── robots.txt             Arama motoru yönergesi
├── style.css          Özel CSS3 katmanı (değişkenler, Grid, Media Queries)
├── script.js          DOM manipülasyonları ve form doğrulama
├── index.html             GitHub Pages statik arayüzü
├── ekran-goruntusu.jpg    Canlı site ekran görüntüsü
└── README.md
```

## 6. Veritabanı Tasarımı

**Kullanicilar** — `id` (PK), `ad`, `email` (UNIQUE), `sifre` (hash), `rol` ENUM('uye','admin'), `kayit_tarihi`

**Kategoriler** — `id` (PK), `kategori_adi` (UNIQUE)

**Yazilar** — `id` (PK), `baslik`, `icerik`, `kullanici_id` (FK → Kullanicilar), `kategori_id` (FK → Kategoriler), `tarih`

- `kullanici_id` için `ON DELETE CASCADE`: kullanıcı silinince yazıları da silinir.
- `kategori_id` için `ON DELETE RESTRICT`: yazısı olan kategori silinemez.
- `tarih`, `kategori_id` ve `kullanici_id` alanlarında sorgu performansı için indeks vardır.

## 7. Zorunlu Sayfa Bölümleri

| İstenen bölüm | Uygulandığı yer |
| --- | --- |
| Mobil uyumlu üst menü (navbar) | `nav.php` — Bootstrap 5 `navbar-expand-lg` + özel stiller |
| Karşılama alanı (hero) | `index.php` — `.hero` bölümü ve istatistik kartı |
| En az 3 kartlı grid yapısı | `index.php` — CSS Grid `.kart-izgara` (kategoriler, adımlar, yazılar) |
| Hakkımızda / SSS | `hakkimizda.php` — akordeon SSS (JS) |
| İletişim formu + footer | `iletisim.php` + `footer.php` |

## 8. JavaScript (DOM) Özellikleri

`script.js` içinde istemci tarafında çalışan dinamik özellikler:

1. **Karanlık / aydınlık tema geçişi** — `data-tema` özniteliği ve `localStorage` ile kalıcı.
2. **SSS akordeon kontrolü** — soru düğmeleri `aria-expanded` ile açılıp kapanır.
3. **Kategori filtreleme** — yazı kartları `data-kategori` değerine göre anında filtrelenir; sonuç sayısı duyurulur.
4. **Canlı karakter sayacı** — başlık, içerik ve mesaj alanlarında anlık karakter sayımı.
5. **İstemci tarafı form doğrulama** — boş alan kontrolü, e-posta format kontrolü (`/^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/`),
   hatalı girişlerde sayfa yenilenmeden DOM tabanlı hata mesajı ve alan odaklama.
6. **Canlı yazı önizleme** — yeni yazı formunda başlık ve içerik yazıldıkça önizleme kartı güncellenir.

## 9. PHP Backend (islem.php) Akışı

1. İstek `POST` değilse iletişim sayfasına yönlendirilir.
2. CSRF tokenı doğrulanır.
3. Veriler `trim()` ve `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` süzgecinden geçirilir.
4. Sunucu tarafında boş alan ve e-posta formatı yeniden doğrulanır.
5. Geçerli veri `kayitlar.txt` dosyasına zaman damgası, IP ve `LOCK_EX` ile eklenir.
6. Kullanıcıya gönderdiği bilgileri özetleyen bir onay sayfası döndürülür.

## 10. Güvenlik Önlemleri

- Şifreler `password_hash()` ile hashlenir, girişte `password_verify()` kullanılır.
- Tüm sorgular PDO hazırlıklı sorgu (prepared statement) ile çalışır → **SQL Injection** koruması.
- Oturum yönetimi (`session_regenerate_id(true)`) ve giriş zorunluluğu uygulanır.
- Çıktılar `htmlspecialchars()` ile süzülür → **XSS** koruması.
- Formlar **CSRF tokenı** ile korunur.
- Yazı düzenleme/silme işlemlerinde sahiplik ve rol kontrolü yapılır; yetkisiz erişim engellenir.
- Klasör yazma izni olmadığında `kayitlar.txt` yazımı sessizce başarısız olur, sistem çalışmaya devam eder.

## 11. Risk Analizi

| Risk | Açıklama | Çözüm |
| --- | --- | --- |
| Kod hataları | Sistem çalışmayabilir | Her modül ayrı ayrı test edilir, hata mesajları kullanıcıya sade gösterilir |
| Veritabanı hatası | Veri kaybı | `veritabani.sql` yedeği ve düzenli yedekleme |
| Zaman problemi | Proje yetişmeyebilir | Haftalık kilometre taşlarıyla planlı çalışma |

## 12. Yol Haritası (Commit Planı)

| Adım | İçerik |
| --- | --- |
| 1 | Proje iskeleti ve README |
| 2 | Veritabanı şeması (`veritabani.sql`) ve PDO bağlantısı (`db.php`) |
| 3 | Ortak parçalar: `nav.php`, `footer.php` |
| 4 | CSS3 katmanı ve görsel kimlik |
| 5 | Ana sayfa ve yazı listeleme |
| 6 | Kayıt / giriş / çıkış sistemi |
| 7 | Yazı ekleme, düzenleme, silme |
| 8 | Admin paneli |
| 9 | JavaScript etkileşimleri ve form doğrulama |
| 10 | PHP form işleme (`islem.php`) ve onay sayfası |
| 11 | Canlı yayın (hosting) ve final kontroller |

## 13. Teslim Paketi

- **Figma Tasarım Linki:** https://www.figma.com/design/YNay5nlt93Zv77XGdWhBZi
- **GitHub Deposu:** https://github.com/eceeku/cankus-blog
- **Canlı Site (Hosting):** https://eceeku.github.io/cankus-blog/?v=20261221-final (GitHub Pages — HTML/CSS/JS ön yüz demosu)
- **Kaynak Kodlar:** Bu klasördeki `.html/.php/.css/.js/.sql` dosyaları

### Canlı Yayına Alma Notları

- **PHP destekli hosting (InfinityFree vb.):** Tüm dosyaları `htdocs` klasörüne yükleyin,
  `db.php` içindeki `DB_*` sabitlerini hosting panelinizin verdiği bilgilerle güncelleyin,
  `veritabani.sql` dosyasını phpMyAdmin üzerinden içe aktarın.
- **GitHub Pages / Netlify (yalnızca ön yüz):** PHP çalışmadığı için statik önizleme olarak yayınlanır;
  tam sürüm için PHP destekli hosting gerekir.

---

## Akademik Dürüstlük Notu

Bu proje, ödev yönergesindeki **özgünlük kuralına** uygun olarak sıfırdan yazılmıştır.
Hazır tam sayfa şablon (template) kullanılmamıştır; marka adı, içerik ve renk paleti
grup tarafından belirlenmiştir.

© 2026 Cankuş ile Kankuş — Damla Şimşek & Ece Kurucu
