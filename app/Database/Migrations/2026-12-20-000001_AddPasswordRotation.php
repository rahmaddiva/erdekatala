<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPasswordRotation extends Migration
{
    public function up()
    {
        // Kapan sandi terakhir diubah → dasar hitung kedaluwarsa rotasi.
        $this->forge->addColumn('users', [
            'password_changed_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'password'],
        ]);

        // Setelan aplikasi kunci-nilai (mis. password_max_age_days).
        $this->forge->addField([
            'key'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'value'      => ['type' => 'TEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('key', true);
        $this->forge->createTable('settings', true);

        // Sandi lama dianggap dibuat sekarang supaya semua user diingatkan
        // mengganti sandi pada siklus pertama, bukan langsung terkunci.
        $this->db->query('UPDATE ' . $this->db->prefixTable('users') . ' SET password_changed_at = NOW()');

        $this->db->table('settings')->insert([
            'key'        => 'password_max_age_days',
            'value'      => '90',
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('settings', true);
        $this->forge->dropColumn('users', 'password_changed_at');
    }
}
