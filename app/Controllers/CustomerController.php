<?php

namespace App\Controllers;

use App\Models\CustomerModel;

class CustomerController extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    public function index()
    {
        $model = new CustomerModel();
        $data['customers'] = $model->withDeleted()->findAll();
        return view('customers/index', $data);
    }

    public function create()
    {
        return view('customers/create');
    }

    public function store()
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[255]',
            'phone'   => 'required|min_length[10]|max_length[15]',
            'address' => 'permit_empty',
            'email'   => 'permit_empty|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CustomerModel();
        $model->insert([
            'name'    => $this->request->getVar('name'),
            'phone'   => $this->request->getVar('phone'),
            'address' => $this->request->getVar('address'),
            'email'   => $this->request->getVar('email')
        ]);

        return redirect()->to('/customers')->with('success', 'Pelanggan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $model = new CustomerModel();
        $data['customer'] = $model->find($id);
        return view('customers/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'name'    => 'required|min_length[3]|max_length[255]',
            'phone'   => 'required|min_length[10]|max_length[15]',
            'address' => 'permit_empty',
            'email'   => 'permit_empty|valid_email'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CustomerModel();
        $model->update($id, [
            'name'    => $this->request->getVar('name'),
            'phone'   => $this->request->getVar('phone'),
            'address' => $this->request->getVar('address'),
            'email'   => $this->request->getVar('email')
        ]);

        return redirect()->to('/customers')->with('success', 'Pelanggan berhasil diupdate');
    }

    public function delete($id)
    {
        $model = new CustomerModel();
        $model->delete($id);

        return redirect()->to('/customers')->with('success', 'Pelanggan berhasil dihapus');
    }

    public function restore($id)
    {
        $model = new CustomerModel();
        $model->restore($id);

        return redirect()->to('/customers')->with('success', 'Pelanggan berhasil dipulihkan');
    }
}