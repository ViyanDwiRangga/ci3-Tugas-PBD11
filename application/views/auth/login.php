<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/auth_header', array('title' => 'Login', 'heading' => 'Masuk ke Akun', 'subheading' => 'Student Management Dashboard'));
?>
<?= form_open('login', array('novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" class="form-control" value="<?= set_value('email'); ?>" required autofocus>
	</div>
	<div class="mb-3">
		<label for="password" class="form-label">Password</label>
		<input type="password" id="password" name="password" class="form-control" required>
	</div>
	<button type="submit" class="btn btn-primary w-100">Masuk</button>
<?= form_close(); ?>
<div class="d-flex justify-content-between mt-3 small">
	<a href="<?= site_url('forgot-password'); ?>">Lupa password?</a>
	<a href="<?= site_url('register'); ?>">Belum punya akun? Daftar</a>
</div>
<?php $this->load->view('templates/auth_footer'); ?>
