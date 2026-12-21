<?php
/**
 * index.php — Ana sayfa (Karşılama alanı, öne çıkan yazılar, kategori kartları)
 */
require_once 'db.php';

$aktifSayfa = 'index';
$sayfaBaslik = 'Ana Sayfa';

// Son 3 yazı (kullanıcı ve kategori adlarıyla)
$sonYazilar = db()->query(
    'SELECT y.id, y.baslik, y.icerik, y.tarih, k.kategori_adi, u.ad AS yazar
     FROM Yazilar y
     INNER JOIN Kategoriler  k ON k.id = y.kategori_id
     INNER JOIN Kullanicilar u ON u.id = y.kullanici_id
     ORDER BY y.tarih DESC, y.id DESC
     LIMIT 3'
)->fetchAll();

// Sayaçlar
$yaziSayisi  = (int) db()->query('SELECT COUNT(*) FROM Yazilar')->fetchColumn();
$uyeSayisi   = (int) db()->query('SELECT COUNT(*) FROM Kullanicilar')->fetchColumn();
$kategoriSayisi = (int) db()->query('SELECT COUNT(*) FROM Kategoriler')->fetchColumn();

// Kategori kartları (yazı sayısıyla)
$kategoriKartlari = db()->query(
    'SELECT k.id, k.kategori_adi, COUNT(y.id) AS yazi_sayisi
     FROM Kategoriler k
     LEFT JOIN Yazilar y ON y.kategori_id = k.id
     GROUP BY k.id, k.kategori_adi
     ORDER BY yazi_sayisi DESC, k.kategori_adi'
)->fetchAll();

$uyari = mesajAl();
require 'nav.php';
?>
<main id="icerik">

  <!-- ============ KARŞILAMA ALANI (HERO) ============ -->
  <section class="hero" aria-labelledby="heroBaslik">
    <div class="container">
      <div class="hero-icerik">
        <div>
          <p class="hero-etiket">Kişisel Blog Platformu</p>
          <h1 id="heroBaslik">Yazını yaz, <span>kategorine</span> yerleştir, yayına al.</h1>
          <p class="hero-aciklama">
            Cankuş ile Kankuş; kayıt olup giriş yapabileceğin, blog yazısı oluşturup
            düzenleyebileceğin ve silebileceğin sade bir web platformudur. Reklamsız,
            hızlı ve tamamen senin kontrolünde.
          </p>
          <div class="hero-eylemler">
            <a class="buton buton-dolu" href="yazilar.php">Yazıları Keşfet</a>
            <?php if (girisYapildi()): ?>
              <a class="buton buton-ikincil" href="yazi_ekle.php">Yeni Yazı Oluştur</a>
            <?php else: ?>
              <a class="buton buton-ikincil" href="kayit.php">Ücretsiz Kayıt Ol</a>
            <?php endif; ?>
          </div>
        </div>

        <aside class="hero-kart" aria-label="Platform istatistikleri">
          <h3>Platform Durumu</h3>
          <p class="metin-soluk mb-0">Sistemdeki güncel içerik özeti:</p>
          <div class="sayac">
            <div>
              <strong><?= $yaziSayisi ?></strong>
              <small>Blog yazısı</small>
            </div>
            <div>
              <strong><?= $kategoriSayisi ?></strong>
              <small>Kategori</small>
            </div>
            <div>
              <strong><?= $uyeSayisi ?></strong>
              <small>Kayıtlı üye</small>
            </div>
          </div>
        </aside>
      </div>
    </div>
  </section>

  <!-- ============ ÖNE ÇIKAN YAZILAR ============ -->
  <section class="bolum" aria-labelledby="oneCikanBaslik">
    <div class="container">
      <div class="bolum-basligi">
        <h2 id="oneCikanBaslik">Son Eklenen Yazılar</h2>
        <p>Topluluk tarafından en son paylaşılan içerikler.</p>
      </div>

      <?php if (!$sonYazilar): ?>
        <p class="bos-durum">Henüz yazı eklenmemiş. İlk yazıyı sen oluştur!</p>
      <?php else: ?>
        <div class="kart-izgara">
          <?php foreach ($sonYazilar as $yazi): ?>
            <article class="kart yazi-kart">
              <div class="yazi-kart-ustbilgi">
                <span class="etiket"><?= guvenli($yazi['kategori_adi']) ?></span>
                <time datetime="<?= guvenli(date('Y-m-d', strtotime($yazi['tarih']))) ?>">
                  <?= tarihYaz($yazi['tarih']) ?>
                </time>
              </div>
              <h3><a href="yazi.php?id=<?= (int) $yazi['id'] ?>"><?= guvenli($yazi['baslik']) ?></a></h3>
              <p><?= guvenli(ozetYaz($yazi['icerik'], 130)) ?></p>
              <p class="devami metin-soluk">Yazar: <?= guvenli($yazi['yazar']) ?></p>
              <a class="buton buton-cerceve buton-kucuk" href="yazi.php?id=<?= (int) $yazi['id'] ?>">Devamını Oku</a>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ============ KATEGORİLER (GRID) ============ -->
  <section class="bolum" aria-labelledby="kategoriBaslik">
    <div class="container">
      <div class="bolum-basligi">
        <h2 id="kategoriBaslik">Kategoriler</h2>
        <p>İçerikler kategori kategori düzenli kalsın diye yazıları etiketleyerek yayınlıyoruz.</p>
      </div>

      <div class="kart-izgara">
        <?php foreach ($kategoriKartlari as $kategori): ?>
          <article class="kart">
            <span class="kart-ikon" aria-hidden="true">📁</span>
            <h3><?= guvenli($kategori['kategori_adi']) ?></h3>
            <p><?= (int) $kategori['yazi_sayisi'] ?> yazı yayınlandı.</p>
            <a class="buton buton-cerceve buton-kucuk"
               href="yazilar.php?kategori=<?= (int) $kategori['id'] ?>">Yazıları Gör</a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ============ NASIL ÇALIŞIR ============ -->
  <section class="bolum" aria-labelledby="akisBaslik">
    <div class="container">
      <div class="bolum-basligi">
        <h2 id="akisBaslik">Nasıl Çalışır?</h2>
        <p>Dört adımda yazınızı yayına alın.</p>
      </div>
      <div class="kart-izgara">
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">1</span>
          <h3>Kayıt Ol</h3>
          <p>Ad, e-posta ve şifre ile saniyeler içinde hesap oluştur.</p>
        </article>
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">2</span>
          <h3>Giriş Yap</h3>
          <p>Şifreler geri döndürülemez biçimde hashlenerek saklanır.</p>
        </article>
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">3</span>
          <h3>Yazı Oluştur</h3>
          <p>Başlık ve içerik gir, uygun kategoriyi seç.</p>
        </article>
        <article class="kart">
          <span class="kart-ikon" aria-hidden="true">4</span>
          <h3>Yönet</h3>
          <p>Yazını dilediğin zaman düzenle veya sil.</p>
        </article>
      </div>
    </div>
  </section>

</main>
<?php require 'footer.php'; ?>
