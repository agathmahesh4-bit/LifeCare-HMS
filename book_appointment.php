<?php
// ============================================================
// book_appointment.php  -  Public Appointment Booking
// Project : LifeCare Hospital Management System
// ============================================================

session_start();
require_once 'backend/config/db.php';
require_once 'backend/includes/header.php';

$pageTitle  = 'Book Appointment';
$activePage = 'book';

$message  = '';
$msg_type = 'success';
$booked   = false;

// Date / Time limits
$today      = date('Y-m-d');
$max_date   = date('Y-m-d', strtotime('+3 months'));
$max_date_d = date('d M Y', strtotime('+3 months'));

$current_time_h = (int)date('H');
$current_time_m = (int)date('i');
$now_str        = date('H:i');

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $patient_name = trim(mysqli_real_escape_string($conn, $_POST['patient_name'] ?? ''));
    $patient_age  = (int)($_POST['patient_age'] ?? 0);
    $gender       = $_POST['gender']  ?? '';
    $phone        = trim($_POST['phone'] ?? '');
    $address      = trim(mysqli_real_escape_string($conn, $_POST['address'] ?? ''));
    $doctor_id    = (int)($_POST['doctor_id'] ?? 0);
    $appt_date    = trim($_POST['appointment_date'] ?? '');
    $appt_time    = trim($_POST['appointment_time'] ?? '');

    // --- Validation ---
    if (!$patient_name || !$patient_age || !$gender ||
        !$phone || !$address || !$doctor_id || !$appt_date || !$appt_time) {
        $message  = 'All fields are required. Please fill in every field.';
        $msg_type = 'danger';

    } elseif ($patient_age < 1 || $patient_age > 999) {
        $message  = 'Age must be between 1 and 999 (maximum 3 digits).';
        $msg_type = 'danger';

    } elseif (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        $message  = 'Enter a valid 10-digit Indian mobile number starting with 6, 7, 8, or 9.';
        $msg_type = 'danger';

    } elseif ($appt_date < $today) {
        $message  = 'Appointment date cannot be in the past.';
        $msg_type = 'danger';

    } elseif ($appt_date > $max_date) {
        $message  = "Appointments can only be booked up to 3 months ahead (latest: $max_date_d).";
        $msg_type = 'danger';

    } elseif ($appt_date === $today && $appt_time <= $now_str) {
        $message  = 'For today, please select a future time (after ' . date('h:i A') . ').';
        $msg_type = 'danger';

    } else {
        $gender    = mysqli_real_escape_string($conn, $gender);
        $phone_esc = mysqli_real_escape_string($conn, $phone);
        $appt_date = mysqli_real_escape_string($conn, $appt_date);
        $appt_time = mysqli_real_escape_string($conn, $appt_time);

        // Duplicate slot
        $dup = mysqli_query($conn,
            "SELECT appointment_id FROM appointments
             WHERE doctor_id=$doctor_id
               AND appointment_date='$appt_date'
               AND appointment_time='$appt_time' LIMIT 1");

        if (mysqli_num_rows($dup) > 0) {
            $message  = 'This doctor already has a booking at that date and time. Choose a different slot.';
            $msg_type = 'danger';
        } else {
            // Find or create patient
            $existing = mysqli_query($conn,
                "SELECT patient_id FROM patients WHERE phone='$phone_esc' LIMIT 1");

            if (mysqli_num_rows($existing) > 0) {
                $patient_id = mysqli_fetch_assoc($existing)['patient_id'];
            } else {
                mysqli_query($conn,
                    "INSERT INTO patients (name,age,gender,phone,address)
                     VALUES ('$patient_name',$patient_age,'$gender','$phone_esc','$address')");
                $patient_id = mysqli_insert_id($conn);
            }

            // Insert appointment
            $ok = mysqli_query($conn,
                "INSERT INTO appointments (patient_id,doctor_id,appointment_date,appointment_time,status)
                 VALUES ($patient_id,$doctor_id,'$appt_date','$appt_time','Pending')");

            if ($ok) {
                $appt_id  = mysqli_insert_id($conn);
                $message  = "Appointment booked! Your ID is <strong>#$appt_id</strong>. Status: <em>Pending</em>. We will confirm shortly.";
                $msg_type = 'success';
                $booked   = true;
            } else {
                $message  = 'Something went wrong. Please try again.';
                $msg_type = 'danger';
            }
        }
    }
}

// Doctors dropdown
$doctors_q   = mysqli_query($conn,
    "SELECT doctor_id, name, department FROM doctors ORDER BY department, name ASC");
$doctors_arr = [];
while ($d = mysqli_fetch_assoc($doctors_q)) $doctors_arr[] = $d;

$preselected = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;
?>

<section style="background:linear-gradient(135deg,#1a73e8 0%,#0097a7 60%,#1557b0 100%);padding:52px 0 44px;text-align:center;color:white;">
    <div class="container">
        <div class="hero-badge" style="background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);">
            Appointment Booking
        </div>
        <h1 style="font-size:2.2rem;font-weight:800;margin:14px 0 10px;">Book Your Appointment</h1>
        <p style="opacity:.88;max-width:520px;margin:0 auto;">
            Fill in your details and choose a doctor. We will confirm your appointment shortly.
        </p>
        <div style="margin-top:20px;">
            <a href="<?= BASE_URL ?>/" style="color:rgba(255,255,255,0.75);font-size:.88rem;">Back to Home</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="appt-layout">

            <div class="table-card" style="padding:36px;">
                <h2 style="font-size:1.3rem;font-weight:700;margin-bottom:6px;">Patient and Appointment Details</h2>
                <p style="color:var(--text-light);font-size:.88rem;margin-bottom:28px;">
                    All fields are mandatory. Your phone number is used as your unique patient ID.
                </p>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?= $msg_type ?>">
                        <?php if ($msg_type === 'success'): ?> ✅ <?php else: ?> ⚠️ <?php endif; ?>
                        <?= $message ?>
                    </div>
                <?php endif; ?>

                <?php if (!$booked): ?>
                <form method="POST" action="<?= BASE_URL ?>/book_appointment.php" id="bookingForm">

                    <div style="background:var(--primary-light);border-radius:10px;padding:14px 18px;margin-bottom:20px;">
                        <h3 style="font-size:.92rem;font-weight:700;color:var(--primary);margin:0;">
                            Your Personal Information
                        </h3>
                    </div>

                    <div class="form-group">
                        <label for="patient_name">Full Name</label>
                        <input type="text" id="patient_name" name="patient_name"
                               class="form-control" placeholder="e.g. Ramesh Kumar"
                               maxlength="100" required autocomplete="name"
                               value="<?= htmlspecialchars($_POST['patient_name'] ?? '') ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_age">Age</label>
                            <input type="number" id="patient_age" name="patient_age"
                                   class="form-control" placeholder="e.g. 28"
                                   min="1" max="999" required
                                   value="<?= (int)($_POST['patient_age'] ?? 0) ?: '' ?>">
                            <small style="color:var(--text-light);font-size:.76rem;">Max 3 digits (1-999)</small>
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">-- Select --</option>
                                <?php
                                $genders = ['Male'=>'Male','Female'=>'Female','Other'=>'Other'];
                                foreach ($genders as $val => $label):
                                    $sel = (($_POST['gender'] ?? '') === $val) ? 'selected' : '';
                                ?>
                                    <option value="<?= $val ?>" <?= $sel ?>><?= $label ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Mobile Number (India)</label>
                        <input type="tel" id="phone" name="phone"
                               class="form-control" placeholder="e.g. 9876543210"
                               pattern="[6-9][0-9]{9}" maxlength="10" minlength="10"
                               inputmode="numeric" required autocomplete="tel"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        <small style="color:var(--text-light);font-size:.76rem;">
                            10-digit Indian number starting with 6, 7, 8, or 9. Used as your unique ID.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="address">Home Address</label>
                        <textarea id="address" name="address" class="form-control"
                                  placeholder="Your full home address..." required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <div style="background:var(--accent-light);border-radius:10px;padding:14px 18px;margin:20px 0;">
                        <h3 style="font-size:.92rem;font-weight:700;color:var(--accent);margin:0;">
                            Appointment Details
                        </h3>
                    </div>

                    <div class="form-group">
                        <label for="doctor_id">Select Doctor</label>
                        <?php if ($doctors_arr): ?>
                            <select id="doctor_id" name="doctor_id" class="form-control" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php
                                $cur_dept = '';
                                foreach ($doctors_arr as $doc):
                                    if ($doc['department'] !== $cur_dept) {
                                        if ($cur_dept !== '') echo '</optgroup>';
                                        echo '<optgroup label="' . htmlspecialchars($doc['department']) . '">';
                                        $cur_dept = $doc['department'];
                                    }
                                    $sel = (
                                        (isset($_POST['doctor_id']) && $_POST['doctor_id'] == $doc['doctor_id'])
                                        || $preselected === (int)$doc['doctor_id']
                                    ) ? 'selected' : '';
                                ?>
                                    <option value="<?= $doc['doctor_id'] ?>" <?= $sel ?>>
                                        Dr. <?= htmlspecialchars($doc['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                                <?php if ($cur_dept !== '') echo '</optgroup>'; ?>
                            </select>
                        <?php else: ?>
                            <div class="alert alert-warning">No doctors available yet. Contact the hospital.</div>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Preferred Date</label>
                            <input type="date" id="appointment_date" name="appointment_date"
                                   class="form-control"
                                   min="<?= $today ?>"
                                   max="<?= $max_date ?>"
                                   required
                                   value="<?= htmlspecialchars($_POST['appointment_date'] ?? '') ?>">
                            <small style="color:var(--text-light);font-size:.76rem;">
                                Available: Today to <?= $max_date_d ?>
                            </small>
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Preferred Time</label>
                            <input type="time" id="appointment_time" name="appointment_time"
                                   class="form-control"
                                   min="08:00" max="20:00" step="900"
                                   required
                                   value="<?= htmlspecialchars($_POST['appointment_time'] ?? '') ?>">
                            <small id="time_hint" style="color:var(--text-light);font-size:.76rem;">
                                OPD hours: 8:00 AM to 8:00 PM
                            </small>
                        </div>
                    </div>

                    <div style="background:#fff8e1;border-left:4px solid #f57c00;border-radius:0 8px 8px 0;padding:12px 16px;margin-bottom:20px;font-size:.82rem;color:#795548;">
                        <strong>Booking Rules:</strong>
                        <ul style="margin:6px 0 0 16px;line-height:1.8;">
                            <li>Age: 1 to 999 (max 3 digits only)</li>
                            <li>Phone: exactly 10 digits, starts with 6/7/8/9 (Indian numbers only)</li>
                            <li>Date: today up to <?= $max_date_d ?></li>
                            <li>Time for today: only future times after current time</li>
                            <li>OPD hours: 8:00 AM to 8:00 PM</li>
                        </ul>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
                        Confirm Appointment Booking
                    </button>
                </form>

                <?php else: ?>
                    <div style="text-align:center;padding:30px 0;">
                        <div style="font-size:4rem;margin-bottom:16px;">🎉</div>
                        <h3 style="color:var(--success);margin-bottom:10px;">Booking Confirmed!</h3>
                        <p style="color:var(--text-mid);margin-bottom:24px;">
                            Your appointment has been booked. Our team will contact you shortly.
                        </p>
                        <a href="<?= BASE_URL ?>/book_appointment.php" class="btn btn-primary">Book Another</a>
                        &nbsp;
                        <a href="<?= BASE_URL ?>/" class="btn btn-outline">Go Home</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <div class="appt-sidebar">
                <div class="table-card" style="padding:28px;margin-bottom:20px;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">OPD Timings</h3>
                    <table style="width:100%;font-size:.88rem;">
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0;color:var(--text-mid);">Monday to Friday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">8 AM - 8 PM</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0;color:var(--text-mid);">Saturday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">9 AM - 6 PM</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--text-mid);">Sunday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">10 AM - 4 PM</td>
                        </tr>
                    </table>
                    <div style="background:var(--danger-light);border-radius:8px;padding:12px 14px;margin-top:16px;">
                        <p style="color:var(--danger);font-size:.83rem;font-weight:600;margin:0;">
                            Emergency: 24/7 Available<br>
                            <span style="font-weight:400;">+91 98765 43210</span>
                        </p>
                    </div>
                </div>

                <div class="table-card" style="padding:28px;margin-bottom:20px;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">Before You Visit</h3>
                    <ul style="list-style:none;padding:0;">
                        <?php foreach ([
                            'Carry a valid photo ID',
                            'Bring previous medical reports',
                            'List your current medications',
                            'Arrive 10 minutes before your slot',
                            'Keep phone silent in wards',
                        ] as $tip): ?>
                            <li style="padding:8px 0;border-bottom:1px solid var(--border);color:var(--text-mid);font-size:.88rem;">
                                <?= $tip ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <div class="table-card" style="padding:28px;background:linear-gradient(135deg,#1a73e8,#0097a7);color:white;border:none;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:12px;">Need Help?</h3>
                    <p style="opacity:.88;font-size:.88rem;margin-bottom:12px;">Our team is ready to assist you.</p>
                    <p style="font-weight:700;font-size:1.05rem;">+91 11 2345 6789</p>
                    <p style="opacity:.8;font-size:.83rem;margin-top:4px;">appointments@lifecarehospital.com</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
.appt-layout { display:grid; grid-template-columns:1fr 360px; gap:32px; align-items:start; }
@media (max-width:900px) { .appt-layout { grid-template-columns:1fr; } .appt-sidebar { display:none; } }
@media (max-width:600px) { .appt-layout > .table-card { padding:20px 16px !important; } }
</style>

<script>
(function () {
    var dateInput = document.getElementById('appointment_date');
    var timeInput = document.getElementById('appointment_time');
    var timeHint  = document.getElementById('time_hint');
    var todayStr  = '<?= $today ?>';

    // Round current time UP to next 15-min slot
    var nowH = <?= $current_time_h ?>;
    var nowM = <?= $current_time_m ?>;
    var rem  = nowM % 15;
    if (rem !== 0) nowM = nowM + (15 - rem);
    if (nowM >= 60) { nowH += 1; nowM = 0; }
    if (nowH >= 20) { nowH = 8; } // past OPD close, reset to 8AM next day
    var minTimeToday = pad(nowH) + ':' + pad(nowM);

    function pad(n) { return n < 10 ? '0' + n : '' + n; }

    function formatAMPM(t) {
        var p = t.split(':'), h = parseInt(p[0]), m = p[1];
        var a = h >= 12 ? 'PM' : 'AM';
        h = h % 12 || 12;
        return h + ':' + m + ' ' + a;
    }

    function updateTimeLimits() {
        var sel = dateInput.value;
        if (sel === todayStr) {
            timeInput.min = minTimeToday;
            timeInput.max = '20:00';
            if (timeHint) {
                timeHint.textContent = 'Today: select after ' + formatAMPM(minTimeToday) + ' | OPD closes 8 PM';
                timeHint.style.color = '#f57c00';
            }
            if (timeInput.value && timeInput.value <= minTimeToday) timeInput.value = '';
        } else if (sel > todayStr) {
            timeInput.min = '08:00';
            timeInput.max = '20:00';
            if (timeHint) {
                timeHint.textContent = 'OPD hours: 8:00 AM to 8:00 PM';
                timeHint.style.color = '';
            }
        }
    }

    if (dateInput && timeInput) {
        dateInput.addEventListener('change', updateTimeLimits);
        updateTimeLimits();
    }

    // Phone: digits only, max 10
    var phoneEl = document.getElementById('phone');
    if (phoneEl) {
        phoneEl.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            var ok = /^[6-9][0-9]{9}$/.test(this.value);
            this.style.borderColor = this.value.length === 0 ? '' : (ok ? 'var(--success)' : 'var(--danger)');
        });
    }

    // Age: max 3 chars
    var ageEl = document.getElementById('patient_age');
    if (ageEl) {
        ageEl.addEventListener('input', function () {
            if (this.value.length > 3) this.value = this.value.slice(0, 3);
            var v = parseInt(this.value);
            this.style.borderColor = (!isNaN(v) && v >= 1 && v <= 999) ? 'var(--success)' : 'var(--danger)';
        });
    }

    // Client-side pre-submit validation
    var formEl = document.getElementById('bookingForm');
    if (formEl) {
        formEl.addEventListener('submit', function (e) {
            var ph   = (phoneEl ? phoneEl.value : '');
            var ag   = parseInt(ageEl ? ageEl.value : 0);
            var dv   = dateInput ? dateInput.value : '';
            var tv   = timeInput ? timeInput.value : '';
            var errs = [];

            if (!/^[6-9][0-9]{9}$/.test(ph))
                errs.push('Phone: 10-digit Indian number starting with 6/7/8/9.');
            if (isNaN(ag) || ag < 1 || ag > 999)
                errs.push('Age: must be between 1 and 999.');
            if (dv === todayStr && tv && tv <= minTimeToday)
                errs.push('Time: select a future time after ' + formatAMPM(minTimeToday) + ' for today.');

            if (errs.length > 0) {
                e.preventDefault();
                alert('Please fix the following:\n\n' + errs.join('\n'));
            }
        });
    }
})();
</script>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<?php require_once 'backend/includes/footer.php'; ?>
