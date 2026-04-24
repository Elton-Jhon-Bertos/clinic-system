<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/doctor/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/doctor/appointments">Appointments</a>
        <a href="/doctor/patients">Patients</a>
        <a href="/records">Medical Records</a>
    </div>
    <div class="user-info">
        <span>Dr. <?= session()->get('fullname') ?></span>
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>
</div>

<div class="container">
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span>
            <span><?= session()->getFlashdata('success') ?></span>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <span>⚠️</span>
            <span><?= session()->getFlashdata('error') ?></span>
        </div>
    <?php endif; ?>

    <!-- Welcome Banner -->
    <div class="welcome-banner" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
        <h2>Welcome, Dr. <?= session()->get('fullname') ?>!</h2>
        <p>Manage your appointments and patient consultations.</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="color: var(--warning);">📅</div>
            <div class="stat-label">Today's Appointments</div>
            <div class="stat-value"><?= $stats['today'] ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--info);">📋</div>
            <div class="stat-label">Upcoming</div>
            <div class="stat-value"><?= $stats['upcoming'] ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--primary);">⏳</div>
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $stats['pending'] ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--success);">✓</div>
            <div class="stat-label">Completed</div>
            <div class="stat-value"><?= $stats['completed'] ?></div>
        </div>
    </div>

    <!-- Today's Appointments -->
    <div class="card">
        <h3>Today's Appointments</h3>
        
        <?php if(empty($todayAppointments)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No appointments scheduled for today.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($todayAppointments as $apt): ?>
                        <tr>
                            <td><strong><?= date('h:i A', strtotime($apt['appointment_time'])) ?></strong></td>
                            <td><?= esc($apt['patient_name']) ?></td>
                            <td><?= esc($apt['patient_email'] ?? '-') ?></td>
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
                                    <?php endif; ?>
                                    <a href="/doctor/appointment/complete/<?= $apt['appointment_id'] ?>" class="btn btn-primary btn-sm">Complete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Upcoming Appointments -->
    <div class="card">
        <h3>Upcoming Appointments</h3>
        
        <?php if(empty($upcomingAppointments)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No upcoming appointments.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Patient</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach(array_slice($upcomingAppointments, 0, 5) as $apt): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($apt['appointment_date'])) ?></td>
                            <td><?= date('h:i A', strtotime($apt['appointment_time'])) ?></td>
                            <td><strong><?= esc($apt['patient_name']) ?></strong></td>
                            <td>
                                <span class="status status-<?= strtolower($apt['status']) ?>">
                                    <?= $apt['status'] ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <?php if($apt['status'] == 'Pending'): ?>
                                        <a href="/doctor/appointment/confirm/<?= $apt['appointment_id'] ?>" class="btn btn-success btn-sm">Confirm</a>
                                    <?php endif; ?>
                                    <a href="/doctor/appointment/complete/<?= $apt['appointment_id'] ?>" class="btn btn-primary btn-sm">Complete</a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <?php if(count($upcomingAppointments) > 5): ?>
                <div style="text-align: center; margin-top: 1rem;">
                    <a href="/doctor/appointments" class="btn btn-outline">View All Appointments</a>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
