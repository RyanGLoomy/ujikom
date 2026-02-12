<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['thumbnail', 'nama_produk', 'kategori', 'harga'];
    protected $useTimestamps    = false;
}