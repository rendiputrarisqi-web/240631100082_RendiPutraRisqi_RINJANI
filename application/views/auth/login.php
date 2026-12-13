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
		<h1 class="login-title">Masuk ke RINJANI</h1>
		<p class="login-sub satu-baris">Ruang Inventaris Jurusan dan Instalasi Laboratorium</p>

		<?php if ($this->session->flashdata('gagal')): ?>
			<div class="alert alert-danger py-2 small" role="alert"><?= html_escape($this->session->flashdata('gagal')) ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('sukses')): ?>
			<div class="alert alert-success py-2 small" role="status"><?= html_escape($this->session->flashdata('sukses')) ?></div>
		<?php endif; ?>

		<?= form_open('login', array('novalidate' => 'novalidate')) ?>
			<div class="mb-3">
				<label for="username" class="form-label">Username atau NIM</label>
				<div class="in-wrap">
					<i class="bi bi-person-fill in-ikon" aria-hidden="true"></i>
					<input type="text" class="form-control<?= form_error('username') ? ' is-invalid' : '' ?>" id="username" placeholder="Username atau NIM" name="username"
					       value="<?= set_value('username') ?>" autocomplete="username" autofocus>
				</div>
				<?= form_error('username') ?>
			</div>
			<div class="mb-4">
				<label for="password" class="form-label">Password</label>
				<div class="pw-wrap in-wrap">
					<i class="bi bi-lock-fill in-ikon" aria-hidden="true"></i>
					<input type="password" class="form-control<?= form_error('password') ? ' is-invalid' : '' ?>" id="password" placeholder="Password" name="password"
					       autocomplete="current-password">
					<button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan password" title="Tampilkan password"><i class="bi bi-eye-fill ikon-lihat"></i><i class="bi bi-eye-slash-fill ikon-tutup"></i></button>
				</div>
				<?= form_error('password') ?>
			</div>
			<button type="submit" class="btn btn-rj w-100 rounded-pill py-2">Masuk</button>
		<?= form_close() ?>

		<p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>" class="fw-semibold">Buat akun</a></p>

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
