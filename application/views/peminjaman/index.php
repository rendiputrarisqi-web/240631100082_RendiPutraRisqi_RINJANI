<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Daftar peminjaman.
 * Admin melihat semua pengajuan dan memprosesnya; mahasiswa melihat miliknya sendiri.
 * Tombol aksi mengirim POST lewat modal konfirmasi (#modalAksi).
 */
$hari_ini = date('Y-m-d');
$kelas_status = array(
	'Menunggu'     => 'status-menunggu',
	'Dipinjam'     => 'status-dipinjam',
	'Dikembalikan' => 'status-kembali',
	'Ditolak'      => 'status-ditolak',
);
$total_semua = array_sum($per_status);
?>

<section class="page-head">
	<div class="container">
		<span class="eyebrow"><?= $admin ? 'Kelola Peminjaman' : 'Peminjaman Saya' ?></span>
		<h1 class="page-title">Peminjaman <span class="highlight">Barang</span></h1>
		<p class="page-lead mb-0">
			<?= $admin
				? 'Setujui atau tolak pengajuan mahasiswa, lalu tandai barang yang sudah dikembalikan.'
				: 'Ajukan peminjaman dari halaman Data Inventaris, lalu pantau statusnya di sini.' ?>
		</p>
	</div>
</section>

<main class="container page-body">

	<!-- ============ TAB STATUS ============ -->
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 reveal">
		<nav class="status-tabs" aria-label="Filter status">
			<a href="<?= site_url('peminjaman') ?>" class="<?= $status === '' ? 'active' : '' ?>">Semua <span><?= $total_semua ?></span></a>
			<?php foreach ($per_status as $s => $n): ?>
				<a href="<?= site_url('peminjaman?status=' . urlencode($s)) ?>" class="<?= $status === $s ? 'active' : '' ?>"><?= $s ?> <span><?= $n ?></span></a>
			<?php endforeach; ?>
		</nav>
		<?php if ( ! $admin): ?>
			<a href="<?= site_url('inventaris') ?>" class="btn btn-rj rounded-pill px-3">Pinjam Barang</a>
		<?php endif; ?>
	</div>

	<?php if (empty($daftar)): ?>
		<div class="panel empty-state text-center reveal">
			<h3 class="h5 fw-bold mt-3">Belum ada peminjaman<?= $status !== '' ? ' dengan status ' . html_escape($status) : '' ?></h3>
			<p class="text-secondary mb-0">
				<?= $admin ? 'Pengajuan dari mahasiswa akan muncul di sini.' : 'Pilih barang di Data Inventaris lalu klik "Pinjam".' ?>
			</p>
		</div>
	<?php else: ?>
		<div class="panel p-0 overflow-hidden reveal">
			<div class="table-responsive">
				<table class="table table-rj align-middle mb-0">
					<thead>
						<tr>
							<th scope="col">No</th>
							<th scope="col">Barang</th>
							<?php if ($admin): ?><th scope="col">Peminjam</th><?php endif; ?>
							<th scope="col" class="text-end">Jumlah</th>
							<th scope="col">Tanggal</th>
							<th scope="col">Keperluan</th>
							<th scope="col">Status</th>
							<th scope="col" class="text-end">Aksi</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($daftar as $i => $p):
							$terlambat = ($p->status === 'Dipinjam' && $p->tanggal_kembali < $hari_ini); ?>
							<tr>
								<td class="text-secondary"><?= $i + 1 ?></td>
								<td>
									<div class="fw-semibold"><?= html_escape($p->nama_barang) ?></div>
									<div class="small text-secondary"><span class="code"><?= html_escape($p->kode_barang) ?></span> · <?= html_escape($p->lokasi) ?></div>
								</td>
								<?php if ($admin): ?>
								<td>
									<div class="fw-semibold"><?= html_escape($p->nama_peminjam) ?></div>
									<div class="small text-secondary"><?= $p->nim ? 'NIM ' . html_escape($p->nim) : 'Tanpa NIM' ?></div>
								</td>
								<?php endif; ?>
								<td class="text-end text-nowrap fw-semibold"><?= angka($p->jumlah) ?> <small class="text-secondary fw-normal"><?= html_escape($p->satuan) ?></small></td>
								<td class="text-nowrap small">
									<?= tanggal_indo($p->tanggal_pinjam) ?><br>
									<span class="text-secondary">s.d. <?= tanggal_indo($p->tanggal_kembali) ?></span>
								</td>
								<td class="small keperluan"><?= html_escape($p->keperluan) ?></td>
								<td>
									<span class="badge-status <?= $kelas_status[$p->status] ?>"><?= $p->status ?></span>
									<?php if ($terlambat): ?><span class="badge-status status-terlambat">Terlambat</span><?php endif; ?>
								</td>
								<td class="text-end text-nowrap">
									<?php if ($admin && $p->status === 'Menunggu'): ?>
										<?= form_open('peminjaman/setujui/' . $p->id_pinjam, array('class' => 'd-inline')) ?>
											<button type="submit" class="btn btn-rj btn-sm rounded-pill px-3">Setujui</button>
										<?= form_close() ?>
										<button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
										        data-bs-toggle="modal" data-bs-target="#modalAksi"
										        data-url="<?= site_url('peminjaman/tolak/' . $p->id_pinjam) ?>"
										        data-judul="Tolak pengajuan ini?"
										        data-teks="<?= html_escape($p->nama_peminjam . ' — ' . $p->nama_barang) ?>"
										        data-tombol="Ya, Tolak" data-kelas="btn-danger">Tolak</button>
									<?php elseif ($admin && $p->status === 'Dipinjam'): ?>
										<button type="button" class="btn btn-outline-rj btn-sm rounded-pill px-3"
										        data-bs-toggle="modal" data-bs-target="#modalAksi"
										        data-url="<?= site_url('peminjaman/kembalikan/' . $p->id_pinjam) ?>"
										        data-judul="Barang sudah dikembalikan?"
										        data-teks="<?= html_escape($p->nama_barang . ' (' . $p->jumlah . ' ' . $p->satuan . ') dari ' . $p->nama_peminjam) ?>"
										        data-tombol="Ya, Sudah Kembali" data-kelas="btn-rj">Tandai Kembali</button>
									<?php elseif ( ! $admin && $p->status === 'Menunggu'): ?>
										<button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3"
										        data-bs-toggle="modal" data-bs-target="#modalAksi"
										        data-url="<?= site_url('peminjaman/batal/' . $p->id_pinjam) ?>"
										        data-judul="Batalkan pengajuan ini?"
										        data-teks="<?= html_escape($p->nama_barang) ?>"
										        data-tombol="Ya, Batalkan" data-kelas="btn-danger">Batalkan</button>
									<?php elseif ($p->status === 'Dikembalikan' && $p->dikembalikan_pada): ?>
										<span class="small text-secondary">Kembali <?= tanggal_indo($p->dikembalikan_pada) ?></span>
									<?php else: ?>
										<span class="small text-secondary">—</span>
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		</div>
	<?php endif; ?>
</main>

<!-- ============ MODAL KONFIRMASI AKSI ============ -->
<div class="modal fade" id="modalAksi" tabindex="-1" aria-labelledby="modalAksiJudul" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered">
		<?= form_open('', array('class' => 'modal-content modal-rj', 'id' => 'formAksi')) ?>
			<div class="modal-body text-center p-4">
				<h2 class="h5 fw-bold mt-2" id="modalAksiJudul">—</h2>
				<p class="text-secondary mb-4" id="modalAksiTeks">—</p>
				<div class="d-flex justify-content-center gap-2">
					<button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
					<button type="submit" class="btn rounded-pill px-4" id="modalAksiTombol">Ya</button>
				</div>
			</div>
		<?= form_close() ?>
	</div>
</div>

<script>
// Isi modal sesuai tombol yang diklik (alamat POST, judul, teks, label tombol).
document.addEventListener('DOMContentLoaded', function () {
	var modal = document.getElementById('modalAksi');
	if (!modal) return;
	modal.addEventListener('show.bs.modal', function (e) {
		var b = e.relatedTarget;
		document.getElementById('formAksi').action = b.dataset.url;
		document.getElementById('modalAksiJudul').textContent = b.dataset.judul;
		document.getElementById('modalAksiTeks').textContent = b.dataset.teks;
		var tombol = document.getElementById('modalAksiTombol');
		tombol.textContent = b.dataset.tombol;
		tombol.className = 'btn rounded-pill px-4 ' + b.dataset.kelas;
	});
});
</script>
