<?php
// ============================================================
// index.php  ─  Public Home Page
// Location  : index.php  (project root)
// Project   : LifeCare Hospital Management System
// ============================================================

session_start();
require_once 'backend/config/db.php';       // DB connection + BASE_URL
require_once 'backend/includes/header.php'; // Common navbar

// Page meta
$pageTitle  = 'Home';
$activePage = 'home';

// ── Live stats (null-safe) ───────────────────────────────────
function safe_count($conn, $sql) {
    $r = mysqli_query($conn, $sql);
    if (!$r) return 0;
    $row = mysqli_fetch_row($r);
    return $row ? (int)$row[0] : 0;
}

$total_doctors      = safe_count($conn, "SELECT COUNT(*) FROM doctors");
$total_patients     = safe_count($conn, "SELECT COUNT(*) FROM patients");
$total_appointments = safe_count($conn, "SELECT COUNT(*) FROM appointments");

// ── All doctors for the "Our Doctors" section ────────────────
$doctors_result = mysqli_query($conn,
    "SELECT * FROM doctors ORDER BY department ASC, name ASC"
);
if (!$doctors_result) $doctors_result = null;
?>

<!-- ============================================================
     HERO  (with background image)
     ============================================================ -->
<section class="hero hero-bg">
    <!-- Background image layer -->
    <div class="hero-img-bg"
         style="background-image: url('<?= BASE_URL ?>/frontend/images/hero_bg.jpg');"></div>
    <!-- Dark gradient overlay so text stays readable -->
    <div class="hero-overlay"></div>

    <div class="container" style="position:relative; z-index:2;">
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:48px;
                    align-items:center; min-height:520px;">

            <!-- Left: Text Content -->
            <div class="hero-content" style="text-align:left; padding:0;">
                <div class="hero-badge"
                     style="background:rgba(255,255,255,0.18);
                            border:1px solid rgba(255,255,255,0.35);
                            display:inline-flex; margin-bottom:20px;">
                    🏥 LifeCare Hospital Management System
                </div>
                <h1 style="font-size:3rem; line-height:1.2; margin-bottom:18px;
                            text-shadow: 0 2px 12px rgba(0,0,0,0.4);">
                    Quality Healthcare<br>
                    <span style="color:#7ecfff;">at Your Fingertips</span>
                </h1>
                <p style="font-size:1.05rem; opacity:.92; max-width:460px;
                           line-height:1.7; margin-bottom:32px;
                           text-shadow:0 1px 6px rgba(0,0,0,0.35);">
                    A modern Hospital Management System designed to streamline
                    patient care, doctor management, and appointment scheduling
                    with ease and efficiency.
                </p>
                <div class="hero-actions" style="justify-content:flex-start; flex-wrap:wrap; gap:14px;">
                    <a href="<?= BASE_URL ?>/book_appointment.php"
                       class="btn btn-white btn-lg"
                       style="font-size:1rem; padding:14px 28px;
                              box-shadow:0 4px 20px rgba(0,0,0,0.25);">
                        📅 Book Appointment
                    </a>
                    <a href="#doctors"
                       class="btn btn-lg"
                       style="background:rgba(255,255,255,0.18); color:white;
                              border-color:rgba(255,255,255,0.5); font-size:1rem;
                              padding:14px 28px; backdrop-filter:blur(4px);">
                        👨‍⚕️ Our Doctors
                    </a>
                </div>
                <div style="margin-top:36px; opacity:.6; font-size:.82rem;
                            letter-spacing:1px; color:white;">
                    ↓ &nbsp; SCROLL TO EXPLORE
                </div>
            </div>

            <!-- Right: Floating Stats Cards -->
            <div style="display:flex; flex-direction:column; gap:16px; align-items:flex-end;">
                <div style="background:rgba(255,255,255,0.13); backdrop-filter:blur(12px);
                            border:1px solid rgba(255,255,255,0.25); border-radius:16px;
                            padding:22px 28px; color:white; width:260px;
                            box-shadow:0 8px 32px rgba(0,0,0,0.2);">
                    <div style="font-size:2rem; margin-bottom:4px;">🏆</div>
                    <div style="font-size:1.6rem; font-weight:800;"><?= $total_doctors ?>+</div>
                    <div style="opacity:.8; font-size:.9rem; margin-top:2px;">Expert Doctors</div>
                    <div style="font-size:.75rem; opacity:.6; margin-top:6px;">Across multiple departments</div>
                </div>
                <div style="background:rgba(26,115,232,0.75); backdrop-filter:blur(12px);
                            border:1px solid rgba(255,255,255,0.2); border-radius:16px;
                            padding:22px 28px; color:white; width:280px;
                            box-shadow:0 8px 32px rgba(0,0,0,0.25);">
                    <div style="font-size:2rem; margin-bottom:4px;">🧑‍🤝‍🧑</div>
                    <div style="font-size:1.6rem; font-weight:800;"><?= $total_patients ?>+</div>
                    <div style="opacity:.85; font-size:.9rem; margin-top:2px;">Happy Patients</div>
                    <div style="font-size:.75rem; opacity:.65; margin-top:6px;">Trusted by families since 2000</div>
                </div>
                <div style="background:rgba(0,151,167,0.75); backdrop-filter:blur(12px);
                            border:1px solid rgba(255,255,255,0.2); border-radius:16px;
                            padding:22px 28px; color:white; width:240px;
                            box-shadow:0 8px 32px rgba(0,0,0,0.2);">
                    <div style="font-size:2rem; margin-bottom:4px;">🚑</div>
                    <div style="font-size:1.6rem; font-weight:800;">24 / 7</div>
                    <div style="opacity:.85; font-size:.9rem; margin-top:2px;">Emergency Care</div>
                    <div style="font-size:.75rem; opacity:.65; margin-top:6px;">Always here when you need us</div>
                </div>
            </div>

        </div>
    </div>

    <style>
    @media (max-width: 800px) {
        .hero-bg .container > div[style*="grid-template-columns"] {
            grid-template-columns: 1fr !important;
        }
        .hero-bg .container > div > div:last-child { display:none !important; }
        .hero-bg h1 { font-size:2rem !important; }
    }
    </style>
