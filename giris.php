<?php
/**
 * giris.php — Kullanıcı giriş sayfası (password_verify + session)
 */
require_once 'db.php';

if (girisYapildi()) {
    header('Location: panel.php');
    exit;
}

$hatalar = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        $hatalar[] = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    }

    $email = trim($_POST['email'] ?? '');
    $sifre = $_POST['sifre'] ?? '';

    if ($email === '' || $sifre === '') {
        $hatalar[] = 'E-posta ve şifre alanları boş bırakılamaz.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $hatalar[] = 'Geçerli bir e-posta adresi giriniz.';
    } else {
        $sorgu = db()->prepare('SELECT id, ad, email, sifre, rol FROM Kullanicilar WHERE email = :email LIMIT 1');
        $sorgu->execute([':email' => $email]);
        $kullanici = $sorgu->fetch();

        if ($kullanici && password_verify($sifre, $kullanici['sifre'])) {
            // Oturum ele geçirmeyi zorlaştırmak için session kimliğini yenile
            session_regenerate_id(true);
            $_SESSION['kullanici_id'] = (int) $kullanici['id'];
            $_SESSION['ad']           = $kullanici['ad'];
            $_SESSION['email']        = $kullanici['email'];
            $_SESSION['rol']          = $kullanici['rol'];

            mesajKoy('basari', 'Hoş geldin, ' . $kullanici['ad'] . '!');
            header('Location: panel.php');
            exit;
        }
        $hatalar[] = 'E-posta veya şifre hatalı.';
    }
}

$aktifSayfa  = 'giris';
$sayfaBaslik = 'Giriş Yap';
$uyari = mesajAl();
require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
          <div class="icerik-kutusu">
            <h1>Giriş Yap</h1>
            <p class="metin-soluk">Yazılarını yönetmek için hesabına giriş yap.</p>

            <?php if ($uyari): ?>
              <p class="uyari uyari-<?= guvenli($uyari['tur']) ?>"><?= guvenli($uyari['metin']) ?></p>
            <?php endif; ?>
            <?php foreach ($hatalar as $hata): ?>
              <p class="uyari uyari-hata"><?= guvenli($hata) ?></p>
            <?php endforeach; ?>

            <form action="giris.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="email">E-posta</label>
                <input class="form-girdi" type="email" id="email" name="email" data-kural="eposta"
                       value="<?= guvenli($email) ?>" placeholder="ad@site.com" required>
                <span class="form-hata" id="emailHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="sifre">Şifre</label>
                <input class="form-girdi" type="password" id="sifre" name="sifre" required>
                <span class="form-hata" id="sifreHata"></span>
              </div>

              <button class="buton buton-dolu" type="submit">Giriş Yap</button>
            </form>

            <div class="uyari uyari-bilgi mt-4">
              <strong>Demo hesapları</strong><br>
              Admin: admin@cankus.local / admin123<br>
              Üye: damla@cankus.local / damla123
            </div>

            <p class="mt-3 metin-soluk">
              Hesabın yok mu? <a href="kayit.php">Kayıt ol</a>.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
