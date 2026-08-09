<?php
// ============================================================
// index.php - Public Home Page (UPGRADED)
// New: Doctors Section, Photo Gallery, Book Appointment CTA
// Project: Hospital Management System - BCA Semester-5
// ============================================================

session_start();
require_once 'includes/db.php';

$pageTitle  = 'Home';
$activePage = 'home';
$cssPath    = 'css/style.css';
$homePath   = 'index.php';
$adminPath  = 'admin/';

// ---- Fetch stats ----
$total_doctors      = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM doctors"))[0];
$total_patients     = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM patients"))[0];
$total_appointments = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM appointments"))[0];

// ---- Fetch all doctors for the Doctors section ----
$doctors_result = mysqli_query($conn, "SELECT * FROM doctors ORDER BY department ASC, name ASC");

require_once 'includes/header.php';
?>

<!-- ============================================================
     HERO SECTION
     ============================================================ -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <div class="hero-badge">🏥 LifeCare Hospital Management System</div>
            <h1>Quality Healthcare<br>at Your Fingertips</h1>
            <p>
                A modern Hospital Management System designed to streamline patient care,
                doctor management, and appointment scheduling with ease.
            </p>
            <div class="hero-actions">
                <a href="book_appointment.php" class="btn btn-white btn-lg">📅 Book Appointment</a>
                <a href="#doctors" class="btn btn-lg" style="background:rgba(255,255,255,0.15); color:white; border-color:rgba(255,255,255,0.4);">👨‍⚕️ Our Doctors</a>
                <a href="login.php" class="btn btn-lg" style="background:rgba(255,255,255,0.08); color:rgba(255,255,255,0.75); border-color:rgba(255,255,255,0.25); font-size:.85rem;">🔐 Admin</a>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     QUICK STATS SECTION
     ============================================================ -->
<section class="section section-alt">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">📊 At a Glance</div>
            <h2>Hospital at a Glance</h2>
            <p>Live statistics from our hospital management system</p>
        </div>
        <div class="stats-grid">
            <div class="stat-card fade-in">
                <div class="stat-icon blue">👨‍⚕️</div>
                <div class="stat-number"><?php echo $total_doctors; ?></div>
                <div class="stat-label">Expert Doctors</div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon green">🧑‍🤝‍🧑</div>
                <div class="stat-number"><?php echo $total_patients; ?></div>
                <div class="stat-label">Registered Patients</div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon teal">📅</div>
                <div class="stat-number"><?php echo $total_appointments; ?></div>
                <div class="stat-label">Appointments Booked</div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon orange">⭐</div>
                <div class="stat-number">25+</div>
                <div class="stat-label">Years of Service</div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     ABOUT SECTION
     ============================================================ -->
<section class="section" id="about">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <div class="section-badge">ℹ️ About Us</div>
                <h2>About LifeCare Hospital</h2>
                <p>
                    LifeCare Hospital is committed to providing world-class medical care with
                    compassion and cutting-edge technology. Our dedicated team of professionals
                    ensures the highest standard of healthcare for every patient.
                </p>
                <p>
                    Founded in 2000, we have been serving the community for over 25 years.
                    Our hospital is equipped with modern facilities and experienced doctors
                    across multiple departments.
                </p>
                <ul class="about-points">
                    <li>24/7 Emergency Care Services</li>
                    <li>State-of-the-art Medical Equipment</li>
                    <li>Experienced &amp; Qualified Doctors</li>
                    <li>Patient-Centered Healthcare Approach</li>
                    <li>ISO Certified Healthcare Standards</li>
                </ul>
            </div>
            <div class="about-visual">
                <div class="big-icon">🏥</div>
                <h3 style="margin-top:16px; color:var(--primary); font-weight:700;">LifeCare Hospital</h3>
                <p style="color:var(--text-mid); margin-top:8px;">Excellence in Healthcare Since 2000</p>
                <div style="display:flex; gap:16px; justify-content:center; margin-top:24px; flex-wrap:wrap;">
                    <div style="background:white; padding:14px 20px; border-radius:10px; box-shadow:var(--shadow-sm); text-align:center;">
                        <div style="font-size:1.5rem;">🌟</div>
                        <div style="font-weight:700; color:var(--primary); font-size:1.1rem;">4.9/5</div>
                        <div style="font-size:.78rem; color:var(--text-light);">Patient Rating</div>
                    </div>
                    <div style="background:white; padding:14px 20px; border-radius:10px; box-shadow:var(--shadow-sm); text-align:center;">
                        <div style="font-size:1.5rem;">🏆</div>
                        <div style="font-weight:700; color:var(--primary); font-size:1.1rem;">ISO</div>
                        <div style="font-size:.78rem; color:var(--text-light);">Certified</div>
                    </div>
                    <div style="background:white; padding:14px 20px; border-radius:10px; box-shadow:var(--shadow-sm); text-align:center;">
                        <div style="font-size:1.5rem;">🚑</div>
                        <div style="font-weight:700; color:var(--primary); font-size:1.1rem;">24/7</div>
                        <div style="font-size:.78rem; color:var(--text-light);">Emergency</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     PHOTO GALLERY SECTION  (NEW)
     ============================================================ -->
