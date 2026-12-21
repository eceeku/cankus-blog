<?php
/**
 * yazi_ekle.php — Yeni blog yazısı ekleme (POST + PDO + canlı önizleme)
 */
require_once 'db.php';
girisGerekli();

$aktifSayfa  = 'panel';
$sayfaBaslik = 'Yeni Yazı';

$kategoriler = kategoriler();
$hatalar = [];
$baslik = $icerik = '';
$kategoriId = 0;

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
        $ekle = db()->prepare(
            'INSERT INTO Yazilar (baslik, icerik, kullanici_id, kategori_id, tarih)
             VALUES (:baslik, :icerik, :kullanici_id, :kategori_id, NOW())'
        );
        $ekle->execute([
            ':baslik'       => $baslik,
            ':icerik'       => $icerik,
            ':kullanici_id' => (int) $_SESSION['kullanici_id'],
            ':kategori_id'  => $kategoriId,
        ]);

        mesajKoy('basari', 'Yazınız başarıyla yayınlandı.');
        header('Location: panel.php');
        exit;
    }
}

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-7">
          <div class="icerik-kutusu">
            <h1>Yeni Yazı</h1>
            <p class="metin-soluk">Başlık, kategori ve içerik gir; yazın ana sayfada yayınlanır.</p>

            <?php foreach ($hatalar as $hata): ?>
              <p class="uyari uyari-hata"><?= guvenli($hata) ?></p>
            <?php endforeach; ?>

            <form action="yazi_ekle.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="baslik">Başlık</label>
                <input class="form-girdi" type="text" id="baslik" name="baslik" data-kural="uzunluk"
                       maxlength="180" data-sayac="baslikSayac"
                       value="<?= guvenli($baslik) ?>" placeholder="Yazının başlığı" required>
                <span class="karakter-sayaci" id="baslikSayac"></span>
                <span class="form-hata" id="baslikHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="kategori_id">Kategori</label>
                <select class="form-girdi" id="kategori_id" name="kategori_id" required>
                  <option value="">Kategori seçiniz…</option>
                  <?php foreach ($kategoriler as $id => $ad): ?>
                    <option value="<?= (int) $id ?>" <?= $kategoriId === (int) $id ? 'selected' : '' ?>>
                      <?= guvenli($ad) ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <span class="form-hata" id="kategori_idHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="icerik">İçerik</label>
                <textarea class="form-girdi" id="icerik" name="icerik" rows="10" data-kural="uzunluk"
                          maxlength="5000" data-sayac="icerikSayac"
                          placeholder="Yazının içeriğini buraya yazın…" required><?= guvenli($icerik) ?></textarea>
                <span class="karakter-sayaci" id="icerikSayac"></span>
                <span class="form-hata" id="icerikHata"></span>
              </div>

              <div class="d-flex flex-wrap gap-2">
                <button class="buton buton-dolu" type="submit">Yazıyı Yayınla</button>
                <a class="buton buton-cerceve" href="panel.php">Vazgeç</a>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="icerik-kutusu" style="position:sticky; top:1.5rem;">
            <h2 class="mb-3" style="font-size:1.1rem;">Canlı Önizleme</h2>
            <div class="kart yazi-kart" id="onizlemeKutu" aria-live="polite">
              <h3>Yazı başlığı burada görünecek</h3>
              <p>Yazı içeriği yazdıkça bu alanda canlı olarak önizlenir.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
