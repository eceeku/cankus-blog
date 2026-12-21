<?php
/**
 * yazi_duzenle.php — Yazı düzenleme (yalnızca yazı sahibi veya admin)
 */
require_once 'db.php';
girisGerekli();

$aktifSayfa  = 'panel';
$sayfaBaslik = 'Yazıyı Düzenle';

$id = isset($_GET['id']) ? (int) $_GET['id'] : (int) ($_POST['id'] ?? 0);

$sorgu = db()->prepare('SELECT id, baslik, icerik, kullanici_id, kategori_id FROM Yazilar WHERE id = :id');
$sorgu->execute([':id' => $id]);
$yazi = $sorgu->fetch();

// Yetki kontrolü: yazı sahibi ya da admin
if (!$yazi || ((int) $yazi['kullanici_id'] !== (int) $_SESSION['kullanici_id'] && !adminMi())) {
    mesajKoy('hata', 'Bu yazıyı düzenleme yetkiniz yok.');
    header('Location: panel.php');
    exit;
}

$kategoriler = kategoriler();
$hatalar = [];
$baslik = $yazi['baslik'];
$icerik = $yazi['icerik'];
$kategoriId = (int) $yazi['kategori_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrfGecerli($_POST['csrf'] ?? null)) {
        $hatalar[] = 'Oturum doğrulaması başarısız. Lütfen tekrar deneyin.';
    }

    $baslik     = trim($_POST['baslik'] ?? '');
    $icerik     = trim($_POST['icerik'] ?? '');
    $kategoriId = (int) ($_POST['kategori_id'] ?? 0);

    if (mb_strlen($baslik, 'UTF-8') < 5) {
        $hatalar[] = 'Başlık en az 5 karakter olmalıdır.';
    }
    if (mb_strlen($icerik, 'UTF-8') < 20) {
        $hatalar[] = 'Yazı içeriği en az 20 karakter olmalıdır.';
    }
    if (!isset($kategoriler[$kategoriId])) {
        $hatalar[] = 'Lütfen geçerli bir kategori seçiniz.';
    }

    if (!$hatalar) {
        $guncelle = db()->prepare(
            'UPDATE Yazilar
             SET baslik = :baslik, icerik = :icerik, kategori_id = :kategori_id
             WHERE id = :id'
        );
        $guncelle->execute([
            ':baslik'      => $baslik,
            ':icerik'      => $icerik,
            ':kategori_id' => $kategoriId,
            ':id'          => $id,
        ]);

        mesajKoy('basari', 'Yazınız güncellendi.');
        header('Location: yazi.php?id=' . $id);
        exit;
    }
}

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <div class="icerik-kutusu">
            <h1>Yazıyı Düzenle</h1>
            <p class="metin-soluk">Yazının başlığını, kategorisini ve içeriğini güncelleyebilirsin.</p>

            <?php foreach ($hatalar as $hata): ?>
              <p class="uyari uyari-hata"><?= guvenli($hata) ?></p>
            <?php endforeach; ?>

            <form action="yazi_duzenle.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">
              <input type="hidden" name="id" value="<?= (int) $id ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="baslik">Başlık</label>
                <input class="form-girdi" type="text" id="baslik" name="baslik" data-kural="uzunluk"
                       maxlength="180" data-sayac="baslikSayac"
                       value="<?= guvenli($baslik) ?>" required>
                <span class="karakter-sayaci" id="baslikSayac"></span>
                <span class="form-hata" id="baslikHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="kategori_id">Kategori</label>
                <select class="form-girdi" id="kategori_id" name="kategori_id" required>
                  <?php foreach ($kategoriler as $kId => $kAd): ?>
                    <option value="<?= (int) $kId ?>" <?= $kategoriId === (int) $kId ? 'selected' : '' ?>>
                      <?= guvenli($kAd) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="form-hata" id="kategori_idHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="icerik">İçerik</label>
                <textarea class="form-girdi" id="icerik" name="icerik" rows="12" data-kural="uzunluk"
                          maxlength="5000" data-sayac="icerikSayac" required><?= guvenli($icerik) ?></textarea>
                <span class="karakter-sayaci" id="icerikSayac"></span>
                <span class="form-hata" id="icerikHata"></span>
              </div>

              <div class="d-flex flex-wrap gap-2">
                <button class="buton buton-dolu" type="submit">Değişiklikleri Kaydet</button>
                <a class="buton buton-cerceve" href="yazi.php?id=<?= (int) $id ?>">Vazgeç</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