</section>

<!-- ============================================================
     STATS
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
                <div class="stat-number"><?= $total_doctors ?></div>
                <div class="stat-label">Expert Doctors</div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon green">🧑‍🤝‍🧑</div>
                <div class="stat-number"><?= $total_patients ?></div>
                <div class="stat-label">Registered Patients</div>
            </div>
            <div class="stat-card fade-in">
                <div class="stat-icon teal">📅</div>
                <div class="stat-number"><?= $total_appointments ?></div>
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
     ABOUT
     ============================================================ -->
<section class="section" id="about">
    <div class="container">
        <div class="about-grid">
            <!-- Text -->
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

            <!-- Visual -->
            <div class="about-visual">
                <div class="big-icon">🏥</div>
                <h3 style="margin-top:16px;color:var(--primary);font-weight:700;">LifeCare Hospital</h3>
                <p style="color:var(--text-mid);margin-top:8px;">Excellence in Healthcare Since 2000</p>
                <div style="display:flex;gap:16px;justify-content:center;margin-top:24px;flex-wrap:wrap;">
                    <div style="background:white;padding:14px 20px;border-radius:10px;box-shadow:var(--shadow-sm);text-align:center;">
                        <div style="font-size:1.5rem;">🌟</div>
                        <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">4.9/5</div>
                        <div style="font-size:.78rem;color:var(--text-light);">Patient Rating</div>
                    </div>
                    <div style="background:white;padding:14px 20px;border-radius:10px;box-shadow:var(--shadow-sm);text-align:center;">
                        <div style="font-size:1.5rem;">🏆</div>
                        <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">ISO</div>
                        <div style="font-size:.78rem;color:var(--text-light);">Certified</div>
                    </div>
                    <div style="background:white;padding:14px 20px;border-radius:10px;box-shadow:var(--shadow-sm);text-align:center;">
                        <div style="font-size:1.5rem;">🚑</div>
                        <div style="font-weight:700;color:var(--primary);font-size:1.1rem;">24/7</div>
                        <div style="font-size:.78rem;color:var(--text-light);">Emergency</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     PHOTO GALLERY
     ============================================================ -->
