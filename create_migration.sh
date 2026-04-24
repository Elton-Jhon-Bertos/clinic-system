#!/bin/bash
cat > app/Database/Migrations/2026-04-24-CreateMedicalRecordsTable.php << 'MIGRATION'
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMedicalRecordsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'record_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'patient_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'doctor_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'appointment_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
            ],
            'diagnosis' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'treatment' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'file_path' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'record_date' => [
                'type' => 'DATETIME',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('record_id', true);
        $this->forge->addForeignKey('patient_id', 'patients', 'patient_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('doctor_id', 'doctors', 'doctor_id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('appointment_id', 'appointments', 'appointment_id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('medical_records');
    }

    public function down()
    {
        $this->forge->dropTable('medical_records');
    }
}
MIGRATION
echo "Migration file created"

cat > app/Controllers/MedicalRecords.php << 'CONTROLLER'
<?php

namespace App\Controllers;

use App\Models\MedicalRecordModel;
use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\AppointmentModel;

class MedicalRecords extends BaseController
{
    // Patient: View their own medical records
    public function myRecords()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $patientModel = new PatientModel();
        $patientId = $this->getPatientId();

        if (!$patientId) {
            return redirect()->to('/patient/dashboard')->with('error', 'Patient profile not found.');
        }

        $recordModel = new MedicalRecordModel();
        $data['records'] = $recordModel
            ->select('medical_records.*, doctors.fullname as doctor_name, doctors.specialization')
            ->join('doctors', 'doctors.doctor_id = medical_records.doctor_id', 'left')
            ->where('medical_records.patient_id', $patientId)
            ->orderBy('medical_records.record_date', 'DESC')
            ->findAll();

        return view('medical_records/patient_list', $data);
    }

    // Patient: Add a medical record (for self or family)
    public function create()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['patient', 'doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        // Get patients based on role
        if ($role === 'patient') {
            $patientId = $this->getPatientId();
            $data['patients'] = $patientModel->find($patientId) ? [$patientModel->find($patientId)] : [];
        } elseif ($role === 'doctor') {
            $doctor = $doctorModel->where('user_id', session()->get('user_id'))->first();
            $data['patients'] = $patientModel->findAll();
            $data['appointments'] = $appointmentModel
                ->where('doctor_id', $doctor['doctor_id'])
                ->where('status', 'Completed')
                ->findAll();
        } else {
            $data['patients'] = $patientModel->findAll();
            $data['appointments'] = $appointmentModel
                ->where('status', 'Completed')
                ->findAll();
        }

        $data['doctors'] = $doctorModel->findAll();

        return view('medical_records/create', $data);
    }

    // Store a medical record
    public function store()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['patient', 'doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $rules = [
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'diagnosis' => 'required',
            'treatment' => 'required',
            'record_date' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $recordModel = new MedicalRecordModel();

        $data = [
            'patient_id' => $this->request->getPost('patient_id'),
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_id' => $this->request->getPost('appointment_id') ?: null,
            'diagnosis' => $this->request->getPost('diagnosis'),
            'treatment' => $this->request->getPost('treatment'),
            'notes' => $this->request->getPost('notes'),
            'record_date' => $this->request->getPost('record_date'),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        // Handle file upload
        $file = $this->request->getFile('file_path');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $fileName = time() . '_' . $file->getClientName();
            $file->move(WRITEPATH . 'uploads', $fileName);
            $data['file_path'] = $fileName;
        }

        $recordModel->insert($data);

        $redirectUrl = ($role === 'patient') ? '/medical-records/my-records' : '/medical-records';
        return redirect()->to($redirectUrl)->with('success', 'Medical record created successfully');
    }

    // List all records (for admin/doctor)
    public function index()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $recordModel = new MedicalRecordModel();
        $keyword = $this->request->getGet('search');

        $query = $recordModel
            ->select('medical_records.*, patients.fullname as patient_name, doctors.fullname as doctor_name, doctors.specialization')
            ->join('patients', 'patients.patient_id = medical_records.patient_id')
            ->join('doctors', 'doctors.doctor_id = medical_records.doctor_id');

        if ($keyword) {
            $query->groupStart()
                  ->like('patients.fullname', $keyword)
                  ->orLike('doctors.fullname', $keyword)
                  ->orLike('medical_records.diagnosis', $keyword)
                  ->groupEnd();
        }

        // If doctor, show only their patients' records
        if ($role === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->where('user_id', session()->get('user_id'))->first();
            $query->where('medical_records.doctor_id', $doctor['doctor_id']);
        }

        $data['records'] = $query->orderBy('medical_records.record_date', 'DESC')->paginate(10);
        $data['pager'] = $recordModel->pager;
        $data['keyword'] = $keyword;

        return view('medical_records/index', $data);
    }

    // View a single record
    public function view($id)
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['patient', 'doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $recordModel = new MedicalRecordModel();
        $record = $recordModel
            ->select('medical_records.*, patients.fullname as patient_name, patients.gender, patients.birthdate, patients.contact_number, patients.address, doctors.fullname as doctor_name, doctors.specialization')
            ->join('patients', 'patients.patient_id = medical_records.patient_id')
            ->join('doctors', 'doctors.doctor_id = medical_records.doctor_id')
            ->find($id);

        if (!$record) {
            return redirect()->back()->with('error', 'Record not found');
        }

        // Verify access
        if ($role === 'patient') {
            $patientId = $this->getPatientId();
            if ($record['patient_id'] != $patientId) {
                return redirect()->to('/medical-records/my-records')->with('error', 'Access denied');
            }
        } elseif ($role === 'doctor') {
            $doctorModel = new DoctorModel();
            $doctor = $doctorModel->where('user_id', session()->get('user_id'))->first();
            if ($record['doctor_id'] != $doctor['doctor_id']) {
                return redirect()->to('/medical-records')->with('error', 'Access denied');
            }
        }

        $data['record'] = $record;
        return view('medical_records/view', $data);
    }

    // Edit a record
    public function edit($id)
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $recordModel = new MedicalRecordModel();
        $record = $recordModel->find($id);

        if (!$record) {
            return redirect()->to('/medical-records')->with('error', 'Record not found');
        }

        $patientModel = new PatientModel();
        $doctorModel = new DoctorModel();
        $appointmentModel = new AppointmentModel();

        $data['record'] = $record;
        $data['patients'] = $patientModel->findAll();
        $data['doctors'] = $doctorModel->findAll();
        $data['appointments'] = $appointmentModel->where('patient_id', $record['patient_id'])->findAll();

        return view('medical_records/edit', $data);
    }

    // Update a record
    public function update($id)
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $rules = [
            'patient_id' => 'required',
            'doctor_id' => 'required',
            'diagnosis' => 'required',
            'treatment' => 'required',
            'record_date' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $recordModel = new MedicalRecordModel();
        $record = $recordModel->find($id);

        if (!$record) {
            return redirect()->to('/medical-records')->with('error', 'Record not found');
        }

        $data = [
            'patient_id' => $this->request->getPost('patient_id'),
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_id' => $this->request->getPost('appointment_id') ?: null,
            'diagnosis' => $this->request->getPost('diagnosis'),
            'treatment' => $this->request->getPost('treatment'),
            'notes' => $this->request->getPost('notes'),
            'record_date' => $this->request->getPost('record_date'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $recordModel->update($id, $data);

        return redirect()->to('/medical-records')->with('success', 'Medical record updated successfully');
    }

    // Delete a record
    public function delete($id)
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || !in_array($role, ['doctor', 'admin', 'staff'])) {
            return redirect()->to('/login');
        }

        $recordModel = new MedicalRecordModel();
        $record = $recordModel->find($id);

        if (!$record) {
            return redirect()->to('/medical-records')->with('error', 'Record not found');
        }

        $recordModel->delete($id);

        return redirect()->to('/medical-records')->with('success', 'Medical record deleted');
    }

    private function getPatientId()
    {
        $patientModel = new PatientModel();
        $patient = $patientModel->where('user_id', session()->get('user_id'))->first();
        return $patient ? $patient['patient_id'] : null;
    }
}
CONTROLLER
echo "Controller file created"
