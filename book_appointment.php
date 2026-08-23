<?php
// ============================================================
// book_appointment.php  ─  Public Appointment Booking
// Location  : book_appointment.php  (project root)
// Project   : LifeCare Hospital Management System
//
// Any visitor can book an appointment — no login required.
// New patients are auto-registered. Returning patients are
// recognised by their phone number.
// ============================================================

session_start();
require_once 'backend/config/db.php';       // DB + BASE_URL
require_once 'backend/includes/header.php'; // Navbar

$pageTitle  = 'Book Appointment';
$activePage = 'book';

$message  = '';
$msg_type = 'success';
$booked   = false;

// ── Handle Booking Submission ────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitise all inputs
    $patient_name = trim(mysqli_real_escape_string($conn, $_POST['patient_name'] ?? ''));
    $patient_age  = (int)($_POST['patient_age'] ?? 0);
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']           ?? '');
    $phone        = trim(mysqli_real_escape_string($conn, $_POST['phone']       ?? ''));
    $address      = trim(mysqli_real_escape_string($conn, $_POST['address']     ?? ''));
    $doctor_id    = (int)($_POST['doctor_id']         ?? 0);
    $appt_date    = mysqli_real_escape_string($conn, $_POST['appointment_date'] ?? '');
    $appt_time    = mysqli_real_escape_string($conn, $_POST['appointment_time'] ?? '');

    // ── Validation ──────────────────────────────────────────
    if (!$patient_name || !$patient_age || !$gender ||
        !$phone        || !$address     || !$doctor_id ||
        !$appt_date    || !$appt_time) {

        $message  = '⚠️ All fields are required. Please fill in every field.';
        $msg_type = 'danger';

    } elseif ($patient_age < 1 || $patient_age > 150) {
        $message  = '⚠️ Please enter a valid age (1 – 150).';
        $msg_type = 'danger';

    } else {
        // ── Duplicate slot check ────────────────────────────
        $dup = mysqli_query($conn,
            "SELECT appointment_id FROM appointments
             WHERE doctor_id    = $doctor_id
               AND appointment_date = '$appt_date'
               AND appointment_time = '$appt_time'
             LIMIT 1"
        );

        if (mysqli_num_rows($dup) > 0) {
            $message  = '⚠️ This doctor already has an appointment at that date &amp; time. '
                      . 'Please choose a different slot.';
            $msg_type = 'danger';

        } else {
            // ── Find or create patient ──────────────────────
            $existing = mysqli_query($conn,
                "SELECT patient_id FROM patients WHERE phone = '$phone' LIMIT 1"
            );

            if (mysqli_num_rows($existing) > 0) {
                $patient_id = mysqli_fetch_assoc($existing)['patient_id'];
            } else {
                mysqli_query($conn,
                    "INSERT INTO patients (name, age, gender, phone, address)
                     VALUES ('$patient_name', $patient_age, '$gender', '$phone', '$address')"
                );
                $patient_id = mysqli_insert_id($conn);
            }

            // ── Insert appointment ──────────────────────────
            $ok = mysqli_query($conn,
                "INSERT INTO appointments (patient_id, doctor_id, appointment_date,
                                           appointment_time, status)
                 VALUES ($patient_id, $doctor_id, '$appt_date', '$appt_time', 'Pending')"
            );

            if ($ok) {
                $appt_id  = mysqli_insert_id($conn);
                $message  = "✅ Appointment booked! Your Appointment ID is <strong>#$appt_id</strong>. "
                          . "Status: <em>Pending</em>. We will confirm shortly.";
                $msg_type = 'success';
                $booked   = true;
            } else {
                $message  = '❌ Something went wrong. Please try again.';
                $msg_type = 'danger';
            }
        }
    }
}

// ── Fetch doctors for dropdown ───────────────────────────────
$doctors_q   = mysqli_query($conn,
    "SELECT doctor_id, name, department FROM doctors ORDER BY department, name ASC"
);
$doctors_arr = [];
while ($d = mysqli_fetch_assoc($doctors_q)) {
    $doctors_arr[] = $d;
}

// Pre-select doctor if coming from a doctor card (?doctor=ID)
$preselected = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;
?>

