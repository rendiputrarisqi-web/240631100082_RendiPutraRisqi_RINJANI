<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<footer class="site-footer">
	<div class="container">
		<div class="row g-4">
			<div class="col-lg-5">
				<a class="brand" href="<?= site_url() ?>">
					<img class="brand-logo" src="<?= base_url('assets/img/logo-putih.png') ?>" alt="RINJANI">
				</a>
				<p class="mt-3 mb-0 footer-text">Sistem informasi pengelolaan inventaris<br>
					Laboratorium Pendidikan Informatika.</p>
			</div>
			<div class="col-5 col-md-4 col-lg-3">
				<h6 class="footer-head">Navigasi</h6>
				<ul class="list-unstyled footer-links">
					<li><a href="<?= site_url() ?>">Beranda</a></li>
					<li><a href="<?= site_url('inventaris') ?>">Data Inventaris</a></li>
					<li><a href="<?= site_url() ?>#kategori">Kategori</a></li>
				</ul>
			</div>
			<div class="col-7 col-md-8 col-lg-4">
				<h6 class="footer-head">Kontak</h6>
				<address class="footer-links mb-0">
					Program Studi Pendidikan Informatika<br>
					FKIP Universitas Trunodjoyo Madura<br>
					Jl. Raya Telang, Kamal, Bangkalan,<br>
					Jawa Timur 69162<br>
					<a href="mailto:240631100082@student.trunojoyo.ac.id">240631100082@student.trunojoyo.ac.id</a>
				</address>
			</div>
		</div>
		<hr class="footer-rule">
		<div class="small footer-text">
			<div>&copy; <?= date('Y') ?> Pendidikan Informatika UTM &middot; RINJANI</div>
			<div>Dikembangkan oleh Rendi Putra Risqi (240631100082)</div>
		</div>
	</div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>
</body>
</html>
