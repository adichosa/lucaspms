<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddTenantOwnership extends Migration
{
    private array $tenantTables = [
        // Master data
        'brands',
        'categories',
        'clients',
        'contractors',
        'equipment_operators',
        'equipments',
        'gas_stations',
        'items',
        'models',
        'products',
        'projects',
        'project_materials',
        'suppliers',
        'units',

        // Transactions
        'jo',
        'jo_detail',
        'labor',
        'labor_pakyawan',
        'labor_pakyawan_accomplishment',
        'labor_pakyawan_daily_allowance',
        'manual',
        'manual_detail',
        'misc_cost',
        'misc_cost_detail',
        'po',
        'po_detail',
        'rir',
        'rir_detail',
        'rir_dispense_fifo',
        'rs',
        'rs_detail',
        'stock_card_detail',
        'stock_cards',
        'wrs',
        'wrs_detail',

        // Configuration
        'settings',

        // Audit
        'login_logs',
    ];

    public function up()
    {
        // Add tenant_id and an index to each tenant-owned table.
        foreach ($this->tenantTables as $table) {
            if (!$this->db->fieldExists('tenant_id', $table)) {
                $indexName = 'idx_' . $table . '_tenant_id';

                $this->db->query("
                    ALTER TABLE `{$table}`
                    ADD COLUMN `tenant_id` INT(11) NULL DEFAULT NULL,
                    ADD INDEX `{$indexName}` (`tenant_id`)
                ");
            }
        }

        // Assign the two previously unassigned users to Tenant #1.
        $this->db->query("
            UPDATE `users`
            SET `tenant_id` = 1
            WHERE `id` IN (41, 44)
              AND `is_super_admin` = 0
              AND (`tenant_id` IS NULL OR `tenant_id` = 0)
        ");

        // Existing business records belong to Adichosa Venture (Tenant #1).
        // Only fill NULL values; never overwrite an existing tenant assignment.
        $businessTables = array_filter(
            $this->tenantTables,
            static fn ($table) => $table !== 'login_logs'
        );

        foreach ($businessTables as $table) {
            $this->db->query("
                UPDATE `{$table}`
                SET `tenant_id` = 1
                WHERE `tenant_id` IS NULL
            ");
        }

        // Derive each existing login log's tenant from its user.
        // Superadmin logs and logs without a valid user remain NULL.
        $this->db->query("
            UPDATE `login_logs` AS ll
            LEFT JOIN `users` AS u ON u.id = ll.user_id
            SET ll.tenant_id = CASE
                WHEN u.is_super_admin = 1 THEN NULL
                ELSE u.tenant_id
            END
        ");
    }

    public function down()
    {
        // Restore the two users to their previous unassigned state.
        $this->db->query("
            UPDATE `users`
            SET `tenant_id` = NULL
            WHERE `id` IN (41, 44)
              AND `tenant_id` = 1
              AND `is_super_admin` = 0
        ");

        // Remove the tenant columns and indexes in reverse order.
        foreach (array_reverse($this->tenantTables) as $table) {
            if ($this->db->fieldExists('tenant_id', $table)) {
                $indexName = 'idx_' . $table . '_tenant_id';

                $this->db->query("
                    ALTER TABLE `{$table}`
                    DROP INDEX `{$indexName}`,
                    DROP COLUMN `tenant_id`
                ");
            }
        }
    }
}