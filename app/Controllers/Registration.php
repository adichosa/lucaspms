<?php

namespace App\Controllers;

use App\Models\UserModel;
use Config\Database;

class Registration extends BaseController
{
    protected $helpers = ['form', 'url'];
    private $db;
    private array $plans;
    private int $trialDays;

    public function __construct()
    {
        $this->db = Database::connect();
        $planConfig = config('SubscriptionPlans');
        $this->plans = $planConfig->plans;
        $this->trialDays = $planConfig->trialDays;
    }

    public function plans()
    {
        return view('subscriptions/plans', [
            'plans' => $this->plans,
            'trialDays' => $this->trialDays,
            'supportEmail' => trim((string) env('BILLING_SUPPORT_EMAIL', '')),
        ]);
    }

    public function form(string $plan = 'growth')
    {
        if (!isset($this->plans[$plan])) $plan = 'growth';
        return view('subscriptions/register', [
            'planKey' => $plan,
            'plan' => $this->plans[$plan],
            'siteKey' => config('Turnstile')->siteKey,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    public function store()
    {
        $planKey = strtolower(trim((string) $this->request->getPost('plan')));
        if (!isset($this->plans[$planKey])) {
            return redirect()->back()->withInput()->with('error', 'Please select a valid subscription plan.');
        }

        if (trim((string) $this->request->getPost('website')) !== '') {
            return redirect()->back()->withInput()->with('error', 'Unable to process this registration.');
        }

        $rules = [
            'company_name' => 'required|max_length[150]',
            'owner_name' => 'required|max_length[150]',
            'email' => 'required|valid_email|max_length[100]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
            'contact_number' => 'permit_empty|max_length[30]',
        ];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        if (!$this->verifyHuman()) {
            return redirect()->back()->withInput()->with('error', 'Please complete the human verification and try again.');
        }

        $companyName = trim((string) $this->request->getPost('company_name'));
        $ownerName = trim((string) $this->request->getPost('owner_name'));
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');
        $contactNumber = trim((string) $this->request->getPost('contact_number'));

        $emailExists = $this->db->table('users')->where('email', $email)->countAllResults() > 0;
        if ($emailExists) {
            return redirect()->back()->withInput()->with('error', 'That email is already registered. Please sign in or use another email.');
        }

        $adminRole = $this->db->table('roles')->where('id', 1)->where('special', 0)->get()->getRowArray();
        if (!$adminRole) {
            log_message('error', 'Tenant registration could not find the standard tenant administrator role (role id 1).');
            return redirect()->back()->withInput()->with('error', 'Online registration is temporarily unavailable. Please contact LucasPMS support.');
        }

        $forms = $this->db->table('forms')->select('name')->get()->getResultArray();
        $accessRights = [];
        foreach ($forms as $form) {
            $accessRights[] = (object) ['form' => $form['name'], 'access_right' => 'read/write'];
        }

        $this->db->transBegin();
        try {
            $this->db->table('tenants')->insert([
                'company_name' => $companyName,
                'company_code' => 'LP-' . strtoupper(bin2hex(random_bytes(4))),
                'email' => $email,
                'contact_number' => $contactNumber !== '' ? $contactNumber : null,
                'status' => 'active',
                'subscription_plan' => $this->plans[$planKey]['name'],
                'subscription_status' => 'trialing',
                'subscription_expires_at' => date('Y-m-d', strtotime('+' . $this->trialDays . ' days')),
                'created_by' => null,
            ]);
            $tenantId = (int) $this->db->insertID();
            if ($tenantId <= 0) throw new \RuntimeException('Tenant record could not be created.');

            $userModel = new UserModel();
            $created = $userModel->insert([
                'username' => $email,
                'fullname' => $ownerName,
                'email' => $email,
                'password' => $password,
                'extra' => password_hash($password, PASSWORD_DEFAULT),
                'role_id' => (int) $adminRole['id'],
                'status' => 'active',
                'access_rights' => serialize($accessRights),
                'tenant_id' => $tenantId,
                'is_super_admin' => 0,
            ]);
            if (!$created) throw new \RuntimeException('Owner account could not be created.');

            $this->db->transCommit();
        } catch (\Throwable $exception) {
            $this->db->transRollback();
            log_message('error', 'Tenant registration failed: ' . $exception->getMessage());
            return redirect()->back()->withInput()->with('error', 'We could not create the workspace. Please try again or contact support.');
        }

        return redirect()->to(base_url('login'))
            ->with('registration_success', 'Your workspace is ready. Sign in to begin your ' . $this->trialDays . '-day ' . $this->plans[$planKey]['name'] . ' trial.');
    }

    private function verifyHuman(): bool
    {
        if (ENVIRONMENT === 'development') return true;
        $token = (string) $this->request->getPost('cf-turnstile-response');
        if ($token === '' || !function_exists('curl_init')) return false;

        $config = config('Turnstile');
        $curl = curl_init('https://challenges.cloudflare.com/turnstile/v0/siteverify');
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => [
                'secret' => $config->secretKey,
                'response' => $token,
                'remoteip' => $this->request->getIPAddress(),
            ],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 8,
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        $result = json_decode((string) $response, true);
        return !empty($result['success']);
    }
}
