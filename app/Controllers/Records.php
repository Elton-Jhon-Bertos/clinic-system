<?php

namespace App\Controllers;

use App\Models\MedicalRecordModel;
use App\Models\AppointmentModel;
use App\Models\DoctorModel;
use App\Models\UserModel;

class Records extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role');
        $userId = session()->get('user_id');

        $recordModel = new MedicalRecordModel();

        if ($role === 'patient') {
            // Patient can only see their own records
            $data['records'] = $recordModel
                ->select('medical_records.*, doctors.fullname as doctor_name, doctors.specialization')
                ->join('doctors', 'doctors.doctor_id = medical_records.doctor_id')
                ->where('medical_records.patient_id', $userId)
                ->orderBy('medical_records.record_date', 'DESC')
                ->findAll();
        } elseif ($role === 'doctor') {
            // Doctor can see their own records
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->where('user_id', $userId)->first();

            if ($doctor) {
                $data['records'] = $recordModel
                    ->select('medical_records.*, users.fullname as patient_name')
                    ->join('users', 'users.user_id = medical_records.patient_id')
                    ->where('medical_records.doctor_id', $doctor['doctor_id'])
                    ->orderBy('medical_records.record_date', 'DESC')
                    ->findAll();
            } else {
                $data['records'] = [];
            }
        } else {
            // Admin/Staff can see all records
            $data['records'] = $recordModel
                ->select('medical_records.*, users.fullname as patient_name, doctors.fullname as doctor_name')
                ->join('users', 'users.user_id = medical_records.patient_id')
                ->join('doctors', 'doctors.doctor_id = medical_records.doctor_id')
                ->orderBy('medical_records.record_date', 'DESC')
                ->findAll();
        }

        return view('records/index', $data);
    }

    public function create()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();

        if (!$doctor) {
            return redirect()->to('/doctor/dashboard')->with('error', 'Doctor profile not found.');
        }

        // Get completed appointments for this doctor
        $data['appointments'] = $appointmentModel
            ->select('appointments.*, users.fullname as patient_name, doctors.fullname as doctor_name')
            ->join('users', 'users.user_id = appointments.patient_id')
            ->join('doctors', 'doctors.doctor_id = appointments.doctor_id')
            ->where('appointments.doctor_id', $doctor['doctor_id'])
            ->where('appointments.status', 'Completed')
            ->orderBy('appointments.appointment_date', 'DESC')
            ->findAll();

        return view('records/create', $data);
    }

    public function store()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $validation = $this->validate([
            'appointment_id' => 'required',
            'diagnosis' => 'required',
            'treatment' => 'required',
        ]);

        // Validate file if uploaded
        if (!empty($_FILES['file']['name'])) {
            $fileValidation = $this->validate([
                'file' => [
                    'uploaded[file]',
                    'mime_in[file,image/jpg,image/jpeg,image/png,application/pdf]',
                    'max_size[file,2048]'
                ]
            ]);
            if (!$fileValidation) {
                $validation = false;
            }
        }

        if (!$validation) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();
        $appointment = $appointmentModel->find($this->request->getPost('appointment_id'));

        if (!$doctor || !$appointment) {
            return redirect()->to('/doctor/dashboard')->with('error', 'Invalid request.');
        }

        $filePath = null;
        $file = $this->request->getFile('file');
        if ($file && $file->isValid()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/records', $newName);
            $filePath = 'uploads/records/' . $newName;
        }

        $recordModel = new MedicalRecordModel();
        $recordModel->save([
            'patient_id' => $appointment['patient_id'],
            'doctor_id' => $doctor['doctor_id'],
            'appointment_id' => $this->request->getPost('appointment_id'),
            'diagnosis' => $this->request->getPost('diagnosis'),
            'treatment' => $this->request->getPost('treatment'),
            'notes' => $this->request->getPost('notes'),
            'file_path' => $filePath,
            'record_date' => date('Y-m-d')
        ]);

        return redirect()->to('/records')->with('success', 'Medical record added successfully!');
    }

    public function view($id)
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $recordModel = new MedicalRecordModel();
        $record = $recordModel->find($id);

        if (!$record) {
            return redirect()->to('/records')->with('error', 'Record not found.');
        }

        // Check access
        $role = session()->get('role');
        $userId = session()->get('user_id');

        if ($role === 'patient' && $record['patient_id'] != $userId) {
            return redirect()->to('/records')->with('error', 'Access denied.');
        }

        $data['record'] = $record;
        return view('records/view', $data);
    }
}