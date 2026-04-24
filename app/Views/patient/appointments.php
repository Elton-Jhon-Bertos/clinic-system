<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Appointments - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/patient/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/patient/book">Book</a>
        <a href="/patient/appointments" class="active">Appointments</a>
        <a href="/records">Medical Records</a>
    </div>
    <div class="user-info">
        <span>Welcome, <?= session()->get('fullname') ?></span>
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>
</div>

<div class="container">
    <a href="/patient/dashboard" class="back-btn">Back to Dashboard</a>
    
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <div class="card">
        <h3>All My Appointments</h3>
        
        <?php if(empty($appointments)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">
                No appointments yet. <a href="/patient/book">Book your first appointment</a>
            </p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Doctor</th>
                            <th>Specialization</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($appointments as $apt): ?>
                        <tr>
                            <td><strong>Dr. <?= esc($apt['doctor_name']) ?></strong></td>
                            <td><?= esc($apt['specialization'] ?? 'General') ?></td>
                            <td><?= date('M d, Y', strtotime($apt['appointment_date'])) ?></td>
                            <td><?= date('h:i A', strtotime($apt['appointment_time'])) ?></td>
                            <td>
                                <span class="status status-<?= strtolower($apt['status']) ?>">
                                    <?= $apt['status'] ?>
                                </span>
                            </td>
                            <td><?= $apt['remarks'] ? esc($apt['remarks']) : '-' ?></td>
                            <td>
                                <?php if($apt['status'] == 'Pending'): ?>
                                    <a href="/patient/cancel/<?= $apt['appointment_id'] ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Cancel this appointment?')">Cancel</a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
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
