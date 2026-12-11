<?php

namespace App\Libraries;

use Config\Database;

class AuditLogger
{
    public static function record(
        string $action,
        string $entityType,
        $entityId = null,
        ?array $before = null,
        ?array $after = null,
        ?string $summary = null,
        ?int $tenantId = null
    ): void {
        try {
            $session = session();
            $tenantId ??= (int) (($after['tenant_id'] ?? null) ?: ($before['tenant_id'] ?? null)
                ?: ($session->get('active_tenant_id') ?: $session->get('tenant_id'))) ?: null;
            $db = Database::connect();
            $db->table('audit_logs')->insert([
                'actor_id' => $session->get('user_id') ?: null,
                'tenant_id' => $tenantId,
                'action' => substr($action, 0, 30),
                'entity_type' => substr($entityType, 0, 100),
                'entity_id' => $entityId !== null ? (string) $entityId : null,
                'summary' => $summary !== null ? substr($summary, 0, 500) : null,
                'before_data' => $before !== null ? json_encode(self::redact($before, $entityType), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : null,
                'after_data' => $after !== null ? json_encode(self::redact($after, $entityType), JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE) : null,
                'ip_address' => service('request')->getIPAddress(),
                'user_agent' => substr(service('request')->getUserAgent()->getAgentString(), 0, 1000),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $exception) {
            log_message('error', 'Audit event could not be recorded: {message}', ['message' => $exception->getMessage()]);
        }
    }

    private static function redact(array $data, string $entityType): array
    {
        foreach ($data as $key => $value) {
            if (is_object($value)) {
                $value = (array) $value;
            }
            if (preg_match('/password|secret|token|authorization|api[_-]?key/i', (string) $key)
                || (strtolower($entityType) === 'users' && in_array(strtolower((string) $key), ['extra'], true))) {
                $data[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $data[$key] = self::redact($value, $entityType);
            }
        }
        return $data;
    }
}
