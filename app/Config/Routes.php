<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('/test', 'Test::index');

// Auth routes
$routes->get('/login', 'Auth::login');
$routes->get('/register', 'Auth::register');
$routes->post('/registerProcess', 'Auth::registerProcess');
$routes->post('/loginProcess', 'Auth::loginProcess');
$routes->get('/logout', 'Auth::logout');
$routes->get('/auth/verify/(:any)', 'Auth::verify/$1');
$routes->get('/auth/resend-verification', 'Auth::resendVerification');
$routes->post('/auth/resend-verification-process', 'Auth::resendVerificationProcess');

// Admin/Staff Dashboard
$routes->get('/dashboard', 'Dashboard::index');

// Patient routes
$routes->get('/patient/dashboard', 'Patient::dashboard');
$routes->get('/patient/book', 'Patient::bookAppointment');
$routes->post('/patient/book/store', 'Patient::storeAppointment');
$routes->get('/patient/appointments', 'Patient::myAppointments');
$routes->get('/patient/cancel/(:num)', 'Patient::cancelAppointment/$1');

// Doctor routes
$routes->get('/doctor/dashboard', 'Doctor::dashboard');
$routes->get('/doctor/appointments', 'Doctor::appointments');
$routes->get('/doctor/appointment/confirm/(:num)', 'Doctor::updateStatus/$1/Confirmed');
$routes->get('/doctor/appointment/complete/(:num)', 'Doctor::updateStatus/$1/Completed');
$routes->get('/doctor/appointment/cancel/(:num)', 'Doctor::updateStatus/$1/Cancelled');
$routes->get('/doctor/patients', 'Doctor::patients');
$routes->get('/doctor/availability', 'Doctor::availability');
$routes->post('/doctor/availability/update', 'Doctor::availability');

// Medical Records routes
$routes->get('/records', 'Records::index');
$routes->get('/records/create', 'Records::create');
$routes->post('/records/store', 'Records::store');
$routes->get('/records/view/(:num)', 'Records::view/$1');

// Existing routes
$routes->get('/patients', 'Patients::index');
$routes->get('/patients/create', 'Patients::create');
$routes->post('/patients/store', 'Patients::store');
$routes->get('/patients/edit/(:num)', 'Patients::edit/$1');
$routes->post('/patients/update/(:num)', 'Patients::update/$1');
$routes->get('/patients/delete/(:num)', 'Patients::delete/$1');

// Appointments (Admin/Staff)
$routes->get('/appointments', 'Appointments::index');
$routes->get('/appointments/create', 'Appointments::create');
$routes->post('/appointments/store', 'Appointments::store');
$routes->get('/appointments/delete/(:num)', 'Appointments::delete/$1');
$routes->get('/appointments/approve/(:num)', 'Appointments::approve/$1');
$routes->get('/appointments/reject/(:num)', 'Appointments::reject/$1');
$routes->get('/appointments/updateStatus/(:num)/(:any)', 'Appointments::updateStatus/$1/$2');

$routes->get('/hash', 'Hash::index');
$routes->get('/doctors', 'Doctors::index');
$routes->get('/doctors/create', 'Doctors::create');
$routes->post('/doctors/store', 'Doctors::store');
$routes->get('/doctors/delete/(:num)', 'Doctors::delete/$1');