<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment - Clinic System</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>

<div class="header">
    <h1><a href="/patient/dashboard" style="color: white; text-decoration: none;">Clinic System</a></h1>
    <div class="header-nav">
        <a href="/patient/book">Book</a>
        <a href="/patient/appointments">Appointments</a>
        <a href="/records">Medical Records</a>
    </div>
    <div class="user-info">
        <span>Welcome, <?= session()->get('fullname') ?></span>
        <a href="/logout" class="logout-btn">Logout</a>
    </div>
</div>
</div>

<div class="container">
    <a href="/patient/dashboard" class="back-btn">Back to Dashboard</a>
    
    <div class="card" style="max-width: 600px; margin: 2rem auto;">
        <h3>Book New Appointment</h3>
        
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

        <form method="post" action="/patient/book/store">
            <div class="form-group">
                <label for="doctor_id">Select Doctor *</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">-- Select Doctor --</option>
                    <?php foreach($doctors as $doctor): ?>
                        <option value="<?= $doctor['doctor_id'] ?>">
                            Dr. <?= esc($doctor['fullname']) ?> - <?= esc($doctor['specialization'] ?? 'General') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <?php if(empty($doctors)): ?>
                    <p style="color: var(--warning); margin-top: 0.5rem;">No doctors available at the moment.</p>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label for="appointment_date">Appointment Date *</label>
                <input type="date" id="appointment_date" name="appointment_date" required min="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label for="appointment_time">Appointment Time *</label>
                <input type="time" id="appointment_time" name="appointment_time" required>
            </div>

            <div class="form-group">
                <label for="remarks">Remarks (Optional)</label>
                <textarea id="remarks" name="remarks" placeholder="Describe your symptoms or reason for visit..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block">Book Appointment</button>
            <a href="/patient/dashboard" class="btn btn-secondary btn-block" style="margin-top: 0.75rem;">Cancel</a>
        </form>
    </div>
</div>

</body>
</html>
