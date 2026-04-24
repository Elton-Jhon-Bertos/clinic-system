<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medical Record - Clinic System</title>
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
    <a href="javascript:history.back()" class="back-btn">Back</a>
    
    <h2>Edit Medical Record</h2>

    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-error">
            <strong>Please fix the following errors:</strong>
            <ul>
                <?php foreach(session()->getFlashdata('errors') as $error): ?>
                    <li><?= esc($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form action="/medical-records/update/<?= $record['record_id'] ?>" method="POST">
            <div class="form-section">
                <h3>Patient & Doctor Information</h3>
                <div class="form-group">
                    <label for="patient_id">Patient *</label>
                    <select name="patient_id" id="patient_id" required>
                        <option value="">Select Patient</option>
                        <?php foreach($patients as $patient): ?>
                            <option value="<?= $patient['patient_id'] ?>" 
                                    <?= $patient['patient_id'] == $record['patient_id'] ? 'selected' : '' ?>>
                                <?= esc($patient['fullname']) ?> (ID: <?= $patient['patient_id'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="doctor_id">Doctor *</label>
                    <select name="doctor_id" id="doctor_id" required>
                        <option value="">Select Doctor</option>
                        <?php foreach($doctors as $doctor): ?>
                            <option value="<?= $doctor['doctor_id'] ?>" 
                                    <?= $doctor['doctor_id'] == $record['doctor_id'] ? 'selected' : '' ?>>
                                Dr. <?= esc($doctor['fullname']) ?> - 
                                <?= esc($doctor['specialization']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="appointment_id">Related Appointment</label>
                    <select name="appointment_id" id="appointment_id">
                        <option value="">Select Appointment (Optional)</option>
                        <?php foreach($appointments as $appointment): ?>
                            <option value="<?= $appointment['appointment_id'] ?>" 
                                    <?= $appointment['appointment_id'] == $record['appointment_id'] ? 'selected' : '' ?>>
                                Appointment #<?= $appointment['appointment_id'] ?> - 
                                <?= date('M d, Y', strtotime($appointment['appointment_date'])) ?> 
                                at <?= date('h:i A', strtotime($appointment['appointment_time'])) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-section">
                <h3>Medical Details</h3>
                <div class="form-group">
                    <label for="record_date">Record Date *</label>
                    <input type="date" id="record_date" name="record_date" 
                           value="<?= date('Y-m-d', strtotime($record['record_date'])) ?>" required>
                </div>

                <div class="form-group">
                    <label for="diagnosis">Diagnosis *</label>
                    <textarea id="diagnosis" name="diagnosis" rows="4" required><?= esc($record['diagnosis']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="treatment">Treatment *</label>
                    <textarea id="treatment" name="treatment" rows="4" required><?= esc($record['treatment']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="notes">Additional Notes</label>
                    <textarea id="notes" name="notes" rows="3"><?= esc($record['notes']) ?></textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Medical Record</button>
                <a href="/medical-records/view/<?= $record['record_id'] ?>" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<style>
.form-container {
    background: white;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    margin-top: 20px;
    max-width: 800px;
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #e0e0e0;
}

.form-section:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.form-section h3 {
    color: #333;
    margin-bottom: 20px;
    font-size: 18px;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    color: #555;
    margin-bottom: 8px;
    font-weight: 500;
}

.form-group input[type="text"],
.form-group input[type="date"],
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 14px;
    box-sizing: border-box;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #007bff;
}

.form-group textarea {
    resize: vertical;
    min-height: 80px;
}

.form-actions {
    display: flex;
    gap: 10px;
    justify-content: flex-end;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #e0e0e0;
}
</style>

</body>
</html>
