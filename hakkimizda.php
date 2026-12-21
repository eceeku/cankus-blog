<?php
/**
 * hakkimizda.php — Hakkımızda bölümü + Sıkça Sorulan Sorular (JS akordeon)
 */
require_once 'db.php';

$aktifSayfa  = 'hakkimizda';
$sayfaBaslik = 'Hakkımızda & SSS';

$sorular = [
    [
        'soru' => 'Siteye üye olmak ücretli mi?',
        'cevap' => 'Hayır. Kayıt olmak ve blog yazısı oluşturmak tamamen ücretsizdir. Yalnızca ad, e-posta ve şifre ile hesap oluşturman yeterlidir.',
    ],
    [
        'soru' => 'Şifrelerim sistemde nasıl saklanıyor?',
        'cevap' => 'Şifreler hiçbir zaman düz metin olarak tutulmaz. Kayıt sırasında password_hash() fonksiyonu ile geri döndürülemez biçimde hashlenir, giriş sırasında password_verify() ile karşılaştırılır.',
    ],
    [
        'soru' => 'Yazımı yayınladıktan sonra düzenleyebilir miyim?',
        'cevap' => 'Evet. Panelim sayfasındaki “Yazılarım” listesinden her yazının yanındaki Düzenle düğmesiyle başlığı, kategoriyi ve içeriği güncelleyebilirsin.',
    ],
    [
        'soru' => 'Yazımı kimler silebilir?',
        'cevap' => 'Bir yazıyı yalnızca kendi sahibi ve sistem yöneticisi (admin) silebilir. Başka bir üyenin yazısını silme yetkisi bulunmaz.',
    ],
    [
        'soru' => 'SQL Injection ve XSS gibi açıklara karşı ne yapıldı?',
        'cevap' => 'Tüm veritabanı sorguları PDO hazırlıklı sorgular (prepared statement) ile çalıştırılır ve veriler bağlamalı (bind) olarak gönderilir. Ekrana basılan tüm veriler htmlspecialchars() süzgecinden geçirilir; formlar CSRF tokenı ile korunur.',
    ],
    [
        'soru' => 'Site mobil telefonlarda nasıl görünüyor?',
        'cevap' => 'Arayüz Bootstrap 5 ızgarası ve CSS media query kurallarıyla geliştirildi. Masaüstü, tablet ve mobil genişliklerde yatay taşma olmadan uyumlu çalışır.',
    ],
];

$takim = [
    ['ad' => 'Damla Şimşek', 'no' => '—', 'gorev' => 'Arayüz (HTML5 / CSS3), tema geçişi ve form doğrulama JavaScript kodları'],
    ['ad' => 'Ece Kurucu',   'no' => '—', 'gorev' => 'Figma taslağı, kategori filtresi, PHP tarafı yazı ve kategori yönetimi'],
];

require 'nav.php';
?>
<main id="icerik">

  <!-- ==== HAKKIMIZDA ==== -->
  <section class="bolum" aria-labelledby="hakkimizdaBaslik">
    <div class="container">
      <div class="bolum-basligi">
        <h2 id="hakkimizdaBaslik">Hakkımızda</h2>
        <p>Cankuş ile Kankuş, İzmir Konak Meslek Yüksekokulu Bilgisayar Programcılığı projesidir.</p>
      </div>

      <div class="row g-4 align-items-stretch">
        <div class="col-lg-8">
          <article class="icerik-kutusu">
            <h3>Projenin amacı</h3>
            <p>
              İçerik paylaşım platformlarının çoğu reklam dolu, karmaşık ve kullanıcıya sınırlı özgürlük
              tanıyor. Bu projede amaç; kayıt olup giriş yapabileceğin, blog yazısı oluşturup
              düzenleyebileceğin ve silebileceğin, yazılarını kategorilere ayırarak düzenli tutabileceğin
              <strong>basit, hızlı ve kullanıcı dostu</strong> bir web platformu kurmak.
            </p>

            <h3 class="mt-4">Kapsam dahilinde</h3>
            <ul>
              <li>Kullanıcı kayıt ve giriş sistemi</li>
              <li>Blog yazısı ekleme, düzenleme ve silme</li>
              <li>Yazı listeleme ve detay sayfası</li>
              <li>Kategori sistemi ve kategoriye göre filtreleme</li>
              <li>Admin paneli (kullanıcı ve yazı yönetimi)</li>
            </ul>

            <h3 class="mt-4">Kullanılan teknolojiler</h3>
            <p>
              Semantik HTML5 · CSS3 (Flexbox, CSS Grid, Media Queries) · Bootstrap 5 ·
              JavaScript (DOM manipülasyonu) · PHP (PDO) · MySQL · Git / GitHub
            </p>

            <h3 class="mt-4">Güvenlik önlemleri</h3>
            <ul>
              <li>Şifreler <code>password_hash()</code> ile hashlenerek saklanır</li>
              <li>SQL Injection’a karşı PDO hazırlıklı sorgular kullanılır</li>
              <li>Oturum (session) yönetimi ve giriş zorunluluğu uygulanır</li>
              <li>XSS saldırılarına karşı çıktılar <code>htmlspecialchars()</code> ile süzülür</li>
              <li>Yetkisiz erişim engellenir; formlar CSRF tokenı ile korunur</li>
            </ul>
          </article>
        </div>

        <div class="col-lg-4">
          <aside class="icerik-kutusu h-100">
            <h3>Ekip</h3>
            <ul class="footer-liste" style="gap:1.2rem;">
              <?php foreach ($takim as $uye): ?>
                <li>
                  <strong><?= guvenli($uye['ad']) ?></strong><br>
                  <small class="metin-soluk">Öğrenci No: <?= guvenli($uye['no']) ?></small><br>
                  <small class="metin-soluk"><?= guvenli($uye['gorev']) ?></small>
                </li>
              <?php endforeach; ?>
            </ul>
            <hr>
            <p class="metin-soluk mb-0">
              <strong>Ders:</strong> İnternet Programcılığı<br>
              <strong>Ders Sorumlusu:</strong> Öznur Ayazoğlu Şimşek<br>
              <strong>Grup Adı:</strong> Cankuş ile Kankuş
            </p>
          </aside>
        </div>
      </div>
    </div>
  </section>

  <!-- ==== SSS (JavaScript akordeon) ==== -->
  <section class="bolum" aria-labelledby="sssBaslik">
    <div class="container">
      <div class="bolum-basligi">
        <h2 id="sssBaslik">Sıkça Sorulan Sorular</h2>
        <p>Soruların üzerine tıklayarak yanıtları açıp kapatabilirsin.</p>
      </div>

      <div class="sss-liste" id="sssListe">
        <?php foreach ($sorular as $i => $madde): ?>
          <article class="sss-oge">
            <h3>
              <button type="button" class="sss-soru" aria-expanded="false"
                      aria-controls="sssCevap<?= $i ?>">
                <span><?= guvenli($madde['soru']) ?></span>
                <span class="sss-isaret" aria-hidden="true">+</span>
              </button>
            </h3>
            <div class="sss-cevap" id="sssCevap<?= $i ?>" role="region">
              <p><?= guvenli($madde['cevap']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

</main>
<?php require 'footer.php'; ?>
