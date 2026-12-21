<?php
/**
 * kayit.php — Kullanıcı kayıt sayfası (POST + PDO + password_hash)
 */
require_once 'db.php';

if (girisYapildi()) {
    header('Location: panel.php');
    exit;
}

$hatalar = [];
$ad = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        $hatalar[] = 'Oturum doğrulaması başarısız. Lütfen formu tekrar gönderin.';
    }

    $ad    = trim($_POST['ad'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    $sifreTekrar = $_POST['sifre_tekrar'] ?? '';

    // Sunucu tarafı doğrulama (istemci doğrulaması atlatılırsa diye)
    if (mb_strlen($ad, 'UTF-8') < 3) {
        $hatalar[] = 'Ad soyad en az 3 karakter olmalıdır.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = 'Geçerli bir e-posta adresi giriniz.';
    }
    if (strlen($sifre) < 6) {
        $hatalar[] = 'Şifre en az 6 karakter olmalıdır.';
    }
    if ($sifre !== $sifreTekrar) {
        $hatalar[] = 'Girdiğiniz şifreler birbiriyle uyuşmuyor.';
    }

    if (!$hatalar) {
        $kontrol = db()->prepare('SELECT id FROM Kullanicilar WHERE email = :email LIMIT 1');
        $kontrol->execute([':email' => $email]);
        if ($kontrol->fetch()) {
            $hatalar[] = 'Bu e-posta adresi zaten kayıtlı. Giriş yapmayı deneyin.';
        }
    }

    if (!$hatalar) {
        $ekle = db()->prepare(
            'INSERT INTO Kullanicilar (ad, email, sifre, rol, kayit_tarihi)
             VALUES (:ad, :email, :sifre, "uye", NOW())'
        );
        $ekle->execute([
            ':ad'    => $ad,
            ':email' => $email,
            // Şifre asla düz metin saklanmaz:
            ':sifre' => password_hash($sifre, PASSWORD_DEFAULT),
        ]);

        mesajKoy('basari', 'Kaydınız oluşturuldu. Şimdi giriş yapabilirsiniz.');
        header('Location: giris.php');
        exit;
    }
}

$aktifSayfa  = 'kayit';
$sayfaBaslik = 'Kayıt Ol';
require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="icerik-kutusu">
            <h1>Kayıt Ol</h1>
            <p class="metin-soluk">Hesabını oluştur, hemen yazı yazmaya başla.</p>

            <?php foreach ($hatalar as $hata): ?>
              <p class="uyari uyari-hata"><?= guvenli($hata) ?></p>
            <?php endforeach; ?>

            <!-- İstemci tarafı doğrulama: data-dogrula -->
            <form action="kayit.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="ad">Ad Soyad</label>
                <input class="form-girdi" type="text" id="ad" name="ad" data-kural="uzunluk"
                       value="<?= guvenli($ad) ?>" placeholder="Örn. Damla Şimşek" required>
                <span class="form-hata" id="adHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="email">E-posta</label>
                <input class="form-girdi" type="email" id="email" name="email" data-kural="eposta"
                       value="<?= guvenli($email) ?>" placeholder="ad@site.com" required>
                <span class="form-hata" id="emailHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="sifre">Şifre</label>
                <input class="form-girdi" type="password" id="sifre" name="sifre"
                       data-kural="uzunluk" minlength="6" required>
                <span class="form-hata" id="sifreHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="sifre_tekrar">Şifre (Tekrar)</label>
                <input class="form-girdi" type="password" id="sifre_tekrar" name="sifre_tekrar" required>
                <span class="form-hata" id="sifre_tekrarHata"></span>
              </div>

              <button class="buton buton-dolu" type="submit">Kaydı Tamamla</button>
            </form>

            <p class="mt-3 metin-soluk">
              Zaten hesabın var mı? <a href="giris.php">Giriş yap</a>.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
