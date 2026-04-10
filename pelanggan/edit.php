<?php

require_once('./orm/PelangganORM.php');

// Ambil ID
$id = $_GET['id_pelanggan'] ?? null;

if (!$id) {
    die('<div class="pcoded-main-container"><div class="pcoded-content">ID tidak ditemukan</div></div>');
}

$pelanggan = PelangganORM::find_one($id);

if (!$pelanggan) {
    die('<div class="pcoded-main-container"><div class="pcoded-content">Data tidak ditemukan</div></div>');
}

// PROSES UPDATE
if (isset($_POST['Perbaharui'])) {
    $id_post = $_POST['id_pelanggan'] ?? null;
    $pelanggan_update = PelangganORM::find_one($id_post);

    if (!$pelanggan_update) {
        echo "<script>alert('Data tidak ditemukan saat update');</script>";
        exit;
    }

    $pelanggan_update->set('nama', $_POST['nama']);
    $pelanggan_update->set('email', $_POST['email']);
    $pelanggan_update->set('alamat', $_POST['alamat']);
    $pelanggan_update->set('telepon', $_POST['telepon']);

    if ($pelanggan_update->save()) {
        echo "<script>alert('Berhasil diupdate'); window.location.href='?page=pelanggan';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal update');</script>";
    }
}
?>

<div class="pcoded-main-container">
    <div class="pcoded-wrapper">
        <div class="pcoded-content">
            <div class="pcoded-inner-content">
                <div class="main-body">
                    <div class="page-wrapper">

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>Edit Data Pelanggan (via API)</h5>
                                    </div>
                                    <div class="card-body">
                                        
                                        <div id="pesan-status" class="alert alert-info" style="display: none;"></div>

                                        <form id="form-edit-pelanggan" style="display: none;">
                                            <input type="hidden" id="id_pelanggan">

                                            <div class="form-group mb-3">
                                                <label>Nama</label>
                                                <input type="text" class="form-control" id="nama" required>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label>Email</label>
                                                <input type="email" class="form-control" id="email" required>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label>Telepon</label>
                                                <input type="text" class="form-control" id="telepon" required>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label>Alamat</label>
                                                <textarea class="form-control" id="alamat" rows="3" required></textarea>
                                            </div>

                                            <button type="submit" class="btn btn-primary" id="btn-submit">Update Data</button>
                                            <a href="?page=pelanggan" class="btn btn-secondary">Batal</a>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // 1. Ambil ID Pelanggan dari URL
    const urlParams = new URLSearchParams(window.location.search);
    const idPelanggan = urlParams.get('id_pelanggan');

    const pesanStatus = document.getElementById('pesan-status');
    const formEdit = document.getElementById('form-edit-pelanggan');

    // Fungsi untuk memuat data pelanggan ke dalam form
    async function loadDataForEdit() {
        if (!idPelanggan) {
            tampilkanPesan('ID Pelanggan tidak ditemukan di URL.', 'danger');
            return;
        }

        tampilkanPesan('Memuat data dari server...', 'info');

        try {
            // Panggil API (Metode GET default)
            const response = await fetch('http://localhost/rest-api/pelanggan.php');
            const data = await response.json();

            // Cari pelanggan yang ID-nya cocok dengan di URL
            const pelanggan = data.find(p => p.id_pelanggan === idPelanggan || p.id === idPelanggan);

            if (pelanggan) {
                // Isi form dengan data yang ditemukan
                document.getElementById('id_pelanggan').value = pelanggan.id_pelanggan;
                document.getElementById('nama').value = pelanggan.nama;
                document.getElementById('email').value = pelanggan.email;
                document.getElementById('telepon').value = pelanggan.telepon;
                document.getElementById('alamat').value = pelanggan.alamat;

                // Sembunyikan pesan, tampilkan form
                pesanStatus.style.display = 'none';
                formEdit.style.display = 'block';
            } else {
                tampilkanPesan('Data pelanggan tidak ditemukan.', 'danger');
            }

        } catch (error) {
            console.error('Error:', error);
            tampilkanPesan('Gagal terhubung ke API.', 'danger');
        }
    }

    // 2. Fungsi untuk mengirim data update (PUT)
    formEdit.addEventListener('submit', async function(e) {
        e.preventDefault(); // Mencegah halaman reload saat form disubmit

        const btnSubmit = document.getElementById('btn-submit');
        btnSubmit.disabled = true;
        btnSubmit.innerText = 'Menyimpan...';

        // Kumpulkan data dari form
        const dataUpdate = {
            id_pelanggan: document.getElementById('id_pelanggan').value,
            nama: document.getElementById('nama').value,
            email: document.getElementById('email').value,
            telepon: document.getElementById('telepon').value,
            alamat: document.getElementById('alamat').value
        };

        try {
            // Kirim ke API menggunakan metode PUT
            const response = await fetch('http://localhost/rest-api/pelanggan.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataUpdate)
            });

            const result = await response.json();

            // Sesuai dengan format response API yang Anda buat: [{status: 'berhasil'}]
            if (result[0] && result[0].status === 'berhasil') {
                alert('Data pelanggan berhasil diupdate!');
                window.location.href = '?page=pelanggan'; // Kembali ke halaman tabel
            } else {
                alert('Gagal mengupdate data di database.');
                btnSubmit.disabled = false;
                btnSubmit.innerText = 'Update Data';
            }

        } catch (error) {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghubungi API.');
            btnSubmit.disabled = false;
            btnSubmit.innerText = 'Update Data';
        }
    });

    // Fungsi utilitas untuk menampilkan pesan UI
    function tampilkanPesan(teks, tipe) {
        pesanStatus.style.display = 'block';
        pesanStatus.className = `alert alert-${tipe}`;
        pesanStatus.innerText = teks;
    }

    // Jalankan load data saat halaman siap
    document.addEventListener("DOMContentLoaded", loadDataForEdit);
</script>