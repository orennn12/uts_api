<?php

require_once('config.php');

class PelangganORM extends Model {
    public static $_table = 'pelanggan';
    public static $_id_column = 'id_pelanggan';

    public static $columns = [
        'id_pelanggan',
        'nama',
        'email',
        'alamat',
        'telepon'
    ];
}