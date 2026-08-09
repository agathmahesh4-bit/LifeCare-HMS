<?php
// ============================================================
// book_appointment.php - Public Appointment Booking Page
// Anyone (visitor) can book an appointment from the website
// Project: Hospital Management System - BCA Semester-5
// ============================================================

session_start();
require_once 'includes/db.php';

$message  = '';
$msg_type = 'success';
$booked   = false;

// ---- Handle Form Submission ----
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitize inputs
    $patient_name = trim(mysqli_real_escape_string($conn, $_POST['patient_name']));
    $patient_age  = (int)$_POST['patient_age'];
    $gender       = mysqli_real_escape_string($conn, $_POST['gender']);
    $phone        = trim(mysqli_real_escape_string($conn, $_POST['phone']));
    $address      = trim(mysqli_real_escape_string($conn, $_POST['address']));
    $doctor_id    = (int)$_POST['doctor_id'];
    $appt_date    = mysqli_real_escape_string($conn, $_POST['appointment_date']);
    $appt_time    = mysqli_real_escape_string($conn, $_POST['appointment_time']);

    // Validate
    if (empty($patient_name) || empty($patient_age) || empty($gender) ||
        empty($phone) || empty($address) || empty($doctor_id) ||
        empty($appt_date) || empty($appt_time)) {
        $message  = "⚠️ All fields are required. Please fill in every field.";
        $msg_type = 'danger';

    } elseif ($patient_age < 1 || $patient_age > 150) {
        $message  = "⚠️ Please enter a valid age between 1 and 150.";
        $msg_type = 'danger';

    } else {
        // Check if selected doctor has a slot already at same date & time
        $dup_check = mysqli_query($conn,
            "SELECT appointment_id FROM appointments
             WHERE doctor_id=$doctor_id
               AND appointment_date='$appt_date'
               AND appointment_time='$appt_time'"
        );

        if (mysqli_num_rows($dup_check) > 0) {
            $message  = "⚠️ This doctor is already booked at that date & time. Please choose a different slot.";
            $msg_type = 'danger';
        } else {
            // Step 1: Register patient (or find existing by phone)
            $check_patient = mysqli_query($conn,
                "SELECT patient_id FROM patients WHERE phone='$phone' LIMIT 1"
            );

            if (mysqli_num_rows($check_patient) > 0) {
                // Patient already exists — use their ID
                $patient_row = mysqli_fetch_assoc($check_patient);
                $patient_id  = $patient_row['patient_id'];
            } else {
                // New patient — insert into patients table
                mysqli_query($conn,
                    "INSERT INTO patients (name, age, gender, phone, address)
                     VALUES ('$patient_name', $patient_age, '$gender', '$phone', '$address')"
                );
                $patient_id = mysqli_insert_id($conn);
            }

            // Step 2: Create appointment
            $insert_appt = mysqli_query($conn,
                "INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, status)
                 VALUES ($patient_id, $doctor_id, '$appt_date', '$appt_time', 'Pending')"
            );

            if ($insert_appt) {
                $appt_id  = mysqli_insert_id($conn);
                $message  = "✅ Appointment booked successfully! Your Appointment ID is <strong>#$appt_id</strong>. Status: <em>Pending</em>. We will confirm shortly.";
                $msg_type = 'success';
                $booked   = true;
            } else {
                $message  = "❌ Something went wrong. Please try again.";
                $msg_type = 'danger';
            }
        }
    }
}

// Fetch all active doctors for the dropdown
$doctors = mysqli_query($conn, "SELECT doctor_id, name, department FROM doctors ORDER BY department, name ASC");
$doctors_arr = [];
while ($d = mysqli_fetch_assoc($doctors)) {
    $doctors_arr[] = $d;
}

// Pre-select doctor if coming from doctor card button (?doctor=ID)
$preselected_doctor = isset($_GET['doctor']) ? (int)$_GET['doctor'] : 0;

$pageTitle  = 'Book Appointment';
$activePage = 'book';
$cssPath    = 'css/style.css';
$homePath   = 'index.php';

require_once 'includes/header.php';
?>

<!-- ====== PAGE HERO ====== -->
<section style="background:linear-gradient(135deg,#1a73e8 0%,#0097a7 60%,#1557b0 100%); padding:52px 0 44px; text-align:center; color:white;">
    <div class="container">
        <div class="hero-badge" style="background:rgba(255,255,255,0.18); border:1px solid rgba(255,255,255,0.3);">📅 Book Appointment</div>
        <h1 style="font-size:2.2rem; font-weight:800; margin:14px 0 10px;">Book Your Appointment</h1>
        <p style="opacity:.88; max-width:520px; margin:0 auto;">
            Fill in your details and choose a doctor to schedule your consultation.
            We'll confirm your appointment as soon as possible.
        </p>
        <div style="margin-top:20px;">
            <a href="index.php" style="color:rgba(255,255,255,0.75); font-size:.88rem;">← Back to Home</a>
        </div>
    </div>
