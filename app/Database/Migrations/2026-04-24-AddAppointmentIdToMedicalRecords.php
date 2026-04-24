<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAppointmentIdToMedicalRecords extends Migration
{
    public function up()
    {
        $fields = [
            'appointment_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'doctor_id',
            ],
        ];

        $this->forge->addColumn('medical_records', $fields);

        // Add foreign key if supported and not already present
        try {
            $this->forge->addForeignKey('appointment_id', 'appointments', 'appointment_id', 'SET NULL', 'CASCADE');
        } catch (\Exception $e) {
            // Foreign key may already exist or not be supported; ignore
        }
    }

    public function down()
    {
        $this->forge->dropForeignKey('medical_records', 'appointment_id');
        $this->forge->dropColumn('medical_records', 'appointment_id');
    }
}

