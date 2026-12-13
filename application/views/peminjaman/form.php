<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Form pengajuan peminjaman satu barang (khusus mahasiswa).
 * Jumlah dibatasi stok tersedia; tanggal kembali maksimal 30 hari setelah tanggal pinjam.
 */
$err = function ($kolom) {
	return form_error($kolom) ? ' is-invalid' : '';
};
$hari_ini = date('Y-m-d');
?>

<section class="page-head">
	<div class="container">
		<span class="eyebrow">Ajukan Peminjaman</span>
		<h1 class="page-title">Pinjam <span class="highlight">Barang</span></h1>
		<p class="page-lead mb-0">Pengajuan akan diperiksa admin laboratorium sebelum barang diambil.</p>
	</div>
</section>

<main class="container page-body">
	<div class="row justify-content-center">
		<div class="col-lg-8">

			<!-- Ringkasan barang -->
			<div class="panel pinjam-barang reveal">
				<div class="d-flex flex-wrap justify-content-between gap-2">
					<div>
						<div class="small text-secondary"><span class="code"><?= html_escape($barang->kode_barang) ?></span> · <?= html_escape($barang->kategori) ?></div>
						<h2 class="h5 fw-bold mb-1 mt-1"><?= html_escape($barang->nama_barang) ?></h2>
						<div class="small text-secondary"><?= html_escape($barang->lokasi) ?> · Kondisi <?= html_escape($barang->kondisi) ?></div>
					</div>
					<div class="text-end">
						<div class="small text-secondary">Tersedia</div>
						<div class="stok-tersedia"><?= angka($tersedia) ?> <small><?= html_escape($barang->satuan) ?></small></div>
					</div>
				</div>
			</div>

			<?php if (validation_errors()): ?>
				<div class="alert alert-danger rounded-4 reveal" role="alert">
					Pengajuan belum terkirim. Periksa kembali isian yang ditandai merah.
				</div>
			<?php endif; ?>

			<?= form_open('peminjaman/simpan/' . $barang->id_barang, array('class' => 'panel form-panel reveal', 'novalidate' => 'novalidate')) ?>
				<div class="row g-3">
					<div class="col-md-4">
						<label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
						<input type="number" class="form-control<?= $err('jumlah') ?>" id="jumlah" name="jumlah"
						       min="1" max="<?= (int) $tersedia ?>" step="1" value="<?= set_value('jumlah', '1') ?>" required>
						<?= form_error('jumlah') ?>
					</div>
					<div class="col-6 col-md-4">
						<label for="tanggal_pinjam" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
						<input type="date" class="form-control<?= $err('tanggal_pinjam') ?>" id="tanggal_pinjam" name="tanggal_pinjam"
						       min="<?= $hari_ini ?>" value="<?= set_value('tanggal_pinjam', $hari_ini) ?>" required>
						<?= form_error('tanggal_pinjam') ?>
					</div>
					<div class="col-6 col-md-4">
						<label for="tanggal_kembali" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
						<input type="date" class="form-control<?= $err('tanggal_kembali') ?>" id="tanggal_kembali" name="tanggal_kembali"
						       min="<?= $hari_ini ?>" value="<?= set_value('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) ?>" required>
						<?= form_error('tanggal_kembali') ?>
					</div>
					<div class="col-12">
						<label for="keperluan" class="form-label">Keperluan <span class="text-danger">*</span></label>
						<textarea class="form-control<?= $err('keperluan') ?>" id="keperluan" name="keperluan" rows="3" maxlength="255"
						          placeholder="mis. Praktikum Jaringan Komputer kelompok 2" required><?= set_value('keperluan') ?></textarea>
						<?= form_error('keperluan') ?>
						<div class="form-text">Lama peminjaman maksimal 30 hari.</div>
					</div>
				</div>

				<hr class="my-4">
				<div class="d-flex flex-wrap justify-content-end gap-2">
					<a href="<?= site_url('inventaris') ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
					<button type="submit" class="btn btn-rj rounded-pill px-4">Kirim Pengajuan</button>
				</div>
			<?= form_close() ?>
		</div>
	</div>
</main>
