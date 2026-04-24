<?php

namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\DoctorModel;
use App\Models\PatientModel;

class Appointments extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new AppointmentModel();

        $keyword = $this->request->getGet('search');

        $query = $model
            ->select('appointments.*, users.fullname as patient_name, users.email as patient_email, doctors.fullname as doctor_name, doctors.specialization')
            ->join('patients', 'patients.patient_id = appointments.patient_id')
            ->join('users', 'users.user_id = patients.user_id')
            ->join('doctors', 'doctors.doctor_id = appointments.doctor_id');

        if ($keyword) {
            $query->groupStart()
                  ->like('users.fullname', $keyword)
                  ->orLike('doctors.fullname', $keyword)
                  ->orLike('appointments.status', $keyword)
                  ->groupEnd();
        }

        $data['appointments'] = $query->orderBy('appointments.appointment_date', 'DESC')
                                      ->paginate(10);
        $data['pager'] = $model->pager;
        $data['keyword'] = $keyword;

        return view('appointments/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();

        $data['patients'] = $patientModel
            ->select('patients.*, users.fullname, users.email')
            ->join('users', 'users.user_id = patients.user_id')
            ->findAll();
        $data['doctors'] = $doctorModel->findAll();

        return view('appointments/create', $data);
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $rules = [
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'appointment_date' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new AppointmentModel();

        $model->save([
            'patient_id' => $this->request->getPost('patient_id'),
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'status' => 'Pending',
            'remarks' => $this->request->getPost('remarks')
        ]);

        return redirect()->to('/appointments')->with('success', 'Appointment created');
    }

    public function delete($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new AppointmentModel();
        $model->delete($id);

        return redirect()->to('/appointments')->with('success', 'Deleted');
    }

    public function approve($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new AppointmentModel();
        $model->update($id, ['status' => 'Confirmed']);

        return redirect()->to('/appointments')->with('success', 'Appointment approved');
    }

    public function reject($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new AppointmentModel();
        $model->update($id, ['status' => 'Cancelled']);

        return redirect()->to('/appointments')->with('success', 'Appointment rejected');
    }

    public function updateStatus($id, $status)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $model = new AppointmentModel();
        $model->update($id, ['status' => $status]);

        return redirect()->to('/appointments');
    }
}