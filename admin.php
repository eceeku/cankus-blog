<?php
/**
 * admin.php — Yönetici (admin) paneli: kullanıcı ve yazı yönetimi
 */
require_once 'db.php';
adminGerekli();

$aktifSayfa  = 'admin';
$sayfaBaslik = 'Admin Paneli';

$uyari = mesajAl();

// Tüm yazılar
$yazilar = db()->query(
    'SELECT y.id, y.baslik, y.tarih, k.kategori_adi, u.ad AS yazar, u.id AS yazar_id
     FROM Yazilar y
     INNER JOIN Kategoriler  k ON k.id = y.kategori_id
     INNER JOIN Kullanicilar u ON u.id = y.kullanici_id
     ORDER BY y.tarih DESC, y.id DESC'
)->fetchAll();

// Tüm kullanıcılar (yazı sayısıyla)
$kullanicilar = db()->query(
    'SELECT u.id, u.ad, u.email, u.rol, u.kayit_tarihi, COUNT(y.id) AS yazi_sayisi
     FROM Kullanicilar u
     LEFT JOIN Yazilar y ON y.kullanici_id = u.id
     GROUP BY u.id, u.ad, u.email, u.rol, u.kayit_tarihi
     ORDER BY u.kayit_tarihi DESC'
)->fetchAll();

$toplamYazi  = count($yazilar);
$toplamUye   = count($kullanicilar);
$toplamKategori = (int) db()->query('SELECT COUNT(*) FROM Kategoriler')->fetchColumn();

require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">

      <div class="bolum-basligi">
        <h2>Admin Paneli</h2>
        <p>Sistemdeki tüm kullanıcıları ve yazıları buradan yönetebilirsin.</p>
      </div>

      <?php if ($uyari): ?>
        <p class="uyari uyari-<?= guvenli($uyari['tur']) ?>"><?= guvenli($uyari['metin']) ?></p>
      <?php endif; ?>

      <!-- ==== ÖZET KARTLAR ==== -->
      <div class="kart-izgara mb-4">
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">📚</span>
          <h3><?= $toplamYazi ?> Yazı</h3>
          <p>Sistemde kayıtlı toplam blog yazısı.</p>
        </article>
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">👥</span>
          <h3><?= $toplamUye ?> Kullanıcı</h3>
          <p>Kayıtlı üye ve yönetici sayısı.</p>
        </article>
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">🏷️</span>
          <h3><?= $toplamKategori ?> Kategori</h3>
          <p>Yazıların sınıflandırıldığı kategori sayısı.</p>
        </article>
      </div>

      <!-- ==== YAZI YÖNETİMİ ==== -->
      <h3 class="mb-3">Yazı Yönetimi</h3>
      <div class="tablo-sarmal mb-5">
        <table class="tablo">
          <caption class="visually-hidden">Sistemdeki tüm yazılar</caption>
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Başlık</th>
              <th scope="col">Yazar</th>
              <th scope="col">Kategori</th>
              <th scope="col">Tarih</th>
              <th scope="col">İşlem</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($yazilar as $yazi): ?>
              <tr>
                <td><?= (int) $yazi['id'] ?></td>
                <td><a href="yazi.php?id=<?= (int) $yazi['id'] ?>"><?= guvenli($yazi['baslik']) ?></a></td>
                <td><?= guvenli($yazi['yazar']) ?></td>
                <td><?= guvenli($yazi['kategori_adi']) ?></td>
                <td><?= tarihYaz($yazi['tarih']) ?></td>
                <td class="d-flex gap-2">
                  <a class="buton buton-cerceve buton-kucuk"
                     href="yazi_duzenle.php?id=<?= (int) $yazi['id'] ?>">Düzenle</a>
                  <a class="buton buton-tehlike buton-kucuk"
                     href="yazi_sil.php?id=<?= (int) $yazi['id'] ?>&token=<?= guvenli(csrfToken()) ?>"
                     data-onay="“<?= guvenli($yazi['baslik']) ?>” yazısını silmek istediğinize emin misiniz?">Sil</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <!-- ==== KULLANICI YÖNETİMİ ==== -->
      <h3 class="mb-3">Kullanıcı Yönetimi</h3>
      <div class="tablo-sarmal">
        <table class="tablo">
          <caption class="visually-hidden">Sistemdeki tüm kullanıcılar</caption>
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Ad Soyad</th>
              <th scope="col">E-posta</th>
              <th scope="col">Rol</th>
              <th scope="col">Yazı</th>
              <th scope="col">Kayıt Tarihi</th>
              <th scope="col">İşlem</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($kullanicilar as $kisi): ?>
              <tr>
                <td><?= (int) $kisi['id'] ?></td>
                <td><?= guvenli($kisi['ad']) ?></td>
                <td><?= guvenli($kisi['email']) ?></td>
                <td>
                  <span class="etiket"><?= $kisi['rol'] === 'admin' ? 'Yönetici' : 'Üye' ?></span>
                </td>
                <td><?= (int) $kisi['yazi_sayisi'] ?></td>
                <td><?= tarihYaz($kisi['kayit_tarihi']) ?></td>
                <td>
                  <a class="buton buton-tehlike buton-kucuk"
                     href="kullanici_sil.php?id=<?= (int) $kisi['id'] ?>&token=<?= guvenli(csrfToken()) ?>"
                     data-onay="Bu kullanıcı ve tüm yazıları silinecek. Emin misiniz?">Sil</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
