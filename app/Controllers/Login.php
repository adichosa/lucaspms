<?php
namespace App\Controllers;

use App\Models\UserModel;
use App\Models\LoginLogModel;
use App\Models\SettingsModel;
use CodeIgniter\Controller;
use CodeIgniter\I18n\Time;
use Firebase\JWT\JWT;


class Login extends BaseController
{

    public $siteKey;
    public $secretKey;
    protected $db;

    public function __construct()
    {
        $config = config('Turnstile');

        $this->siteKey = $config->siteKey;
        $this->secretKey = $config->secretKey;

        $this->db = \Config\Database::connect();
    }

    public function index(): string
    {
        

        return view('login',
            [
                'siteKey'   => $this->siteKey,
                'secretKey' => $this->secretKey
            ]
        );
    }

    public function auth()
    {
        if ($this->request->isAJAX()) {
            if (ENVIRONMENT !== 'development'){
                $token = $_POST['cf-turnstile-response'] ?? '';

                // $secret = env('TURNSTILE_SECRET_KEY');

                $ch = curl_init(
                    'https://challenges.cloudflare.com/turnstile/v0/siteverify'
                );

                curl_setopt_array($ch, [
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => [
                        'secret'   => $this->secretKey,
                        'response' => $token,
                        'remoteip' => $_SERVER['REMOTE_ADDR'] ?? null
                    ],
                    CURLOPT_RETURNTRANSFER => true
                ]);

                $response = curl_exec($ch);
                curl_close($ch);

                $result = json_decode($response, true);

                if (empty($result['success'])) {
                    die('Human verification failed.');
                }

            }

            $email = $this->request->getPost('email');
            if (empty($email)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Email field is required for login.'
                ]);
            }
            $password = $this->request->getPost('password');   
            if (empty($password)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Password field is required for login.'
                ]);
            }         

            $userModel = new UserModel();
            // $user = $userModel->where('email', $email)->first();
            $user = $userModel
                ->where('email IS NOT NULL')
                ->where('email !=', '')
                ->where('email', $email)
                ->first();
                

            if (!$user) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid email or password.'
                ]);
            }

            if ($user['status'] == "inactive"){
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Your account appears to be inactive. Please contact the administrator for further assistance.'
                ]);
            }

            if (!password_verify($password, $user['extra'])) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid email or password.'
                ]);
            }

            $isSuperAdmin = (int) ($user['is_super_admin'] ?? 0) === 1;
            $tenantId = $user['tenant_id'] ?? null;

            if (!$isSuperAdmin) {

                if (empty($tenantId)) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Your account is not assigned to a company. Please contact the administrator.'
                    ]);
                }

                $tenant = $this->db->table('tenants')
                    ->where('id', $tenantId)
                    ->get()
                    ->getRowArray();

                if (!$tenant || $tenant['status'] !== 'active') {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'message' => 'Your company account is inactive or suspended. Please contact the administrator.'
                    ]);
                }
            }

            // Regenerate session ID after successful authentication
            session()->regenerate(true);

            // Determine account access level
            $isSuperAdmin = (int) ($user['is_super_admin'] ?? 0) === 1;

            // Store authenticated user session
            session()->set([
                'logged_in'       => true,
                'user_id'         => $user['id'],
                'tenant_id'       => $isSuperAdmin ? null : $user['tenant_id'],
                'is_super_admin'  => $isSuperAdmin,
                'username'        => $user['username'],
                'fullname'        => $user['fullname'],
                'role_id'         => $user['role_id'],
                'access_rights'   => $user['access_rights'],
                'created_at'      => $user['created_at']
            ]);

            // dd(session()->get());

            $settingsModel = new SettingsModel();

            // $settings = $settingsModel->findAll();
            $settings = $isSuperAdmin
                ? []
                : $settingsModel->getTenantSettings((int) $tenantId);
                
            $forms=[];
            foreach ($settings as $key => $value) {
                switch($value['form_name']){
                    case 'JO':
                        $forms['jo']= $value;
                        break;
                    case 'RS':
                        $forms['rs']= $value;
                        break;
                    case 'PO':
                        $forms['po']= $value;
                        break;
                    case 'RIR':
                        $forms['rir']= $value;
                        break;
                    case 'WRS':
                        $forms['wrs']= $value;
                        break;
                    case 'Stock Cards':
                        $forms['stock-cards']= $value;
                        break;
                }
            }
            session()->set('settings',       ['forms'=>$forms]);  
            
            $loginLogModel = new LoginLogModel();
            // $loginLogModel->insert([
            //     'user_id'    => $user['id'],
            //     'ip_address' => $this->request->getIPAddress(),
            //     'user_agent' => $this->request->getUserAgent()->getAgentString(),
            //     'logged_at'  => Time::now()->getTimestamp()
            // ]);

            $userAgent = $this->request->getUserAgent()->getAgentString();

            $botPatterns = [
                'bot',
                'crawler',
                'spider',
                'slurp',
                'facebookexternalhit',
                'bingpreview',
                'googlebot',
                'mediapartners-google',
                'yandex',
                'baiduspider',
                'duckduckbot',
                'semrush',
                'ahrefs',
            ];

            $isBot = false;

            foreach ($botPatterns as $pattern) {
                if (stripos($userAgent, $pattern) !== false) {
                    $isBot = true;
                    break;
                }
            }

            // $loginLogModel->insert([
            //     'user_id'    => $user['id'],
            //     'ip_address' => $this->request->getIPAddress(),
            //     'user_agent' => $isBot ? 'BOT' : $userAgent,
            //     'logged_at'  => Time::now()->getTimestamp()
            // ]);

            $loginLogModel->insert([
                'user_id'    => $user['id'],
                'tenant_id'  => $isSuperAdmin ? null : $tenantId,
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => $isBot ? 'BOT' : $userAgent,
                'logged_at'  => Time::now()->getTimestamp()
            ]);

            

            $key = getenv('SSO_SECRET_KEY');

            $payload = [
                'iss' => getenv('ISS'),
                'aud' => getenv('AUD'),
                'iat' => time(),
                'exp' => time() + 100, // 1 min
                'sub' => $user['id'],
                'email' => $user['email'],

                'username'          => $user['username'],
                'fullname'          => $user['fullname'],
                'role_id'           => $user['role_id'],
                'access_rights'     => $user['access_rights'],
                'created_at'        => $user['created_at'],
                'tenant_id'      => $isSuperAdmin ? null : (int) $tenantId,
                'is_super_admin' => $isSuperAdmin,
  
            ];

            $jwt = JWT::encode($payload, $key, 'HS256');
            session()->set('sso_token',       $jwt);    
           


            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Login successful!'
            ]);
        }

        return $this->response->setStatusCode(400)->setJSON([
            'status' => 'error',
            'message' => 'Invalid request type.'
        ]);
    }

    public function test(): string
    {

        // return password_verify('abc', '$2y$12$BR8YvRnSMDJlrNyJ/gM0Ae1GlWjoQ9D9tis297NwaK/S0JCa7EU1.');

        $passwrd = 'abc';
        $passwrd_enc = password_hash($passwrd, PASSWORD_DEFAULT);
        return "Password: $passwrd\nEnc: $passwrd_enc\nPassword Verify: ".password_verify("abc", $passwrd_enc);
        
    }


    public function logout(): string
    {
        $userId = session('user_id');

        // Log before destroying session
        // (new LoginLogModel())->insert([
        //     'user_id'    => $userId,
        //     'ip_address' => $this->request->getIPAddress(),
        //     'user_agent' => 'LOGOUT',
        //     'logged_at'  => Time::now()->getTimestamp()
        // ]);

        (new LoginLogModel())->insert([
            'user_id'    => $userId,
            'tenant_id'  => session('is_super_admin')
                ? null
                : session('tenant_id'),
            'ip_address' => $this->request->getIPAddress(),
            'user_agent' => 'LOGOUT',
            'logged_at'  => Time::now()->getTimestamp()
        ]);

        session()->destroy();

        return view('login', [
            'siteKey'   => $this->siteKey,
            'secretKey' => $this->secretKey
        ]);
    }


    public function arr_to_json()
    {
        return view('test');
    }
}

