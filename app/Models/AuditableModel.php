<?php

namespace App\Models;

use App\Libraries\AuditLogger;
use CodeIgniter\Model;

/** Records successful single and scoped model writes to the audit log. */
class AuditableModel extends Model
{
    public function insert($row = null, bool $returnID = true)
    {
        $values = is_object($row) ? (array) $row : (array) $row;
        $result = parent::insert($row, $returnID);

        if ($result !== false) {
            $id = is_int($result) || is_string($result) ? $result : $this->getInsertID();
            $after = $id ? $this->find($id) : $values;
            AuditLogger::record('created', $this->table, $id ?: null, null, $after ?: $values);
        }

        return $result;
    }

    public function update($id = null, $row = null): bool
    {
        $beforeRows = $this->rowsForWrite($id);
        $result = parent::update($id, $row);

        if ($result) {
            foreach ($beforeRows as $before) {
                $key = $before[$this->primaryKey] ?? null;
                $after = $key !== null ? $this->find($key) : null;
                AuditLogger::record('updated', $this->table, $key, $before, $after ?: (array) $row);
            }
        }

        return $result;
    }

    public function delete($id = null, bool $purge = false)
    {
        $beforeRows = $this->rowsForWrite($id);
        $result = parent::delete($id, $purge);

        if ($result) {
            foreach ($beforeRows as $before) {
                AuditLogger::record('deleted', $this->table, $before[$this->primaryKey] ?? null, $before, null);
            }
        }

        return $result;
    }

    public function insertBatch(?array $set = null, ?bool $escape = null, int $batchSize = 100, bool $testing = false)
    {
        $result = parent::insertBatch($set, $escape, $batchSize, $testing);
        if ($result !== false && !$testing && $set) {
            AuditLogger::record('created_batch', $this->table, null, null, ['records' => $set], 'Created ' . count($set) . ' records');
        }
        return $result;
    }

    public function updateBatch(?array $set = null, ?string $index = null, int $batchSize = 100, bool $returnSQL = false)
    {
        $beforeByIndex = [];
        if ($set && $index !== null) {
            foreach ($set as $row) {
                $values = is_object($row) ? (array) $row : $row;
                if (isset($values[$index])) {
                    $before = $this->where($index, $values[$index])->first();
                    if ($before) $beforeByIndex[(string) $values[$index]] = $before;
                }
            }
        }

        $result = parent::updateBatch($set, $index, $batchSize, $returnSQL);
        if ($result !== false && !$returnSQL && $set && $index !== null) {
            foreach ($set as $row) {
                $values = is_object($row) ? (array) $row : $row;
                $key = (string) ($values[$index] ?? '');
                if (!isset($beforeByIndex[$key])) continue;
                $after = $this->where($index, $values[$index])->first();
                AuditLogger::record('updated', $this->table, $values[$index], $beforeByIndex[$key], $after ?: $values);
            }
        }
        return $result;
    }

    /** @return list<array<string, mixed>> */
    private function rowsForWrite($id): array
    {
        if (is_scalar($id) && $id !== '') {
            $row = $this->find($id);
            return $row ? [$row] : [];
        }

        if (is_array($id) && $id !== []) {
            return $this->whereIn($this->primaryKey, $id)->findAll();
        }

        try {
            $builder = clone $this->builder();
            return $builder->get()->getResultArray();
        } catch (\Throwable $exception) {
            log_message('warning', 'Could not capture audit snapshot for {table}: {message}', [
                'table' => $this->table,
                'message' => $exception->getMessage(),
            ]);
            return [];
        }
    }
}
