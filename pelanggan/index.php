<?php

require_once('./orm/PelangganORM.php');

$listPelanggan = PelangganORM::find_many();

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
                                        <div style="flex: auto; justify-content: space-between; display: flex; align-items: center;">
                                            <h5>Data Pelanggan</h5>
                                            <a href="?page=pelanggan/tambah" class="btn btn-primary">Tambah Pelanggan</a>
                                        </div>
                                    </div>

                                    <div class="card-body table-border-style">
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Nama</th>
                                                        <th>Email</th>
                                                        <th>Telepon</th>
                                                        <th>Alamat</th>
                                                        <th>Aksi</th>
                                                    </tr>
                                                </thead>

                                                <tbody style="color: white;">
                                                    <?php if(count($listPelanggan) > 0): ?>
                                                        <?php $no = 1; foreach($listPelanggan as $pelanggan): ?>

                                                        <?php
                                                        // 🔥 FIX: ambil ID dengan aman
                                                        $id = $pelanggan->id ?? $pelanggan->id_pelanggan ?? null;
                                                        ?>

                                                        <tr>
                                                            <td><?= $no++; ?></td>
                                                            <td><?= $pelanggan->nama; ?></td>
                                                            <td><?= $pelanggan->email; ?></td>
                                                            <td><?= $pelanggan->telepon; ?></td>
                                                            <td><?= $pelanggan->alamat; ?></td>

                                                            <td>
                                                                <?php if($id): ?>
                                                                    <a href="?page=pelanggan/edit&id_pelanggan=<?= $id ?>" class="btn btn-sm btn-warning">Edit</a>
                                                                    <a href="?page=pelanggan/delete&id_pelanggan=<?= $id ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                                                                <?php else: ?>
                                                                    <span class="text-danger">ID tidak ada</span>
                                                                <?php endif; ?>
                                                            </td>
                                                        </tr>

                                                        <?php endforeach; ?>
                                                    <?php else: ?>
                                                        <tr>
                                                            <td colspan="6" class="text-center">Tidak ada data pelanggan</td>
                                                        </tr>
                                                    <?php endif; ?>
                                                </tbody>

                                            </table>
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
</div>