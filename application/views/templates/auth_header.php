<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<!doctype html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape(isset($title) ? $title : 'Autentikasi'); ?> &middot; Student Management</title>
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap/css/bootstrap.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/bootstrap-icons/bootstrap-icons.min.css'); ?>">
	<link rel="stylesheet" href="<?= base_url('assets/css/custom.css'); ?>">
	<style>
		.auth-wrap { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1.5rem; }
		.auth-card { width: 100%; max-width: 440px; border: 0; box-shadow: 0 .5rem 1.5rem rgba(11,31,58,.12); }
		.auth-brand { color: var(--sms-navy); }
	</style>
</head>
<body>
<div class="auth-wrap">
	<div class="card auth-card">
		<div class="card-body p-4 p-md-5">
			<div class="text-center mb-4">
				<span class="brand-mark mx-auto mb-2"><i class="bi bi-mortarboard-fill"></i></span>
				<h1 class="h4 fw-bold auth-brand mb-1"><?= html_escape($heading); ?></h1>
				<?php if (!empty($subheading)): ?>
					<p class="text-secondary small mb-0"><?= html_escape($subheading); ?></p>
				<?php endif; ?>
			</div>

			<?php // Semua umpan balik ditampilkan lewat flashdata ?>
			<?php if ($this->session->flashdata('success')): ?>
				<div class="alert alert-success" role="alert"><?= html_escape($this->session->flashdata('success')); ?></div>
			<?php endif; ?>
			<?php if ($this->session->flashdata('error')): ?>
				<div class="alert alert-danger" role="alert"><?= html_escape($this->session->flashdata('error')); ?></div>
			<?php endif; ?>
			<?php if (validation_errors()): ?>
				<div class="alert alert-danger" role="alert">
					<ul class="mb-0 ps-3"><?= str_replace(array('<p>', '</p>'), array('<li>', '</li>'), validation_errors()); ?></ul>
				</div>
			<?php endif; ?>
