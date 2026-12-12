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
				<input type="text" class="form-control<?= form_error('username') ? ' is-invalid' : '' ?>" id="username" name="username"
				       value="<?= set_value('username') ?>" autocomplete="username" autofocus>
				<?= form_error('username') ?>
			</div>
			<div class="mb-4">
				<label for="password" class="form-label">Password</label>
				<input type="password" class="form-control<?= form_error('password') ? ' is-invalid' : '' ?>" id="password" name="password"
				       autocomplete="current-password">
				<?= form_error('password') ?>
			</div>
			<button type="submit" class="btn btn-rj w-100 rounded-pill py-2">Masuk</button>
		<?= form_close() ?>

		<p class="text-center small mt-3 mb-0">Belum punya akun? <a href="<?= site_url('daftar') ?>" class="fw-semibold">Buat akun</a></p>

		<div class="login-demo">
			<div class="fw-semibold mb-1">Akun contoh</div>
			<div>Admin: <code>admin</code> / <code>admin123</code></div>
			<div>Mahasiswa: <code>mahasiswa</code> / <code>mahasiswa123</code></div>
		</div>
	</div>
	<p class="login-foot">Pendidikan Informatika · Universitas Trunodjoyo Madura</p>
</main>

</body>
</html>
