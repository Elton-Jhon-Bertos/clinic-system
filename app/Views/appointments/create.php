<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appointment - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/appointments">Appointments</a>
        <a href="/patients">Patients</a>
        <a href="/doctors">Doctors</a>
        <a href="/records">Medical Records</a>
    </div>
    <div class="user-info">
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>
</div>

<div class="container">
    <a href="/appointments" class="back-btn">Back to Appointments</a>
    
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <h3>Add New Appointment</h3>
        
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

        <form method="post" action="/appointments/store">
            <div class="form-group">
                <label for="patient_id">Patient</label>
                <select id="patient_id" name="patient_id" required>
                    <option value="">-- Select Patient --</option>
                    <?php foreach($patients as $p): ?>
                        <option value="<?= $p['patient_id'] ?>"><?= esc($p['fullname']) ?> (<?= esc($p['email']) ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach($doctors as $d): ?>
                        <option value="<?= $d['doctor_id'] ?>">Dr. <?= esc($d['fullname']) ?> - <?= esc($d['specialization'] ?? 'General') ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="appointment_date">Date</label>
                <input type="date" id="appointment_date" name="appointment_date" required min="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label for="appointment_time">Time</label>
                <input type="time" id="appointment_time" name="appointment_time">
            </div>

            <div class="form-group">
                <label for="remarks">Remarks</label>
                <textarea id="remarks" name="remarks" placeholder="Add any notes or remarks..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Save Appointment</button>
        </form>
    </div>
</div>

</body>
</html>