<section class="section section-alt" id="gallery">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">📷 Our Facility</div>
            <h2>Inside LifeCare Hospital</h2>
            <p>Take a look at our modern facilities designed for your comfort and best care</p>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item gallery-wide">
                <img src="<?= BASE_URL ?>/frontend/images/hospital_exterior.jpg"
                     alt="LifeCare Hospital Exterior">
                <div class="gallery-caption">
                    <span class="gallery-tag">🏥 Our Hospital</span>
                    <p>LifeCare Hospital — Modern Healthcare Facility</p>
                </div>
            </div>
            <div class="gallery-item">
                <img src="<?= BASE_URL ?>/frontend/images/hospital_reception.jpg"
                     alt="Hospital Reception Area">
                <div class="gallery-caption">
                    <span class="gallery-tag">🛎️ Reception</span>
                    <p>Welcoming Reception &amp; Patient Lobby</p>
                </div>
            </div>
            <div class="gallery-item">
                <img src="<?= BASE_URL ?>/frontend/images/hospital_operation.jpg"
                     alt="Modern Operation Theater">
                <div class="gallery-caption">
                    <span class="gallery-tag">🔬 Operation Theater</span>
                    <p>State-of-the-Art Surgical Suite</p>
                </div>
            </div>
            <div class="gallery-item">
                <img src="<?= BASE_URL ?>/frontend/images/hospital_patient_room.jpg"
                     alt="Comfortable Patient Room">
                <div class="gallery-caption">
                    <span class="gallery-tag">🛏️ Patient Room</span>
                    <p>Comfortable &amp; Fully-Equipped Patient Rooms</p>
                </div>
            </div>
            <div class="gallery-item">
                <img src="<?= BASE_URL ?>/frontend/images/doctor_consulting.jpg"
                     alt="Doctor Consulting Patient">
                <div class="gallery-caption">
                    <span class="gallery-tag">🩺 Consultation</span>
                    <p>Expert Doctors, Personalized Care</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ============================================================
     OUR DOCTORS
     ============================================================ -->
<section class="section" id="doctors">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">👨‍⚕️ Medical Team</div>
            <h2>Meet Our Expert Doctors</h2>
            <p>Our highly qualified doctors are committed to providing you the best healthcare</p>
        </div>

        <?php if (mysqli_num_rows($doctors_result) > 0): ?>
            <div class="doctors-grid">
                <?php
                // Department → icon map
                $dept_icons = [
                    'Cardiology'       => '❤️',
                    'Neurology'        => '🧠',
                    'Orthopedics'      => '🦴',
                    'Pediatrics'       => '👶',
                    'General Medicine' => '💊',
                    'Emergency'        => '🚑',
                    'Radiology'        => '📷',
                    'Surgery'          => '🔬',
                    'Gynecology'       => '🌸',
                    'Dermatology'      => '🌿',
                    'ENT'              => '👂',
                    'Ophthalmology'    => '👁️',
                    'Psychiatry'       => '🧘',
                    'Oncology'         => '🎗️',
                    'Nephrology'       => '🫀',
                    'Urology'          => '💧',
                ];

                // Cycling avatar background colours
                $avatar_colors = [
                    '#1a73e8','#0097a7','#2e7d32','#f57c00',
                    '#7b1fa2','#c62828','#1565c0','#00695c',
                ];
                $color_idx = 0;

                while ($doc = mysqli_fetch_assoc($doctors_result)):
                    $icon   = $dept_icons[$doc['department']] ?? '🩺';
                    $color  = $avatar_colors[$color_idx % count($avatar_colors)];
                    $color_idx++;
                    // Build two-letter initials from the doctor's name
                    $words    = explode(' ', $doc['name']);
                    $initials = '';
                    foreach ($words as $w) {
                        if ($w !== '') $initials .= strtoupper($w[0]);
                    }
                    $initials = substr($initials, 0, 2);
                ?>
                <div class="doctor-card fade-in">
                    <!-- Coloured initials avatar -->
                    <div class="doctor-avatar" style="background:<?= $color ?>;">
                        <?= htmlspecialchars($initials) ?>
                    </div>
                    <!-- Department badge -->
                    <div class="doctor-dept-badge">
                        <?= $icon ?> <?= htmlspecialchars($doc['department']) ?>
                    </div>
                    <!-- Doctor details -->
                    <h3 class="doctor-name"><?= htmlspecialchars($doc['name']) ?></h3>
                    <div class="doctor-info-row">
                        <span>📞</span><span><?= htmlspecialchars($doc['phone']) ?></span>
                    </div>
                    <div class="doctor-info-row">
                        <span>✉️</span><span><?= htmlspecialchars($doc['email']) ?></span>
                    </div>
                    <!-- Book button pre-selects this doctor -->
                    <a href="<?= BASE_URL ?>/book_appointment.php?doctor=<?= $doc['doctor_id'] ?>"
                       class="btn btn-primary btn-sm"
                       style="width:100%;justify-content:center;margin-top:16px;">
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

        <div style="text-align:center;margin-top:44px;">
            <a href="<?= BASE_URL ?>/book_appointment.php" class="btn btn-primary btn-lg">
                📅 Book an Appointment with Our Doctors
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     SERVICES
     ============================================================ -->
