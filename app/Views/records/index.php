<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Medical Records - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <?php if(session()->get('role') === 'doctor'): ?>
            <a href="/records/create">+ Add Record</a>
        <?php endif; ?>
        <a href="/records" class="active">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/dashboard" class="back-btn">Back to Dashboard</a>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="margin: 0;">
                <?php if(session()->get('role') === 'patient'): ?>
                    My Medical History
                <?php elseif(session()->get('role') === 'doctor'): ?>
                    My Patient Records
                <?php else: ?>
                    All Medical Records
                <?php endif; ?>
            </h3>
            <?php if(session()->get('role') === 'doctor'): ?>
                <a href="/records/create" class="btn btn-success">+ Add Medical Record</a>
            <?php endif; ?>
        </div>
        
        <?php if(empty($records)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No medical records found.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <?php if(session()->get('role') !== 'patient'): ?>
                                <th>Patient</th>
                            <?php endif; ?>
                            <?php if(session()->get('role') !== 'doctor'): ?>
                                <th>Doctor</th>
                            <?php endif; ?>
                            <th>Diagnosis</th>
                            <th>Treatment</th>
                            <th>Notes</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($records as $record): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($record['record_date'])) ?></td>
                            <?php if(session()->get('role') !== 'patient'): ?>
                                <td><strong><?= esc($record['patient_name'] ?? '-') ?></strong></td>
                            <?php endif; ?>
                            <?php if(session()->get('role') !== 'doctor'): ?>
                                <td>Dr. <?= esc($record['doctor_name'] ?? '-') ?></td>
                            <?php endif; ?>
                            <td><?= esc($record['diagnosis']) ?></td>
                            <td><?= esc($record['treatment'] ?? '-') ?></td>
                            <td><?= esc($record['notes'] ?? '-') ?></td>
                            <td>
                                <a href="/records/view/<?= $record['record_id'] ?>" class="btn btn-primary btn-sm">View</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
