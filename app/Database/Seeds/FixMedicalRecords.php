<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FixMedicalRecords extends Seeder
{
    public function run()
    {
        $this->db->query("ALTER TABLE medical_records ADD COLUMN IF NOT EXISTS appointment_id INT(11) UNSIGNED NULL AFTER doctor_id");
        echo "Column appointment_id added to medical_records.\n";
    }
}

