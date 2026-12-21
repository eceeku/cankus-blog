<?php
/**
 * yazilar.php — Yazı listeleme + kategori filtresi (JavaScript ile anlık filtreleme)
 */
require_once 'db.php';

$aktifSayfa  = 'yazilar';
$sayfaBaslik = 'Yazılar';

$kategoriListesi = kategoriler();

// Seçili kategori (GET ile)
$seciliKategori = isset($_GET['kategori']) ? (int) $_GET['kategori'] : 0;

// Yazıları çek
$sql = 'SELECT y.id, y.baslik, y.icerik, y.tarih, y.kategori_id, k.kategori_adi, u.ad AS yazar
        FROM Yazilar y
        INNER JOIN Kategoriler  k ON k.id = y.kategori_id
        INNER JOIN Kullanicilar u ON u.id = y.kullanici_id';

if ($seciliKategori > 0) {
    $sql .= ' WHERE y.kategori_id = :kid';
}
$sql .= ' ORDER BY y.tarih DESC, y.id DESC';

$sorgu = db()->prepare($sql);
$sorgu->execute($seciliKategori > 0 ? [':kid' => $seciliKategori] : []);
$yazilar = $sorgu->fetchAll();

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum" aria-labelledby="listeBaslik">
    <div class="container">

      <div class="bolum-basligi">
        <h2 id="listeBaslik">Blog Yazıları</h2>
        <p>Aşağıdaki düğmelerle yazıları sayfa yenilenmeden kategorilere göre filtreleyebilirsin.</p>
      </div>

      <!-- ==== JAVASCRIPT KATEGORİ FİLTRELEME (DOM manipülasyonu) ==== -->
      <div class="d-flex flex-wrap gap-2 justify-content-center mb-4" role="group" aria-label="Kategori filtresi">
        <button type="button" class="buton buton-dolu buton-kucuk aktif"
                data-filtre="hepsi" aria-pressed="true">Hepsi</button>
        <?php foreach ($kategoriListesi as $kategoriId => $kategoriAdi): ?>
          <button type="button" class="buton buton-cerceve buton-kucuk"
                  data-filtre="<?= (int) $kategoriId ?>" aria-pressed="false">
            <?= guvenli($kategoriAdi) ?>
          </button>
        <?php endforeach; ?>
      </div>

      <p id="filtreSonuc" class="orta metin-soluk mb-4" aria-live="polite">
        <?= count($yazilar) ?> yazı listeleniyor.
      </p>

      <?php if (!$yazilar): ?>
        <p class="bos-durum">
          Bu kategoride henüz yazı yok.
          <a href="yazi_ekle.php">İlk yazıyı sen ekle.</a>
        </p>
      <?php else: ?>
        <div class="kart-izgara" id="yaziIzgara">
          <?php foreach ($yazilar as $yazi): ?>
            <article class="kart yazi-kart" data-kategori="<?= (int) $yazi['kategori_id'] ?>">
              <div class="yazi-kart-ustbilgi">
                <span class="etiket"><?= guvenli($yazi['kategori_adi']) ?></span>
                <time datetime="<?= guvenli(date('Y-m-d', strtotime($yazi['tarih']))) ?>">
                  <?= tarihYaz($yazi['tarih']) ?>
                </time>
              </div>
              <h3><a href="yazi.php?id=<?= (int) $yazi['id'] ?>"><?= guvenli($yazi['baslik']) ?></a></h3>
              <p><?= guvenli(ozetYaz($yazi['icerik'], 140)) ?></p>
              <p class="devami metin-soluk">Yazar: <?= guvenli($yazi['yazar']) ?></p>
              <a class="buton buton-cerceve buton-kucuk" href="yazi.php?id=<?= (int) $yazi['id'] ?>">Devamını Oku</a>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <p class="orta mt-4">
        <a class="buton buton-cerceve" href="index.php">Ana Sayfaya Dön</a>
      </p>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
