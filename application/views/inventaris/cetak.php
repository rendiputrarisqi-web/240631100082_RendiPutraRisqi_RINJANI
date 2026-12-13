<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Halaman cetak daftar inventaris.
 * Dibuka di tab baru; tombol "Cetak / Simpan PDF" memanggil window.print().
 * Di dialog cetak, pilih printer atau "Simpan sebagai PDF".
 */
$ada_filter = array_filter($filter, function ($v) { return $v !== ''; });
?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="format-detection" content="telephone=no">
	<title><?= html_escape($judul) ?> · RINJANI</title>
	<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
	<link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.png') ?>">
	<style>
		* { box-sizing: border-box; }
		body { font-family: 'Poppins', Arial, sans-serif; color: #142039; margin: 0; background: #eef2f8; font-size: 12px; }
		.kertas { max-width: 1000px; margin: 24px auto; background: #fff; padding: 32px 36px; border-radius: 14px; box-shadow: 0 10px 30px -15px rgba(15,31,69,.35); }
		.kop { display: flex; align-items: center; gap: 16px; border-bottom: 3px double #23407a; padding-bottom: 12px; margin-bottom: 16px; }
		.kop img { height: 52px; }
		.kop h1 { font-size: 17px; margin: 0; color: #0f1f45; }
		.kop p { margin: 2px 0 0; color: #5b6b85; font-size: 11.5px; }
		.info { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; font-size: 11.5px; }
		.info b { color: #23407a; }
		table { width: 100%; border-collapse: collapse; }
		th, td { border: 1px solid #c9d3e6; padding: 6px 8px; text-align: left; vertical-align: top; }
		th { background: #e8eef9; color: #0f1f45; font-weight: 600; font-size: 11px; text-transform: uppercase; letter-spacing: .02em; }
		td.angka, th.angka { text-align: right; white-space: nowrap; }
		td.kode { white-space: nowrap; }
		tfoot td { font-weight: 700; background: #f5f7fb; }
		.kosong { text-align: center; color: #5b6b85; padding: 24px; }
		.ttd { margin-top: 36px; display: flex; justify-content: flex-end; }
		.ttd div { text-align: center; min-width: 220px; }
		.ttd .garis { margin-top: 64px; font-weight: 600; }
		.aksi { max-width: 1000px; margin: 16px auto 0; display: flex; gap: 8px; justify-content: flex-end; padding: 0 4px; }
		.tombol { font-family: inherit; font-size: 13px; font-weight: 600; border-radius: 999px; padding: 9px 20px; border: 0; cursor: pointer; text-decoration: none; }
		.tombol-utama { background: #23407a; color: #fff; }
		.tombol-garis { background: #fff; color: #23407a; border: 1px solid #23407a; }
		@media (max-width: 640px) {
			.kertas { margin: 12px 8px; padding: 18px 14px; }
			.tabel-geser { overflow-x: auto; }
			table { min-width: 640px; }
		}
		@media print {
			@page { size: A4 landscape; margin: 12mm; }
			body { background: #fff; }
			.aksi { display: none; }
			.kertas { box-shadow: none; margin: 0; max-width: none; padding: 0; border-radius: 0; }
			th { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
			tr { break-inside: avoid; }
		}
	</style>
</head>
<body>

<div class="aksi">
	<a class="tombol tombol-garis" href="<?= site_url('inventaris') . ($ada_filter ? '?' . http_build_query($ada_filter) : '') ?>">Kembali</a>
	<button class="tombol tombol-utama" type="button" onclick="window.print()">Cetak / Simpan PDF</button>
</div>

<div class="kertas">
	<div class="kop">
		<img src="<?= base_url('assets/img/logo-navy.png') ?>" alt="RINJANI">
		<div>
			<h1>Laporan Data Inventaris Barang</h1>
			<p>RINJANI · Program Studi Pendidikan Informatika · Universitas Trunodjoyo Madura</p>
		</div>
	</div>

	<div class="info">
		<div>
			Filter:
			<?php if ($ada_filter): ?>
				<?php
				$label = array('q' => 'Kata kunci', 'kategori' => 'Kategori', 'lokasi' => 'Lokasi', 'kondisi' => 'Kondisi');
				$bagian = array();
				foreach ($ada_filter as $k => $v) { $bagian[] = $label[$k] . ' <b>' . html_escape($v) . '</b>'; }
				echo implode(' · ', $bagian);
				?>
			<?php else: ?>
				<b>Semua barang</b>
			<?php endif; ?>
		</div>
		<div>Dicetak: <b><?= tanggal_indo(date('Y-m-d')) ?></b> oleh <b><?= html_escape($this->session->userdata('nama')) ?></b></div>
	</div>

	<div class="tabel-geser">
	<table>
		<thead>
			<tr>
				<th>No</th>
				<th>Kode</th>
				<th>Nama Barang</th>
				<th>Kategori</th>
				<th>Lokasi</th>
				<th class="angka">Jumlah</th>
				<th>Kondisi</th>
				<th>Tanggal Masuk</th>
				<th>Keterangan</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($barang)): ?>
				<tr><td colspan="9" class="kosong">Tidak ada data yang cocok dengan filter.</td></tr>
			<?php endif; ?>
			<?php foreach ($barang as $i => $b): ?>
				<tr>
					<td><?= $i + 1 ?></td>
					<td class="kode"><?= html_escape($b->kode_barang) ?></td>
					<td><?= html_escape($b->nama_barang) ?></td>
					<td><?= html_escape($b->kategori) ?></td>
					<td><?= html_escape($b->lokasi) ?></td>
					<td class="angka"><?= angka($b->jumlah) ?> <?= html_escape($b->satuan) ?></td>
					<td><?= html_escape($b->kondisi) ?></td>
					<td><?= tanggal_indo($b->tanggal_masuk) ?></td>
					<td><?= html_escape((string) $b->keterangan) ?></td>
				</tr>
			<?php endforeach; ?>
		</tbody>
		<?php if ( ! empty($barang)): ?>
		<tfoot>
			<tr>
				<td colspan="5"><?= count($barang) ?> jenis barang</td>
				<td class="angka"><?= angka($total_unit) ?> unit</td>
				<td colspan="3"></td>
			</tr>
		</tfoot>
		<?php endif; ?>
	</table>
	</div>

	<div class="ttd">
		<div>
			Bangkalan, <?= tanggal_indo(date('Y-m-d')) ?><br>
			Pengelola Laboratorium
			<div class="garis">( ................................ )</div>
		</div>
	</div>
</div>

</body>
</html>
