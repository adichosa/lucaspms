<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTenantSubscriptions extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('subscription_plan', 'tenants')) {
            $this->forge->addColumn('tenants', [
                'subscription_plan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 80,
                    'default'    => 'Legacy',
                ],
                'subscription_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'active',
                ],
                'subscription_expires_at' => [
                    'type' => 'DATE',
                    'null' => true,
                    'default' => null,
                ],
            ]);
        }
    }

    public function down()
    {
        foreach (['subscription_expires_at', 'subscription_status', 'subscription_plan'] as $field) {
            if ($this->db->fieldExists($field, 'tenants')) {
                $this->forge->dropColumn('tenants', $field);
            }
        }
    }
}
