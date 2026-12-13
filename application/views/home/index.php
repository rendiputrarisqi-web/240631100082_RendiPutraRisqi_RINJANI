<?php defined('BASEPATH') OR exit('No direct script access allowed');

?>

<!-- ============ HERO ============ -->
<section class="hero" style="background-image: url('<?= base_url('assets/img/hero.jpg') ?>')">

	<div class="container position-relative">
		<div class="hero-copy text-center mx-auto">
			<span class="eyebrow">Inventaris Jurusan Pendidikan Informatika</span>
			<h1 class="hero-title">
				Aset Lab Tercatat Rapi,<br>
				<span class="highlight">Praktikum Lancar!</span>
			</h1>
			<p class="hero-lead">
				<span class="lead-title"><strong>RINJANI</strong> <span class="lead-kepanjangan">(<span class="akronim">R</span>uang <span class="akronim">In</span>ventaris <span class="akronim">J</span>urusan d<span class="akronim">an</span> <span class="akronim">I</span>nstalasi Laboratorium)</span></span>
				<span class="lead-body">Mencatat setiap barang, jumlah, kategori, lokasi, dan kondisinya.
				Tidak ada lagi alat yang hilang tanpa jejak.</span>
			</p>
			<div class="d-flex flex-wrap justify-content-center gap-2 hero-tombol">
				<a href="<?= site_url('inventaris') ?>" class="btn btn-rj-dark rounded-pill px-4">
					Lihat Inventaris
				</a>
				<?php if ($user->role === 'admin'): ?>
				<a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-light rounded-pill px-4">
					Tambah Barang
				</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- ============ STATISTIK ============ -->
<section class="stats container">
	<div class="row g-3 g-lg-4">
		<div class="col-6 col-lg-3 reveal">
			<div class="stat-card">
				<div class="stat-num" data-count="<?= (int) $stat->jenis ?>">0</div>
				<div class="stat-label">Jenis Barang</div>
				<p class="stat-desc">tercatat di database inventaris</p>
			</div>
		</div>
		<div class="col-6 col-lg-3 reveal" style="--delay:80ms">
			<div class="stat-card">
				<div class="stat-num" data-count="<?= (int) $stat->total_unit ?>">0</div>
				<div class="stat-label">Total Unit</div>
				<p class="stat-desc">jumlah seluruh barang</p>
			</div>
		</div>
		<div class="col-6 col-lg-3 reveal" style="--delay:160ms">
			<div class="stat-card">
				<div class="stat-num" data-count="<?= (int) $stat->persen_baik ?>" data-suffix="%">0</div>
				<div class="stat-label">Kondisi Baik</div>
				<p class="stat-desc">persentase unit siap pakai</p>
			</div>
		</div>
		<div class="col-6 col-lg-3 reveal" style="--delay:240ms">
			<div class="stat-card">
				<div class="stat-num" data-count="<?= (int) $stat->jumlah_lokasi ?>">0</div>
				<div class="stat-label">Lokasi / Ruang</div>
				<p class="stat-desc">lab dan ruang penyimpanan</p>
			</div>
		</div>
	</div>
</section>

<!-- ============ KATEGORI ============ -->
<section id="kategori" class="section container">
	<div class="text-center mb-4 mb-lg-5 reveal">
		<span class="chip">Kategori</span>
		<h2 class="section-title mt-3">Isi Lab <span class="highlight-soft">Kita</span></h2>
		<p class="section-lead mx-auto">Rekap jenis barang dan jumlah unit untuk setiap kategori. Klik kartu untuk melihat daftarnya.</p>
	</div>

	<?php if (empty($rekap)): ?>
		<p class="text-center text-secondary">Belum ada data inventaris.</p>
	<?php else: ?>
		<div class="row g-3 g-lg-4">
			<?php foreach ($rekap as $i => $r): ?>
				<div class="col-sm-6 col-lg-4 reveal" style="--delay: <?= ($i % 3) * 80 ?>ms">
					<a class="cat-card"
					   href="<?= site_url('inventaris') . '?kategori=' . rawurlencode($r->kategori) ?>">
						<?= ikon_kategori($r->kategori) ?>
						<div>
							<h3 class="cat-title"><?= html_escape($r->kategori) ?></h3>
							<p class="cat-meta mb-0"><?= (int) $r->jenis ?> jenis · <?= angka($r->total) ?> unit</p>
						</div>
											</a>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>

