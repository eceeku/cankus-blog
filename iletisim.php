<?php
/**
 * iletisim.php — İletişim / teklif formu
 * Form verisi JavaScript doğrulamasından sonra POST ile islem.php'ye gönderilir.
 */
require_once 'db.php';

$aktifSayfa  = 'iletisim';
$sayfaBaslik = 'İletişim';

$uyari = mesajAl();
require 'nav.php';
?>
<main id="icerik">
  <section class="bolum">
    <div class="container">
      <div class="bolum-basligi">
        <h2>İletişim &amp; Teklif Formu</h2>
        <p>Sorularını, önerilerini veya iş birliği tekliflerini bize yazabilirsin.</p>
      </div>

      <?php if ($uyari): ?>
        <p class="uyari uyari-<?= guvenli($uyari['tur']) ?>"><?= guvenli($uyari['metin']) ?></p>
      <?php endif; ?>

      <div class="row g-4">
        <!-- ==== FORM ==== -->
        <div class="col-lg-7">
          <div class="icerik-kutusu">
            <!-- İstemci doğrulaması: boş alan + e-posta formatı + DOM hata mesajları -->
            <form action="islem.php" method="post" data-dogrula novalidate>
              <input type="hidden" name="csrf" value="<?= guvenli(csrfToken()) ?>">

              <p class="form-genel-hata gizli" role="alert"></p>

              <div class="form-satir">
                <label class="form-etiket" for="ad">Ad Soyad *</label>
                <input class="form-girdi" type="text" id="ad" name="ad" data-kural="uzunluk"
                       placeholder="Örn. Damla Şimşek" required>
                <span class="form-hata" id="adHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="email">E-posta *</label>
                <input class="form-girdi" type="email" id="email" name="email" data-kural="eposta"
                       placeholder="ad@site.com" required>
                <span class="form-hata" id="emailHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="telefon">Telefon (isteğe bağlı)</label>
                <input class="form-girdi" type="tel" id="telefon" name="telefon" data-kural="telefon"
                       placeholder="0555 000 00 00">
                <span class="form-hata" id="telefonHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="konu">Konu *</label>
                <select class="form-girdi" id="konu" name="konu" required>
                  <option value="">Konu seçiniz…</option>
                  <option value="Genel Bilgi">Genel Bilgi</option>
                  <option value="Teknik Destek">Teknik Destek</option>
                  <option value="İş Birliği / Teklif">İş Birliği / Teklif</option>
                  <option value="Hata Bildirimi">Hata Bildirimi</option>
                </select>
                <span class="form-hata" id="konuHata"></span>
              </div>

              <div class="form-satir">
                <label class="form-etiket" for="mesaj">Mesajınız *</label>
                <textarea class="form-girdi" id="mesaj" name="mesaj" rows="6" data-kural="uzunluk"
                          maxlength="1000" data-sayac="mesajSayac"
                          placeholder="En az 10 karakter yazın…" required></textarea>
                <span class="karakter-sayaci" id="mesajSayac"></span>
                <span class="form-hata" id="mesajHata"></span>
              </div>

              <div class="form-satir">
                <label class="d-flex align-items-center gap-2" for="onay">
                  <input type="checkbox" id="onay" name="onay" required>
                  <span>Bilgilerimin kaydedilmesini kabul ediyorum. *</span>
                </label>
                <span class="form-hata" id="onayHata"></span>
              </div>

              <button class="buton buton-dolu" type="submit">Formu Gönder</button>
            </form>
          </div>
        </div>

        <!-- ==== İLETİŞİM BİLGİLERİ ==== -->
        <div class="col-lg-5">
          <div class="icerik-kutusu mb-4">
            <h3>İletişim Bilgileri</h3>
            <address class="footer-adres metin-soluk" style="color:var(--renk-metin-soluk);">
              İzmir Konak Meslek Yüksekokulu<br>
              Bilgisayar Programcılığı Programı<br>
              Konak / İzmir<br>
              <a href="mailto:info@cankus-kankus.local">info@cankus-kankus.local</a>
            </address>
          </div>

          <div class="icerik-kutusu">
            <h3>Form nasıl işleniyor?</h3>
            <ol class="metin-soluk">
              <li>Alanlar tarayıcıda JavaScript ile doğrulanır.</li>
              <li>Geçerli veri <code>POST</code> yöntemiyle <code>islem.php</code> dosyasına gider.</li>
              <li>PHP tarafında <code>trim()</code> ve <code>htmlspecialchars()</code> süzgeçlerinden geçer.</li>
              <li>Kayıt <code>kayitlar.txt</code> dosyasına eklenir.</li>
              <li>Kullanıcıya gönderdiği bilgileri özetleyen onay sayfası döner.</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>
<?php require 'footer.php'; ?>
