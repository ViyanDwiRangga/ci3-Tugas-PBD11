<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Profil
 *
 * Menampilkan profil mahasiswa menggunakan komponen Card, Grid,
 * Form, dan Button Bootstrap.
 */
class Profil extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		require_login(); // halaman terlindungi
	}

	public function index()
	{
		// Simulasi proses simpan profil (tanpa database).
		if ($this->input->method() === 'post')
		{
			$this->session->set_flashdata(
				'success',
				'Perubahan profil berhasil divalidasi. Mode demo: data belum disimpan ke database.'
			);

			redirect('profil');
		}

		$data = array(
			'title'       => 'Profil Mahasiswa',
			'active_menu' => 'profil',
			'profil'      => array(
				'nim'      => '20230001',
				'nama'     => 'Andi Saputra',
				'prodi'    => 'Teknik Informatika',
				'email'    => 'andi.saputra@example.com',
				'telepon'  => '0812-3456-7890',
				'angkatan' => '2023',
				'semester' => 'Genap 2025/2026',
				'status'   => 'Aktif',
				'alamat'   => 'Jl. Pendidikan No. 10, Kota Bandung',
			),
		);

		$this->load->view('templates/header', $data);
		$this->load->view('templates/navbar', $data);
		$this->load->view('templates/sidebar', $data);
		$this->load->view('profil/index', $data);
		$this->load->view('templates/footer', $data);
		$this->load->view('templates/scripts', $data);
	}
}
