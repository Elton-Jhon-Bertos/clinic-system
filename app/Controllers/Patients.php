<?php

namespace App\Controllers;

use App\Models\PatientModel;

class Patients extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        $model = new PatientModel();

        $keyword = $this->request->getGet('search');

        if ($keyword) {
            $patients = $model->like('fullname', $keyword)
                              ->paginate(5);
        } else {
            $patients = $model->paginate(5);
        }

        $data = [
            'patients' => $patients,
            'pager' => $model->pager
        ];

        return view('patients/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        return view('patients/create');
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        $this->validate([
            'fullname' => 'required',
            'gender' => 'required',
            'birthdate' => 'required',
            'contact_number' => 'required',
            'address' => 'required'
        ]);

        $model = new PatientModel();

        $model->save([
            'fullname' => $this->request->getPost('fullname'),
            'gender' => $this->request->getPost('gender'),
            'birthdate' => $this->request->getPost('birthdate'),
            'contact_number' => $this->request->getPost('contact_number'),
            'address' => $this->request->getPost('address')
        ]);

        return redirect()->to('/patients')->with('success', 'Patient added');
    }

    public function edit($id)
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        $model = new PatientModel();
        $data['patient'] = $model->find($id);

        return view('patients/edit', $data);
    }

    public function update($id)
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        $model = new PatientModel();

        $model->update($id, [
            'fullname' => $this->request->getPost('fullname'),
            'gender' => $this->request->getPost('gender'),
            'birthdate' => $this->request->getPost('birthdate'),
            'contact_number' => $this->request->getPost('contact_number'),
            'address' => $this->request->getPost('address')
        ]);

        return redirect()->to('/patients')->with('success', 'Patient updated');
    }

    public function delete($id)
    {
        if (!session()->get('isLoggedIn')) {
        return redirect()->to('/login');
        }

        $model = new PatientModel();
        $model->delete($id);

        return redirect()->to('/patients')->with('success', 'Patient deleted');
    }
}