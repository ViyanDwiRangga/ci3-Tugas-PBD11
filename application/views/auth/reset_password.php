<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/auth_header', array('title' => 'Reset Password', 'heading' => 'Reset Password', 'subheading' => 'Masukkan password baru Anda'));
?>
<?= form_open('reset-password/' . $token, array('novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="password" class="form-label">Password Baru</label>
		<input type="password" id="password" name="password" class="form-control" minlength="6" required autofocus>
		<div class="form-text">Minimal 6 karakter.</div>
	</div>
	<div class="mb-3">
		<label for="passconf" class="form-label">Konfirmasi Password</label>
		<input type="password" id="passconf" name="passconf" class="form-control" required>
	</div>
	<button type="submit" class="btn btn-primary w-100">Simpan Password</button>
<?= form_close(); ?>
<?php $this->load->view('templates/auth_footer'); ?>
