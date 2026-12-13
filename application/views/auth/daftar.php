<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<title><?= html_escape($judul) ?> · RINJANI</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
	<link href="<?= base_url('assets/css/style.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="page-login">

<main class="login-wrap">
	<div class="login-card">
		<img class="login-logo" src="<?= base_url('assets/img/logo-navy.png') ?>" alt="RINJANI">
		<h1 class="login-title">Buat Akun</h1>
		<p class="login-sub satu-baris-daftar">Daftar sebagai mahasiswa untuk melihat data inventaris.</p>

		<?= form_open('daftar', array('novalidate' => 'novalidate')) ?>
			<div class="mb-3">
				<label for="nama" class="form-label">Nama lengkap</label>
				<div class="in-wrap">
					<i class="bi bi-person-fill in-ikon" aria-hidden="true"></i>
					<input type="text" class="form-control<?= form_error('nama') ? ' is-invalid' : '' ?>" id="nama" placeholder="Nama lengkap" name="nama"
					       value="<?= set_value('nama') ?>" autocomplete="name" autofocus>
				</div>
				<?= form_error('nama') ?>
			</div>
			<div class="mb-3">
				<label for="username" class="form-label">Username</label>
				<div class="in-wrap">
					<i class="bi bi-person-fill in-ikon" aria-hidden="true"></i>
					<input type="text" class="form-control<?= form_error('username') ? ' is-invalid' : '' ?>" id="username" placeholder="Username" name="username"
					       value="<?= set_value('username') ?>" autocomplete="username">
				</div>
				<?= form_error('username') ?>
			</div>
			<div class="mb-3">
				<label for="nim" class="form-label">NIM <small class="text-secondary">(12 digit)</small></label>
				<div class="in-wrap">
					<i class="bi bi-person-vcard-fill in-ikon" aria-hidden="true"></i>
					<input type="text" class="form-control<?= form_error('nim') ? ' is-invalid' : '' ?>" id="nim" placeholder="NIM" name="nim"
					       value="<?= set_value('nim') ?>" inputmode="numeric" maxlength="12" autocomplete="off">
				</div>
				<?= form_error('nim') ?>
			</div>
			<div class="mb-3">
				<label for="password" class="form-label">Password <small class="text-secondary">(minimal 6 karakter)</small></label>
				<div class="pw-wrap in-wrap">
					<i class="bi bi-lock-fill in-ikon" aria-hidden="true"></i>
					<input type="password" class="form-control<?= form_error('password') ? ' is-invalid' : '' ?>" id="password" placeholder="Password" name="password"
					       autocomplete="new-password">
					<button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan password" title="Tampilkan password"><i class="bi bi-eye-fill ikon-lihat"></i><i class="bi bi-eye-slash-fill ikon-tutup"></i></button>
				</div>
				<?= form_error('password') ?>
			</div>
			<div class="mb-4">
				<label for="konfirmasi" class="form-label">Ulangi password</label>
				<div class="pw-wrap in-wrap">
					<i class="bi bi-lock-fill in-ikon" aria-hidden="true"></i>
					<input type="password" class="form-control<?= form_error('konfirmasi') ? ' is-invalid' : '' ?>" id="konfirmasi" placeholder="Ulangi password" name="konfirmasi"
					       autocomplete="new-password">
					<button type="button" class="pw-toggle" data-target="konfirmasi" aria-label="Tampilkan password" title="Tampilkan password"><i class="bi bi-eye-fill ikon-lihat"></i><i class="bi bi-eye-slash-fill ikon-tutup"></i></button>
				</div>
				<?= form_error('konfirmasi') ?>
			</div>
			<button type="submit" class="btn btn-rj w-100 rounded-pill py-2">Buat Akun</button>
		<?= form_close() ?>

		<p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk</a></p>
	</div>
	<p class="login-foot">Pendidikan Informatika · Universitas Trunodjoyo Madura</p>
</main>

<script>
// Tombol mata: ganti tipe input password <-> text supaya isian bisa dilihat
document.querySelectorAll('.pw-toggle').forEach(function (btn) {
	btn.addEventListener('click', function () {
		var input = document.getElementById(btn.dataset.target);
		var lihat = input.type === 'password';
		input.type = lihat ? 'text' : 'password';
		btn.classList.toggle('is-shown', lihat);
		btn.setAttribute('aria-label', lihat ? 'Sembunyikan password' : 'Tampilkan password');
		btn.title = btn.getAttribute('aria-label');
		input.focus();
	});
});
// Setelah keluar/masuk, animasi pembuka (loader) diputar lagi di halaman pertama
try { sessionStorage.removeItem('rj-loaded'); } catch (e) {}
</script>
</body>
</html>
