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
                                        <h5>Edit Data Pelanggan</h5>
                                    </div>
                                    <div class="card-body">
                                        
                                        <form method="POST" action="?page=pelanggan/edit&id_pelanggan=<?= $pelanggan->id_pelanggan ?>">
                                            <input type="hidden" name="id_pelanggan" value="<?= $pelanggan->id_pelanggan ?>">

                                            <div class="form-group mb-3">
                                                <label>Nama</label>
                                                <input type="text" class="form-control" name="nama" value="<?= $pelanggan->nama ?>" required>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label>Email</label>
                                                <input type="email" class="form-control" name="email" value="<?= $pelanggan->email ?>" required>
                                            </div>
                                            
                                            <div class="form-group mb-3">
                                                <label>Telepon</label>
                                                <input type="text" class="form-control" name="telepon" value="<?= $pelanggan->telepon ?>" required>
                                            </div>

                                            <div class="form-group mb-4">
                                                <label>Alamat</label>
                                                <textarea class="form-control" name="alamat" rows="3" required><?= $pelanggan->alamat ?></textarea>
                                            </div>

                                            <button type="submit" name="Perbaharui" class="btn btn-primary">Update Data</button>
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