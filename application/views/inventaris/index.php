<?php defined('BASEPATH') OR exit('No direct script access allowed');
$admin = ($user->role === 'admin');
$ada_filter = $filter['q'] !== '' || $filter['kategori'] !== '' || $filter['lokasi'] !== '' || $filter['kondisi'] !== '';
?>

<!-- ============ HEADER HALAMAN ============ -->
<section class="page-head">
	<div class="container">
		<span class="eyebrow">Data Inventaris</span>
		<h1 class="page-title">Daftar <span class="highlight">Barang</span></h1>
		<p class="page-lead mb-0"><?= (int) $total_baris ?> barang <?= $ada_filter ? 'cocok dengan filter' : 'tercatat' ?>.</p>
	</div>
</section>

<main class="container page-body">

	<!-- ============ CARI & FILTER ============ -->
	<form method="get" action="<?= site_url('inventaris') ?>" class="panel filter-panel reveal">
		<div class="row g-2 align-items-end">
			<div class="col-12 col-lg-4">
				<label for="q" class="form-label">Cari barang</label>
				<div class="input-icon">
					<i class="bi bi-search"></i>
					<input type="search" class="form-control" id="q" name="q"
					       placeholder="Nama, kode, atau keterangan…" value="<?= html_escape($filter['q']) ?>">
				</div>
			</div>
			<?php foreach (array('kategori' => 'Kategori', 'lokasi' => 'Lokasi', 'kondisi' => 'Kondisi') as $kolom => $label): ?>
				<div class="col-6 col-md-4 col-lg-2">
					<label for="f-<?= $kolom ?>" class="form-label"><?= $label ?></label>
					<select class="form-select" id="f-<?= $kolom ?>" name="<?= $kolom ?>">
						<option value="">Semua</option>
						<?php foreach ($opsi[$kolom] as $o): ?>
							<option value="<?= html_escape($o) ?>" <?= $filter[$kolom] === $o ? 'selected' : '' ?>><?= html_escape($o) ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endforeach; ?>
			<div class="col-6 col-md-12 col-lg-2 d-flex gap-2">
				<button type="submit" class="btn btn-rj flex-fill">Terapkan</button>
				<?php if ($ada_filter): ?>
					<a href="<?= site_url('inventaris') ?>" class="btn btn-outline-secondary" title="Reset filter" aria-label="Reset filter"><i class="bi bi-x-lg"></i></a>
				<?php endif; ?>
			</div>
		</div>
	</form>

	<div class="d-flex justify-content-between align-items-center my-4">
		<h2 class="h5 fw-bold mb-0">Hasil</h2>
		<div class="d-flex gap-2">
			<?php $qs = http_build_query(array_filter($filter, function ($v) { return $v !== ''; })); ?>
			<a href="<?= site_url('inventaris/cetak') . ($qs ? '?' . $qs : '') ?>" target="_blank" rel="noopener"
			   class="btn btn-outline-rj rounded-pill px-3" title="Cetak atau simpan PDF sesuai filter">
				<i class="bi bi-printer"></i> Cetak
			</a>
			<?php if ($admin): ?>
			<a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-rj rounded-pill px-3">
				Tambah Barang
			</a>
			<?php endif; ?>
		</div>
	</div>

	<!-- ============ TABEL DATA ============ -->
	<?php if (empty($barang)): ?>
		<div class="panel empty-state text-center reveal">
			<h3 class="h5 fw-bold mt-3">Belum ada barang di sini</h3>
			<p class="text-secondary mb-3">Tidak ada data yang cocok. Ubah filter atau tambahkan barang baru.</p>
			<?php if ($admin): ?><a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-rj rounded-pill px-4">Tambah Barang</a><?php endif; ?>
		</div>
	<?php else: ?>
		<div class="panel p-0 overflow-hidden reveal">
			<div class="table-responsive">
				<table class="table table-rj align-middle mb-0">
					<thead>
						<tr>
							<th scope="col">No</th>
							<th scope="col">Kode</th>
							<th scope="col">Nama Barang</th>
							<th scope="col">Kategori</th>
							<th scope="col">Lokasi</th>
							<th scope="col" class="text-end">Jumlah</th>
							<th scope="col">Kondisi</th>
							<th scope="col" class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($barang as $i => $b): ?>
							<tr>
								<td class="text-secondary"><?= $offset + $i + 1 ?></td>
								<td><span class="code"><?= html_escape($b->kode_barang) ?></span></td>
								<td>
									<div class="fw-semibold"><?= html_escape($b->nama_barang) ?></div>
									<div class="small text-secondary">Masuk <?= tanggal_indo($b->tanggal_masuk) ?></div>
								</td>
								<td><?= html_escape($b->kategori) ?></td>
								<td class="text-nowrap"><?= html_escape($b->lokasi) ?></td>
								<?php $tersedia = max(0, (int) $b->jumlah - (int) $b->dipinjam); ?>
								<td class="text-end text-nowrap fw-semibold">
									<?= angka($b->jumlah) ?> <small class="text-secondary fw-normal"><?= html_escape($b->satuan) ?></small>
									<?php if ((int) $b->dipinjam > 0): ?>
										<div class="small fw-normal text-secondary"><?= angka($tersedia) ?> tersedia</div>
									<?php endif; ?>
								</td>
								<td><span class="badge-kondisi <?= kelas_kondisi($b->kondisi) ?>"><?= html_escape($b->kondisi) ?></span></td>
								<?php if ($admin): ?>
								<td class="text-end text-nowrap">
									<a href="<?= site_url('inventaris/edit/' . $b->id_barang) ?>" class="btn btn-icon btn-edit" title="Ubah">
										<i class="bi bi-pencil-square"></i><span class="visually-hidden">Ubah</span>
									</a>
									<button type="button" class="btn btn-icon btn-delete" title="Hapus"
									        data-bs-toggle="modal" data-bs-target="#modalHapus"
									        data-url="<?= site_url('inventaris/hapus/' . $b->id_barang) ?>"
									        data-nama="<?= html_escape($b->nama_barang) ?>"
									        data-kode="<?= html_escape($b->kode_barang) ?>">
										<i class="bi bi-trash3"></i><span class="visually-hidden">Hapus</span>
									</button>
								</td>
								<?php else: ?>
								<td class="text-end text-nowrap">
									<?php if ($b->kondisi === 'Rusak Berat'): ?>
										<span class="small text-secondary">Tidak dapat dipinjam</span>
									<?php elseif ($tersedia < 1): ?>
										<span class="small text-secondary">Habis dipinjam</span>
									<?php else: ?>
										<a href="<?= site_url('peminjaman/ajukan/' . $b->id_barang) ?>" class="btn btn-outline-rj btn-sm rounded-pill px-3">Pinjam</a>
									<?php endif; ?>
								</td>
								<?php endif; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>

		<div class="mt-4"><?= $pagination ?></div>
	<?php endif; ?>
</main>

<?php if ($admin): ?>
<!-- ============ MODAL KONFIRMASI HAPUS ============ -->
<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<form method="post" class="modal-content modal-rj" id="formHapus">
			<div class="modal-body text-center p-4">
				<h2 class="h4 fw-bold mt-3" id="modalHapusLabel">Hapus barang ini?</h2>
				<p class="mb-1"><strong id="hapusNama">—</strong> <span class="code ms-1" id="hapusKode">—</span></p>
				<p class="text-secondary small mb-4">Data yang dihapus tidak dapat dikembalikan.</p>
				<div class="d-flex justify-content-center gap-2">
					<button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn btn-danger rounded-pill px-4">Ya, Hapus</button>
				</div>
			</div>
		</form>
	</div>
</div>
<?php endif; ?>
