<?= $this->extend('main') ?>
<?= $this->section('content') ?>
<div class="module-list-page">
    <div class="module-list-heading d-flex justify-content-between align-items-start">
        <div>
            <h2><?= esc($title ?? 'Fuel Transactions') ?></h2>
            <p>
                <?= esc($equipment['code'] ?? '') ?> — <?= esc($equipment['name'] ?? '') ?>
                <?php if (!empty($equipment['plate_no'])): ?>
                    (<?= esc($equipment['plate_no']) ?>)
                <?php endif; ?>
            </p>
        </div>
        <a href="<?= site_url('equipments') ?>" class="btn btn-secondary">Back to Equipment</a>
    </div>

    <p class="text-muted">Fuel PO lines and their allocated receiving transactions are listed below.</p>

    <div class="row mb-3">
        <div class="col-md-4">
            <div class="card card-body">
                <strong>Total received quantity</strong>
                <span><?= number_format((float) ($fuelTotals['received_qty'] ?? 0), 2) ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body">
                <strong>Total awaiting receipt quantity</strong>
                <span><?= number_format((float) ($fuelTotals['awaiting_qty'] ?? 0), 2) ?></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-body">
                <strong>Total Received Amount</strong>
                <span><?= number_format((float) ($fuelTotals['amount'] ?? 0), 2) ?></span>
                <small class="text-muted">Unit price × received quantity; cancelled receipts and POs excluded.</small>
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>PO Date</th>
                    <th>PO No.</th>
                    <th>Supplier</th>
                    <th>RS No.</th>
                    <th>Fuel Item</th>
                    <th>Unit Price</th>
                    <th>Amount</th>
                    <th>Ordered Qty</th>
                    <th>Received Qty</th>
                    <th>RIR Date</th>
                    <th>DR No.</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($transactions)): ?>
                    <tr>
                        <td colspan="12" class="text-center">No fuel PO transactions were found for this equipment.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td><?= esc($transaction['po_date'] ?? '') ?></td>
                            <td><?= esc($transaction['po_no'] ?? '') ?></td>
                            <td><?= esc($transaction['supplier_name'] ?? '') ?></td>
                            <td><?= esc($transaction['rs_no'] ?? '') ?></td>
                            <td>
                                <?= esc($transaction['item_name'] ?? '') ?>
                                <?php if (!empty($transaction['item_description'])): ?>
                                    <small class="d-block text-muted"><?= esc($transaction['item_description']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td><?= number_format((float) ($transaction['price'] ?? 0), 2) ?></td>
                            <td><?= number_format((float) ($transaction['price'] ?? 0) * (float) ($transaction['received_qty'] ?? 0), 2) ?></td>
                            <td><?= esc($transaction['ordered_qty'] ?? '') ?></td>
                            <td><?= esc($transaction['received_qty'] ?? '0') ?></td>
                            <td><?= esc($transaction['date_received'] ?? '') ?></td>
                            <td><?= esc($transaction['dr_no'] ?? '') ?></td>
                            <td>
                                <?php if (!empty($transaction['rir_id'])): ?>
                                    <?= !empty($transaction['rir_cancelled']) ? 'RIR Cancelled' : 'Received' ?>
                                    <?php if (!empty($transaction['po_cancelled'])): ?>
                                        <small class="d-block text-muted">PO Cancelled</small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <?= !empty($transaction['po_cancelled']) ? 'PO Cancelled' : 'Awaiting receipt' ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
