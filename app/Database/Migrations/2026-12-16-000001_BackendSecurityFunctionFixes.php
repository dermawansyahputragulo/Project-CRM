<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Fix backend/security/function hasil audit WBS 3:
 * - no_hp unik dan kombinasi nama+kategori menu unik (Kamus Data),
 * - mutasi point mereferensikan transaksi warung,
 * - wadah kritik & saran pelanggan.
 *
 * Data lama yang melanggar unik tidak membuat migrasi gagal:
 * no_hp duplikat dikosongkan (baris pertama dipertahankan) dan
 * nama menu duplikat diberi sufiks, agar index unik bisa dibuat.
 */
class BackendSecurityFunctionFixes extends Migration
{
    public function up()
    {
        $this->bersihkanNoHpDuplikat();
        $this->forge->addUniqueKey('no_hp', 'users_no_hp_unique');
        $this->forge->processIndexes('users');

        $this->bersihkanMenuDuplikat();
        $this->forge->addUniqueKey(['nama', 'kategori'], 'menu_nama_kategori_unique');
        $this->forge->processIndexes('menu');

        $this->forge->addColumn('riwayat_poin', [
            'transaksi_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'pesanan_id',
            ],
        ]);
        $this->forge->addForeignKey('transaksi_id', 'transaksi', 'id', 'CASCADE', 'SET NULL');
        $this->forge->processIndexes('riwayat_poin');

        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'user_id'       => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true],
            'subjek'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'pesan'         => ['type' => 'TEXT'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['baru', 'dibaca', 'ditanggapi'], 'default' => 'baru'],
            'balasan_admin' => ['type' => 'TEXT', 'null' => true],
            'created_at'    => ['type' => 'DATETIME', 'null' => true],
            'updated_at'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('kritik_saran');
    }

    public function down()
    {
        $this->forge->dropTable('kritik_saran', true);
        // FK harus dilepas dulu; nama constraint berbeda antar-driver/prefix.
        foreach ($this->db->getForeignKeyData('riwayat_poin') as $fk) {
            if (in_array('transaksi_id', (array) $fk->column_name, true)) {
                $this->forge->dropForeignKey('riwayat_poin', $fk->constraint_name);
            }
        }
        $this->forge->dropColumn('riwayat_poin', 'transaksi_id');
        $this->forge->dropKey('menu', 'menu_nama_kategori_unique', false);
        $this->forge->dropKey('users', 'users_no_hp_unique', false);
        $this->db->resetDataCache();
    }

    private function bersihkanNoHpDuplikat(): void
    {
        $rows = $this->db->table('users')->select('id, no_hp')->orderBy('id')->get()->getResultArray();
        $terlihat = [];
        foreach ($rows as $row) {
            $noHp = trim((string) ($row['no_hp'] ?? ''));
            if ($noHp === '') {
                if ($row['no_hp'] !== null) {
                    $this->db->table('users')->where('id', $row['id'])->update(['no_hp' => null]);
                }
                continue;
            }
            if (isset($terlihat[$noHp])) {
                $this->db->table('users')->where('id', $row['id'])->update(['no_hp' => null]);
            } else {
                $terlihat[$noHp] = true;
                if ($noHp !== $row['no_hp']) {
                    $this->db->table('users')->where('id', $row['id'])->update(['no_hp' => $noHp]);
                }
            }
        }
    }

    private function bersihkanMenuDuplikat(): void
    {
        $rows = $this->db->table('menu')->select('id, nama, kategori')->orderBy('id')->get()->getResultArray();
        $terlihat = [];
        foreach ($rows as $row) {
            $kunci = strtolower(trim($row['nama'])) . '|' . strtolower(trim($row['kategori']));
            if (!isset($terlihat[$kunci])) {
                $terlihat[$kunci] = 1;
                continue;
            }
            $terlihat[$kunci]++;
            $namaBaru = substr(trim($row['nama']), 0, 90) . ' (' . $terlihat[$kunci] . ')';
            $this->db->table('menu')->where('id', $row['id'])->update(['nama' => $namaBaru]);
            $terlihat[strtolower($namaBaru) . '|' . strtolower(trim($row['kategori']))] = 1;
        }
    }
}
