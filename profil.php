<?php
/**
 * profil.php — Profil bilgilerini güncelleme (ad, e-posta, isteğe bağlı şifre)
 */
require_once 'db.php';
girisGerekli();

$aktifSayfa  = 'panel';
$sayfaBaslik = 'Profil Bilgilerim';

$kullaniciId = (int) $_SESSION['kullanici_id'];
$hatalar = [];
$basari  = null;

$sorgu = db()->prepare('SELECT ad, email FROM Kullanicilar WHERE id = :id');
$sorgu->execute([':id' => $kullaniciId]);
$kullanici = $sorgu->fetch();

$ad    = $kullanici['ad'];
$email = $kullanici['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        $hatalar[] = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    }

    $ad    = trim($_POST['ad'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $yeniSifre = $_POST['yeni_sifre'] ?? '';
    $mevcutSifre = $_POST['mevcut_sifre'] ?? '';

    if (mb_strlen($ad, 'UTF-8') < 3) {
        $hatalar[] = 'Ad soyad en az 3 karakter olmalıdır.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = 'Geçerli bir e-posta adresi giriniz.';
    }

    // Şifre değiştirilecekse mevcut şifreyi doğrula
    if ($yeniSifre !== '') {
        $kontrol = db()->prepare('SELECT sifre FROM Kullanicilar WHERE id = :id');
        $kontrol->execute([':id' => $kullaniciId]);
        $mevcutHash = $kontrol->fetchColumn();

        if (!password_verify($mevcutSifre, $mevcutHash)) {
            $hatalar[] = 'Şifreyi değiştirmek için mevcut şifrenizi doğru girmelisiniz.';
        } elseif (strlen($yeniSifre) < 6) {
            $hatalar[] = 'Yeni şifre en az 6 karakter olmalıdır.';
        }
    }

    if (!$hatalar) {
        if ($yeniSifre !== '') {
            $guncelle = db()->prepare(
                'UPDATE Kullanicilar SET ad = :ad, email = :email, sifre = :sifre WHERE id = :id'
            );
            $guncelle->execute([
                ':ad'    => $ad,
                ':email' => $email,
                ':sifre' => password_hash($yeniSifre, PASSWORD_DEFAULT),
                ':id'    => $kullaniciId,
            ]);
        } else {
            $guncelle = db()->prepare('UPDATE Kullanicilar SET ad = :ad, email = :email WHERE id = :id');
            $guncelle->execute([':ad' => $ad, ':email' => $email, ':id' => $kullaniciId]);
        }

        $_SESSION['ad']    = $ad;
        $_SESSION['email'] = $email;
        $basari = 'Profil bilgileriniz güncellendi.';
    }
}

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="icerik-kutusu">
            <h1>Profil Bilgilerim</h1>
            <p class="metin-soluk">Adını ve e-postanı güncelleyebilir, şifreni değiştirebilirsin.</p>

            <?php if ($basari): ?>
              <p class="uyari uyari-basari"><?= guvenli($basari) ?></p>
            <?php endif; ?>
            <?php foreach ($hatalar as $hata): ?>
              <p class="uyari uyari-hata"><?= guvenli($hata) ?></p>
            <?php endforeach; ?>

            <form action="profil.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="ad">Ad Soyad</label>
                <input class="form-girdi" type="text" id="ad" name="ad" data-kural="uzunluk"
                       value="<?= guvenli($ad) ?>" required>
                <span class="form-hata" id="adHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="email">E-posta</label>
                <input class="form-girdi" type="email" id="email" name="email" data-kural="eposta"
                       value="<?= guvenli($email) ?>" required>
                <span class="form-hata" id="emailHata"></span>
              </div>

              <hr>
              <h2 style="font-size:1.05rem;">Şifre Değiştir (isteğe bağlı)</h2>

              <div class="form-satir">
                <label class="form-etiket" for="mevcut_sifre">Mevcut Şifre</label>
                <input class="form-girdi" type="password" id="mevcut_sifre" name="mevcut_sifre">
                <span class="form-hata" id="mevcut_sifreHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="yeni_sifre">Yeni Şifre</label>
                <input class="form-girdi" type="password" id="yeni_sifre" name="yeni_sifre" minlength="6">
                <span class="form-hata" id="yeni_sifreHata"></span>
              </div>

              <div class="d-flex flex-wrap gap-2">
                <button class="buton buton-dolu" type="submit">Bilgileri Kaydet</button>
                <a class="buton buton-cerceve" href="panel.php">Panele Dön</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
