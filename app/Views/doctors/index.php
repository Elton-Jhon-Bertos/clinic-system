<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Doctors - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments">Appointments</a>
        <a href="/patients">Patients</a>
        <a href="/doctors" class="active">Doctors</a>
        <a href="/records">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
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
            <h3 style="margin: 0;">Doctors</h3>
            <a href="/doctors/create" class="btn btn-success">+ Add Doctor</a>
        </div>
        
        <?php if(empty($doctors)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No doctors found. <a href="/doctors/create">Add your first doctor</a></p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Specialization</th>
                            <th>Contact</th>
                            <th>Email</th>
                            <th>Availability</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($doctors as $d): ?>
                        <tr>
                            <td><strong><?= esc($d['fullname']) ?></strong></td>
                            <td><?= esc($d['specialization'] ?? 'General') ?></td>
                            <td><?= esc($d['contact_number'] ?? '-') ?></td>
                            <td><?= esc($d['email'] ?? '-') ?></td>
                            <td>
                                <span class="status <?= ($d['availability'] ?? 'available') == 'available' ? 'status-confirmed' : 'status-pending' ?>">
                                    <?= ucfirst($d['availability'] ?? 'available') ?>
                                </span>
                            </td>
                            <td>
                                <a href="/doctors/delete/<?= $d['doctor_id'] ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this doctor?')">Delete</a>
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
