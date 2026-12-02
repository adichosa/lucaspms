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

        $data['logs'] = $model
        ->orderBy('logged_at', 'DESC')
        ->paginate(20);
        
        foreach ($data['logs'] as $key => $value) {

            $logged_at = Time::createFromTimestamp($data['logs'][$key]['logged_at'])->toDateTimeString();
            $utcTime = Time::parse($logged_at, 'UTC');
            $localTime = $utcTime->setTimezone('Asia/Manila');
            

            $data['logs'][$key]['logged_at'] = $localTime->format('Y-m-d h:i A');
            $data['logs'][$key]['user'] = $user->find($value['user_id']);
            $data['logs'][$key]['flag'] = $this->getCountryFlag($value['ip_address']);
        }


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
            . '?fields=status,countryCode';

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

        return '<img src="' . htmlspecialchars($flagUrl, ENT_QUOTES, 'UTF-8') .
            '" width="24" height="18" alt="' .
            htmlspecialchars($data['countryCode'], ENT_QUOTES, 'UTF-8') .
            ' flag" title="' .
            htmlspecialchars($data['country'] ?? $data['countryCode'], ENT_QUOTES, 'UTF-8') .
            '" style="vertical-align:middle;">';
    }
}