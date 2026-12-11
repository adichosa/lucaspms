<?php
namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\LoginLogModel;
use App\Models\UserModel;
use CodeIgniter\I18n\Time;

class LoginLogs extends BaseController
{
    public function index()
    {
        $model = new LoginLogModel();
        $user = new UserModel();

        $logsQuery = $model->select('login_logs.*')->orderBy('login_logs.logged_at', 'DESC');
        if ((int) session()->get('audit_is_super_admin') !== 1) {
            $tenantId = (int) session()->get('audit_tenant_id');
            $logsQuery->join('users AS log_users', 'log_users.id = login_logs.user_id', 'left')
                ->groupStart()
                    ->where('login_logs.tenant_id', $tenantId)
                    ->orGroupStart()
                        ->where('login_logs.tenant_id', null)
                        ->where('log_users.tenant_id', $tenantId)
                    ->groupEnd()
                ->groupEnd();
        }
        $data['logs'] = $logsQuery->paginate(20);

        $tenantIds = [];
        foreach ($data['logs'] as $key => $value) {
            $data['logs'][$key]['user'] = $user->find($value['user_id']);
            $tenantId = $value['tenant_id'] ?? ($data['logs'][$key]['user']['tenant_id'] ?? null);
            if ($tenantId) {
                $tenantIds[] = (int) $tenantId;
            }
            $data['logs'][$key]['resolved_tenant_id'] = $tenantId ? (int) $tenantId : null;
        }

        $tenantsById = [];
        $tenantIds = array_values(array_unique($tenantIds));
        if ($tenantIds) {
            $tenants = \Config\Database::connect()->table('tenants')
                ->select('id, company_name')
                ->whereIn('id', $tenantIds)
                ->get()
                ->getResultArray();
            foreach ($tenants as $tenant) {
                $tenantsById[(int) $tenant['id']] = $tenant['company_name'];
            }
        }
        
        foreach ($data['logs'] as $key => $value) {

            $logged_at = Time::createFromTimestamp($data['logs'][$key]['logged_at'])->toDateTimeString();
            $utcTime = Time::parse($logged_at, 'UTC');
            $localTime = $utcTime->setTimezone('Asia/Manila');
            

            $data['logs'][$key]['logged_at'] = $localTime->format('Y-m-d h:i A');
            $data['logs'][$key]['flag'] = $this->getCountryFlag($value['ip_address']);
            $data['logs'][$key]['tenant_name'] = $tenantsById[$value['resolved_tenant_id']] ?? null;
        }

        $auditQuery = \Config\Database::connect()->table('audit_logs')
            ->select('audit_logs.*, users.fullname AS actor_name, tenants.company_name AS tenant_name')
            ->join('users', 'users.id = audit_logs.actor_id', 'left')
            ->join('tenants', 'tenants.id = audit_logs.tenant_id', 'left');
        if ((int) session()->get('audit_is_super_admin') !== 1) {
            $auditQuery->where('audit_logs.tenant_id', (int) session()->get('audit_tenant_id'));
        }
        $data['auditEvents'] = $auditQuery->orderBy('audit_logs.created_at', 'DESC')
            ->limit(100)->get()->getResultArray();


        // disp($data);

        $data['pager'] = $model->pager;
        $data['page_name'] = 'Login Logs';
        $data['title'] = 'Login Logs';


        return view('login-logs', $data);
    }

    /**
     * Return an HTML flag image for an IP address.
     *
     * @param string $ip IP address to look up.
     * @return string HTML img tag, or empty string if unavailable.
     */
    public function getCountryFlag(string $ip): string
    {
        if (!filter_var($ip, FILTER_VALIDATE_IP)) {
            return '';
        }

        $url = 'http://ip-api.com/json/' . rawurlencode($ip)
            . '?fields=status,country,countryCode';

        $context = stream_context_create([
            'http' => [
                'timeout' => 3,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);

        if ($response === false) {
            return '';
        }

        $data = json_decode($response, true);

        if (
            !is_array($data) ||
            ($data['status'] ?? '') !== 'success' ||
            !preg_match('/^[A-Z]{2}$/', $data['countryCode'] ?? '')
        ) {
            return '';
        }

        $countryCode = strtolower($data['countryCode']);
        $flagUrl = "https://flagcdn.com/24x18/{$countryCode}.png";

        $country = htmlspecialchars($data['country'] ?? $data['countryCode'], ENT_QUOTES, 'UTF-8');
        $code = htmlspecialchars($data['countryCode'], ENT_QUOTES, 'UTF-8');

        return '<img src="' . htmlspecialchars($flagUrl, ENT_QUOTES, 'UTF-8') .
            '" width="24" height="18" alt="' . $code .
            ' flag" title="' . $country .
            '" style="vertical-align:middle;"> <span>' . $country . '</span>';
    }
}
