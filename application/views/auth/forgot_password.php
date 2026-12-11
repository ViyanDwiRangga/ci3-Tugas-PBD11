<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('templates/auth_header', array('title' => 'Lupa Password', 'heading' => 'Lupa Password', 'subheading' => 'Masukkan email akun Anda untuk membuat link reset'));
?>
<?php if ($this->session->flashdata('reset_link')): ?>
	<?php $link = $this->session->flashdata('reset_link'); ?>
	<div class="alert alert-info" role="alert">
		<p class="mb-2 small">Mode praktikum (email tidak dikirim). Link reset berlaku 1 jam:</p>
		<a href="<?= html_escape($link); ?>" class="small text-break"><?= html_escape($link); ?></a>
	</div>
<?php endif; ?>
<?= form_open('forgot-password', array('novalidate' => 'novalidate')); ?>
	<div class="mb-3">
		<label for="email" class="form-label">Email</label>
		<input type="email" id="email" name="email" class="form-control" value="<?= set_value('email'); ?>" required autofocus>
	</div>
	<button type="submit" class="btn btn-primary w-100">Buat Link Reset</button>
<?= form_close(); ?>
<p class="mt-3 mb-0 small text-center"><a href="<?= site_url('login'); ?>">Kembali ke login</a></p>
<?php $this->load->view('templates/auth_footer'); ?>
