<?php

namespace App\Controllers;

use App\Models\LaundryServiceModel;
use Dompdf\Dompdf;

class LaundryServiceController extends BaseController
{
    public function __construct()
    {
        helper(['form', 'url']);
    }

    public function index()
    {
        $model = new LaundryServiceModel();
        $data['services'] = $model->withDeleted()->findAll();
        return view('services/index', $data);
    }

    public function create()
    {
        return view('services/create');
    }

    public function store()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'price'       => 'required|numeric|greater_than[0]',
            'unit'        => 'required|in_list[kg,pcs]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new LaundryServiceModel();
        $model->insert([
            'name'        => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
            'price'       => $this->request->getVar('price'),
            'unit'        => $this->request->getVar('unit')
        ]);

        return redirect()->to('/services')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function show($id)
    {
        $model = new LaundryServiceModel();
        $data['service'] = $model->find($id);
        return view('services/show', $data);
    }

    public function edit($id)
    {
        $model = new LaundryServiceModel();
        $data['service'] = $model->find($id);
        return view('services/edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[255]',
            'description' => 'permit_empty|max_length[500]',
            'price'       => 'required|numeric|greater_than[0]',
            'unit'        => 'required|in_list[kg,pcs]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new LaundryServiceModel();
        $model->update($id, [
            'name'        => $this->request->getVar('name'),
            'description' => $this->request->getVar('description'),
            'price'       => $this->request->getVar('price'),
            'unit'        => $this->request->getVar('unit')
        ]);

        return redirect()->to('/services')->with('success', 'Layanan berhasil diupdate');
    }

    public function delete($id)
    {
        $model = new LaundryServiceModel();
        $model->delete($id);
        return redirect()->to('/services')->with('success', 'Layanan berhasil dihapus');
    }

    public function restore($id)
    {
        $model = new LaundryServiceModel();
        $model->restore($id);
        return redirect()->to('/services')->with('success', 'Layanan berhasil dipulihkan');
    }

    public function generatePDF()
    {
        $model = new LaundryServiceModel();
        $services = $model->findAll();

        $dompdf = new Dompdf();
        $html = view('services/pdf', ['services' => $services]);
        
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        $dompdf->stream('daftar-layanan-laundry.pdf');
    }
}