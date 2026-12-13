<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Form dipakai bersama untuk TAMBAH dan EDIT.
 * - Saat tambah: $item = NULL
 * - Saat edit  : $item berisi data lama dari database
 * set_value() menjaga isian tetap ada ketika validasi gagal.
 */
$edit = ($item !== NULL);
$v = function ($kolom, $default = '') use ($item) {
	return set_value($kolom, $item ? (string) $item->$kolom : $default);
};
$err = function ($kolom) {
	return form_error($kolom) ? ' is-invalid' : '';
};
?>

<section class="page-head">
	<div class="container">
		<span class="eyebrow"><?= $edit ? 'Ubah Data' : 'Data Baru' ?></span>
		<h1 class="page-title"><?= $edit ? 'Ubah' : 'Tambah' ?> <span class="highlight">Barang</span></h1>
		<p class="page-lead mb-0">Kolom bertanda <span class="text-danger">*</span> wajib diisi.</p>
	</div>
</section>

<main class="container page-body">
	<div class="row justify-content-center">
		<div class="col-lg-9">

			<?php if (validation_errors()): ?>
				<div class="alert alert-danger rounded-4 reveal" role="alert">
					Data belum tersimpan. Periksa kembali isian yang ditandai merah.
				</div>
			<?php endif; ?>

			<?= form_open($action, array('class' => 'panel form-panel reveal', 'novalidate' => 'novalidate')) ?>
				<div class="row g-3">
					<div class="col-md-4">
						<label for="kode_barang" class="form-label">Kode Barang <span class="text-danger">*</span></label>
						<input type="text" class="form-control text-uppercase<?= $err('kode_barang') ?>" id="kode_barang" name="kode_barang"
						       maxlength="20" placeholder="KOM-001" value="<?= $v('kode_barang') ?>" required
						       <?php if ( ! $edit): ?>data-url-kode="<?= site_url('inventaris/kode-berikutnya') ?>"<?php endif; ?>>
						<?php if ( ! $edit): ?><div class="form-text" id="kodeInfo">Terisi otomatis setelah kategori dipilih, boleh diubah.</div><?php endif; ?>
						<?= form_error('kode_barang') ?>
					</div>
					<div class="col-md-8">
						<label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
						<input type="text" class="form-control<?= $err('nama_barang') ?>" id="nama_barang" name="nama_barang"
						       maxlength="100" placeholder="mis. PC Desktop Core i5" value="<?= $v('nama_barang') ?>" required>
						<?= form_error('nama_barang') ?>
					</div>

					<div class="col-md-6">
						<label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
						<select class="form-select<?= $err('kategori') ?>" id="kategori" name="kategori" required>
							<option value="">— Pilih kategori —</option>
							<?php foreach ($opsi['kategori'] as $o): ?>
								<option value="<?= html_escape($o) ?>" <?= $v('kategori') === html_escape($o) ? 'selected' : '' ?>><?= html_escape($o) ?></option>
							<?php endforeach; ?>
						</select>
						<?= form_error('kategori') ?>
					</div>
					<div class="col-md-6">
						<label for="lokasi" class="form-label">Lokasi <span class="text-danger">*</span></label>
						<select class="form-select<?= $err('lokasi') ?>" id="lokasi" name="lokasi" required>
							<option value="">— Pilih lokasi —</option>
							<?php foreach ($opsi['lokasi'] as $o): ?>
								<option value="<?= html_escape($o) ?>" <?= $v('lokasi') === html_escape($o) ? 'selected' : '' ?>><?= html_escape($o) ?></option>
							<?php endforeach; ?>
						</select>
						<?= form_error('lokasi') ?>
					</div>

					<div class="col-6 col-md-3">
						<label for="jumlah" class="form-label">Jumlah <span class="text-danger">*</span></label>
						<input type="number" class="form-control<?= $err('jumlah') ?>" id="jumlah" name="jumlah"
						       min="0" max="100000" step="1" placeholder="0" value="<?= $v('jumlah') ?>" required>
						<?= form_error('jumlah') ?>
					</div>
					<div class="col-6 col-md-3">
						<label for="satuan" class="form-label">Satuan <span class="text-danger">*</span></label>
						<select class="form-select<?= $err('satuan') ?>" id="satuan" name="satuan" required>
							<?php foreach ($opsi['satuan'] as $o): ?>
								<option value="<?= html_escape($o) ?>" <?= $v('satuan', 'unit') === $o ? 'selected' : '' ?>><?= html_escape($o) ?></option>
							<?php endforeach; ?>
						</select>
						<?= form_error('satuan') ?>
					</div>
					<div class="col-md-6">
						<label for="tanggal_masuk" class="form-label">Tanggal Masuk <span class="text-danger">*</span></label>
						<input type="date" class="form-control<?= $err('tanggal_masuk') ?>" id="tanggal_masuk" name="tanggal_masuk"
						       max="<?= date('Y-m-d') ?>" value="<?= $v('tanggal_masuk', date('Y-m-d')) ?>" required>
						<?= form_error('tanggal_masuk') ?>
					</div>

					<div class="col-12">
						<span class="form-label d-block">Kondisi <span class="text-danger">*</span></span>
						<div class="kondisi-pick">
							<?php foreach ($opsi['kondisi'] as $i => $o): ?>
								<input type="radio" class="btn-check" name="kondisi" id="kondisi<?= $i ?>" value="<?= html_escape($o) ?>"
								       <?= $v('kondisi', 'Baik') === $o ? 'checked' : '' ?>>
								<label class="kondisi-opt <?= kelas_kondisi($o) ?>" for="kondisi<?= $i ?>"><?= html_escape($o) ?></label>
							<?php endforeach; ?>
						</div>
						<?= form_error('kondisi') ?>
					</div>

					<div class="col-12">
						<label for="keterangan" class="form-label">Keterangan <small class="text-secondary">(opsional)</small></label>
						<textarea class="form-control<?= $err('keterangan') ?>" id="keterangan" name="keterangan" rows="3"
						          maxlength="500" placeholder="mis. sumber pengadaan, catatan kerusakan…"><?= $v('keterangan') ?></textarea>
						<?= form_error('keterangan') ?>
					</div>
				</div>

				<hr class="my-4">
				<div class="d-flex flex-wrap justify-content-end gap-2">
					<a href="<?= site_url('inventaris') ?>" class="btn btn-outline-secondary rounded-pill px-4">Batal</a>
					<button type="submit" class="btn btn-rj rounded-pill px-4">
						<?= $edit ? 'Simpan Perubahan' : 'Simpan Barang' ?>
					</button>
				</div>
			<?= form_close() ?>
		</div>
	</div>
</main>

<?php if ( ! $edit): ?>
<script>
// Kode barang otomatis: saat kategori dipilih, minta kode berikutnya ke server
// (Inventaris::kode_berikutnya). Jika admin sudah mengetik kode sendiri, tidak ditimpa.
document.addEventListener('DOMContentLoaded', function () {
	var kode = document.getElementById('kode_barang');
	var kategori = document.getElementById('kategori');
	if (!kode || !kategori) return;
	var otomatis = kode.value.trim() === '';
	kode.addEventListener('input', function () { otomatis = kode.value.trim() === ''; });
	kategori.addEventListener('change', function () {
		if (!otomatis || !kategori.value) return;
		fetch(kode.dataset.urlKode + '?kategori=' + encodeURIComponent(kategori.value))
			.then(function (r) { return r.json(); })
			.then(function (d) { if (otomatis && d.kode) { kode.value = d.kode; } })
			.catch(function () {});
	});
});
</script>
<?php endif; ?>
