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
        <a href="/appointments">Appointments</a>
        <a href="/patients">Patients</a>
        <a href="/doctors">Doctors</a>
        <a href="/medical-records" class="active">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/dashboard" class="back-btn">Back to Dashboard</a>
    
    <div class="page-header">
        <h2>Medical Records</h2>
        <div style="display: flex; gap: 10px; align-items: center;">
            <form method="GET" style="display: flex; gap: 10px;">
                <input type="text" name="search" placeholder="Search records..." 
                       value="<?= esc($keyword ?? '') ?>" 
                       style="padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <button type="submit" class="btn btn-secondary">Search</button>
            </form>
            <a href="/medical-records/create" class="btn btn-primary">Add New Record</a>
        </div>
    </div>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <span>✓</span> <?php echo session()->getFlashdata('success'); ?>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <span>✗</span> <?php echo session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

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
        <table class="data-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Doctor</th>
                    <th>Diagnosis</th>
                    <th>Record Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($records as $record): ?>
                    <tr>
                        <td><?= $record['record_id'] ?></td>
                        <td><?= esc($record['patient_name']) ?></td>
                        <td><?= esc($record['doctor_name']) ?></td>
                        <td><?= esc(substr($record['diagnosis'], 0, 50)) ?>...</td>
                        <td><?= date('M d, Y', strtotime($record['record_date'])) ?></td>
                        <td>
                            <a href="/medical-records/view/<?= $record['record_id'] ?>" 
                               class="btn btn-secondary btn-sm">View</a>
                            <a href="/medical-records/edit/<?= $record['record_id'] ?>" 
                               class="btn btn-primary btn-sm">Edit</a>
                            <a href="/medical-records/delete/<?= $record['record_id'] }" 
                               class="btn btn-danger btn-sm" 
                               onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <div class="pagination">
            <?= $pager->links('default', 'custom_pagination') ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h3>No Medical Records Found</h3>
            <p>There are no medical records in the system yet.</p>
            <a href="/medical-records/create" class="btn btn-primary">Add First Medical Record</a>
        </div>
    <?php endif; ?>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 10px;
}

.page-header h2 {
    margin: 0;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
}

.data-table th,
.data-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e0e0e0;
}

.data-table th {
    background: #f5f5f5;
    font-weight: 600;
    color: #333;
}

.data-table tr:hover {
    background: #f9f9f9;
}

.btn-sm {
    padding: 4px 8px;
    font-size: 12px;
}

.pagination {
    margin-top: 20px;
    text-align: center;
}
</style>

</body>
</html>
