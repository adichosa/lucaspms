<?php

namespace App\Controllers;

use App\Models\projectModel;
use App\Models\rsModel;
use App\Models\rirModel;
use App\Models\poModel;
use DateTimeImmutable;

class Home extends BaseController
{
    use TenantContextTrait;

    protected $projectModel;
    protected $rsModel;
    protected $rirModel;
    protected $poModel;
    protected $db;

    public function __construct()
    {
        $this->projectModel = new projectModel();
        $this->rsModel = new rsModel();
        $this->rirModel = new rirModel();
        $this->poModel = new poModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        if ((int) session()->get('is_super_admin') === 1) {
            $tenants = $this->db->table('tenants')
                ->orderBy('id', 'DESC')
                ->get()
                ->getResultArray();

            return view('superadmin/tenants/index', [
                'title' => '',
                'page_name' => 'Tenant Management',
                'tenants' => $tenants,
            ]);
        }

        $tenantId = $this->currentTenantId();
        if ($tenantId <= 0) {
            return $this->invalidTenantResponse();
        }

        $today = new DateTimeImmutable('today');
        $tomorrow = $today->modify('+1 day');

        $data = [
            'title' => 'Dashboard',
            'page_name' => 'Dashboard',
            'new_projects' => $this->projectModel
                ->where('tenant_id', $tenantId)
                ->where('status', 'On-going')
                ->countAllResults(),
            'new_rs' => $this->db->table('rs')
                ->join('po_rs', 'po_rs.rs_id = rs.id AND po_rs.tenant_id = rs.tenant_id', 'left')
                ->where('rs.tenant_id', $tenantId)
                ->where('po_rs.rs_id IS NULL', null, false)
                ->where('(rs.cancelled IS NULL OR rs.cancelled = 0)', null, false)
                ->countAllResults(),
            'new_po' => $this->db->table('po')
                ->join('rir', 'rir.po_id = po.id AND rir.tenant_id = po.tenant_id', 'left')
                ->where('po.tenant_id', $tenantId)
                ->where('(po.cancelled IS NULL OR po.cancelled = 0)', null, false)
                ->where('rir.po_id IS NULL', null, false)
                ->countAllResults(),
            'new_rir' => $this->rirModel
                ->where('tenant_id', $tenantId)
                ->where('(cancelled IS NULL OR cancelled = 0)', null, false)
                ->where('date_received >=', $today->format('Y-m-d 00:00:00'))
                ->where('date_received <', $tomorrow->format('Y-m-d 00:00:00'))
                ->countAllResults(),
            'projects' => $this->buildProjectCharts($tenantId, $today),
            'budgetAnalytics' => $this->buildBudgetAnalytics($tenantId),
            'procurementAnalytics' => $this->buildProcurementAnalytics($tenantId, $today),
        ];

        $data['dashboardAlerts'] = array_merge(
            $data['budgetAnalytics']['alerts'],
            $data['procurementAnalytics']['alerts']
        );
        $data['dashboardAlerts'] = array_slice($data['dashboardAlerts'], 0, 12);

        return view('dashboard', $data);
    }

