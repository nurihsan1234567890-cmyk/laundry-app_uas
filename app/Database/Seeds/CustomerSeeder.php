<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name'       => 'Budi Santoso',
                'phone'      => '081234567890',
                'address'    => 'Jl. Merdeka No. 123',
                'email'      => 'budi@email.com',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Siti Nurhaliza',
                'phone'      => '081234567891',
                'address'    => 'Jl. Sudirman No. 456',
                'email'      => 'siti@email.com',
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name'       => 'Ahmad Rizki',
                'phone'      => '081234567892',
                'address'    => 'Jl. Gatot Subroto No. 789',
                'email'      => 'ahmad@email.com',
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('customers')->insertBatch($data);
    }
}