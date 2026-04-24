<?php

namespace App\Controllers;

use App\Models\AppointmentModel;
use App\Models\PatientModel;
use App\Models\DoctorModel;
use App\Models\UserModel;

class Doctor extends BaseController
{
    public function dashboard()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        // Get doctor info
        $doctor = $doctorModel->where('user_id', $userId)->first();
        
        if (!$doctor) {
            return redirect()->to('/login')->with('error', 'Doctor profile not found.');
        }

        // Get today's appointments
        $today = date('Y-m-d');
        $data['todayAppointments'] = $appointmentModel
            ->select('appointments.*, patients.contact_number as patient_contact, users.fullname as patient_name, users.email as patient_email')
            ->join('patients', 'patients.patient_id = appointments.patient_id')
            ->join('users', 'users.user_id = patients.user_id')
            ->where('appointments.doctor_id', $doctor['doctor_id'])
            ->where('appointments.appointment_date', $today)
            ->whereIn('appointments.status', ['Pending', 'Confirmed'])
            ->orderBy('appointments.appointment_time', 'ASC')
            ->findAll();

        // Get all upcoming appointments
        $data['upcomingAppointments'] = $appointmentModel
            ->select('appointments.*, patients.contact_number as patient_contact, users.fullname as patient_name, users.email as patient_email')
            ->join('patients', 'patients.patient_id = appointments.patient_id')
            ->join('users', 'users.user_id = patients.user_id')
            ->where('appointments.doctor_id', $doctor['doctor_id'])
            ->where('appointments.appointment_date >=', $today)
            ->whereIn('appointments.status', ['Pending', 'Confirmed'])
            ->orderBy('appointments.appointment_date', 'ASC')
            ->orderBy('appointments.appointment_time', 'ASC')
            ->findAll();

        // Get statistics
        $data['stats'] = [
            'today' => count($data['todayAppointments']),
            'upcoming' => count($data['upcomingAppointments']),
            'completed' => $appointmentModel
                ->where('doctor_id', $doctor['doctor_id'])
                ->where('status', 'Completed')
                ->countAll(),
            'pending' => $appointmentModel
                ->where('doctor_id', $doctor['doctor_id'])
                ->where('status', 'Pending')
                ->countAll()
        ];

        $data['doctor'] = $doctor;

        return view('doctor/dashboard', $data);
    }

    public function appointments()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();

        if (!$doctor) {
            return redirect()->to('/login')->with('error', 'Doctor profile not found.');
        }

        $keyword = $this->request->getGet('search');

        $query = $appointmentModel
            ->select('appointments.*, patients.contact_number as patient_contact, users.fullname as patient_name, users.email as patient_email')
            ->join('patients', 'patients.patient_id = appointments.patient_id')
            ->join('users', 'users.user_id = patients.user_id')
            ->where('appointments.doctor_id', $doctor['doctor_id']);

        if ($keyword) {
            $query->groupStart()
                  ->like('users.fullname', $keyword)
                  ->orLike('appointments.status', $keyword)
                  ->groupEnd();
        }

        $data['appointments'] = $query->orderBy('appointments.appointment_date', 'DESC')
                                      ->paginate(10);
        $data['pager'] = $appointmentModel->pager;

        return view('doctor/appointments', $data);
    }

    public function updateStatus($id, $status)
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();

        // Verify ownership
        $appointment = $appointmentModel->where('doctor_id', $doctor['doctor_id'])->find($id);

        if ($appointment) {
            $appointmentModel->update($id, ['status' => $status]);
            return redirect()->to('/doctor/appointments')->with('success', 'Status updated to ' . $status);
        }

        return redirect()->to('/doctor/appointments')->with('error', 'Appointment not found.');
    }

    public function patients()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $appointmentModel = new AppointmentModel();
        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();

        // Get unique patients who have appointments with this doctor
        $data['patients'] = $appointmentModel
            ->distinct()
            ->select('patients.patient_id, patients.fullname, patients.gender, patients.birthdate, patients.address, patients.contact_number, users.email')
            ->join('patients', 'patients.patient_id = appointments.patient_id')
            ->join('users', 'users.user_id = patients.user_id')
            ->where('appointments.doctor_id', $doctor['doctor_id'])
            ->where('appointments.status', 'Completed')
            ->findAll();

        return view('doctor/patients', $data);
    }

    public function availability()
    {
        if (!session()->get('isLoggedIn') || session()->get('role') !== 'doctor') {
            return redirect()->to('/login');
        }

        $doctorModel = new DoctorModel();
        $userId = session()->get('user_id');

        $doctor = $doctorModel->where('user_id', $userId)->first();

        if ($this->request->getPost('availability')) {
            $doctorModel->update($doctor['doctor_id'], [
                'availability' => $this->request->getPost('availability')
            ]);
            return redirect()->to('/doctor/dashboard')->with('success', 'Availability updated!');
        }

        return view('doctor/availability', ['doctor' => $doctor]);
    }
}
