<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * CONTROLLER: Home
 * -------------------------------------------------------------
 * Halaman utama RINJANI: identitas aplikasi + ringkasan data
 * inventaris yang diambil langsung dari database.
 */
class Home extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Inventaris_model');
	}

	public function index()
	{
		$data = array(
			'judul'   => 'Beranda',
			'menu'    => 'home',
			'stat'    => $this->Inventaris_model->statistik(),
			'rekap'   => $this->Inventaris_model->rekap_kategori(),
			'terbaru' => $this->Inventaris_model->terbaru(4),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('home/index', $data);
		$this->load->view('templates/footer', $data);
	}
}
