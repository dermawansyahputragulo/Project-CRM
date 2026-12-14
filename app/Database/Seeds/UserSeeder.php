<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $now  = date('Y-m-d H:i:s');
        $data = [
            [
                'nama'          => 'Derr Moriarty.',
                'username'      => 'derr_moriarty',
                'email'         => 'mawangulo133@gmail.com',
                'password'      => password_hash('gulo133', PASSWORD_BCRYPT),
                'aktif'         => 'Y',
                'role'          => 'admin',
                'no_hp'         => '081234567890',
                'alamat'        => 'Jl. Merdeka No. 10, Jakarta',
                'poin'          => 0,
                'tier'          => 'Bronze',
                'total_belanja' => 0,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
            [
                'nama'          => 'Wyzz Moriarty.',
                'username'      => 'wyzz_moriarty',
                'email'         => 'wantzy133@gmail.com',
                'password'      => password_hash('wyzz133', PASSWORD_BCRYPT),
                'aktif'         => 'Y',
                'role'          => 'member',
                'no_hp'         => '085678901234',
                'alamat'        => 'Jl. Kenangan No. 24, Bandung',
                'poin'          => 1500,
                'tier'          => 'Silver',
                'total_belanja' => 750000,
                'created_at'    => $now,
                'updated_at'    => $now,
            ],
        ];

        foreach ($data as $row) {
            $exists = $this->db->table('users')->where('username', $row['username'])->get()->getRowArray();
            if ($exists) {
                $this->db->table('users')->where('id', $exists['id'])->update($row);
            } else {
                $this->db->table('users')->insert($row);
            }
        }
    }
}