</section>

<!-- ====== BOOKING FORM ====== -->
<section class="section">
    <div class="container">
        <div style="display:grid; grid-template-columns:1fr 380px; gap:36px; align-items:start; flex-wrap:wrap;">

            <!-- ---- LEFT: FORM ---- -->
            <div class="table-card" style="padding:36px;">
                <h2 style="font-size:1.3rem; font-weight:700; margin-bottom:6px; color:var(--text-dark);">
                    🩺 Patient & Appointment Details
                </h2>
                <p style="color:var(--text-light); font-size:.88rem; margin-bottom:28px;">
                    All fields are mandatory. Your phone number is used as your unique ID.
                </p>

                <!-- Alert Message -->
                <?php if (!empty($message)): ?>
                    <div class="alert alert-<?php echo $msg_type; ?>" style="margin-bottom:24px;">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>

                <?php if (!$booked): ?>
                <form method="POST" action="book_appointment.php" id="bookingForm">

                    <!-- ---- Patient Info ---- -->
                    <div style="background:var(--primary-light); border-radius:10px; padding:16px 20px; margin-bottom:22px;">
                        <h3 style="font-size:.92rem; font-weight:700; color:var(--primary); margin-bottom:0;">👤 Your Personal Information</h3>
                    </div>

                    <div class="form-group">
                        <label for="patient_name">Full Name</label>
                        <input type="text" id="patient_name" name="patient_name" class="form-control"
                               placeholder="Enter your full name" required
                               value="<?php echo isset($_POST['patient_name']) ? htmlspecialchars($_POST['patient_name']) : ''; ?>">
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="patient_age">Age</label>
                            <input type="number" id="patient_age" name="patient_age" class="form-control"
                                   placeholder="Your age" min="1" max="150" required
                                   value="<?php echo isset($_POST['patient_age']) ? (int)$_POST['patient_age'] : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender" class="form-control" required>
                                <option value="">-- Select --</option>
                                <option value="Male"   <?php echo (isset($_POST['gender']) && $_POST['gender']=='Male')   ? 'selected' : ''; ?>>♂ Male</option>
                                <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender']=='Female') ? 'selected' : ''; ?>>♀ Female</option>
                                <option value="Other"  <?php echo (isset($_POST['gender']) && $_POST['gender']=='Other')  ? 'selected' : ''; ?>>⚧ Other</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="text" id="phone" name="phone" class="form-control"
                               placeholder="Your 10-digit mobile number" maxlength="15" required
                               value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
                        <small style="color:var(--text-light); font-size:.78rem;">📌 Used as your patient ID. Existing patients are recognized by phone.</small>
                    </div>

                    <div class="form-group">
                        <label for="address">Home Address</label>
                        <textarea id="address" name="address" class="form-control"
                                  placeholder="Your full home address..." required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                    </div>

                    <!-- ---- Appointment Info ---- -->
                    <div style="background:var(--accent-light); border-radius:10px; padding:16px 20px; margin:22px 0;">
                        <h3 style="font-size:.92rem; font-weight:700; color:var(--accent); margin-bottom:0;">📅 Appointment Details</h3>
                    </div>

                    <div class="form-group">
                        <label for="doctor_id">Select Doctor</label>
                        <?php if (count($doctors_arr) > 0): ?>
                            <select id="doctor_id" name="doctor_id" class="form-control" required>
                                <option value="">-- Choose a Doctor --</option>
                                <?php
                                $cur_dept = '';
                                foreach ($doctors_arr as $doc):
                                    // Group doctors by department using optgroup
                                    if ($doc['department'] !== $cur_dept):
                                        if ($cur_dept !== '') echo '</optgroup>';
                                        echo '<optgroup label="' . htmlspecialchars($doc['department']) . '">';
                                        $cur_dept = $doc['department'];
                                    endif;
                                ?>
                                    <option value="<?php echo $doc['doctor_id']; ?>"
                                        <?php echo ((isset($_POST['doctor_id']) && $_POST['doctor_id'] == $doc['doctor_id']) || ($preselected_doctor == $doc['doctor_id'])) ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($doc['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                                <?php if ($cur_dept !== '') echo '</optgroup>'; ?>
                            </select>
                        <?php else: ?>
                            <div class="alert alert-warning">No doctors available yet. Please contact the hospital.</div>
                        <?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="appointment_date">Preferred Date</label>
                            <input type="date" id="appointment_date" name="appointment_date" class="form-control"
                                   min="<?php echo date('Y-m-d'); ?>" required
                                   value="<?php echo isset($_POST['appointment_date']) ? htmlspecialchars($_POST['appointment_date']) : ''; ?>">
                        </div>
                        <div class="form-group">
                            <label for="appointment_time">Preferred Time</label>
                            <input type="time" id="appointment_time" name="appointment_time" class="form-control"
                                   min="08:00" max="20:00" required
                                   value="<?php echo isset($_POST['appointment_time']) ? htmlspecialchars($_POST['appointment_time']) : ''; ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%; justify-content:center; margin-top:8px;">
                        📅 Confirm Appointment Booking
                    </button>
                </form>
                <?php else: ?>
                    <!-- Success State -->
                    <div style="text-align:center; padding:30px 0;">
                        <div style="font-size:4rem; margin-bottom:16px;">🎉</div>
                        <h3 style="color:var(--success); margin-bottom:10px;">Booking Confirmed!</h3>
                        <p style="color:var(--text-mid); margin-bottom:24px;">
                            Your appointment has been successfully booked. Our team will contact you to confirm.
                        </p>
                        <a href="book_appointment.php" class="btn btn-primary">📅 Book Another Appointment</a>
                        &nbsp;
                        <a href="index.php" class="btn btn-outline">🏠 Go to Home</a>
                    </div>
                <?php endif; ?>
            </div>

            <!-- ---- RIGHT: INFO PANEL ---- -->
            <div>
                <!-- Timings -->
                <div class="table-card" style="padding:28px; margin-bottom:20px;">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; color:var(--text-dark);">⏰ OPD Timings</h3>
                    <table style="width:100%; font-size:.88rem;">
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0; color:var(--text-mid);">Monday – Friday</td>
                            <td style="padding:8px 0; font-weight:600; text-align:right;">8:00 AM – 8:00 PM</td>
                        </tr>
                        <tr style="border-bottom:1px solid var(--border);">
                            <td style="padding:8px 0; color:var(--text-mid);">Saturday</td>
                            <td style="padding:8px 0; font-weight:600; text-align:right;">9:00 AM – 6:00 PM</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 0; color:var(--text-mid);">Sunday</td>
                            <td style="padding:8px 0; font-weight:600; text-align:right;">10:00 AM – 4:00 PM</td>
                        </tr>
                    </table>
                    <div style="background:var(--danger-light); border-radius:8px; padding:12px 14px; margin-top:16px;">
                        <p style="color:var(--danger); font-size:.83rem; font-weight:600;">
                            🚑 Emergency: 24/7 Available<br>
                            <span style="font-weight:400;">Call: +91 98765 43210</span>
                        </p>
                    </div>
                </div>

                <!-- Tips -->
                <div class="table-card" style="padding:28px; margin-bottom:20px;">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:16px; color:var(--text-dark);">📋 Before You Visit</h3>
                    <ul style="list-style:none; padding:0;">
                        <?php
                        $tips = [
                            '🪪 Carry a valid photo ID proof',
                            '📄 Bring previous medical reports',
                            '💊 List your current medications',
                            '⏱️ Arrive 10 minutes before slot',
                            '📵 Keep phone on silent in wards',
                        ];
                        foreach ($tips as $tip): ?>
                            <li style="padding:8px 0; border-bottom:1px solid var(--border); color:var(--text-mid); font-size:.88rem;"><?php echo $tip; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

                <!-- Contact -->
                <div class="table-card" style="padding:28px; background:linear-gradient(135deg,#1a73e8,#0097a7); color:white; border:none;">
                    <h3 style="font-size:1rem; font-weight:700; margin-bottom:12px;">📞 Need Help?</h3>
                    <p style="opacity:.88; font-size:.88rem; margin-bottom:12px;">Our team is ready to assist you with your appointment booking.</p>
                    <p style="font-weight:700; font-size:1.05rem;">+91 11 2345 6789</p>
                    <p style="opacity:.8; font-size:.83rem; margin-top:4px;">appointments@lifecarehospital.com</p>
                </div>
            </div>

        </div>
    </div>
</section>

<style>
/* Responsive fix for booking page two-column layout */
@media (max-width: 860px) {
    .container > div[style*="grid-template-columns:1fr 380px"] {
        display: block !important;
    }
    .container > div[style*="grid-template-columns:1fr 380px"] > div:last-child {
        margin-top: 24px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>