<!-- ── Page Hero ─────────────────────────────────────────── -->
<section style="background:linear-gradient(135deg,#1a73e8 0%,#0097a7 60%,#1557b0 100%);
                padding:52px 0 44px;text-align:center;color:white;">
    <div class="container">
        <div class="hero-badge"
             style="background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);">
            📅 Book Appointment
        </div>
        <h1 style="font-size:2.2rem;font-weight:800;margin:14px 0 10px;">
            Book Your Appointment
        </h1>
        <p style="opacity:.88;max-width:520px;margin:0 auto;">
            Fill in your details and choose a doctor to schedule your consultation.
            We'll confirm your appointment as soon as possible.
        </p>
        <div style="margin-top:20px;">
            <a href="<?= BASE_URL ?>/"
               style="color:rgba(255,255,255,0.75);font-size:.88rem;">← Back to Home</a>
        </div>
    </div>
</section>

<!-- ── Booking Form ──────────────────────────────────────── -->
<section class="section">
    <div class="container">
        <div style="display:grid;grid-template-columns:1fr 380px;gap:36px;align-items:start;">

            <!-- ── Left: Form ─────────────────────────── -->
            <div class="table-card" style="padding:36px;">
                <h2 style="font-size:1.3rem;font-weight:700;margin-bottom:6px;">
                    🩺 Patient &amp; Appointment Details
                </h2>
                <p style="color:var(--text-light);font-size:.88rem;margin-bottom:28px;">
                    All fields are mandatory. Your phone number is used as your unique ID.
                </p>

                <?php if ($message !== ''): ?>
                    <div class="alert alert-<?= $msg_type ?>"><?= $message ?></div>
                <?php endif; ?>

                <?php if (!$booked): ?>
                <form method="POST"
                      action="<?= BASE_URL ?>/book_appointment.php">

                    <!-- Personal Info heading -->
                    <div style="background:var(--primary-light);border-radius:10px;
                                padding:14px 18px;margin-bottom:20px;">
                        <h3 style="font-size:.92rem;font-weight:700;
                                   color:var(--primary);margin:0;">
                            👤 Your Personal Information
                        </h3>
                    </div>

                    <div class="form-group">
                        <label for="patient_name">Full Name</label>
                        <input type="text" id="patient_name" name="patient_name"
                               class="form-control" placeholder="Enter your full name" required
                               value="<?= htmlspecialchars($_POST['patient_name'] ?? '') ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_age">Age</label>
                            <input type="number" id="patient_age" name="patient_age"
                                   class="form-control" placeholder="Your age"
                                   min="1" max="150" required
                                   value="<?= (int)($_POST['patient_age'] ?? 0) ?: '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">-- Select --</option>
                                <?php
                                $genders = ['Male' => '♂ Male', 'Female' => '♀ Female', 'Other' => '⚧ Other'];
                                foreach ($genders as $val => $label):
                                    $sel = (($_POST['gender'] ?? '') === $val) ? 'selected' : '';
                                ?>
                                    <option value="<?= $val ?>" <?= $sel ?>>
                                        <?= $label ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone"
                               class="form-control"
                               placeholder="Your 10-digit mobile number"
                               maxlength="15" required
                               value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        <small style="color:var(--text-light);font-size:.78rem;">
                            📌 Existing patients are recognised by phone number.
                        </small>
                    </div>

                    <div class="form-group">
                        <label for="address">Home Address</label>
                        <textarea id="address" name="address" class="form-control"
                                  placeholder="Your full home address…"
                                  required><?= htmlspecialchars($_POST['address'] ?? '') ?></textarea>
                    </div>

                    <!-- Appointment Info heading -->
                    <div style="background:var(--accent-light);border-radius:10px;
                                padding:14px 18px;margin:20px 0;">
                        <h3 style="font-size:.92rem;font-weight:700;
                                   color:var(--accent);margin:0;">
                            📅 Appointment Details
                        </h3>
                    </div>

                    <div class="form-group">
                        <label for="doctor_id">Select Doctor</label>
                        <?php if ($doctors_arr): ?>
                            <select id="doctor_id" name="doctor_id"
                                    class="form-control" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php
                                $cur_dept = '';
                                foreach ($doctors_arr as $doc):
                                    // Group by department using <optgroup>
                                    if ($doc['department'] !== $cur_dept) {
                                        if ($cur_dept !== '') echo '</optgroup>';
                                        echo '<optgroup label="'
                                            . htmlspecialchars($doc['department']) . '">';
                                        $cur_dept = $doc['department'];
                                    }
                                    $sel = (
                                        (isset($_POST['doctor_id']) && $_POST['doctor_id'] == $doc['doctor_id'])
                                        || $preselected === (int)$doc['doctor_id']
                                    ) ? 'selected' : '';
                                ?>
                                    <option value="<?= $doc['doctor_id'] ?>" <?= $sel ?>>
                                        <?= htmlspecialchars($doc['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                                <?php if ($cur_dept !== '') echo '</optgroup>'; ?>
                            </select>
                        <?php else: ?>
                            <div class="alert alert-warning">
                                No doctors available yet. Please contact the hospital directly.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Preferred Date</label>
                            <input type="date" id="appointment_date" name="appointment_date"
                                   class="form-control"
                                   min="<?= date('Y-m-d') ?>" required
                                   value="<?= htmlspecialchars($_POST['appointment_date'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Preferred Time</label>
                            <input type="time" id="appointment_time" name="appointment_time"
                                   class="form-control"
                                   min="08:00" max="20:00" required
                                   value="<?= htmlspecialchars($_POST['appointment_time'] ?? '') ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg"
                            style="width:100%;justify-content:center;margin-top:8px;">
                        📅 Confirm Appointment Booking
                    </button>
                </form>

                <?php else: ?>
                    <!-- ── Booking success state ─── -->
                    <div style="text-align:center;padding:30px 0;">
                        <div style="font-size:4rem;margin-bottom:16px;">🎉</div>
                        <h3 style="color:var(--success);margin-bottom:10px;">
                            Booking Confirmed!
                        </h3>
                        <p style="color:var(--text-mid);margin-bottom:24px;">
                            Your appointment has been booked. Our team will contact you shortly.
                        </p>
                        <a href="<?= BASE_URL ?>/book_appointment.php"
                           class="btn btn-primary">📅 Book Another</a>
                        &nbsp;
                        <a href="<?= BASE_URL ?>/" class="btn btn-outline">🏠 Go Home</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ── Right: Info Panel ──────────────────── -->
            <div>
                <!-- OPD Timings -->
                <div class="table-card" style="padding:28px;margin-bottom:20px;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">
                        ⏰ OPD Timings
                    </h3>
                    <table style="width:100%;font-size:.88rem;">
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0;color:var(--text-mid);">Monday – Friday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">8:00 AM – 8:00 PM</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0;color:var(--text-mid);">Saturday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">9:00 AM – 6:00 PM</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0;color:var(--text-mid);">Sunday</td>
                            <td style="padding:8px 0;font-weight:600;text-align:right;">10:00 AM – 4:00 PM</td>
                        </tr>
                    </table>
                    <div style="background:var(--danger-light);border-radius:8px;
                                padding:12px 14px;margin-top:16px;">
                        <p style="color:var(--danger);font-size:.83rem;font-weight:600;margin:0;">
                            🚑 Emergency: 24/7 Available<br>
                            <span style="font-weight:400;">Call: +91 98765 43210</span>
                        </p>
                    </div>
                </div>

                <!-- Before You Visit Tips -->
                <div class="table-card" style="padding:28px;margin-bottom:20px;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:16px;">
                        📋 Before You Visit
                    </h3>
                    <ul style="list-style:none;padding:0;">
                        <?php
                        $tips = [
                            '🪪 Carry a valid photo ID proof',
                            '📄 Bring previous medical reports',
                            '💊 List your current medications',
                            '⏱️ Arrive 10 minutes before slot',
                            '📵 Keep phone on silent in wards',
                        ];
                        foreach ($tips as $tip):
                        ?>
                            <li style="padding:8px 0;border-bottom:1px solid var(--border);
                                       color:var(--text-mid);font-size:.88rem;">
                                <?= $tip ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact Card -->
                <div class="table-card"
                     style="padding:28px;background:linear-gradient(135deg,#1a73e8,#0097a7);
                            color:white;border:none;">
                    <h3 style="font-size:1rem;font-weight:700;margin-bottom:12px;">
                        📞 Need Help?
                    </h3>
                    <p style="opacity:.88;font-size:.88rem;margin-bottom:12px;">
                        Our team is ready to assist with your booking.
                    </p>
                    <p style="font-weight:700;font-size:1.05rem;">+91 11 2345 6789</p>
                    <p style="opacity:.8;font-size:.83rem;margin-top:4px;">
                        appointments@lifecarehospital.com
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Responsive: stack columns on small screens */
@media (max-width: 860px) {
    .container > div[style*="grid-template-columns:1fr 380px"] {
        display: block !important;
    }
    .container > div[style*="grid-template-columns:1fr 380px"] > div:last-child {
        margin-top: 24px;
    }
}
</style>

<script src="<?= BASE_URL ?>/frontend/js/main.js"></script>
<?php require_once 'backend/includes/footer.php'; ?>
