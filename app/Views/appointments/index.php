<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments" class="active">Appointments</a>
        <a href="/patients">Patients</a>
        <a href="/doctors">Doctors</a>
        <a href="/records">Medical Records</a>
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
        <h3>All Appointments</h3>
        
        <div class="actions-bar">
            <div class="search-wrapper">
                <form method="get" action="/appointments" style="display: flex; gap: 0.5rem;">
                    <input type="text" name="search" placeholder="Search patient, doctor, or status..." 
                           value="<?= esc($keyword ?? '') ?>">
                    <button type="submit" class="search-btn">Search</button>
                </form>
            </div>
            <a href="/appointments/create" class="btn btn-success">+ Add Appointment</a>
        </div>

        <?php if(empty($appointments)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No appointments found.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Patient Email</th>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($appointments as $a): ?>
                        <tr>
                            <td><strong><?= esc($a['patient_name']) ?></strong></td>
                            <td><?= esc($a['patient_email'] ?? '-') ?></td>
                            <td>Dr. <?= esc($a['doctor_name']) ?></td>
                            <td><?= esc($a['specialization'] ?? '-') ?></td>
                            <td><?= date('M d, Y', strtotime($a['appointment_date'])) ?></td>
                            <td><?= date('h:i A', strtotime($a['appointment_time'])) ?></td>
                            <td>
                                <span class="status status-<?= strtolower($a['status']) ?>">
                                    <?= $a['status'] ?>
                                </span>
                            </td>
                            <td><?= $a['remarks'] ? esc($a['remarks']) : '-' ?></td>
                            <td>
                                <div class="btn-group">
                                    <?php if($a['status'] == 'Pending'): ?>
                                        <a href="/appointments/approve/<?= $a['appointment_id'] ?>" class="btn btn-success btn-sm">Approve</a>
                                        <a href="/appointments/reject/<?= $a['appointment_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Reject this appointment?')">Reject</a>
                                    <?php elseif($a['status'] == 'Confirmed'): ?>
                                        <a href="/appointments/updateStatus/<?= $a['appointment_id'] ?>/Completed" class="btn btn-primary btn-sm">Complete</a>
                                    <?php endif; ?>
                                    <a href="/appointments/delete/<?= $a['appointment_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this appointment?')">Delete</a>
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
