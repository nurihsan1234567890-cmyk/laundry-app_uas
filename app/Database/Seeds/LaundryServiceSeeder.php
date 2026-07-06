<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LaundryServiceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'        => 'Cuci Komplit',
                'description' => 'Cuci, kering, dan setrika',
                'price'       => 7000,
                'unit'        => 'kg',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Cuci Kering',
                'description' => 'Cuci dan kering saja',
                'price'       => 5000,
                'unit'        => 'kg',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Setrika Saja',
                'description' => 'Layanan setrika pakaian',
                'price'       => 5000,
                'unit'        => 'kg',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Cuci Selimut',
                'description' => 'Cuci selimut tebal',
                'price'       => 15000,
                'unit'        => 'pcs',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
            [
                'name'        => 'Cuci Karpet',
                'description' => 'Cuci karpet berbagai ukuran',
                'price'       => 25000,
                'unit'        => 'pcs',
                'created_at'  => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('laundry_services')->insertBatch($data);
    }
}