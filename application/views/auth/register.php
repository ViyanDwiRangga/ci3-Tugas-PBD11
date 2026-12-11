<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/auth_header', array('title' => 'Registrasi', 'heading' => 'Buat Akun Baru', 'subheading' => 'Isi data berikut untuk mendaftar'));
?>
<?= form_open('register', array('novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="name" class="form-label">Nama</label>
		<input type="text" id="name" name="name" class="form-control" value="<?= set_value('name'); ?>" required autofocus>
	</div>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" class="form-control" value="<?= set_value('email'); ?>" required>
	</div>
	<div class="mb-3">
		<label for="password" class="form-label">Password</label>
		<input type="password" id="password" name="password" class="form-control" minlength="6" required>
		<div class="form-text">Minimal 6 karakter.</div>
	</div>
	<div class="mb-3">
		<label for="passconf" class="form-label">Konfirmasi Password</label>
		<input type="password" id="passconf" name="passconf" class="form-control" required>
	</div>
	<button type="submit" class="btn btn-primary w-100">Daftar</button>
<?= form_close(); ?>
<p class="mt-3 mb-0 small text-center"><a href="<?= site_url('login'); ?>">Sudah punya akun? Login</a></p>
<?php $this->load->view('templates/auth_footer'); ?>
