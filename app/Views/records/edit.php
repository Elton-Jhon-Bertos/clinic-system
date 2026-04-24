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
    <h1><a href="/records" style="color: white; text-decoration: none;">← Medical Records</a></h1>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>

<div class="container">
    <a href="/records" class="back-btn">Back to Medical Records</a>
    
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <h3>Edit Medical Record #<?= $record['record_id'] ?></h3>
        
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

        <form method="post" action="/records/update/<?= $record['record_id'] ?>">
            <div class="form-group">
                <label for="patient_id">Patient *</label>
                <select id="patient_id" name="patient_id" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach($patients as $patient): ?>
                        <option value="<?= $patient['patient_id'] ?>" 
                                <?= $patient['patient_id'] == $record['patient_id'] ? 'selected' : '' ?>>
                            <?= $patient['fullname'] ?> (ID: <?= $patient['patient_id'] ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="doctor_id">Doctor *</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach($doctors as $doctor): ?>
                        <option value="<?= $doctor['doctor_id'] ?>" 
                                <?= $doctor['doctor_id'] == $record['doctor_id'] ? 'selected' : '' ?>>
                            Dr. <?= $doctor['fullname'] ?> - <?= $doctor['specialization'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="appointment_id">Related Appointment</label>
                <select id="appointment_id" name="appointment_id">
                    <option value="">-- None --</option>
                    <?php foreach($appointments as $apt): ?>
                        <option value="<?= $apt['appointment_id'] ?>" 
                                <?= $apt['appointment_id'] == $record['appointment_id'] ? 'selected' : '' ?>>
                            <?= date('M d, Y', strtotime($apt['appointment_date'])) ?> - 
                            <?= $apt['patient_name'] ?? 'Unknown' ?> (Dr. <?= $apt['doctor_name'] ?? 'Unknown' ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="record_date">Record Date *</label>
                <input type="date" id="record_date" name="record_date" 
                       value="<?= date('Y-m-d', strtotime($record['record_date'])) ?>" required>
            </div>

            <div class="form-group">
                <label for="diagnosis">Diagnosis *</label>
                <textarea id="diagnosis" name="diagnosis" placeholder="Enter diagnosis..." required><?= esc($record['diagnosis']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="treatment">Treatment *</label>
                <textarea id="treatment" name="treatment" placeholder="Enter treatment plan..." required><?= esc($record['treatment']) ?></textarea>
            </div>

            <div class="form-group">
                <label for="notes">Notes (Optional)</label>
                <textarea id="notes" name="notes" placeholder="Additional notes..."><?= esc($record['notes']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Update Record</button>
            <a href="/records/view/<?= $record['record_id'] ?>" class="btn btn-secondary btn-block" style="margin-top: 0.75rem;">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
