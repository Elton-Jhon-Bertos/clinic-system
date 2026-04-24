<?php

namespace App\Controllers;
use App\Models\AppointmentModel;
use App\Models\UserModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Check if user is admin/staff, otherwise redirect
        $role = strtolower(trim(session()->get('role')));
        if ($role !== 'admin' && $role !== 'staff') {
            // Redirect based on role
            if ($role === 'patient') {
                return redirect()->to('/patient/dashboard');
            } elseif ($role === 'doctor') {
                return redirect()->to('/doctor/dashboard');
            } else {
                return redirect()->to('/login');
            }
        }

        $appointmentModel = new AppointmentModel();
        $userModel = new UserModel();

        $data['totalPatients'] = $userModel->where('role', 'patient')->countAllResults();
        $data['totalAppointments'] = $appointmentModel->countAll();

        $data['pending'] = $appointmentModel->where('status', 'Pending')->countAllResults();
        $data['completed'] = $appointmentModel->where('status', 'Completed')->countAllResults();

        return view('dashboard', $data);
    }
}