    private function buildBudgetAnalytics(int $tenantId): array
    {
        $actualCosts = $this->getProjectCosts($tenantId, null, null, false);
        $projects = $this->projectModel
            ->where('tenant_id', $tenantId)
            ->findAll();

        $budgetProjects = [];
        $budgetTotal = 0.0;
        $actualTotal = 0.0;
        $overBudgetCount = 0;
        $alerts = [];

        foreach ($projects as $project) {
            $budget = (float) ($project['abc'] ?? 0);
            if ($budget <= 0 || ($project['status'] ?? '') === 'Finished') {
                continue;
            }

            $projectId = (int) $project['id'];
            $actual = (float) ($actualCosts[$projectId] ?? 0);
            $percentage = ($actual / $budget) * 100;
            $remaining = $budget - $actual;
            $label = trim(($project['code'] ?? '') . ' ' . ($project['name'] ?? ''));

            $budgetProjects[] = [
                'id' => $projectId,
                'label' => $label !== '' ? $label : 'Project ' . $projectId,
                'status' => $project['status'] ?? '',
                'budget' => $budget,
                'actual' => $actual,
                'remaining' => $remaining,
                'percentage' => $percentage,
            ];
            $budgetTotal += $budget;
            $actualTotal += $actual;

            if ($percentage >= 100) {
                $overBudgetCount++;
                $alerts[] = [
                    'level' => 'danger',
                    'message' => $label . ' is over its approved budget by ₱' . number_format(abs($remaining), 2) . '.',
                    'url' => base_url('projects/edit/' . $projectId),
                ];
            } elseif ($percentage >= 80) {
                $alerts[] = [
                    'level' => 'warning',
                    'message' => $label . ' has used ' . number_format($percentage, 1) . '% of its approved budget.',
                    'url' => base_url('projects/edit/' . $projectId),
                ];
            }
        }

        usort($budgetProjects, static fn ($a, $b) => $b['percentage'] <=> $a['percentage']);

        return [
            'projects' => array_slice($budgetProjects, 0, 8),
            'budget_total' => $budgetTotal,
            'actual_total' => $actualTotal,
            'remaining_total' => $budgetTotal - $actualTotal,
            'budgeted_count' => count($budgetProjects),
            'over_budget_count' => $overBudgetCount,
            'alerts' => $alerts,
        ];
    }

    private function buildProcurementAnalytics(int $tenantId, DateTimeImmutable $today): array
    {
        $todayDate = $today->format('Y-m-d');

        $pendingRsCountRow = $this->db->table('rs')
            ->select('COUNT(DISTINCT rs.id) AS total', false)
            ->join('po_rs', 'po_rs.rs_id = rs.id AND po_rs.tenant_id = rs.tenant_id', 'left')
            ->where('rs.tenant_id', $tenantId)
            ->where('po_rs.id IS NULL', null, false)
            ->where('(rs.cancelled IS NULL OR rs.cancelled = 0)', null, false)
            ->get()
            ->getRowArray();

        $overdueRs = $this->db->table('rs')
            ->select('rs.id, rs.rs_no, rs.date_requested, rs.date_needed, DATEDIFF(CURDATE(), rs.date_needed) AS days_overdue', false)
            ->join('po_rs', 'po_rs.rs_id = rs.id AND po_rs.tenant_id = rs.tenant_id', 'left')
            ->where('rs.tenant_id', $tenantId)
            ->where('po_rs.id IS NULL', null, false)
            ->where('(rs.cancelled IS NULL OR rs.cancelled = 0)', null, false)
            ->where('rs.date_needed IS NOT NULL', null, false)
            ->where("rs.date_needed <> '0000-00-00'", null, false)
            ->where('rs.date_needed <', $todayDate)
            ->orderBy('rs.date_needed', 'ASC')
            ->limit(6)
            ->get()
            ->getResultArray();

        $openPurchaseOrders = $this->db->query(
            "SELECT po.id, po.po_no, po.date, po.delivery_date, suppliers.name AS supplier_name,
                    SUM(GREATEST(po_detail.qty - COALESCE(po_detail.qty_delivered, 0), 0)) AS open_qty,
                    SUM(GREATEST(po_detail.qty - COALESCE(po_detail.qty_delivered, 0), 0) * COALESCE(po_detail.price, 0)) AS open_amount,
                    CASE
                        WHEN po.delivery_date IS NOT NULL AND po.delivery_date <> '0000-00-00'
                            THEN DATEDIFF(CURDATE(), po.delivery_date)
                        ELSE DATEDIFF(CURDATE(), po.date)
                    END AS aging_days
             FROM po
             JOIN po_detail ON po_detail.po_id = po.id AND po_detail.tenant_id = po.tenant_id
             LEFT JOIN suppliers ON suppliers.id = po.supplier_id AND suppliers.tenant_id = po.tenant_id
             WHERE po.tenant_id = ?
               AND COALESCE(po.cancelled, 0) = 0
               AND COALESCE(po_detail.is_removed, 0) = 0
             GROUP BY po.id, po.po_no, po.date, po.delivery_date, suppliers.name
             HAVING SUM(GREATEST(po_detail.qty - COALESCE(po_detail.qty_delivered, 0), 0)) > 0
             ORDER BY (po.delivery_date IS NOT NULL AND po.delivery_date <> '0000-00-00' AND po.delivery_date < CURDATE()) DESC,
                      po.date ASC
             LIMIT 6",
            [$tenantId]
        )->getResultArray();

        $alerts = [];
        foreach ($overdueRs as $row) {
            $alerts[] = [
                'level' => 'warning',
                'message' => 'Request ' . ($row['rs_no'] ?? ('#' . $row['id']))
                    . ' is ' . (int) $row['days_overdue'] . ' days past its needed date.',
                'url' => base_url('rs/'),
            ];
        }
        foreach ($openPurchaseOrders as $row) {
            if ((int) $row['aging_days'] > 0 && !empty($row['delivery_date'])) {
                $alerts[] = [
                    'level' => 'warning',
                    'message' => 'PO ' . $row['po_no'] . ' is ' . (int) $row['aging_days'] . ' days past its delivery date.',
                    'url' => base_url('po/'),
                ];
            }
        }

        return [
            'pending_rs_count' => (int) ($pendingRsCountRow['total'] ?? 0),
            'overdue_rs' => $overdueRs,
            'open_pos' => $openPurchaseOrders,
            'overdue_po_count' => count(array_filter(
                $openPurchaseOrders,
                static fn ($row) => !empty($row['delivery_date']) && (int) $row['aging_days'] > 0
            )),
            'alerts' => $alerts,
        ];
    }

