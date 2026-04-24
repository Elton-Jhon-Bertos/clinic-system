<?php

namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\DoctorModel;
use App\Models\UserModel;
use App\Models\PatientModel;

class Patient extends BaseController
{
    private function getPatientId()
    {
        $patientModel = new PatientModel();
        $patient = $patientModel->where('user_id', session()->get('user_id'))->first();
        return $patient ? $patient['patient_id'] : null;
    }

    public function dashboard()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $patientId = $this->getPatientId();

        if (!$patientId) {
            return redirect()->to('/login')->with('error', 'Patient profile not found.');
        }

        // Get patient's appointments
        $data['appointments'] = $appointmentModel
            ->select('appointments.*, doctors.fullname as doctor_name, doctors.specialization')
            ->join('doctors', 'doctors.doctor_id = appointments.doctor_id')
            ->where('appointments.patient_id', $patientId)
            ->orderBy('appointments.appointment_date', 'DESC')
            ->orderBy('appointments.appointment_time', 'DESC')
            ->findAll();

        return view('patient/dashboard', $data);
    }

    public function bookAppointment()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $doctorModel = new DoctorModel();
        $data['doctors'] = $doctorModel->where('availability', 'available')->findAll();

        return view('patient/book', $data);
    }

    public function storeAppointment()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $rules = [
            'doctor_id' => 'required',
            'appointment_date' => 'required',
            'appointment_time' => 'required'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $patientId = $this->getPatientId();
        if (!$patientId) {
            return redirect()->back()->with('error', 'Patient profile not found.');
        }

        $appointmentModel = new AppointmentModel();

        $appointmentModel->save([
            'patient_id' => $patientId,
            'doctor_id' => $this->request->getPost('doctor_id'),
            'appointment_date' => $this->request->getPost('appointment_date'),
            'appointment_time' => $this->request->getPost('appointment_time'),
            'status' => 'Pending',
            'remarks' => $this->request->getPost('remarks')
        ]);

        return redirect()->to('/patient/dashboard')->with('success', 'Appointment booked successfully!');
    }

    public function myAppointments()
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $patientId = $this->getPatientId();

        if (!$patientId) {
            return redirect()->to('/patient/dashboard')->with('error', 'Patient profile not found.');
        }

        $data['appointments'] = $appointmentModel
            ->select('appointments.*, doctors.fullname as doctor_name, doctors.specialization')
            ->join('doctors', 'doctors.doctor_id = appointments.doctor_id')
            ->where('appointments.patient_id', $patientId)
            ->orderBy('appointments.appointment_date', 'DESC')
            ->findAll();

        return view('patient/appointments', $data);
    }

    public function cancelAppointment($id)
    {
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (!session()->get('isLoggedIn') || $role !== 'patient') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $patientId = $this->getPatientId();

        if (!$patientId) {
            return redirect()->to('/patient/dashboard')->with('error', 'Patient profile not found.');
        }

        // Verify ownership
        $appointment = $appointmentModel->where('patient_id', $patientId)->find($id);

        if ($appointment) {
            $appointmentModel->update($id, ['status' => 'Cancelled']);
            return redirect()->to('/patient/dashboard')->with('success', 'Appointment cancelled.');
        }

        return redirect()->to('/patient/dashboard')->with('error', 'Appointment not found.');
    }
}