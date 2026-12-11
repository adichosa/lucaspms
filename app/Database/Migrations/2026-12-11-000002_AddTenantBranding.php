<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTenantBranding extends Migration
{
    public function up()
    {
        foreach (['logo_path', 'letterhead_path'] as $field) {
            if (!$this->db->fieldExists($field, 'tenants')) {
                $this->forge->addColumn('tenants', [
                    $field => [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'default'    => null,
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        foreach (['letterhead_path', 'logo_path'] as $field) {
            if ($this->db->fieldExists($field, 'tenants')) {
                $this->forge->dropColumn('tenants', $field);
            }
        }
    }
}
