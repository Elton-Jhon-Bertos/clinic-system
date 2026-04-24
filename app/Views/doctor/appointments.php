<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointments - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/doctor/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div>
        <a href="/doctor/dashboard">Dashboard</a>
        <a href="/doctor/patients">Patients</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/doctor/dashboard" class="back-btn">Back to Dashboard</a>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>All Appointments</h3>
        
        <div class="actions-bar">
            <div class="search-wrapper">
                <form method="get" action="/doctor/appointments" style="display: flex; gap: 0.5rem;">
                    <input type="text" name="search" placeholder="Search patient or status..." 
                           value="<?= esc($keyword ?? '') ?>">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>
        </div>

        <?php if(empty($appointments)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No appointments found.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($appointments as $apt): ?>
                        <tr>
                            <td><strong><?= esc($apt['patient_name']) ?></strong></td>
                            <td><?= esc($apt['patient_email'] ?? '-') ?></td>
                            <td><?= date('M d, Y', strtotime($apt['appointment_date'])) ?></td>
                            <td><?= date('h:i A', strtotime($apt['appointment_time'])) ?></td>
                            <td>
                                <span class="status status-<?= strtolower($apt['status']) ?>">
                                    <?= $apt['status'] ?>
                                </span>
                            </td>
                            <td><?= $apt['remarks'] ? esc($apt['remarks']) : '-' ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if($apt['status'] == 'Pending'): ?>
                                        <a href="/doctor/appointment/confirm/<?= $apt['appointment_id'] ?>" class="btn btn-success btn-sm">Confirm</a>
                                    <?php elseif($apt['status'] == 'Confirmed'): ?>
                                        <a href="/doctor/appointment/complete/<?= $apt['appointment_id'] ?>" class="btn btn-primary btn-sm">Complete</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 1.5rem;">
                <div class="pagination">
                    <?= $pager->links() ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