    private function buildProjectCharts(int $tenantId, DateTimeImmutable $today): array
    {
        $firstMonth = $today->modify('first day of this month')->modify('-5 months');
        $endMonth = $today->modify('first day of next month');
        $monthKeys = [];
        $monthLabels = [];

        for ($month = $firstMonth; $month < $endMonth; $month = $month->modify('+1 month')) {
            $monthKeys[] = $month->format('Y-m');
            $monthLabels[] = $month->format('M Y');
        }

        $monthlyCosts = $this->getProjectCosts($tenantId, $firstMonth, $endMonth, true);
        $lifetimeCosts = $this->getProjectCosts($tenantId, null, null, false);

        $projectIds = array_unique(array_merge(array_keys($monthlyCosts), array_keys($lifetimeCosts)));
        $projectRows = $projectIds
            ? $this->projectModel->where('tenant_id', $tenantId)->whereIn('id', $projectIds)->findAll()
            : [];

        $projectNames = [];
        foreach ($projectRows as $project) {
            $label = trim(($project['code'] ?? '') . ' ' . ($project['name'] ?? ''));
            $projectNames[(int) $project['id']] = $label !== '' ? $label : 'Project ' . $project['id'];
        }

        $monthlyTotals = [];
        foreach ($monthlyCosts as $projectId => $values) {
            $monthlyTotals[$projectId] = array_sum($values);
        }
        arsort($monthlyTotals);
        $comparisonIds = array_slice(array_keys($monthlyTotals), 0, 5);

        $comparisonDatasets = [];
        foreach ($comparisonIds as $projectId) {
            $values = $monthlyCosts[$projectId] ?? [];
            $comparisonDatasets[] = [
                'label' => $projectNames[$projectId] ?? ('Project ' . $projectId),
                'data' => array_map(static fn ($monthKey) => round((float) ($values[$monthKey] ?? 0), 2), $monthKeys),
            ];
        }

        arsort($lifetimeCosts);
        $distributionIds = array_slice(array_keys($lifetimeCosts), 0, 7);
        $distributionLabels = [];
        $distributionValues = [];
        $otherTotal = 0.0;
        foreach ($lifetimeCosts as $projectId => $total) {
            if (in_array($projectId, $distributionIds, true)) {
                $distributionLabels[] = $projectNames[$projectId] ?? ('Project ' . $projectId);
                $distributionValues[] = round((float) $total, 2);
            } else {
                $otherTotal += (float) $total;
            }
        }
        if ($otherTotal > 0) {
            $distributionLabels[] = 'Other projects';
            $distributionValues[] = round($otherTotal, 2);
        }

        return [
            'months' => $monthLabels,
            'datasets' => $comparisonDatasets,
            'distribution' => [
                'labels' => $distributionLabels,
                'values' => $distributionValues,
            ],
        ];
    }

