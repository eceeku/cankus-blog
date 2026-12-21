<?php
/**
 * islem.php — İletişim formu verisini sunucu tarafında işler.
 *
 * Akış:
 *   1) POST kontrolü
 *   2) CSRF doğrulaması
 *   3) trim() + htmlspecialchars() ile güvenlik süzgeci
 *   4) Sunucu tarafı doğrulama (boş alan / e-posta formatı)
 *   5) kayitlar.txt dosyasına kayıt
 *   6) Kullanıcıya gönderdiği bilgileri özetleyen onay sayfası
 */
require_once 'db.php';

$aktifSayfa  = 'iletisim';
$sayfaBaslik = 'Form Sonucu';

// ---------------------------------------------------------------
// 1) Yalnızca POST metodu kabul edilir
// ---------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: iletisim.php');
    exit;
}

$hatalar = [];

// ---------------------------------------------------------------
// 2) CSRF doğrulaması
// ---------------------------------------------------------------
if (!csrfGecerli($_POST['csrf'] ?? null)) {
    $hatalar[] = 'Güvenlik doğrulaması başarısız. Lütfen formu tekrar gönderin.';
}

// ---------------------------------------------------------------
// 3) Güvenlik süzgeci: trim() + htmlspecialchars()
// ---------------------------------------------------------------
function suzgec(string $anahtar): string
{
    $deger = trim((string) ($_POST[$anahtar] ?? ''));
    return htmlspecialchars($deger, ENT_QUOTES, 'UTF-8');
}

$ad      = suzgec('ad');
$email   = suzgec('email');
$telefon = suzgec('telefon');
$konu    = suzgec('konu');
$mesaj   = suzgec('mesaj');
$onay    = isset($_POST['onay']);

// ---------------------------------------------------------------
// 4) Sunucu tarafı doğrulama (istemci doğrulaması atlatılırsa diye)
// ---------------------------------------------------------------
if (mb_strlen($ad, 'UTF-8') < 3) {
    $hatalar[] = 'Ad soyad en az 3 karakter olmalıdır.';
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $hatalar[] = 'Geçerli bir e-posta adresi giriniz.';
}
if ($konu === '') {
    $hatalar[] = 'Lütfen bir konu seçiniz.';
}
if (mb_strlen($mesaj, 'UTF-8') < 10) {
    $hatalar[] = 'Mesajınız en az 10 karakter olmalıdır.';
}
if (!$onay) {
    $hatalar[] = 'Devam etmek için bilgilerinizin kaydedilmesini kabul etmelisiniz.';
}

// ---------------------------------------------------------------
// 5) Hata varsa forma geri dön
// ---------------------------------------------------------------
if ($hatalar) {
    $_SESSION['form_hatalar']  = $hatalar;
    $_SESSION['form_verileri'] = ['ad' => $ad, 'email' => $email, 'telefon' => $telefon,
                                  'konu' => $konu, 'mesaj' => $mesaj];
    header('Location: iletisim.php');
    exit;
}

// ---------------------------------------------------------------
// 6) kayitlar.txt dosyasına kayıt (isteğe bağlı adım, uygulandı)
// ---------------------------------------------------------------
$satir = sprintf(
    "[%s] Ad: %s | E-posta: %s | Telefon: %s | Konu: %s | Mesaj: %s | IP: %s%s",
    date('d.m.Y H:i:s'),
    $ad,
    $email,
    $telefon !== '' ? $telefon : '-',
    $konu,
    str_replace(["\r", "\n"], ' ', $mesaj),
    $_SERVER['REMOTE_ADDR'] ?? '-',
    PHP_EOL
);

$kayitDosyasi = __DIR__ . '/kayitlar.txt';
$dosyayaYazildi = @file_put_contents($kayitDosyasi, $satir, FILE_APPEND | LOCK_EX) !== false;

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="icerik-kutusu">

            <p class="uyari uyari-basari">
              ✔ Formunuz başarıyla alındı. En kısa sürede size dönüş yapacağız.
            </p>

            <h1>Gönderdiğiniz Bilgiler</h1>
            <p class="metin-soluk">Aşağıda ilettiğiniz bilgilerin özeti yer alıyor.</p>

            <div class="tablo-sarmal mb-4">
              <table class="tablo">
                <caption class="visually-hidden">Form ile gönderilen bilgilerin özeti</caption>
                <tbody>
                  <tr><th scope="row">Ad Soyad</th><td><?= guvenli($ad) ?></td></tr>
                  <tr><th scope="row">E-posta</th><td><?= guvenli($email) ?></td></tr>
                  <tr><th scope="row">Telefon</th><td><?= $telefon !== '' ? guvenli($telefon) : '—' ?></td></tr>
                  <tr><th scope="row">Konu</th><td><?= guvenli($konu) ?></td></tr>
                  <tr><th scope="row">Mesaj</th><td><?= nl2br(guvenli($mesaj)) ?></td></tr>
                  <tr><th scope="row">Gönderim Zamanı</th><td><?= date('d.m.Y H:i') ?></td></tr>
                </tbody>
              </table>
            </div>

            <p class="metin-soluk">
              Kayıt durumu:
              <?php if ($dosyayaYazildi): ?>
                <strong>kayitlar.txt</strong> dosyasına güvenli biçimde eklendi.
              <?php else: ?>
                dosyaya yazılamadı (klasör yazma izni yok). Form verisi yine de işlendi.
              <?php endif; ?>
            </p>

            <div class="d-flex flex-wrap gap-2">
              <a class="buton buton-dolu" href="index.php">Ana Sayfaya Dön</a>
              <a class="buton buton-cerceve" href="iletisim.php">Yeni Form Gönder</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
