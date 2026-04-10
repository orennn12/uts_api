<?php

require_once('./orm/PelangganORM.php');

if (isset($_POST['simpan'])) {

    $pelanggan = PelangganORM::create();
    $post = (object) $_POST;

    $pelanggan->nama = $post->nama;
    $pelanggan->email = $post->email;   
    $pelanggan->alamat = $post->alamat;
    $pelanggan->telepon = $post->telepon;

     if ($pelanggan->save()) {
        echo "<script>alert('Data berhasil disimpan'); window.location.href='?page=pelanggan';</script>";
    } else {
        echo "<script>alert('Data gagal disimpan'); window.location.href='?page=pelanggan';</script>";
    }
}

?>

<!-- [ Main Content ] start -->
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
                                        <h5>Tambah Data Pelanggan (via API)</h5>
                                    </div>
                                    <div class="card-body">
                                        
                                        <div id="pesan-status" style="display: none;" class="alert"></div>

                                        <form id="form-tambah-pelanggan">
                                            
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

                                            <button type="submit" class="btn btn-primary" id="btn-submit">Simpan Data</button>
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
    const formTambah = document.getElementById('form-tambah-pelanggan');
    const pesanStatus = document.getElementById('pesan-status');
    const btnSubmit = document.getElementById('btn-submit');

    formTambah.addEventListener('submit', async function(e) {
        e.preventDefault();

        btnSubmit.disabled = true;
        btnSubmit.innerText = 'Menyimpan...';

        // Hanya mengambil 4 data utama
        const dataBaru = {
            nama: document.getElementById('nama').value,
            email: document.getElementById('email').value,
            telepon: document.getElementById('telepon').value,
            alamat: document.getElementById('alamat').value
        };

        try {
            const response = await fetch('http://localhost/rest-api/pelanggan.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(dataBaru) 
            });

            const result = await response.json();

            if (result[0] && result[0].status === 'berhasil') {
                alert('Pelanggan berhasil ditambahkan!');
                window.location.href = '?page=pelanggan'; 
            } else {
                pesanStatus.style.display = 'block';
                pesanStatus.className = 'alert alert-danger';
                // Menampilkan pesan error asli dari MySQL jika ada
                pesanStatus.innerText = 'Gagal menyimpan data: ' + (result[0].pesan || 'Kesalahan tidak diketahui');
                btnSubmit.disabled = false;
                btnSubmit.innerText = 'Simpan Data';
            }

        } catch (error) {
            console.error('Error:', error);
            pesanStatus.style.display = 'block';
            pesanStatus.className = 'alert alert-danger';
            pesanStatus.innerText = 'Terjadi kesalahan saat menghubungi API.';
            btnSubmit.disabled = false;
            btnSubmit.innerText = 'Simpan Data';
        }
    });
</script>