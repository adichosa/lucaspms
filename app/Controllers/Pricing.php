<?php

namespace App\Controllers;

class Pricing extends BaseController
{
    public function index()
    {
        return redirect()->to(base_url('plans'), 301);
    }
}
