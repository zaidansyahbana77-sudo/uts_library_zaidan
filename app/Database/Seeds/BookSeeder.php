<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title'     => 'Pemrograman Web CI4',
                'author'    => 'Zidan',
                'publisher' => 'UTMJ Press',
                'year'      => '2024'
            ],
            [
                'title'     => 'Database Dasar',
                'author'    => 'Farhan',
                'publisher' => 'Informatika',
                'year'      => '2023'
            ],
        ];
        $this->db->table('books')->insertBatch($data);
    }
}
