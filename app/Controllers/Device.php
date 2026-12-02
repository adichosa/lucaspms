<?php

namespace App\Controllers;
use CodeIgniter\Controller;
use Config\Database; 
use DateTime;

class Device extends Controller
{   
    protected $helpers = ['device'];
    public function __construct()
    {
        //do something
    }

    public function index()
    {
        $deviceId = getDeviceId();

        // Example: save to DB
        // $model->save(['device_id' => $deviceId]);

        return view('device', ['deviceId' => $deviceId]);
    }

    public function test(){
        $data['page_name'] = "Test";
        $data['title'] = "Test";

       return view('test',$data);
    }
    
}