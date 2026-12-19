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

    public function demoRequest()
    {
        $redirect = redirect()->to(base_url('plans') . '#product-demo');

        if (trim((string) $this->request->getPost('website')) !== '') {
            return $redirect->with('demo_request_success', 'Thanks for your interest. Our team will follow up to arrange your demo.');
        }

        $rules = [
            'company_name' => 'required|max_length[150]',
            'contact_person' => 'required|max_length[150]',
            'email' => 'required|valid_email|max_length[100]',
            'preferred_date' => 'required',
            'preferred_time' => 'required',
        ];

        if (!$this->validate($rules)) {
            return $redirect->withInput()->with('demo_request_errors', $this->validator->getErrors());
        }

        $companyName = trim((string) $this->request->getPost('company_name'));
        $contactPerson = trim((string) $this->request->getPost('contact_person'));
        $emailAddress = strtolower(trim((string) $this->request->getPost('email')));
        $preferredDate = trim((string) $this->request->getPost('preferred_date'));
        $preferredTime = trim((string) $this->request->getPost('preferred_time'));
        $manilaTimezone = new \DateTimeZone('Asia/Manila');
        $parsedDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $preferredDate, $manilaTimezone);

        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $preferredDate
            || !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $preferredTime)) {
            return $redirect->withInput()->with('demo_request_errors', ['Please choose a valid future date and time for your preferred demo schedule.']);
        }
        $scheduledAt = $parsedDate->setTime((int) substr($preferredTime, 0, 2), (int) substr($preferredTime, 3, 2));
        if ($scheduledAt <= new \DateTimeImmutable('now', $manilaTimezone)) {
            return $redirect->withInput()->with('demo_request_errors', ['Please choose a valid future date and time for your preferred demo schedule.']);
        }

        $recipient = 'admin@tickageek.store';

        $safeCompanyName = preg_replace('/[\r\n]+/', ' ', $companyName);
        $safeContactPerson = preg_replace('/[\r\n]+/', ' ', $contactPerson);
        $subject = 'LucasPMS demo request from ' . $safeCompanyName;
        $message = implode("\n", [
            'A new LucasPMS demo request was submitted.',
            '',
            'Company: ' . $companyName,
            'Contact person: ' . $contactPerson,
            'Email: ' . $emailAddress,
            'Preferred schedule: ' . $parsedDate->format('F j, Y') . ' at ' . $preferredTime . ' (Philippine time)',
            '',
            'Please contact the requester to confirm the schedule.',
        ]);
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: LucasPMS <noreply@tickageek.store>',
            'Reply-To: ' . $safeContactPerson . ' <' . $emailAddress . '>',
        ];

        if (!mail($recipient, $subject, $message, implode("\r\n", $headers))) {
            log_message('error', 'LucasPMS demo request email failed: PHP mail() returned false.');
            return $redirect->withInput()->with('demo_request_errors', ['We could not send your request right now. Please try again or contact support.']);
        }

        return $redirect->with('demo_request_success', 'Thanks for requesting a demo. Our team will contact you to confirm your preferred schedule.');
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

        $safeCompanyName = preg_replace('/[\r\n]+/', ' ', $companyName);
        $safeOwnerName = preg_replace('/[\r\n]+/', ' ', $ownerName);
        $subject = 'New LucasPMS signup: ' . $safeCompanyName;
        $message = implode("\n", [
            'A new LucasPMS workspace signup was completed.',
            '',
            'Company: ' . $companyName,
            'Workspace ID: ' . $tenantId,
            'Owner: ' . $ownerName,
            'Email: ' . $email,
            'Contact number: ' . ($contactNumber !== '' ? $contactNumber : 'Not provided'),
            'Plan: ' . $this->plans[$planKey]['name'],
            'Trial length: ' . $this->trialDays . ' days',
        ]);
        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: LucasPMS <noreply@tickageek.store>',
            'Reply-To: ' . $safeOwnerName . ' <' . $email . '>',
        ];

        if (!mail('admin@tickageek.store', $subject, $message, implode("\r\n", $headers))) {
            log_message('error', 'LucasPMS signup notification email failed: PHP mail() returned false.');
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
