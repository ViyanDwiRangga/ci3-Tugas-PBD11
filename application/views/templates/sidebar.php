<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$active = isset($active_menu) ? $active_menu : 'dashboard';
?>
<!-- Sidebar: offcanvas-lg agar otomatis menjadi offcanvas di mobile dan tetap tampil di desktop -->
<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
	<div class="offcanvas-header d-lg-none">
		<h5 class="offcanvas-title d-flex align-items-center gap-2" id="sidebarMenuLabel">
			<i class="bi bi-mortarboard-fill"></i> Menu
		</h5>
		<button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"
			data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
	</div>

	<div class="offcanvas-body sidebar-body p-0">
		<div class="sidebar-heading px-3 pt-3 pb-2">Menu Utama</div>

		<ul class="nav flex-column sidebar-nav px-2">
			<li class="nav-item">
				<a class="nav-link <?= $active === 'dashboard' ? 'active' : ''; ?>" href="<?= site_url('dashboard'); ?>">
					<i class="bi bi-speedometer2"></i>
					<span>Dashboard</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link <?= $active === 'mahasiswa' ? 'active' : ''; ?>" href="<?= site_url('mahasiswa'); ?>">
					<i class="bi bi-people"></i>
					<span>Data Mahasiswa</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link <?= $active === 'mahasiswa-form' ? 'active' : ''; ?>" href="<?= site_url('mahasiswa/tambah'); ?>">
					<i class="bi bi-person-plus"></i>
					<span>Tambah Mahasiswa</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link <?= $active === 'mahasiswa-cari' ? 'active' : ''; ?>" href="<?= site_url('mahasiswa/cari'); ?>">
					<i class="bi bi-search"></i>
					<span>Cari &amp; Update</span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link <?= $active === 'profil' ? 'active' : ''; ?>" href="<?= site_url('profil'); ?>">
					<i class="bi bi-person-circle"></i>
					<span>Profil</span>
				</a>
			</li>
		</ul>

		<div class="sidebar-heading px-3 pt-4 pb-2">Referensi</div>
		<ul class="nav flex-column sidebar-nav px-2">
			<li class="nav-item">
				<a class="nav-link" href="https://getbootstrap.com/docs/5.3/getting-started/introduction/" target="_blank" rel="noopener">
					<i class="bi bi-bootstrap"></i>
					<span>Dokumentasi Bootstrap</span>
					<i class="bi bi-box-arrow-up-right ms-auto small"></i>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" href="https://codeigniter.com/userguide3/" target="_blank" rel="noopener">
					<i class="bi bi-file-code"></i>
					<span>Dokumentasi CodeIgniter 3</span>
					<i class="bi bi-box-arrow-up-right ms-auto small"></i>
				</a>
			</li>
		</ul>

		<div class="sidebar-footer mx-3 mt-auto mb-3">
			<span class="badge text-bg-light mb-2">Pertemuan 11</span>
			<p class="small mb-0 text-white-50">
				Integrasi Bootstrap dengan CodeIgniter 3.
			</p>
		</div>
	</div>
</aside>