<section class="section section-alt" id="services">
    <div class="container">
        <div class="section-header">
            <div class="section-badge">🩺 Our Services</div>
            <h2>Medical Departments</h2>
            <p>Comprehensive healthcare services across multiple specialties</p>
        </div>
        <div class="services-grid">
            <div class="service-card"><span class="service-icon">❤️</span><h3>Cardiology</h3><p>Advanced diagnosis and treatment of heart diseases with modern equipment.</p></div>
            <div class="service-card"><span class="service-icon">🧠</span><h3>Neurology</h3><p>Comprehensive neurological care for brain and nervous system disorders.</p></div>
            <div class="service-card"><span class="service-icon">🦴</span><h3>Orthopedics</h3><p>Expert bone and joint care including sports injuries and joint replacement.</p></div>
            <div class="service-card"><span class="service-icon">👶</span><h3>Pediatrics</h3><p>Specialized healthcare for infants, children, and adolescents.</p></div>
            <div class="service-card"><span class="service-icon">💊</span><h3>General Medicine</h3><p>Primary care for diagnosis and treatment of common illnesses.</p></div>
            <div class="service-card"><span class="service-icon">🚑</span><h3>Emergency Care</h3><p>Round-the-clock emergency services with rapid response team.</p></div>
            <div class="service-card"><span class="service-icon">🔬</span><h3>Laboratory</h3><p>State-of-the-art diagnostics for accurate and timely test results.</p></div>
            <div class="service-card"><span class="service-icon">📷</span><h3>Radiology</h3><p>Advanced imaging: X-ray, MRI, CT scan, and ultrasound services.</p></div>
        </div>
    </div>
</section>

<!-- ============================================================
     APPOINTMENT CTA BANNER
     ============================================================ -->
<section class="section"
         style="background:linear-gradient(135deg,#1a73e8 0%,#0097a7 100%);padding:60px 0;">
    <div class="container" style="text-align:center;color:white;">
        <div style="font-size:2.8rem;margin-bottom:16px;">📅</div>
        <h2 style="font-size:2rem;font-weight:800;margin-bottom:12px;">
            Ready to Book Your Appointment?
        </h2>
        <p style="opacity:.88;max-width:520px;margin:0 auto 32px;font-size:1.05rem;">
            Schedule your consultation with our expert doctors today.
            Easy online booking — takes less than 2 minutes.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
            <a href="<?= BASE_URL ?>/book_appointment.php" class="btn btn-white btn-lg">
                📅 Book Appointment Now
            </a>
            <a href="#doctors"
               class="btn btn-lg"
               style="background:rgba(255,255,255,0.15);color:white;border-color:rgba(255,255,255,0.4);">
                👨‍⚕️ View Our Doctors
            </a>
        </div>
    </div>
</section>

<!-- ============================================================
     CONTACT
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
                <p>123 Healthcare Avenue<br>Medical District<br>New Delhi – 110001</p>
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

<?php require_once 'backend/includes/footer.php'; ?>