<section class="section section-alt" id="gallery">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">📷 Our Facility</div>
            <h2>Inside LifeCare Hospital</h2>
            <p>Take a look at our modern facilities designed for your comfort and best care</p>
        </div>

        <div class="gallery-grid">
            <!-- Photo 1: Exterior -->
            <div class="gallery-item gallery-wide">
                <img src="images/hospital_exterior.jpg" alt="LifeCare Hospital Exterior - Modern building front">
                <div class="gallery-caption">
                    <span class="gallery-tag">🏥 Our Hospital</span>
                    <p>LifeCare Hospital — Modern Healthcare Facility</p>
                </div>
            </div>

            <!-- Photo 2: Reception -->
            <div class="gallery-item">
                <img src="images/hospital_reception.jpg" alt="Hospital Reception Area">
                <div class="gallery-caption">
                    <span class="gallery-tag">🛎️ Reception</span>
                    <p>Welcoming Reception & Patient Lobby</p>
                </div>
            </div>

            <!-- Photo 3: Operation Theater -->
            <div class="gallery-item">
                <img src="images/hospital_operation.jpg" alt="Modern Operation Theater">
                <div class="gallery-caption">
                    <span class="gallery-tag">🔬 Operation Theater</span>
                    <p>State-of-the-Art Surgical Suite</p>
                </div>
            </div>

            <!-- Photo 4: Patient Room -->
            <div class="gallery-item">
                <img src="images/hospital_patient_room.jpg" alt="Comfortable Patient Room">
                <div class="gallery-caption">
                    <span class="gallery-tag">🛏️ Patient Room</span>
                    <p>Comfortable & Fully-Equipped Patient Rooms</p>
                </div>
            </div>

            <!-- Photo 5: Doctor Consulting -->
            <div class="gallery-item">
                <img src="images/doctor_consulting.jpg" alt="Doctor Consulting Patient">
                <div class="gallery-caption">
                    <span class="gallery-tag">🩺 Consultation</span>
                    <p>Expert Doctors, Personalized Care</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     OUR DOCTORS SECTION  (NEW)
     ============================================================ -->
<section class="section" id="doctors">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">👨‍⚕️ Medical Team</div>
            <h2>Meet Our Expert Doctors</h2>
            <p>Our highly qualified and experienced doctors are committed to providing you the best healthcare</p>
        </div>

        <?php if (mysqli_num_rows($doctors_result) > 0): ?>
            <div class="doctors-grid">
                <?php
                // Department icons map
                $dept_icons = [
                    'Cardiology'      => '❤️',
                    'Neurology'       => '🧠',
                    'Orthopedics'     => '🦴',
                    'Pediatrics'      => '👶',
                    'General Medicine'=> '💊',
                    'Emergency'       => '🚑',
                    'Radiology'       => '📷',
                    'Surgery'         => '🔬',
                    'Gynecology'      => '🌸',
                    'Dermatology'     => '🌿',
                    'ENT'             => '👂',
                    'Ophthalmology'   => '👁️',
                    'Psychiatry'      => '🧘',
                    'Oncology'        => '🎗️',
                    'Nephrology'      => '🫀',
                    'Urology'         => '💧',
                ];

                // Department avatar colors (cycling)
                $avatar_colors = [
                    '#1a73e8', '#0097a7', '#2e7d32', '#f57c00',
                    '#7b1fa2', '#c62828', '#1565c0', '#00695c'
                ];
                $color_idx = 0;

                while ($doc = mysqli_fetch_assoc($doctors_result)):
                    $icon  = isset($dept_icons[$doc['department']]) ? $dept_icons[$doc['department']] : '🩺';
                    $color = $avatar_colors[$color_idx % count($avatar_colors)];
                    $color_idx++;
                    // Get initials from name
                    $words    = explode(' ', $doc['name']);
                    $initials = '';
                    foreach ($words as $w) {
                        if (!empty($w)) $initials .= strtoupper($w[0]);
                    }
                    $initials = substr($initials, 0, 2);
                ?>
                <div class="doctor-card fade-in">
                    <!-- Doctor Avatar with Initials -->
                    <div class="doctor-avatar" style="background:<?php echo $color; ?>;">
                        <?php echo htmlspecialchars($initials); ?>
                    </div>
                    <!-- Dept Badge -->
                    <div class="doctor-dept-badge">
                        <?php echo $icon; ?> <?php echo htmlspecialchars($doc['department']); ?>
                    </div>
                    <!-- Info -->
                    <h3 class="doctor-name"><?php echo htmlspecialchars($doc['name']); ?></h3>
                    <div class="doctor-info-row">
                        <span>📞</span>
                        <span><?php echo htmlspecialchars($doc['phone']); ?></span>
                    </div>
                    <div class="doctor-info-row">
                        <span>✉️</span>
                        <span><?php echo htmlspecialchars($doc['email']); ?></span>
                    </div>
                    <!-- Book Button -->
                    <a href="book_appointment.php?doctor=<?php echo $doc['doctor_id']; ?>"
                       class="btn btn-primary btn-sm" style="width:100%; justify-content:center; margin-top:16px;">
                        📅 Book Appointment
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">👨‍⚕️</div>
                <p>Doctor profiles will appear here once they are added by the admin.</p>
            </div>
        <?php endif; ?>

        <!-- CTA below doctors -->
        <div style="text-align:center; margin-top:44px;">
            <a href="book_appointment.php" class="btn btn-primary btn-lg">
                📅 Book an Appointment with Our Doctors
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     SERVICES SECTION
     ============================================================ -->
