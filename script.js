/* =====================================================================
   Cankuş ile Kankuş — script.js
   DOM etkileşimleri:
     1) Karanlık / aydınlık tema geçişi (localStorage ile kalıcı)
     2) SSS akordeon kontrolü
     3) Yazı / hizmet kategori filtreleme
     4) İletişim formu canlı karakter sayacı
     5) İstemci tarafı form doğrulama (boş alan + e-posta formatı)
   ===================================================================== */

(function () {
  'use strict';

  /* =================================================================
     1) TEMA GEÇİŞİ (Karanlık / Aydınlık)
     ================================================================= */
  const KOK = document.documentElement;
  const temaButon = document.getElementById('temaButon');
  const temaIkon = document.getElementById('temaIkon');
  const temaYazi = document.getElementById('temaYazi');

  function temaUygula(tema) {
    if (tema === 'karanlik') {
      KOK.setAttribute('data-tema', 'karanlik');
    } else {
      KOK.removeAttribute('data-tema');
    }
    if (temaIkon) temaIkon.textContent = tema === 'karanlik' ? '☀️' : '🌙';
    if (temaYazi) temaYazi.textContent = tema === 'karanlik' ? 'Aydınlık' : 'Karanlık';
    if (temaButon) temaButon.setAttribute('aria-pressed', String(tema === 'karanlik'));
  }

  let kayitliTema = 'aydinlik';
  try {
    kayitliTema = localStorage.getItem('ck-tema') || 'aydinlik';
  } catch (e) {
    kayitliTema = 'aydinlik';
  }
  temaUygula(kayitliTema);

  if (temaButon) {
    temaButon.addEventListener('click', function () {
      const yeni = KOK.getAttribute('data-tema') === 'karanlik' ? 'aydinlik' : 'karanlik';
      temaUygula(yeni);
      try { localStorage.setItem('ck-tema', yeni); } catch (e) { /* sessizce geç */ }
    });
  }

  /* =================================================================
     2) SSS AKORDEON
     ================================================================= */
  const sssSorular = document.querySelectorAll('.sss-soru');
  sssSorular.forEach(function (soru) {
    soru.addEventListener('click', function () {
      const oge = soru.closest('.sss-oge');
      const acikMi = oge.classList.contains('acik');

      // Aynı anda yalnızca bir soru açık kalsın
      document.querySelectorAll('.sss-oge.acik').forEach(function (d) {
        d.classList.remove('acik');
        const b = d.querySelector('.sss-soru');
        if (b) b.setAttribute('aria-expanded', 'false');
      });

      if (!acikMi) {
        oge.classList.add('acik');
        soru.setAttribute('aria-expanded', 'true');
      }
    });
  });

  /* =================================================================
     3) KATEGORİ FİLTRELEME (yazı listesi)
     ================================================================= */
  const filtreButonlari = document.querySelectorAll('[data-filtre]');
  const filtrelenenler = document.querySelectorAll('[data-kategori]');
  const sonucBilgi = document.getElementById('filtreSonuc');

  if (filtreButonlari.length && filtrelenenler.length) {
    filtreButonlari.forEach(function (buton) {
      buton.addEventListener('click', function () {
        const secim = buton.getAttribute('data-filtre');
        let gorunen = 0;

        filtreButonlari.forEach(function (b) {
          b.classList.remove('aktif', 'buton-dolu');
          b.classList.add('buton-cerceve');
          b.setAttribute('aria-pressed', 'false');
        });
        buton.classList.add('aktif', 'buton-dolu');
        buton.classList.remove('buton-cerceve');
        buton.setAttribute('aria-pressed', 'true');

        filtrelenenler.forEach(function (kart) {
          const uygun = secim === 'hepsi' || kart.getAttribute('data-kategori') === secim;
          kart.classList.toggle('gizli', !uygun);
          if (uygun) gorunen++;
        });

        if (sonucBilgi) {
          sonucBilgi.textContent = secim === 'hepsi'
            ? gorunen + ' yazı listeleniyor.'
            : '“' + buton.textContent.trim() + '” kategorisinde ' + gorunen + ' yazı bulundu.';
        }
      });
    });
  }

  /* =================================================================
     4) CANLI KARAKTER SAYACI
     ================================================================= */
  document.querySelectorAll('[data-sayac]').forEach(function (alan) {
    const hedefId = alan.getAttribute('data-sayac');
    const sayac = document.getElementById(hedefId);
    if (!sayac) return;

    const sinir = parseInt(alan.getAttribute('maxlength') || '0', 10);

    function guncelle() {
      const uzunluk = alan.value.length;
      if (sinir > 0) {
        sayac.textContent = uzunluk + ' / ' + sinir + ' karakter';
        sayac.classList.toggle('asildi', uzunluk >= sinir);
      } else {
        sayac.textContent = uzunluk + ' karakter';
      }
    }

    alan.addEventListener('input', guncelle);
    guncelle();
  });

  /* =================================================================
     5) İSTEMCİ TARAFI FORM DOĞRULAMA
        Boş alan kontrolü + geçerli e-posta formatı + DOM hata mesajları
     ================================================================= */
  const epostaDeseni = /^[^\s@]+@[^\s@]+\.[a-zA-Z]{2,}$/;

  function hataGoster(alan, mesaj) {
    const hataKutusu = document.getElementById(alan.id + 'Hata');
    if (hataKutusu) hataKutusu.textContent = mesaj;
    alan.classList.add('hatali');
    alan.classList.remove('basarili');
    alan.setAttribute('aria-invalid', 'true');
  }

  function hatayiTemizle(alan) {
    const hataKutusu = document.getElementById(alan.id + 'Hata');
    if (hataKutusu) hataKutusu.textContent = '';
    alan.classList.remove('hatali');
    alan.setAttribute('aria-invalid', 'false');
    if (alan.value.trim() !== '') alan.classList.add('basarili');
  }

  function alanDogrula(alan) {
    const deger = alan.value.trim();
    const tur = alan.getAttribute('data-kural') || 'metin';

    if (alan.hasAttribute('required') && deger === '') {
      hataGoster(alan, 'Bu alan boş bırakılamaz.');
      return false;
    }
    if (deger === '') {
      hatayiTemizle(alan);
      return true;
    }
    if (tur === 'eposta' && !epostaDeseni.test(deger)) {
      hataGoster(alan, 'Geçerli bir e-posta adresi girin (örn. ad@site.com).');
      return false;
    }
    const minUzunluk = Number(alan.getAttribute('minlength') || ({ad:3, baslik:5, icerik:20, mesaj:10, sifre:6}[alan.name] || 10));
    if (tur === 'uzunluk' && Array.from(deger).length < minUzunluk) {
      hataGoster(alan, 'Lütfen en az ' + minUzunluk + ' karakter yazın.');
      return false;
    }
    if (tur === 'telefon' && !/^[0-9\s()+-]{10,20}$/.test(deger)) {
      hataGoster(alan, 'Telefon numarası en az 10 haneli olmalı.');
      return false;
    }
    hatayiTemizle(alan);
    return true;
  }

  document.querySelectorAll('form[data-dogrula]').forEach(function (form) {
    const alanlar = Array.prototype.slice.call(form.querySelectorAll('[data-kural], [required]'));
    const genelHata = form.querySelector('.form-genel-hata');

    alanlar.forEach(function (alan) {
      alan.addEventListener('blur', function () { alanDogrula(alan); });
      alan.addEventListener('input', function () {
        if (alan.classList.contains('hatali')) alanDogrula(alan);
      });
    });

    form.addEventListener('submit', function (olay) {
      let gecerli = true;
      let ilkHatali = null;

      alanlar.forEach(function (alan) {
        if (!alanDogrula(alan)) {
          gecerli = false;
          if (!ilkHatali) ilkHatali = alan;
        }
      });

      // Onay kutusu (varsa) kontrolü
      form.querySelectorAll('input[type="checkbox"][required]').forEach(function (kutu) {
        const kutuHata = document.getElementById(kutu.id + 'Hata');
        if (!kutu.checked) {
          gecerli = false;
          if (kutuHata) kutuHata.textContent = 'Devam etmek için bu kutu işaretlenmelidir.';
          if (!ilkHatali) ilkHatali = kutu;
        } else if (kutuHata) {
          kutuHata.textContent = '';
        }
      });

      if (!gecerli) {
        olay.preventDefault();               // sayfa yenilenmeden uyar
        if (genelHata) {
          genelHata.textContent = 'Lütfen işaretli alanları kontrol edin.';
          genelHata.classList.remove('gizli');
        }
        if (ilkHatali) ilkHatali.focus();
        return false;
      }

      if (genelHata) genelHata.classList.add('gizli');
      const gonderButonu = form.querySelector('button[type="submit"]');
      if (gonderButonu) {
        gonderButonu.disabled = true;
        gonderButonu.textContent = 'Gönderiliyor…';
      }
      return true;
    });
  });

  /* =================================================================
     6) SİLME ONAYI (dinamik onay penceresi)
     ================================================================= */
  document.querySelectorAll('[data-onay]').forEach(function (baglanti) {
    baglanti.addEventListener('click', function (olay) {
      if (!window.confirm(baglantaOnay(baglanti))) {
        olay.preventDefault();
      }
    });
  });

  function baglantaOnay(el) {
    return el.getAttribute('data-onay') || 'Bu işlemi yapmak istediğinizden emin misiniz?';
  }

  /* =================================================================
     7) İÇERİK ÖNİZLEME (yeni yazı formunda)
     ================================================================= */
  const canliBaslik = document.getElementById('baslik');
  const canliIcerik = document.getElementById('icerik');
  const onizlemeKutu = document.getElementById('onizlemeKutu');

  if (onizlemeKutu && canliBaslik && canliIcerik) {
    function onizlemeGuncelle() {
      const baslik = canliBaslik.value.trim() || 'Yazı başlığı burada görünecek';
      const icerik = canliIcerik.value.trim() || 'Yazı içeriği yazdıkça bu alanda canlı olarak önizlenir.';
      onizlemeKutu.innerHTML = '';
      const h = document.createElement('h3');
      h.textContent = baslik;
      const p = document.createElement('p');
      p.textContent = icerik.length > 220 ? icerik.slice(0, 220) + '…' : icerik;
      onizlemeKutu.appendChild(h);
      onizlemeKutu.appendChild(p);
    }
    canliBaslik.addEventListener('input', onizlemeGuncelle);
    canliIcerik.addEventListener('input', onizlemeGuncelle);
    onizlemeGuncelle();
  }
})();