<!-- ============ TERBARU & KONDISI ============ -->
<section class="section section-tint">
	<div class="container">
		<div class="row g-4 align-items-stretch">
			<div class="col-lg-7 reveal">
				<div class="panel h-100">
					<div class="d-flex justify-content-between align-items-center mb-3">
						<h2 class="panel-title mb-0">Barang Terbaru</h2>
						<a href="<?= site_url('inventaris') ?>" class="link-rj small">Semua </a>
					</div>
					<?php if (empty($terbaru)): ?>
						<p class="text-secondary mb-0">Belum ada data.</p>
					<?php else: ?>
						<ul class="list-unstyled activity-list mb-0">
							<?php foreach ($terbaru as $t): ?>
								<li>
									<?= ikon_kategori($t->kategori, 'activity-icon') ?>
									<div class="flex-grow-1 min-w-0">
										<div class="activity-name text-truncate"><?= html_escape($t->nama_barang) ?></div>
										<div class="activity-meta"><?= html_escape($t->kode_barang) ?> · <?= html_escape($t->lokasi) ?></div>
									</div>
									<div class="text-end">
										<div class="activity-qty"><?= angka($t->jumlah) ?> <small><?= html_escape($t->satuan) ?></small></div>
										<span class="badge-kondisi <?= kelas_kondisi($t->kondisi) ?>"><?= html_escape($t->kondisi) ?></span>
									</div>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>

			<div class="col-lg-5 reveal" style="--delay:120ms">
				<div class="panel panel-green h-100 d-flex flex-column">
					<span class="chip chip-light align-self-start">Kesehatan Aset</span>
					<h2 class="panel-title mt-3">Unit dalam kondisi baik</h2>
					<div class="big-percent"><span data-count="<?= (int) $stat->persen_baik ?>" data-suffix="%">0</span></div>
					<div class="meter" role="progressbar" aria-valuenow="<?= (int) $stat->persen_baik ?>" aria-valuemin="0" aria-valuemax="100">
						<span style="--w: <?= (int) $stat->persen_baik ?>%"></span>
					</div>
					<p class="mt-3 mb-4 opacity-75">
						<?= angka($stat->unit_baik) ?> dari <?= angka($stat->total_unit) ?> unit siap dipakai.
						<?= (int) $stat->jenis_rusak ?> jenis barang perlu perhatian.
					</p>
					<a href="<?= site_url('inventaris') . '?kondisi=' . rawurlencode('Rusak Ringan') ?>" class="btn btn-light rounded-pill mt-auto align-self-start">
						Cek Barang Rusak
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- ============ TENTANG ============ -->
<section id="tentang" class="section container">
	<div class="text-center mb-4 mb-lg-5 reveal">
		<span class="chip">Tentang</span>
		<h2 class="section-title mt-3">Kenapa <span class="highlight-soft">RINJANI?</span></h2>
		<p class="section-lead mx-auto">
			Pencatatan inventaris lab yang masih memakai kertas atau spreadsheet terpisah membuat barang
			sulit dilacak. RINJANI menyatukannya dalam satu aplikasi web.
		</p>
	</div>
	<div class="row g-3 g-lg-4">
		<div class="col-md-4 reveal">
			<div class="feature">
				<h3>Catat Cepat</h3>
				<p>Tambah, ubah, dan hapus data barang lengkap dengan kode, lokasi, dan kondisi.</p>
			</div>
		</div>
		<div class="col-md-4 reveal" style="--delay:80ms">
			<div class="feature">
				<h3>Temukan Mudah</h3>
				<p>Cari berdasarkan nama atau kode, lalu saring per kategori, lokasi, dan kondisi.</p>
			</div>
		</div>
		<div class="col-md-4 reveal" style="--delay:160ms">
			<div class="feature">
				<h3>Responsif</h3>
				<p>Nyaman dibuka dari laptop maupun ponsel saat pengecekan barang langsung di lab.</p>
			</div>
		</div>
	</div>

	<?php if ($user->role === 'admin'): ?>
	<div class="cta reveal mt-5">
		<div>
			<h2 class="mb-1">Ada barang baru datang?</h2>
			<p class="mb-0 opacity-75">Catat sekarang sebelum lupa, cukup satu menit.</p>
		</div>
		<a href="<?= site_url('inventaris/tambah') ?>" class="btn btn-light rounded-pill px-4">
			Tambah Barang
		</a>
	</div>
	<?php endif; ?>
</section>
