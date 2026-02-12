<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'thumbnail' => 'thumbnail/1770806173_999a8af08dcff47edada.jpg',
                'nama_produk' => 'Iphone 13 Pro',
                'kategori'    => 'Iphone',
                'harga'       => 12000000,
            ],
            [
                'thumbnail' => 'thumbnail/1770806185_340fbcea0d5dffa4a663.webp',
                'nama_produk' => 'Samsung Z Flip',
                'kategori'    => 'Samsung',
                'harga'       => 20000000,
            ],
            [
                'thumbnail' => 'thumbnail/1770806202_e275512aa5abff11997c.jpeg',
                'nama_produk' => 'Xiaomi Redmi Note 11 Pro',
                'kategori'    => 'Xiaomi',
                'harga'       => 3200000,
            ],
        ];

        $this->db->table('produk')->insertBatch($data);
    }
}
