<?php
/**
 * yazi.php — Yazı detay sayfası
 */
require_once 'db.php';

$aktifSayfa = 'yazilar';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$sorgu = db()->prepare(
    'SELECT y.id, y.baslik, y.icerik, y.tarih, y.kullanici_id, y.kategori_id,
            k.kategori_adi, u.ad AS yazar, u.email AS yazar_email
     FROM Yazilar y
     INNER JOIN Kategoriler  k ON k.id = y.kategori_id
     INNER JOIN Kullanicilar u ON u.id = y.kullanici_id
     WHERE y.id = :id'
);
$sorgu->execute([':id' => $id]);
$yazi = $sorgu->fetch();

$duzenleyebilir = $yazi && girisYapildi()
    && ((int) $yazi['kullanici_id'] === (int) $_SESSION['kullanici_id'] || adminMi());

$sayfaBaslik = $yazi ? $yazi['baslik'] : 'Yazı bulunamadı';
require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">

      <?php if (!$yazi): ?>
        <div class="icerik-kutusu orta" style="text-align:center;">
          <h1>Yazı bulunamadı</h1>
          <p class="metin-soluk">Aradığın yazı silinmiş veya adres hatalı olabilir.</p>
          <a class="buton buton-dolu" href="yazilar.php">Tüm Yazılara Dön</a>
        </div>
      <?php else: ?>
        <nav aria-label="Sayfa yolu" class="mb-3">
          <small class="metin-soluk">
            <a href="index.php">Ana Sayfa</a> &rsaquo;
            <a href="yazilar.php">Yazılar</a> &rsaquo;
            <a href="yazilar.php?kategori=<?= (int) $yazi['kategori_id'] ?>"><?= guvenli($yazi['kategori_adi']) ?></a>
          </small>
        </nav>

        <article class="icerik-kutusu">
          <header>
            <span class="etiket"><?= guvenli($yazi['kategori_adi']) ?></span>
            <h1 class="mt-2"><?= guvenli($yazi['baslik']) ?></h1>
            <p class="metin-soluk">
              <time datetime="<?= guvenli(date('Y-m-d', strtotime($yazi['tarih']))) ?>">
                <?= tarihYaz($yazi['tarih']) ?>
              </time>
              &middot; Yazar: <?= guvenli($yazi['yazar']) ?>
              &middot; Okuma süresi: ~<?= max(1, (int) ceil(mb_strlen($yazi['icerik'], 'UTF-8') / 900)) ?> dk
            </p>
          </header>

          <hr>

          <div class="yazi-icerik"><?= guvenli($yazi['icerik']) ?></div>

          <footer class="d-flex flex-wrap gap-2 mt-4">
            <a class="buton buton-cerceve buton-kucuk" href="yazilar.php">Tüm Yazılar</a>
            <?php if ($duzenleyebilir): ?>
              <a class="buton buton-ikincil buton-kucuk" href="yazi_duzenle.php?id=<?= (int) $yazi['id'] ?>">Düzenle</a>
              <a class="buton buton-tehlike buton-kucuk" href="yazi_sil.php?id=<?= (int) $yazi['id'] ?>"
                 data-onay="“<?= guvenli($yazi['baslik']) ?>” yazısını silmek istediğinize emin misiniz?">Sil</a>
            <?php endif; ?>
          </footer>
        </article>
      <?php endif; ?>

    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
