<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Record - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments">Appointments</a>
        <a href="/patients">Patients</a>
        <a href="/doctors">Doctors</a>
        <a href="/medical-records" class="active">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="javascript:history.back()" class="back-btn">Back</a>
    
    <h2>Medical Record Details</h2>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span> <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <span>✗</span> <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <div class="record-detail">
        <div class="record-header">
            <h3>Medical Record #<?= $record['record_id'] ?></h3>
            <span class="record-date">Record Date: <?= date('F j, Y, g:i a', strtotime($record['record_date'])) ?></span>
        </div>

        <div class="record-grid">
            <div class="record-card">
                <h4>Patient Information</h4>
                <table class="detail-table">
                    <tr>
                        <th>Name:</th>
                        <td><?= esc($record['patient_name']) ?></td>
                    </tr>
                    <?php if(!empty($record['gender'])): ?>
                    <tr>
                        <th>Gender:</th>
                        <td><?= esc($record['gender']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if(!empty($record['birthdate'])): ?>
                    <tr>
                        <th>Birthdate:</th>
                        <td><?= date('F j, Y', strtotime($record['birthdate'])) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if(!empty($record['contact_number'])): ?>
                    <tr>
                        <th>Contact:</th>
                        <td><?= esc($record['contact_number']) ?></td>
                    </tr>
                    <?php endif; ?>
                    <?php if(!empty($record['address'])): ?>
                    <tr>
                        <th>Address:</th>
                        <td><?= esc($record['address']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <div class="record-card">
                <h4>Doctor Information</h4>
                <table class="detail-table">
                    <tr>
                        <th>Doctor:</th>
                        <td>Dr. <?= esc($record['doctor_name']) ?></td>
                    </tr>
                    <?php if(!empty($record['specialization'])): ?>
                    <tr>
                        <th>Specialization:</th>
                        <td><?= esc($record['specialization']) ?></td>
                    </tr>
                    <?php endif; ?>
                </table>
            </div>

            <div class="record-card">
                <h4>Diagnosis</h4>
                <div class="detail-content">
                    <?= nl2br(esc($record['diagnosis'])) ?>
                </div>
            </div>

            <div class="record-card">
                <h4>Treatment</h4>
                <div class="detail-content">
                    <?= nl2br(esc($record['treatment'])) ?>
                </div>
            </div>

            <?php if(!empty($record['notes'])): ?>
            <div class="record-card">
                <h4>Additional Notes</h4>
                <div class="detail-content">
                    <?= nl2br(esc($record['notes'])) ?>
                </div>
            </div>
            <?php endif; ?>

            <?php if(!empty($record['file_path'])): ?>
            <div class="record-card">
                <h4>Attached Medical Report</h4>
                <p><strong>File:</strong> <?= esc($record['file_path']) ?></p>
                <p class="file-hint">File uploaded with medical record</p>
            </div>
            <?php endif; ?>
        </div>

        <?php 
        $role = strtolower(trim(session()->get('role') ?? ''));
        if (in_array($role, ['doctor', 'admin', 'staff'])):
        ?>
        <div class="record-actions">
            <a href="/medical-records/edit/<?= $record['record_id'] ?>" class="btn btn-primary">Edit Record</a>
            <a href="/medical-records/delete/<?= $record['record_id'] ?>" 
               class="btn btn-danger" 
               onclick="return confirm('Are you sure you want to delete this medical record? This action cannot be undone.')">Delete Record</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<style>
.record-detail {
    background: white;
    border-radius: 8px;
    padding: 30px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.record-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 2px solid #e0e0e0;
    flex-wrap: wrap;
    gap: 10px;
}

.record-header h3 {
    color: #333;
    margin: 0;
}

.record-date {
    color: #666;
    font-size: 14px;
}

.record-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.record-card {
    background: #f9f9f9;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e0e0e0;
}

.record-card h4 {
    color: #333;
    margin: 0 0 15px 0;
    font-size: 16px;
    border-bottom: 2px solid #007bff;
    padding-bottom: 10px;
}

.detail-table {
    width: 100%;
}

.detail-table th {
    text-align: left;
    padding: 8px 0;
    color: #666;
    font-weight: 600;
    width: 120px;
}

.detail-table td {
    padding: 8px 0;
    color: #333;
}

.detail-content {
    line-height: 1.8;
    color: #333;
}

.file-hint {
    color: #888;
    font-size: 12px;
    margin-top: 5px;
}

.record-actions {
    display: flex;
    gap: 10px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 2px solid #e0e0e0;
}

@media (max-width: 768px) {
    .record-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .record-grid {
        grid-template-columns: 1fr;
    }
}
</style>

</body>
</html>
