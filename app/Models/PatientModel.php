<?php

namespace App\Models;

use CodeIgniter\Model;

class PatientModel extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'patient_id';

    protected $allowedFields = [
        'user_id',
        'fullname',
        'gender',
        'birthdate',
        'contact_number',
        'address'
    ];

    protected $useTimestamps = false;
}