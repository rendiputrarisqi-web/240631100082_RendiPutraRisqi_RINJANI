<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<title><?= html_escape($judul) ?> · RINJANI</title>
	<meta name="description" content="RINJANI — Ruang Inventaris Jurusan dan Instalasi Laboratorium">

	<!-- Bootstrap 5 & Bootstrap Icons (CDN) -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

	<!-- Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

	<link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
	<!-- ?v= berubah tiap file CSS diubah, supaya browser tidak memakai versi lama -->
	<link href="<?= base_url('assets/css/style.css') ?>?v=<?= filemtime(FCPATH . 'assets/css/style.css') ?>" rel="stylesheet">
</head>
<body class="page-<?= html_escape($menu) ?>">

<!-- ============ LOADING SCREEN ============ -->
<div id="loader" aria-hidden="true">
	<img class="loader-brand" src="<?= base_url('assets/img/logo-putih.png') ?>" alt="RINJANI">
	<div class="loader-sub">Menyiapkan data inventaris…</div>
	<div class="loader-bar"><span></span></div>
</div>

<!-- ============ NAVBAR KAPSUL ============ -->
<nav class="navbar navbar-expand-lg nav-pill-wrap fixed-top">
	<div class="container">
		<div class="nav-pill w-100 d-flex align-items-center">
			<a class="brand" href="<?= site_url() ?>">
				<img class="brand-logo brand-logo-r" src="<?= base_url('assets/img/logo-r-navy.png') ?>" alt="RINJANI">
			</a>

			<button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
			        data-bs-target="#menuUtama" aria-controls="menuUtama" aria-expanded="false" aria-label="Buka menu">
				<i class="bi bi-list"></i>
			</button>

			<div class="collapse navbar-collapse" id="menuUtama">
				<ul class="navbar-nav mx-auto">
					<li class="nav-item">
						<a class="nav-link <?= $menu === 'home' ? 'active' : '' ?>" href="<?= site_url() ?>">
							Beranda</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?= $menu === 'inventaris' ? 'active' : '' ?>" href="<?= site_url('inventaris') ?>">
							Data Inventaris</a>
					</li>
					<li class="nav-item">
						<a class="nav-link <?= $menu === 'peminjaman' ? 'active' : '' ?>" href="<?= site_url('peminjaman') ?>">
							Peminjaman<?php if ( ! empty($pinjam_menunggu)): ?> <span class="nav-badge" title="Pengajuan menunggu persetujuan"><?= (int) $pinjam_menunggu ?></span><?php endif; ?></a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= site_url() ?>#kategori">
							Kategori</a>
					</li>
					<li class="nav-item">
						<a class="nav-link" href="<?= site_url() ?>#tentang">
							Tentang</a>
					</li>
				</ul>
				<div class="nav-user d-flex align-items-center gap-2">
					<?php if ($user->role === 'admin'): ?>
						<a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-rj btn-sm rounded-pill px-3">Tambah Barang</a>
					<?php endif; ?>
					<span class="user-chip" title="<?= html_escape($user->nama) ?>">
						<span class="user-nama"><?= html_escape($user->nama) ?></span> <span class="role-badge role-<?= html_escape($user->role) ?>"><?= ucfirst(html_escape($user->role)) ?></span>
					</span>
					<a href="<?= site_url('logout') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Keluar</a>
				</div>
			</div>
		</div>
	</div>
</nav>

<?php if ($this->session->flashdata('gagal')): ?>
	<!-- Pesan gagal / akses ditolak (toast) -->
	<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" style="z-index: 1090">
		<div class="toast toast-rj toast-gagal align-items-center show" role="alert" data-bs-delay="5000">
			<div class="d-flex">
				<div class="toast-body"><?= html_escape($this->session->flashdata('gagal')) ?></div>
				<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
			</div>
		</div>
	</div>
<?php endif; ?>

<?php if ($this->session->flashdata('sukses')): ?>
	<!-- Pesan sukses (toast) -->
	<div class="toast-container position-fixed top-0 end-0 p-3 mt-5" style="z-index: 1090">
		<div class="toast toast-rj align-items-center show" role="status" aria-live="polite" data-bs-delay="4500">
			<div class="d-flex">
				<div class="toast-body">
					<?= html_escape($this->session->flashdata('sukses')) ?>
				</div>
				<button type="button" class="btn-close me-2 m-auto" data-bs-dismiss="toast" aria-label="Tutup"></button>
			</div>
		</div>
	</div>
<?php endif; ?>
