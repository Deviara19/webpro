<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama dengan ID yang sama agar tidak terjadi duplicate primary key
        $this->db->table('tbl_admin')->whereIn('id_admin', ['ADM001', 'ADM002'])->delete();

        $data = [
            [
                'id_admin'        => 'ADM001',
                'nama_admin'      => 'Developer',
                'username_admin'  => 'Developer',
                'password_admin'  => password_hash('developer', PASSWORD_DEFAULT),
                'akses_level'     => '1',
                'is_delete_admin' => '0',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
            [
                'id_admin'        => 'ADM002',
                'nama_admin'      => 'Administrator',
                'username_admin'  => 'admin',
                'password_admin'  => password_hash('admin123', PASSWORD_DEFAULT),
                'akses_level'     => '1',
                'is_delete_admin' => '0',
                'created_at'      => date('Y-m-d H:i:s'),
                'updated_at'      => date('Y-m-d H:i:s'),
            ],
        ];

        // Insert batch ke tabel tbl_admin
        $this->db->table('tbl_admin')->insertBatch($data);
    }
}
