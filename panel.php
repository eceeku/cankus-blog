<?php
/**
 * panel.php — Üye paneli: kendi yazılarını listeler, profilini güncelleme bağlantısı
 */
require_once 'db.php';
girisGerekli();

$aktifSayfa  = 'panel';
$sayfaBaslik = 'Panelim';

$kullaniciId = (int) $_SESSION['kullanici_id'];

// Kendi yazıları
$sorgu = db()->prepare(
    'SELECT y.id, y.baslik, y.icerik, y.tarih, k.kategori_adi
     FROM Yazilar y
     INNER JOIN Kategoriler k ON k.id = y.kategori_id
     WHERE y.kullanici_id = :kid
     ORDER BY y.tarih DESC, y.id DESC'
);
$sorgu->execute([':kid' => $kullaniciId]);
$yazilar = $sorgu->fetchAll();

// İstatistikler
$ist = db()->prepare(
    'SELECT COUNT(*) AS toplam, COALESCE(MAX(tarih), NULL) AS son_tarih
     FROM Yazilar WHERE kullanici_id = :kid'
);
$ist->execute([':kid' => $kullaniciId]);
$istatistik = $ist->fetch();

$uyari = mesajAl();
require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">

      <?php if ($uyari): ?>
        <p class="uyari uyari-<?= guvenli($uyari['tur']) ?>"><?= guvenli($uyari['metin']) ?></p>
      <?php endif; ?>
      <?php if (isset($_GET['yetki'])): ?>
        <p class="uyari uyari-hata">Bu sayfaya yalnızca yönetici (admin) erişebilir.</p>
      <?php endif; ?>

      <div class="panel-izgara">

        <!-- ==== PANEL MENÜSÜ ==== -->
        <aside class="panel-menu" aria-label="Panel menüsü">
          <a class="aktif" href="panel.php">Yazılarım</a>
          <a href="yazi_ekle.php">Yeni Yazı Ekle</a>
          <a href="profil.php">Profil Bilgilerim</a>
          <?php if (adminMi()): ?>
            <a href="admin.php">Admin Paneli</a>
          <?php endif; ?>
          <a href="cikis.php">Çıkış Yap</a>
        </aside>

        <!-- ==== PANEL İÇERİĞİ ==== -->
        <div>
          <div class="icerik-kutusu mb-4">
            <h1 class="mb-1">Merhaba, <?= guvenli($_SESSION['ad']) ?> 👋</h1>
            <p class="metin-soluk mb-3">
              Rol: <span class="etiket"><?= guvenli($_SESSION['rol'] === 'admin' ? 'Yönetici' : 'Üye') ?></span>
              &middot; E-posta: <?= guvenli($_SESSION['email']) ?>
            </p>
            <div class="kart-izgara">
              <div class="kart">
                <span class="kart-ikon" aria-hidden="true">📝</span>
                <h3><?= (int) $istatistik['toplam'] ?> Yazı</h3>
                <p>Toplam yayınladığın yazı sayısı.</p>
              </div>
              <div class="kart">
                <span class="kart-ikon" aria-hidden="true">🕒</span>
                <h3>Son Yazı</h3>
                <p><?= $istatistik['son_tarih'] ? tarihYaz($istatistik['son_tarih']) : 'Henüz yazı yok' ?></p>
              </div>
              <div class="kart">
                <span class="kart-ikon" aria-hidden="true">➕</span>
                <h3>Hızlı İşlem</h3>
                <p><a href="yazi_ekle.php">Hemen yeni bir yazı oluştur.</a></p>
              </div>
            </div>
          </div>

          <h2 class="mb-3">Yazılarım</h2>

          <?php if (!$yazilar): ?>
            <p class="bos-durum">
              Henüz yazı oluşturmadın. <a href="yazi_ekle.php">İlk yazını ekle.</a>
            </p>
          <?php else: ?>
            <div class="tablo-sarmal">
              <table class="tablo">
                <caption class="visually-hidden">Kendi blog yazılarımın listesi</caption>
                <thead>
                  <tr>
                    <th scope="col">Başlık</th>
                    <th scope="col">Kategori</th>
                    <th scope="col">Tarih</th>
                    <th scope="col">İşlemler</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($yazilar as $yazi): ?>
                    <tr>
                      <td><a href="yazi.php?id=<?= (int) $yazi['id'] ?>"><?= guvenli($yazi['baslik']) ?></a></td>
                      <td><?= guvenli($yazi['kategori_adi']) ?></td>
                      <td><?= tarihYaz($yazi['tarih']) ?></td>
                      <td class="d-flex gap-2">
                        <a class="buton buton-cerceve buton-kucuk"
                           href="yazi_duzenle.php?id=<?= (int) $yazi['id'] ?>">Düzenle</a>
                        <a class="buton buton-tehlike buton-kucuk"
                           href="yazi_sil.php?id=<?= (int) $yazi['id'] ?>&token=<?= guvenli(csrfToken()) ?>"
                           data-onay="Bu yazıyı silmek istediğinize emin misiniz?">Sil</a>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
