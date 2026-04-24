<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Patients - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/doctor/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div>
        <a href="/doctor/dashboard">Dashboard</a>
        <a href="/doctor/appointments">Appointments</a>
        <a href="/logout">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/doctor/dashboard" class="back-btn">Back to Dashboard</a>
    
    <div class="card">
        <h3>Patients I've Consulted</h3>
        
        <?php if(empty($patients)): ?>
            <p style="text-align: center; color: var(--gray-500); padding: 2rem;">No patients yet.</p>
        <?php else: ?>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Gender</th>
                            <th>Birthdate</th>
                            <th>Contact</th>
                            <th>Address</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($patients as $patient): ?>
                        <tr>
                            <td><strong><?= esc($patient['fullname']) ?></strong></td>
                            <td><?= esc($patient['email'] ?? '-') ?></td>
                            <td><?= esc($patient['gender'] ?? '-') ?></td>
                            <td><?= isset($patient['birthdate']) ? date('M d, Y', strtotime($patient['birthdate'])) : '-' ?></td>
                            <td><?= esc($patient['contact_number'] ?? '-') ?></td>
                            <td><?= esc($patient['address'] ?? '-') ?></td>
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
