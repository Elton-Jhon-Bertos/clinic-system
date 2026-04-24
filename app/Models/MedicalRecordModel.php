<?php

namespace App\Models;

use CodeIgniter\Model;

class MedicalRecordModel extends Model
{
    protected $table = 'medical_records';
    protected $primaryKey = 'record_id';

    protected $allowedFields = [
        'patient_id',
        'doctor_id',
        'appointment_id',
        'diagnosis',
        'treatment',
        'notes',
        'file_path',
        'record_date'
    ];

    protected $useTimestamps = false;

    /**
     * Get medical record by ID
     */
    public function getRecordById($recordId)
    {
        return $this->where('record_id', $recordId)->first();
    }

    /**
     * Get records by patient ID
     */
    public function getRecordsByPatient($patientId)
    {
        return $this->where('patient_id', $patientId)
            ->orderBy('record_date', 'DESC')
            ->findAll();
    }

    /**
     * Get records by doctor ID
     */
    public function getRecordsByDoctor($doctorId)
    {
        return $this->where('doctor_id', $doctorId)
            ->orderBy('record_date', 'DESC')
            ->findAll();
    }

    /**
     * Get records by appointment ID
     */
    public function getRecordsByAppointment($appointmentId)
    {
        return $this->where('appointment_id', $appointmentId)->findAll();
    }

    /**
     * Create a new medical record
     */
    public function createRecord($data)
    {
        $data['record_date'] = date('Y-m-d H:i:s');
        return $this->insert($data);
    }

    /**
     * Update a medical record
     */
    public function updateRecord($recordId, $data)
    {
        return $this->update($recordId, $data);
    }

    /**
     * Delete a medical record
     */
    public function deleteRecord($recordId)
    {
        return $this->delete($recordId);
    }

    /**
     * Search records by diagnosis or treatment
     */
    public function searchRecords($searchTerm)
    {
        return $this->groupStart()
            ->like('diagnosis', $searchTerm)
            ->orLike('treatment', $searchTerm)
            ->orLike('notes', $searchTerm)
            ->groupEnd()
            ->orderBy('record_date', 'DESC')
            ->findAll();
    }

    /**
     * Get record count by patient
     */
    public function getRecordCountByPatient($patientId)
    {
        return $this->where('patient_id', $patientId)->countAllResults();
    }

    /**
     * Get recent records
     */
    public function getRecentRecords($limit = 10)
    {
        return $this->orderBy('record_date', 'DESC')
            ->limit($limit)
            ->findAll();
    }
}