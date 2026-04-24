<?php

namespace App\Controllers;

use App\Models\DoctorModel;

class Doctors extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new DoctorModel();
        $data['doctors'] = $model->findAll();

        return view('doctors/index', $data);
    }

    public function create()
    {
        return view('doctors/create');
    }

    public function store()
    {
        $model = new DoctorModel();

        $model->save([
            'fullname' => $this->request->getPost('fullname'),
            'specialization' => $this->request->getPost('specialization'),
            'contact_number' => $this->request->getPost('contact_number'),
            'email' => $this->request->getPost('email')
        ]);

        return redirect()->to('/doctors')->with('success', 'Doctor added');
    }

    public function delete($id)
    {
        $model = new DoctorModel();
        $model->delete($id);

        return redirect()->to('/doctors')->with('success', 'Deleted');
    }
}