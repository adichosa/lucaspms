<?= $this->extend('main') ?>
<?= $this->section('content') ?>
 

            <!--begin::Row-->
            <div class="row">
              <!--begin::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 1-->
                <div class="small-box text-bg-primary">
                  <div class="inner">
                    <h3><?=$new_projects;?></h3>
                    <p>New Projects</p>
                  </div>
                  <svg class="small-box-icon"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg"
                    aria-hidden="true">
                  <path d="M9 2a2 2 0 0 0-2 2H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-1a2 2 0 0 0-2-2h-4z"/>
                  <path d="M9 4h6v2H9z"/>
                  <path d="M8 10h8v1.5H8zM8 13h8v1.5H8zM8 16h6v1.5H8z"/>
                  <path d="M6.5 11.5l1.2 1.2 2.3-2.3-1-1-1.3 1.3-.7-.7z"/>
                </svg>

                
                  <a
                    href="<?=base_url('projects/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 1-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 2-->
                <div class="small-box text-bg-success">
                  <div class="inner">
                    <h3><?=$new_rs;?></h3>


                    <p>New RS</p>
                  </div>
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M6 2h8l4 4v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/>
                    <path d="M14 2v4h4"/>
                    <path d="M7 10h10v1.5H7zM7 13h10v1.5H7z"/>
                    <path d="M7.5 17.5l1.8 1.8 3.7-3.7-1.1-1.1-2.6 2.6-.7-.7z"/>
                  </svg>
                  <a
                    href="<?=base_url('rs/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 2-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 3-->
                <div class="small-box text-bg-warning">
                  <div class="inner">
                    <h3><?=$new_rir?></h3>

                    <p>New Deliveries</p>
                  </div>
                   <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M3 7h11v8H3z"/>
                    <path d="M14 9h4l3 3v3h-7z"/>
                    <circle cx="7" cy="18" r="2"/>
                    <circle cx="17" cy="18" r="2"/>
                    <path d="M1 10h2M1 13h2" stroke="currentColor" stroke-width="1.5"/>
                  </svg>
                  <a
                    href="<?=base_url('rir/')?>"
                    class="small-box-footer link-dark link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 3-->
              </div>
              <!--end::Col-->
              <div class="col-lg-3 col-6">
                <!--begin::Small Box Widget 4-->
                <div class="small-box text-bg-danger">
                  <div class="inner">
                    <h3><?=$new_po?></h3>

                    <p>New PO</p>
                  </div>
                  <svg class="small-box-icon"
                      fill="currentColor"
                      viewBox="0 0 24 24"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-hidden="true">
                    <path d="M3 7l9-5 9 5-9 5-9-5z"/>
                    <path d="M3 7v10l9 5 9-5V7"/>
                    <path d="M12 9l3.5 6h-7L12 9z"/>
                    <rect x="11.25" y="11" width="1.5" height="3" rx=".75"/>
                    <circle cx="12" cy="15.5" r="1"/>
                  </svg>
                  <a
                    href="<?=base_url('po/')?>"
                    class="small-box-footer link-light link-underline-opacity-0 link-underline-opacity-50-hover"
                  >
                    More info <i class="bi bi-link-45deg"></i>
                  </a>
                </div>
                <!--end::Small Box Widget 4-->
              </div>
              <!--end::Col-->
            </div>
            <!--end::Row-->

            <div class="row">
              <div class="col col-md-8">
                  <div class="card h-100">
                    <div class="card-header">
                        <h4>Monthly Project Cost Comparison <small class="text-muted">(last 6 months)</small></h4>
                    </div>

                    <div class="card-body">
                        <canvas id="projectCostChart" height="100"></canvas>
                        <p id="projectCostEmpty" class="text-muted text-center py-4 mb-0" style="display:none">No project costs recorded in the last six months.</p>
                    </div>
                  </div>
              </div>

              <div class="col col-md-4">
                <div class="card h-100">
                  <div class="card-header">
                      <h4>Project Cost Distribution <small class="text-muted">(all time)</small></h4>
                  </div>

                  <div class="card-body">
                      <canvas id="projectPieChart"></canvas>
                      <p id="projectPieEmpty" class="text-muted text-center py-4 mb-0" style="display:none">No project costs recorded yet.</p>
                  </div>
              </div>
              </div>
            </div>

            <div class="row mt-4">
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header"><h4 class="mb-0">Action Alerts</h4></div>
                  <div class="card-body">
                    <?php if (empty($dashboardAlerts)): ?>
                      <div class="alert alert-success mb-0">No budget or procurement alerts right now.</div>
                    <?php else: ?>
                      <?php foreach ($dashboardAlerts as $alert): ?>
                        <div class="alert alert-<?= esc($alert['level']) ?> py-2 mb-2">
                          <?= esc($alert['message']) ?>
                          <a class="alert-link ms-2" href="<?= esc($alert['url']) ?>">Review</a>
                        </div>
                      <?php endforeach; ?>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-4 g-3">
              <div class="col-12">
                <div class="card border-0 shadow-sm">
                  <div class="card-header">
                    <h4 class="mb-0">Budget vs. Actual</h4>
                    <small class="text-muted">Approved Budget Cost (ABC) compared with recorded actual costs.</small>
                  </div>
                  <div class="card-body">
                    <div class="row mb-3">
                      <div class="col-md-3"><strong>Budgeted active projects:</strong> <?= number_format($budgetAnalytics['budgeted_count']) ?></div>
                      <div class="col-md-3"><strong>Total approved budget:</strong> ₱<?= number_format($budgetAnalytics['budget_total'], 2) ?></div>
                      <div class="col-md-3"><strong>Actual cost:</strong> ₱<?= number_format($budgetAnalytics['actual_total'], 2) ?></div>
                      <div class="col-md-3"><strong>Over budget:</strong> <?= number_format($budgetAnalytics['over_budget_count']) ?></div>
                    </div>

                    <?php if (empty($budgetAnalytics['projects'])): ?>
                      <p class="text-muted mb-0">No active projects have an Approved Budget Cost (ABC) set.</p>
                    <?php else: ?>
                      <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                          <thead class="table-light">
                            <tr><th>Project</th><th>Actual / Budget</th><th>Budget Used</th><th>Remaining</th></tr>
                          </thead>
                          <tbody>
                            <?php foreach ($budgetAnalytics['projects'] as $budgetProject): ?>
                              <?php
                                $usedPercent = (float) $budgetProject['percentage'];
                                $barPercent = min(100, max(0, $usedPercent));
                                $barClass = $usedPercent >= 100 ? 'bg-danger' : ($usedPercent >= 80 ? 'bg-warning' : 'bg-success');
                              ?>
                              <tr>
                                <td><a href="<?= base_url('projects/edit/' . (int) $budgetProject['id']) ?>"><?= esc($budgetProject['label']) ?></a></td>
                                <td>₱<?= number_format($budgetProject['actual'], 2) ?> / ₱<?= number_format($budgetProject['budget'], 2) ?></td>
                                <td style="min-width:180px">
                                  <div class="d-flex justify-content-between small"><span><?= number_format($usedPercent, 1) ?>%</span></div>
                                  <div class="progress" role="progressbar" aria-valuenow="<?= esc((string) $barPercent) ?>" aria-valuemin="0" aria-valuemax="100">
                                    <div class="progress-bar <?= $barClass ?>" style="width: <?= esc((string) $barPercent) ?>%"></div>
                                  </div>
                                </td>
                                <td class="<?= $budgetProject['remaining'] < 0 ? 'text-danger fw-bold' : '' ?>">₱<?= number_format($budgetProject['remaining'], 2) ?></td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>

            <div class="row mt-4 g-3">
              <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                  <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Pending Requests</h4>
                    <span class="badge text-bg-secondary"><?= number_format($procurementAnalytics['pending_rs_count']) ?> open</span>
                  </div>
                  <div class="card-body">
                    <p class="text-muted small">Requests with no linked purchase order; overdue rows are shown below.</p>
                    <?php if (empty($procurementAnalytics['overdue_rs'])): ?>
                      <p class="text-muted mb-0">No pending requests are past their needed date.</p>
                    <?php else: ?>
                      <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                          <thead class="table-light"><tr><th>Request</th><th>Needed</th><th>Overdue</th></tr></thead>
                          <tbody>
                            <?php foreach ($procurementAnalytics['overdue_rs'] as $request): ?>
                              <tr>
                                <td><?= esc($request['rs_no'] ?: ('#' . $request['id'])) ?></td>
                                <td><?= esc($request['date_needed']) ?></td>
                                <td class="text-danger fw-bold"><?= number_format((int) $request['days_overdue']) ?> days</td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    <?php endif; ?>
                    <a href="<?= base_url('rs/') ?>" class="btn btn-sm btn-outline-primary mt-3">View requests</a>
                  </div>
                </div>
              </div>

              <div class="col-12 col-xl-6">
                <div class="card border-0 shadow-sm h-100">
                  <div class="card-header"><h4 class="mb-0">Open Purchase Orders</h4></div>
                  <div class="card-body">
                    <p class="text-muted small">Unreceived quantities and their estimated value, ordered by delivery urgency.</p>
                    <?php if (empty($procurementAnalytics['open_pos'])): ?>
                      <p class="text-muted mb-0">No purchase orders have outstanding quantities.</p>
                    <?php else: ?>
                      <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0">
                          <thead class="table-light"><tr><th>PO / Supplier</th><th>Delivery</th><th>Open Qty</th><th>Est. Value</th></tr></thead>
                          <tbody>
                            <?php foreach ($procurementAnalytics['open_pos'] as $purchaseOrder): ?>
                              <tr>
                                <td><?= esc($purchaseOrder['po_no']) ?><br><small class="text-muted"><?= esc($purchaseOrder['supplier_name'] ?? '—') ?></small></td>
                                <td>
                                  <?php if (!empty($purchaseOrder['delivery_date'])): ?>
                                    <?= esc($purchaseOrder['delivery_date']) ?><br>
                                    <small class="<?= (int) $purchaseOrder['aging_days'] > 0 ? 'text-danger' : 'text-muted' ?>">
                                      <?= (int) $purchaseOrder['aging_days'] > 0 ? number_format((int) $purchaseOrder['aging_days']) . ' days overdue' : 'Not overdue' ?>
                                    </small>
                                  <?php else: ?>
                                    <small class="text-muted"><?= number_format(max(0, (int) $purchaseOrder['aging_days'])) ?> days open</small>
                                  <?php endif; ?>
                                </td>
                                <td><?= number_format((float) $purchaseOrder['open_qty'], 2) ?></td>
                                <td>₱<?= number_format((float) $purchaseOrder['open_amount'], 2) ?></td>
                              </tr>
                            <?php endforeach; ?>
                          </tbody>
                        </table>
                      </div>
                    <?php endif; ?>
                    <a href="<?= base_url('po/') ?>" class="btn btn-sm btn-outline-primary mt-3">View purchase orders</a>
                  </div>
                </div>
              </div>
            </div>
            
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const projectMonths = <?= json_encode($projects['months'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
const projectDatasets = <?= json_encode($projects['datasets'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
const projectDistribution = <?= json_encode($projects['distribution'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
const chartColors = ['#36A2EB', '#FF6384', '#4BC0C0', '#FF9F40', '#9966FF', '#7BC950', '#E6B422', '#7A8793'];

if (projectDatasets.length) {
new Chart(document.getElementById('projectCostChart'), {
    type: 'line',
    data: {
        labels: projectMonths,
        datasets: projectDatasets.map((dataset, index) => ({
            ...dataset,
            borderColor: chartColors[index % chartColors.length],
            backgroundColor: chartColors[index % chartColors.length],
            borderWidth: 3,
            tension: .3,
            fill: false
        }))
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: context => context.dataset.label + ': ₱' + Number(context.raw).toLocaleString()
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: value => '₱' + Number(value).toLocaleString() }
            }
        }
    }
});
} else {
    document.getElementById('projectCostChart').style.display = 'none';
    document.getElementById('projectCostEmpty').style.display = 'block';
}

if (projectDistribution.labels.length) {
new Chart(document.getElementById('projectPieChart'), {
    type: 'pie',
    data: {
        labels: projectDistribution.labels,
        datasets: [{
            data: projectDistribution.values,
            backgroundColor: projectDistribution.labels.map((_, index) => chartColors[index % chartColors.length]),
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { position: 'bottom' },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        const value = Number(context.raw || 0);
                        const total = context.dataset.data.reduce((sum, amount) => sum + Number(amount || 0), 0);
                        const percentage = total ? ((value / total) * 100).toFixed(1) : '0.0';
                        return context.label + ': ₱' + value.toLocaleString() + ' (' + percentage + '%)';
                    }
                }
            }
        }
    }
});
} else {
    document.getElementById('projectPieChart').style.display = 'none';
    document.getElementById('projectPieEmpty').style.display = 'block';
}
</script>
<?= $this->endSection() ?>
