<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Helper autentikasi berbasis session.
 */

if ( ! function_exists('require_login'))
{
	/**
	 * Dipanggil di constructor controller yang dilindungi.
	 * Jika belum login -> redirect ke /login.
	 * Header no-cache dikirim agar tombol Back browser setelah logout
	 * tidak menampilkan halaman terlindungi dari cache.
	 */
	function require_login()
	{
		$CI =& get_instance();

		$CI->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
		$CI->output->set_header('Pragma: no-cache');
		$CI->output->set_header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');

		if ( ! $CI->session->userdata('is_logged_in'))
		{
			redirect('login');
		}
	}
}

if ( ! function_exists('redirect_if_logged_in'))
{
	/** Untuk halaman tamu (login/register): jika sudah login -> dashboard. */
	function redirect_if_logged_in()
	{
		$CI =& get_instance();

		if ($CI->session->userdata('is_logged_in'))
		{
			redirect('dashboard');
		}
	}
}
