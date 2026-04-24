<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Patients - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments">Appointments</a>
        <a href="/patients" class="active">Patients</a>
        <a href="/doctors">Doctors</a>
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
            <h3 style="margin: 0;">Patients</h3>
            <a href="/patients/create" class="btn btn-success">+ Add Patient</a>
        </div>
        
        <div class="search-wrapper" style="margin-bottom: 1.5rem;">
            <form method="get" action="/patients" style="display: flex; gap: 0.5rem;">
                <input type="text" name="search" placeholder="Search patient name..." value="<?= esc($keyword ?? '') ?>">
                <button type="submit" class="search-btn">Search</button>
            </form>
        </div>

        <?php if(empty($patients)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No patients found. <a href="/patients/create">Add your first patient</a></p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Gender</th>
                            <th>Birthdate</th>
                            <th>Contact</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($patients as $p): ?>
                        <tr>
                            <td><strong><?= esc($p['fullname']) ?></strong></td>
                            <td><?= esc($p['gender'] ?? '-') ?></td>
                            <td><?= isset($p['birthdate']) ? date('M d, Y', strtotime($p['birthdate'])) : '-' ?></td>
                            <td><?= esc($p['contact_number'] ?? '-') ?></td>
                            <td><?= esc($p['address'] ?? '-') ?></td>
                            <td>
                                <div class="btn-group">
                                    <a href="/patients/edit/<?= $p['patient_id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                                    <a href="/patients/delete/<?= $p['patient_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this patient?')">Delete</a>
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