<section class="section section-alt" id="services">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">🩺 Our Services</div>
            <h2>Medical Departments</h2>
            <p>We provide comprehensive healthcare services across multiple specialties</p>
        </div>
        <div class="services-grid">
            <div class="service-card"><span class="service-icon">❤️</span><h3>Cardiology</h3><p>Advanced diagnosis and treatment of heart diseases with modern equipment and expert cardiologists.</p></div>
            <div class="service-card"><span class="service-icon">🧠</span><h3>Neurology</h3><p>Comprehensive neurological care for brain and nervous system disorders with specialized treatment.</p></div>
            <div class="service-card"><span class="service-icon">🦴</span><h3>Orthopedics</h3><p>Expert bone and joint care including sports injuries, fractures, and joint replacement surgeries.</p></div>
            <div class="service-card"><span class="service-icon">👶</span><h3>Pediatrics</h3><p>Specialized healthcare for infants, children, and adolescents in a caring environment.</p></div>
            <div class="service-card"><span class="service-icon">💊</span><h3>General Medicine</h3><p>Primary care services for diagnosis and treatment of common illnesses and preventive healthcare.</p></div>
            <div class="service-card"><span class="service-icon">🚑</span><h3>Emergency Care</h3><p>Round-the-clock emergency medical services with rapid response and critical care facilities.</p></div>
            <div class="service-card"><span class="service-icon">🔬</span><h3>Laboratory</h3><p>State-of-the-art diagnostic laboratory for accurate and timely test results.</p></div>
            <div class="service-card"><span class="service-icon">📷</span><h3>Radiology</h3><p>Advanced imaging services including X-ray, MRI, CT scan and ultrasound diagnostics.</p></div>
        </div>
    </div>
</section>

<!-- ============================================================
     BOOK APPOINTMENT CTA BANNER  (NEW)
     ============================================================ -->
<section class="section" style="background:linear-gradient(135deg,#1a73e8 0%,#0097a7 100%); padding:60px 0;">
    <div class="container" style="text-align:center; color:white;">
        <div style="font-size:2.8rem; margin-bottom:16px;">📅</div>
        <h2 style="font-size:2rem; font-weight:800; margin-bottom:12px;">Ready to Book Your Appointment?</h2>
        <p style="opacity:.88; max-width:520px; margin:0 auto 32px; font-size:1.05rem;">
            Don't wait! Schedule your consultation with our expert doctors today.
            Easy online booking — takes less than 2 minutes.
        </p>
        <div style="display:flex; gap:16px; justify-content:center; flex-wrap:wrap;">
            <a href="book_appointment.php" class="btn btn-white btn-lg">📅 Book Appointment Now</a>
            <a href="#doctors" class="btn btn-lg" style="background:rgba(255,255,255,0.15); color:white; border-color:rgba(255,255,255,0.4);">👨‍⚕️ View Our Doctors</a>
        </div>
    </div>
</section>

<!-- ============================================================
     CONTACT SECTION
     ============================================================ -->
<section class="section section-alt" id="contact">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">📞 Contact Us</div>
            <h2>Get In Touch</h2>
            <p>We are here to help you. Reach out to us through any of the following channels.</p>
        </div>
        <div class="contact-grid">
            <div class="contact-card">
                <span class="c-icon">📍</span>
                <h4>Address</h4>
                <p>123 Healthcare Avenue<br>Medical District<br>New Delhi - 110001</p>
            </div>
            <div class="contact-card">
                <span class="c-icon">📞</span>
                <h4>Phone</h4>
                <p>Main: +91 11 2345 6789<br>Emergency: +91 98765 43210<br>Appointments: +91 11 9876 5432</p>
            </div>
            <div class="contact-card">
                <span class="c-icon">✉️</span>
                <h4>Email</h4>
                <p>info@lifecarehospital.com<br>appointments@lifecarehospital.com<br>emergency@lifecarehospital.com</p>
            </div>
            <div class="contact-card">
                <span class="c-icon">⏰</span>
                <h4>Working Hours</h4>
                <p>Mon – Sat: 8:00 AM – 9:00 PM<br>Sunday: 10:00 AM – 6:00 PM<br>Emergency: 24/7 Open</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
