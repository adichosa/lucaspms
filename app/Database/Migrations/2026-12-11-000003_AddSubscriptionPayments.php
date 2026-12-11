<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddSubscriptionPayments extends Migration
{
    public function up()
    {
        $tenantFields = [
            'subscription_provider' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'default' => null],
            'provider_subscription_id' => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true, 'default' => null],
            'subscription_cancel_at_period_end' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ];
        foreach ($tenantFields as $field => $definition) {
            if (!$this->db->fieldExists($field, 'tenants')) {
                $this->forge->addColumn('tenants', [$field => $definition]);
            }
        }

        if (!$this->db->tableExists('subscription_payments')) {
            $this->forge->addField([
                'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'tenant_id' => ['type' => 'INT', 'unsigned' => true],
                'reference' => ['type' => 'VARCHAR', 'constraint' => 64],
                'provider' => ['type' => 'VARCHAR', 'constraint' => 20],
                'plan_key' => ['type' => 'VARCHAR', 'constraint' => 30],
                'billing_interval' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'monthly'],
                'amount_cents' => ['type' => 'INT', 'unsigned' => true],
                'currency' => ['type' => 'CHAR', 'constraint' => 3, 'default' => 'PHP'],
                'status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pending'],
                'provider_checkout_id' => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true, 'default' => null],
                'provider_subscription_id' => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true, 'default' => null],
                'provider_payment_id' => ['type' => 'VARCHAR', 'constraint' => 128, 'null' => true, 'default' => null],
                'period_end' => ['type' => 'DATE', 'null' => true, 'default' => null],
                'paid_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
                'created_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
                'updated_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey('reference', 'uq_subscription_payments_reference');
            $this->forge->addUniqueKey(['provider', 'provider_payment_id'], 'uq_subscription_payments_provider_payment');
            $this->forge->addKey(['tenant_id', 'created_at'], false, false, 'idx_subscription_payments_tenant_created');
            $this->forge->createTable('subscription_payments', true);
        }

        if (!$this->db->tableExists('subscription_payment_events')) {
            $this->forge->addField([
                'id' => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
                'provider' => ['type' => 'VARCHAR', 'constraint' => 20],
                'provider_event_id' => ['type' => 'VARCHAR', 'constraint' => 150],
                'event_type' => ['type' => 'VARCHAR', 'constraint' => 100],
                'payload_hash' => ['type' => 'CHAR', 'constraint' => 64],
                'processing_status' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'received'],
                'received_at' => ['type' => 'DATETIME'],
                'processed_at' => ['type' => 'DATETIME', 'null' => true, 'default' => null],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['provider', 'provider_event_id'], 'uq_subscription_payment_events_provider_event');
            $this->forge->createTable('subscription_payment_events', true);
        }
    }

    public function down()
    {
        $this->forge->dropTable('subscription_payment_events', true);
        $this->forge->dropTable('subscription_payments', true);
        foreach (['subscription_cancel_at_period_end', 'provider_subscription_id', 'subscription_provider'] as $field) {
            if ($this->db->fieldExists($field, 'tenants')) $this->forge->dropColumn('tenants', $field);
        }
    }
}
