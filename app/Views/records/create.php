<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Medical Record - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/records" style="color: white; text-decoration: none;">← Medical Records</a></h1>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/records" class="back-btn">Back to Medical Records</a>
    
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <h3>Add Medical Record</h3>
        
        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-error">
                <span>⚠️</span>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>

        <?php if(isset($errors) && !empty($errors)): ?>
            <div class="alert alert-error">
                <span>⚠️</span>
                <div>
                    <?php foreach($errors as $error): ?>
                        <p style="margin: 0;"><?= $error ?></p>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="/records/store" enctype="multipart/form-data">
            <div class="form-group">
                <label for="appointment_id">Select Appointment *</label>
                <select id="appointment_id" name="appointment_id" required>
                    <option value="">-- Select Completed Appointment --</option>
                    <?php foreach($appointments as $apt): ?>
                        <option value="<?= $apt['appointment_id'] ?>">
                            <?= date('M d, Y', strtotime($apt['appointment_date'])) ?> - 
                            <?= $apt['patient_name'] ?> (Dr. <?= $apt['doctor_name'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if(empty($appointments)): ?>
                    <p style="color: var(--warning); margin-top: 0.5rem;">No completed appointments found.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="diagnosis">Diagnosis *</label>
                <textarea id="diagnosis" name="diagnosis" placeholder="Enter diagnosis..." required></textarea>
            </div>

            <div class="form-group">
                <label for="treatment">Treatment *</label>
                <textarea id="treatment" name="treatment" placeholder="Enter treatment plan..." required></textarea>
            </div>

            <div class="form-group">
                <label for="notes">Notes (Optional)</label>
                <textarea id="notes" name="notes" placeholder="Additional notes..."></textarea>
            </div>

            <div class="form-group">
                <label for="file">Upload File (PDF/Image, max 2MB)</label>
                <input type="file" id="file" name="file" accept=".pdf,.jpg,.jpeg,.png">
                <small style="color: var(--gray-500); font-size: var(--font-size-xs);">Allowed: PDF, JPG, PNG (Max 2MB)</small>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Save Record</button>
            <a href="/records" class="btn btn-secondary btn-block" style="margin-top: 0.75rem;">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
