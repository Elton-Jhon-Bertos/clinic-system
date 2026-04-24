<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Medical Records - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/patient/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/patient/dashboard">Dashboard</a>
        <a href="/patient/book">Book Appointment</a>
        <a href="/patient/appointments" class="active">My Appointments</a>
        <a href="/medical-records/my-records">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/patient/dashboard" class="back-btn">Back to Dashboard</a>
    
    <div class="page-header">
        <h2>My Medical Records</h2>
        <a href="/medical-records/create" class="btn btn-primary">Add New Record</a>
    </div>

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

    <?php if(!empty($records)): ?>
        <div class="records-grid">
            <?php foreach($records as $record): ?>
                <div class="record-card">
                    <div class="record-header">
                        <h3>Medical Record #<?= $record['record_id'] ?></h3>
                        <span class="record-date">
                            <?= date('M d, Y', strtotime($record['record_date'])) ?>
                        </span>
                    </div>
                    
                    <div class="record-content">
                        <div class="record-section">
                            <h4>Doctor</h4>
                            <p><?= esc($record['doctor_name']) ?></p>
                            <?php if(!empty($record['specialization'])): ?>
                                <small class="specialization"><?= esc($record['specialization']) ?></small>
                            <?php endif; ?>
                        </div>
                        
                        <div class="record-section">
                            <h4>Diagnosis</h4>
                            <p><?= esc($record['diagnosis']) ?></p>
                        </div>
                        
                        <div class="record-section">
                            <h4>Treatment</h4>
                            <p><?= esc($record['treatment']) ?></p>
                        </div>
                        
                        <?php if(!empty($record['notes'])): ?>
                            <div class="record-section">
                                <h4>Additional Notes</h4>
                                <p><?= nl2br(esc($record['notes'])) ?></p>
                            </div>
                        <?php endif; ?>
                        
                        <?php if(!empty($record['file_path'])): ?>
                            <div class="record-section">
                                <h4>Attached File</h4>
                                <p><a href="#" onclick="alert('File: <?= esc($record['file_path']) ?>')">Download Attachment</a></p>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="record-actions">
                        <a href="/medical-records/view/<?= $record['record_id'] ?>" class="btn btn-secondary">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h3>No Medical Records Found</h3>
            <p>You don't have any medical records yet.</p>
            <a href="/medical-records/create" class="btn btn-primary">Add Your First Medical Record</a>
        </div>
    <?php endif; ?>
</div>

<style>
.records-grid {
    display: grid;
    gap: 20px;
    margin-top: 20px;
}

.record-card {
    background: white;
    border-radius: 8px;
    padding: 20px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: 1px solid #e0e0e0;
}

.record-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    padding-bottom: 15px;
    border-bottom: 1px solid #e0e0e0;
}

.record-header h3 {
    color: #333;
    margin: 0;
}

.record-date {
    color: #666;
    font-size: 14px;
}

.record-content {
    margin-bottom: 20px;
}

.record-section {
    margin-bottom: 15px;
}

.record-section h4 {
    color: #555;
    font-size: 14px;
    text-transform: uppercase;
    margin-bottom: 5px;
}

.record-section p {
    color: #333;
    margin: 0;
}

.specialization {
    display: inline-block;
    background: #e8f4f8;
    color: #007bff;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    margin-left: 8px;
}

.record-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    padding-top: 15px;
    border-top: 1px solid #e0e0e0;
}

.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 8px;
    margin-top: 20px;
}

.empty-state h3 {
    color: #666;
    margin-bottom: 10px;
}

.empty-state p {
    color: #888;
    margin-bottom: 20px;
}
</style>

</body>
</html>
