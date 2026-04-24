<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments" <?= current_url() === base_url('/appointments') ? 'class="active"' : '' ?>>Appointments</a>
        <a href="/patients" <?= current_url() === base_url('/patients') ? 'class="active"' : '' ?>>Patients</a>
        <a href="/doctors" <?= current_url() === base_url('/doctors') ? 'class="active"' : '' ?>>Doctors</a>
        <a href="/records" <?= current_url() === base_url('/records') ? 'class="active"' : '' ?>>Medical Records</a>
    </div>
    <div class="user-info">
        <span>Welcome, <?= session()->get('fullname') ?></span>
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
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
    <div class="welcome-banner">
        <h2>Admin Dashboard</h2>
        <p>Manage your clinic operations efficiently</p>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="color: var(--primary);">👥</div>
            <div class="stat-label">Total Patients</div>
            <div class="stat-value"><?= $totalPatients ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--warning);">📅</div>
            <div class="stat-label">Total Appointments</div>
            <div class="stat-value"><?= $totalAppointments ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--info);">⏳</div>
            <div class="stat-label">Pending</div>
            <div class="stat-value"><?= $pending ?></div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="color: var(--success);">✓</div>
            <div class="stat-label">Completed</div>
            <div class="stat-value"><?= $completed ?></div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <h3>Quick Actions</h3>
        <div class="btn-group" style="margin-top: 1rem;">
            <a href="/patients" class="btn btn-primary">Manage Patients</a>
            <a href="/appointments" class="btn btn-success">Manage Appointments</a>
            <a href="/doctors" class="btn btn-secondary">Manage Doctors</a>
            <a href="/records" class="btn btn-warning">Medical Records</a>
        </div>
    </div>
</div>

</body>
</html>
