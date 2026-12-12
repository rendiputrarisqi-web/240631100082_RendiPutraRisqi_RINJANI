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
		<h1 class="login-title">Buat Akun</h1>
		<p class="login-sub">Daftar sebagai mahasiswa untuk melihat data inventaris.</p>

		<?= form_open('daftar', array('novalidate' => 'novalidate')) ?>
			<div class="mb-3">
				<label for="nama" class="form-label">Nama lengkap</label>
				<input type="text" class="form-control<?= form_error('nama') ? ' is-invalid' : '' ?>" id="nama" name="nama"
				       value="<?= set_value('nama') ?>" autocomplete="name" autofocus>
				<?= form_error('nama') ?>
			</div>
			<div class="mb-3">
				<label for="username" class="form-label">Username</label>
				<input type="text" class="form-control<?= form_error('username') ? ' is-invalid' : '' ?>" id="username" name="username"
				       value="<?= set_value('username') ?>" autocomplete="username">
				<?= form_error('username') ?>
			</div>
			<div class="mb-3">
				<label for="password" class="form-label">Password <small class="text-secondary">(minimal 6 karakter)</small></label>
				<input type="password" class="form-control<?= form_error('password') ? ' is-invalid' : '' ?>" id="password" name="password"
				       autocomplete="new-password">
				<?= form_error('password') ?>
			</div>
			<div class="mb-4">
				<label for="konfirmasi" class="form-label">Ulangi password</label>
				<input type="password" class="form-control<?= form_error('konfirmasi') ? ' is-invalid' : '' ?>" id="konfirmasi" name="konfirmasi"
				       autocomplete="new-password">
				<?= form_error('konfirmasi') ?>
			</div>
			<button type="submit" class="btn btn-rj w-100 rounded-pill py-2">Buat Akun</button>
		<?= form_close() ?>

		<p class="text-center small mt-3 mb-0">Sudah punya akun? <a href="<?= site_url('login') ?>" class="fw-semibold">Masuk</a></p>
	</div>
	<p class="login-foot">Pendidikan Informatika · Universitas Trunodjoyo Madura</p>
</main>

</body>
</html>
