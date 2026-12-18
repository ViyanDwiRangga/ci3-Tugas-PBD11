<?php
defined('BASEPATH') OR exit('No direct script access allowed');
?>
<main class="app-main">
	<div class="container-fluid px-3 px-lg-4 py-4">

		<!-- Judul halaman -->
		<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
			<div>
				<h1 class="h3 fw-bold mb-1">Cari &amp; Update Mahasiswa</h1>
				<p class="text-secondary mb-0">Cari data berdasarkan ID, ubah, lalu simpan tanpa reload halaman (AJAX + JSON).</p>
			</div>
			<a href="<?= site_url('mahasiswa'); ?>" class="btn btn-outline-secondary d-inline-flex align-items-center gap-2">
				<i class="bi bi-arrow-left"></i> Kembali ke Data Mahasiswa
			</a>
		</div>

		<!-- Breadcrumb -->
		<nav aria-label="breadcrumb" class="mt-3">
			<ol class="breadcrumb">
				<li class="breadcrumb-item"><a href="<?= site_url('dashboard'); ?>">Dashboard</a></li>
				<li class="breadcrumb-item"><a href="<?= site_url('mahasiswa'); ?>">Data Mahasiswa</a></li>
				<li class="breadcrumb-item active" aria-current="page">Cari &amp; Update</li>
			</ol>
		</nav>

		<div class="row g-3 mt-1">
			<div class="col-lg-8">

				<!-- Form pencarian -->
				<div class="card mb-3">
					<div class="card-header py-3">
						<h2 class="h6 fw-bold mb-0">1. Cari Mahasiswa</h2>
					</div>
					<div class="card-body p-3 p-lg-4">
						<label for="cari_id" class="form-label">ID Mahasiswa</label>
						<div class="input-group">
							<span class="input-group-text bg-white"><i class="bi bi-hash"></i></span>
							<input type="text" class="form-control" id="cari_id"
								placeholder="Masukkan ID mahasiswa" inputmode="numeric" autocomplete="off">
							<button type="button" class="btn btn-primary" id="btn_cari">
								<i class="bi bi-search me-1"></i> Cari
							</button>
						</div>
					</div>
				</div>

				<!-- Form update -->
				<div class="card">
					<div class="card-header py-3">
						<h2 class="h6 fw-bold mb-0">2. Update Data</h2>
					</div>
					<div class="card-body p-3 p-lg-4">

						<!-- Area informasi: hasil pencarian / pesan kesalahan -->
						<div id="info_mahasiswa" class="small mb-3" role="status" aria-live="polite"></div>

						<input type="hidden" id="id">

						<div class="row g-3">
							<div class="col-md-6">
								<label for="nim" class="form-label">NIM</label>
								<input type="text" class="form-control" id="nim" maxlength="20" autocomplete="off">
							</div>
							<div class="col-md-6">
								<label for="nama" class="form-label">Nama</label>
								<input type="text" class="form-control" id="nama" maxlength="100" autocomplete="off">
							</div>
							<div class="col-12">
								<label for="email" class="form-label">Email</label>
								<input type="text" class="form-control" id="email" maxlength="100" autocomplete="off">
							</div>
						</div>

						<hr class="my-4">

						<div class="d-flex justify-content-end">
							<button type="button" class="btn btn-primary" id="btn_simpan">
								<i class="bi bi-check-lg me-1"></i> Simpan Perubahan
							</button>
						</div>
					</div>
				</div>

			</div>
		</div>

	</div>
</main>

<!-- jQuery lokal di folder assets -->
<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>

<script>
$(document).ready(function () {

	// CSRF: aplikasi ini mengaktifkan csrf_protection, jadi setiap POST
	// AJAX wajib membawa token. Token diperbarui dari respons server.
	var csrfName = '<?= $this->security->get_csrf_token_name(); ?>';
	var csrfHash = '<?= $this->security->get_csrf_hash(); ?>';

	// Menampilkan pesan pada #info_mahasiswa (type: success | danger | secondary).
	function tampilPesan(teks, type) {
		$('#info_mahasiswa')
			.attr('class', 'small mb-3 text-' + (type || 'secondary'))
			.text(teks);
	}

	function kosongkanForm() {
		$('#id, #nim, #nama, #email').val('');
	}

	// ----------------------------------------------------------------
	// Cari data: AJAX GET -> JSON -> isi form
	// ----------------------------------------------------------------
	$('#btn_cari').click(function () {
		var id = $.trim($('#cari_id').val());

		// 1. ID tidak valid: dicek sebelum request dikirim
		if (id === '' || isNaN(id)) {
			alert('ID harus berupa angka');
			return;
		}

		$.ajax({
			url: '<?= site_url('mahasiswa/get_mahasiswa'); ?>/' + encodeURIComponent(id),
			method: 'GET',
			dataType: 'json',
			success: function (data) {
				// 2. Data tidak ditemukan: respons berisi properti error
				if (!data || data.error) {
					kosongkanForm();
					tampilPesan('Data tidak ditemukan', 'danger');
					return;
				}

				$('#id').val(data.id);
				$('#nim').val(data.nim);
				$('#nama').val(data.nama);
				$('#email').val(data.email);
				tampilPesan('Data ditemukan: ' + data.nama, 'secondary');
			},
			// 3. Kesalahan request: server mati, URL salah, respons bukan JSON
			error: function () {
				alert('Terjadi kesalahan request');
			}
		});
	});

	// ----------------------------------------------------------------
	// Simpan perubahan: AJAX POST -> JSON -> pesan status
	// ----------------------------------------------------------------
	$('#btn_simpan').click(function () {
		if ($('#id').val() === '') {
			tampilPesan('Cari data mahasiswa terlebih dahulu.', 'danger');
			return;
		}

		var payload = {
			id: $('#id').val(),
			nim: $('#nim').val(),
			nama: $('#nama').val(),
			email: $('#email').val()
		};
		payload[csrfName] = csrfHash;

		$.ajax({
			url: '<?= site_url('mahasiswa/update'); ?>',
			method: 'POST',
			dataType: 'json',
			data: payload,
			success: function (res) {
				if (res.csrf_hash) {
					csrfHash = res.csrf_hash;
				}
				tampilPesan(res.pesan, res.status ? 'success' : 'danger');
			},
			error: function () {
				tampilPesan('Request gagal. Muat ulang halaman lalu coba lagi.', 'danger');
			}
		});
	});

	// Tekan Enter pada kolom ID = klik Cari
	$('#cari_id').keypress(function (e) {
		if (e.which === 13) {
			$('#btn_cari').click();
		}
	});
});
</script>
