<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Turnstile extends BaseConfig
{
    public string $siteKey;
    public string $secretKey;

    public function __construct()
    {
        $this->siteKey   = env('TURNSTILE_SITE_KEY', '');
        $this->secretKey = env('TURNSTILE_SECRET_KEY', '');
    }
}