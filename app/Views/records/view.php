<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Medical Record - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/records" style="color: white; text-decoration: none;">Medical Records</a></h1>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/records" class="back-btn">Back to Medical Records</a>
    
    <div class="card" style="max-width: 800px; margin: 2rem auto;">
        <h3>Medical Record Details</h3>
        
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm); width: 150px;">Date</td>
                <td style="padding: 0.75rem; font-weight: 500;"><?= date('F d, Y', strtotime($record['record_date'])) ?></td>
            </tr>
            
            <?php if(session()->get('role') !== 'patient'): ?>
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm);">Patient</td>
                <td style="padding: 0.75rem; font-weight: 500;"><?= esc($record['patient_name'] ?? '-') ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if(session()->get('role') !== 'doctor'): ?>
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm);">Doctor</td>
                <td style="padding: 0.75rem; font-weight: 500;">Dr. <?= esc($record['doctor_name'] ?? '-') ?></td>
            </tr>
            <?php endif; ?>
            
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm); vertical-align: top;">Diagnosis</td>
                <td style="padding: 0.75rem;"><?= esc($record['diagnosis']) ?></td>
            </tr>
            
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm); vertical-align: top;">Treatment</td>
                <td style="padding: 0.75rem;"><?= esc($record['treatment']) ?></td>
            </tr>
            
            <?php if(!empty($record['notes'])): ?>
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm); vertical-align: top;">Notes</td>
                <td style="padding: 0.75rem;"><?= esc($record['notes']) ?></td>
            </tr>
            <?php endif; ?>
            
            <?php if(!empty($record['file_path'])): ?>
            <tr>
                <td style="padding: 0.75rem; color: var(--gray-500); font-size: var(--font-size-sm);">Attached File</td>
                <td style="padding: 0.75rem;">
                    <a href="/<?= esc($record['file_path']) ?>" target="_blank" class="btn btn-primary btn-sm">
                        View/Download File
                    </a>
                    <span style="color: var(--gray-400); font-size: var(--font-size-xs); margin-left: 0.5rem;">
                        <?= basename($record['file_path']) ?>
                    </span>
                </td>
            </tr>
            <?php endif; ?>
        </table>
    </div>
</div>

</body>
</html>
