<?= $this->extend('main') ?>
<?= $this->section('styles') ?>
<style></style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>


<div class="content-wrapper">
<div class="container-fluid">


<div class="card">
<div class="card-header">
<h3 class="card-title">User Login History</h3>
</div>


<div class="card-body table-responsive p-0">
<table class="table table-hover text-nowrap">
<thead>
<tr>
<th>#</th>
<th>User</th>
<th>Tenant</th>
<th>IP Address</th>
<th>Origin country</th>
<th>Browser</th>
<th>Date & Time</th>
</tr>
</thead>
<tbody>
<?php if ($logs): ?>
<?php foreach ($logs as $log): ?>
<tr>
<td><?= esc($log['id']) ?></td>
<td>
<span class="badge badge-info">
<?= esc(@$log['user']['fullname']) ?>
</span>
</td>
<td><?= esc($log['tenant_name'] ?? '—') ?></td>
<td><?= esc($log['ip_address']) ?></td>
<td><?= $log['flag'] !== '' ? $log['flag'] : '<span class="text-muted">Unknown</span>' ?></td>
<td>
<i class="fas fa-desktop"></i>
<?= esc(substr($log['user_agent'], 0, 50)) ?>
</td>
<td>
<span class="text-muted">
<?= date('Y-m-d H:i', strtotime($log['logged_at'])) ?>
</span>
</td>
</tr>
<?php endforeach ?>
<?php else: ?>
<tr>
<td colspan="7" class="text-center text-muted">No logs found</td>
</tr>
<?php endif ?>
</tbody>
</table>
</div>


<div class="card-footer clearfix">
<?php if ($pager->getPageCount() > 1 ):?>
<?= $pager->links() ?>
<?php endif;?>
</div>
</div>

<div class="card mt-4">
<div class="card-header">
<h3 class="card-title">Audit Trail <small class="text-muted">(latest 100 changes)</small></h3>
</div>
<div class="card-body table-responsive p-0">
<table class="table table-hover text-nowrap mb-0">
<thead><tr><th>Date &amp; Time</th><th>Actor</th><th>Tenant</th><th>Action</th><th>Record</th><th>Summary</th><th>Changes</th><th>IP Address</th></tr></thead>
<tbody>
<?php if (!empty($auditEvents)): ?>
<?php foreach ($auditEvents as $event): ?>
<tr>
<td><?= esc(date('Y-m-d H:i', strtotime($event['created_at']))) ?></td>
<td><?= esc($event['actor_name'] ?? 'System / payment provider') ?></td>
<td><?= esc($event['tenant_name'] ?? '—') ?></td>
<td><span class="badge badge-secondary"><?= esc(ucwords(str_replace('_', ' ', $event['action']))) ?></span></td>
<td><?= esc($event['entity_type']) ?><?= $event['entity_id'] !== null ? ' #' . esc($event['entity_id']) : '' ?></td>
<td><?= esc($event['summary'] ?? '') ?></td>
<td>
<details><summary>View</summary>
<pre class="small mb-0 mt-2"><?php if ($event['before_data'] !== null): ?>Before: <?= esc(json_encode(json_decode($event['before_data'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?>
<?php endif; ?><?php if ($event['after_data'] !== null): ?>After: <?= esc(json_encode(json_decode($event['after_data'], true), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?><?php endif; ?></pre>
</details>
</td>
<td><?= esc($event['ip_address'] ?? '—') ?></td>
</tr>
<?php endforeach ?>
<?php else: ?>
<tr><td colspan="8" class="text-center text-muted">No audit events recorded yet.</td></tr>
<?php endif ?>
</tbody>
</table>
</div>
</div>


</div>
<?= $this->endSection() ?>
