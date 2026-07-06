<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/dashboard');
        }
        return redirect()->to('/auth');
    }

    public function dashboard()
{
    $serviceModel = new \App\Models\LaundryServiceModel();
    $customerModel = new \App\Models\CustomerModel();

    $data = [
        'totalServices' => $serviceModel->countAllResults(),
        'totalCustomers' => $customerModel->countAllResults(),
        'todayTransactions' => 0 // Bisa ditambahkan nanti
    ];

    return view('dashboard', $data);
}
}