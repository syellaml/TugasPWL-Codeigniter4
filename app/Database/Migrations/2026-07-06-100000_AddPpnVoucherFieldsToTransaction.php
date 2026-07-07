<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPpnVoucherFieldsToTransaction extends Migration
{
    public function up()
    {
        $fields = [
            'ppn' => [
                'type'       => 'DOUBLE',
                'null'       => true,
                'default'    => 0,
                'after'      => 'ongkir',
            ],
            'biaya_admin' => [
                'type'       => 'DOUBLE',
                'null'       => true,
                'default'    => 0,
                'after'      => 'ppn',
            ],
            'diskon_voucher' => [
                'type'       => 'DOUBLE',
                'null'       => true,
                'default'    => 0,
                'after'      => 'biaya_admin',
            ],
            'voucher_code' => [
                'type'       => 'VARCHAR',
                'constraint' => 50,
                'null'       => true,
                'after'      => 'diskon_voucher',
            ],
        ];

        // Cuma tambahin kolom kalau belum ada, biar aman dijalankan
        // di database yang kolomnya udah pernah ditambah manual.
        $forge = $this->forge;
        $db    = $this->db;

        foreach ($fields as $name => $definition) {
            if (! $db->fieldExists($name, 'transaction')) {
                $forge->addColumn('transaction', [$name => $definition]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropColumn('transaction', ['ppn', 'biaya_admin', 'diskon_voucher', 'voucher_code']);
    }
}
