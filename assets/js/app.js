/* ==========================================================
   RINJANI — interaksi kecil di sisi klien
   ========================================================== */
(function () {
	'use strict';

	/* 1. Sembunyikan loading screen setelah halaman siap.
	      Hanya tampil penuh sekali per sesi agar tidak mengganggu. */
	var loader = document.getElementById('loader');
	function tutupLoader() { if (loader) loader.classList.add('hide'); }
	try {
		if (sessionStorage.getItem('rj-loaded')) { tutupLoader(); }
		sessionStorage.setItem('rj-loaded', '1');
	} catch (e) { /* sessionStorage tidak tersedia */ }
	window.addEventListener('load', function () { setTimeout(tutupLoader, 600); });
	setTimeout(tutupLoader, 2500); // pengaman jika CDN lambat

	/* 2. Bayangan navbar saat halaman digulir */
	window.addEventListener('scroll', function () {
		document.body.classList.toggle('scrolled', window.scrollY > 20);
	}, { passive: true });

	/* 3. Animasi muncul saat scroll + hitung angka */
	function hitung(el) {
		var target = parseInt(el.getAttribute('data-count'), 10) || 0;
		var suffix = el.getAttribute('data-suffix') || '';
		var durasi = 1100, mulai = null;
		function langkah(t) {
			if (!mulai) mulai = t;
			var p = Math.min((t - mulai) / durasi, 1);
			var nilai = Math.round(target * (1 - Math.pow(1 - p, 3)));
			el.textContent = nilai.toLocaleString('id-ID') + suffix;
			if (p < 1) requestAnimationFrame(langkah);
		}
		requestAnimationFrame(langkah);
	}

	var reveals = document.querySelectorAll('.reveal');
	if ('IntersectionObserver' in window) {
		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) return;
				entry.target.classList.add('is-visible');
				entry.target.querySelectorAll('[data-count]').forEach(hitung);
				io.unobserve(entry.target);
			});
		}, { threshold: 0.15 });
		reveals.forEach(function (el) { io.observe(el); });
	} else {
		reveals.forEach(function (el) {
			el.classList.add('is-visible');
			el.querySelectorAll('[data-count]').forEach(hitung);
		});
	}

	/* 4. Modal konfirmasi hapus: isi nama barang & alamat form */
	var modalHapus = document.getElementById('modalHapus');
	if (modalHapus) {
		modalHapus.addEventListener('show.bs.modal', function (event) {
			var tombol = event.relatedTarget;
			document.getElementById('formHapus').setAttribute('action', tombol.getAttribute('data-url'));
			document.getElementById('hapusNama').textContent = tombol.getAttribute('data-nama');
			document.getElementById('hapusKode').textContent = tombol.getAttribute('data-kode');
		});
	}

	/* 5. Toast pesan sukses hilang otomatis */
	document.querySelectorAll('.toast').forEach(function (el) {
		if (window.bootstrap) { new bootstrap.Toast(el).show(); }
	});
})();
