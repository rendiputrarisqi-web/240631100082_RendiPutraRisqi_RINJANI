<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<title><?= html_escape($judul) ?> · RINJANI</title>

	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
		<p class="login-sub">Ruang Inventaris Jurusan dan Instalasi Laboratorium</p>

		<?php if ($this->session->flashdata('gagal')): ?>
			<div class="alert alert-danger py-2 small" role="alert"><?= html_escape($this->session->flashdata('gagal')) ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('sukses')): ?>
			<div class="alert alert-success py-2 small" role="status"><?= html_escape($this->session->flashdata('sukses')) ?></div>
		<?php endif; ?>

		<?= form_open('login', array('novalidate' => 'novalidate')) ?>
			<div class="mb-3">
				<label for="username" class="form-label">Username</label>
				<div class="in-wrap">
					<span class="in-ikon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><circle cx="12" cy="7.5" r="4.5"/><path d="M3.5 21c0-4.4 3.8-7.5 8.5-7.5s8.5 3.1 8.5 7.5z"/></svg></span>
					<input type="text" class="form-control<?= form_error('username') ? ' is-invalid' : '' ?>" id="username" placeholder="Username" name="username"
					       value="<?= set_value('username') ?>" autocomplete="username" autofocus>
				</div>
				<?= form_error('username') ?>
			</div>
			<div class="mb-4">
				<label for="password" class="form-label">Password</label>
				<div class="pw-wrap in-wrap">
					<span class="in-ikon" aria-hidden="true"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M7 10V7a5 5 0 0 1 10 0v3h1a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-8a2 2 0 0 1 2-2zm2 0h6V7a3 3 0 0 0-6 0z"/></svg></span>
					<input type="password" class="form-control<?= form_error('password') ? ' is-invalid' : '' ?>" id="password" placeholder="Password" name="password"
					       autocomplete="current-password">
					<button type="button" class="pw-toggle" data-target="password" aria-label="Tampilkan password" title="Tampilkan password"><svg class="ikon-lihat" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg><svg class="ikon-tutup" viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 19c-7 0-11-7-11-7a18.45 18.45 0 0 1 5.06-5.94"/><path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 7 11 7a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg></button>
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
</script>
</body>
</html>
