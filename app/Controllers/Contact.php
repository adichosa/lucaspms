<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database; 
use DateTime;

class Contact extends Controller
{   
    protected $helpers = ['device'];
    public function __construct()
    {
        //do something
    }

    public function index()
    {   
        
        return view('contact/index', $data);
    }

}