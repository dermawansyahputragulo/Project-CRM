<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddCrmFieldsToUsersTable extends Migration
{
    public function up()
    {
        $fields = [
            'role' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'member'],
                'default'    => 'member',
                'after'      => 'aktif',
            ],
            'no_hp' => [
                'type'       => 'VARCHAR',
                'constraint' => '20',
                'null'       => true,
                'after'      => 'role',
            ],
            'alamat' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'no_hp',
            ],
            'poin' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'alamat',
            ],
            'tier' => [
                'type'       => 'ENUM',
                'constraint' => ['Bronze', 'Silver', 'Gold', 'Platinum'],
                'default'    => 'Bronze',
                'after'      => 'poin',
            ],
            'total_belanja' => [
                'type'    => 'BIGINT',
                'default' => 0,
                'after'   => 'tier',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ];

        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', [
            'role',
            'no_hp',
            'alamat',
            'poin',
            'tier',
            'total_belanja',
            'created_at',
            'updated_at',
        ]);
    }
}
