<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dashboard (halaman terlindungi).
 * Nama & email diambil dari SESSION, bukan dari input manual.
 */
class Dashboard extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper(array('auth', 'status'));
		require_login(); // belum login -> redirect ke /login
		$this->load->model('mahasiswa_model');
	}

	public function index()
	{
		$total = $this->mahasiswa_model->count_all();

		$data = array(
			'title'             => 'Dashboard',
			'active_menu'       => 'dashboard',
			'nama'              => $this->session->userdata('user_name'),
			'email'             => $this->session->userdata('user_email'),
			'total_mahasiswa'   => $total,
			'total_aktif'       => $this->mahasiswa_model->count_by_status('Aktif'),
			'total_cuti'        => $this->mahasiswa_model->count_by_status('Cuti'),
			'total_lulus'       => $this->mahasiswa_model->count_by_status('Lulus'),
			'mahasiswa_terbaru' => $this->mahasiswa_model->get_latest(5),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('dashboard/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}