    /**
     * Returns project cost totals from the same sources as project cost details:
     * FIFO material issues, pakyawan labor, and miscellaneous costs.
     */
    private function getProjectCosts(
        int $tenantId,
        ?DateTimeImmutable $startDate,
        ?DateTimeImmutable $endDate,
        bool $includeMonth
    ): array {
        $costs = [];
        $selectMonth = $includeMonth
            ? ", DATE_FORMAT(%s, '%%Y-%%m') AS month"
            : '';

        $sources = [
            ['table' => 'labor_pakyawan', 'date' => 'date', 'amount' => 'grand_total'],
            ['table' => 'misc_cost', 'date' => 'date', 'amount' => 'grand_total'],
        ];

        foreach ($sources as $source) {
            $dateExpr = $source['table'] . '.' . $source['date'];
            $select = 'project_id, SUM(' . $source['amount'] . ') AS total';
            if ($includeMonth) {
                $select .= sprintf($selectMonth, $dateExpr);
            }

            $query = $this->db->table($source['table'])
                ->select($select, false)
                ->where($source['table'] . '.tenant_id', $tenantId);
            if ($startDate && $endDate) {
                $query->where($dateExpr . ' >=', $startDate->format('Y-m-d'))
                    ->where($dateExpr . ' <', $endDate->format('Y-m-d'));
            }
            $query->groupBy('project_id');
            if ($includeMonth) {
                $query->groupBy('month');
            }

            foreach ($query->get()->getResultArray() as $row) {
                $projectId = (int) $row['project_id'];
                $month = $includeMonth ? $row['month'] : 'all';
                $costs[$projectId][$month] = ($costs[$projectId][$month] ?? 0) + (float) $row['total'];
            }
        }

        $materialSelect = 'wrs.destination_project_id AS project_id, SUM(fifo.qty_released * stock_detail.unit_price) AS total';
        if ($includeMonth) {
            $materialSelect .= ", DATE_FORMAT(wrs.date_requested, '%Y-%m') AS month";
        }
        $materialQuery = $this->db->table('wrs')
            ->select($materialSelect, false)
            ->join('rir_dispense_fifo fifo', 'fifo.wrs_id = wrs.id AND fifo.tenant_id = wrs.tenant_id')
            ->join('stock_card_detail stock_detail', 'stock_detail.id = fifo.stockcard_detail_id AND stock_detail.tenant_id = fifo.tenant_id')
            ->where('wrs.tenant_id', $tenantId)
            ->where('fifo.tenant_id', $tenantId)
            ->where('stock_detail.tenant_id', $tenantId)
            ->where('wrs.origin_project_id = wrs.destination_project_id', null, false);

        if ($startDate && $endDate) {
            $materialQuery->where('wrs.date_requested >=', $startDate->format('Y-m-d'))
                ->where('wrs.date_requested <', $endDate->format('Y-m-d'));
        }
        $materialQuery->groupBy('wrs.destination_project_id');
        if ($includeMonth) {
            $materialQuery->groupBy('month');
        }

        foreach ($materialQuery->get()->getResultArray() as $row) {
            $projectId = (int) $row['project_id'];
            $month = $includeMonth ? $row['month'] : 'all';
            $costs[$projectId][$month] = ($costs[$projectId][$month] ?? 0) + (float) $row['total'];
        }

        if (!$includeMonth) {
            foreach ($costs as $projectId => $values) {
                $costs[$projectId] = (float) ($values['all'] ?? 0);
            }
        }

        return $costs;
    }
}
