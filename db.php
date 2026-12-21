<?php
/**
 * db.php - PDO ile güvenli veritabanı bağlantısı.
 * Ayrıca kısa yardımcı fonksiyonlar burada tanımlanır.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------
// VERİTABANI AYARLARI (InfinityFree / XAMPP için burayı düzenleyin)
// ---------------------------------------------------------------
const DB_HOST = 'localhost';
const DB_NAME = 'cankus_blog';
const DB_USER = 'root';
const DB_PASS = '';

/**
 * PDO bağlantısını döndürür. Hata olursa kullanıcıya sade bir mesaj gösterir.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo '<!doctype html><html lang="tr"><head><meta charset="utf-8">';
        echo '<title>Veritabanı bağlantı hatası</title>';
        echo '<link rel="stylesheet" href="style.css"></head><body>';
        echo '<main class="hata-sayfasi"><h1>Veritabanına bağlanılamadı</h1>';
        echo '<p>Lütfen önce <code>veritabani.sql</code> dosyasını phpMyAdmin üzerinden içe aktarın ';
        echo 've <code>db.php</code> içindeki bağlantı bilgilerini kontrol edin.</p>';
        echo '<p><a href="index.php">Ana sayfaya dön</a></p></main></body></html>';
        exit;
    }
    return $pdo;
}

/** XSS'e karşı çıktı temizliği (htmlspecialchars sarmalayıcı) */
function guvenli(?string $metin): string
{
    return htmlspecialchars((string) $metin, ENT_QUOTES, 'UTF-8');
}

/** Kullanıcı giriş yapmış mı? */
function girisYapildi(): bool
{
    return isset($_SESSION['kullanici_id']);
}

/** Giriş yapmış kullanıcı admin mi? */
function adminMi(): bool
{
    return girisYapildi() && ($_SESSION['rol'] ?? '') === 'admin';
}

/** Giriş yapılmamışsa giriş sayfasına yönlendir */
function girisGerekli(): void
{
    if (!girisYapildi()) {
        header('Location: giris.php?uyari=1');
        exit;
    }
}

/** Sadece admin erişebilir */
function adminGerekli(): void
{
    girisGerekli();
    if (!adminMi()) {
        header('Location: panel.php?yetki=0');
        exit;
    }
}

/** CSRF token üret / getir */
function csrfToken(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/** CSRF token doğrula */
function csrfGecerli(?string $token): bool
{
    return !empty($_SESSION['csrf']) && is_string($token) && hash_equals($_SESSION['csrf'], $token);
}

/** Tek kullanımlık uyarı mesajı koy */
function mesajKoy(string $tur, string $metin): void
{
    $_SESSION['mesaj'] = ['tur' => $tur, 'metin' => $metin];
}

/** Uyarı mesajını oku ve sil */
function mesajAl(): ?array
{
    if (empty($_SESSION['mesaj'])) {
        return null;
    }
    $m = $_SESSION['mesaj'];
    unset($_SESSION['mesaj']);
    return $m;
}

/** Türkçe tarih biçimi: 01.05.2026 */
function tarihYaz(?string $sqlTarih): string
{
    if (!$sqlTarih) {
        return '-';
    }
    $ts = strtotime($sqlTarih);
    return $ts ? date('d.m.Y', $ts) : '-';
}

/** Metni kart/özet görünümü için kısalt */
function ozetYaz(?string $icerik, int $uzunluk = 150): string
{
    $temiz = trim(preg_replace('/\s+/', ' ', (string) $icerik));
    if (mb_strlen($temiz, 'UTF-8') <= $uzunluk) {
        return $temiz;
    }
    return mb_substr($temiz, 0, $uzunluk, 'UTF-8') . '…';
}

/** Kategorileri (id => ad) döndürür */
function kategoriler(): array
{
    $sorgu = db()->query('SELECT id, kategori_adi FROM Kategoriler ORDER BY kategori_adi');
    $liste = [];
    foreach ($sorgu->fetchAll() as $satir) {
        $liste[(int) $satir['id']] = $satir['kategori_adi'];
    }
    return $liste;
}
