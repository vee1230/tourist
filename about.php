<?php
// about.php
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<!-- 1. About Hero Section -->
<section class="text-center bg-white" style="padding: 120px 0 60px;">
    <div class="container fade-in-up">
        <div class="section-label section-label-center">About Us</div>
        <h1 class="display-4 fw-bold mb-4 brand-font text-dark">Get to Know TouristDir Nagcarlan</h1>
        <p class="lead text-muted mx-auto" style="max-width: 800px; line-height: 1.8;">
            We are committed to making local tourism in Nagcarlan more accessible, organized, and discoverable through a
            centralized digital platform for visitors and travelers.
        </p>
    </div>
</section>

<!-- 2. Founder / Story Section -->
<section class="py-5 bg-white">
    <div class="container fade-in-up delay-1">
        <div class="row align-items-center g-5 mb-5 pb-5">
            <div class="col-lg-5">
                <div class="founder-img-wrapper ps-md-4">
                    <img src="assets/images/yvez_profile.png" alt="Founder Image">
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5">
                <div class="section-label">Our Story</div>
                <h2 class="fw-bold mb-3 brand-font text-dark">Meet the Founder</h2>
                <h5 class="text-primary mb-4 fw-semibold">Yvez Gesmundo &mdash; <span
                        class="text-muted fw-normal ms-1">Founder / Developer</span></h5>

                <div class="quote-highlight fs-5">
                    "Our mission is to help tourists and visitors discover the beauty of Nagcarlan through a simple,
                    accessible, and informative digital platform."
                </div>

                <p class="text-muted fs-6" style="line-height: 1.8;">
                    TouristDir Nagcarlan was created to promote local destinations by organizing tourist information in
                    one platform. It helps users explore attractions, view essential details, and access a smoother
                    travel discovery experience.
                </p>
            </div>
        </div>

        <!-- 3. Team Section -->
        <div class="text-center mb-5 fade-in-up">
            <div class="section-label section-label-center">Our Team</div>
            <h2 class="fw-bold brand-font text-dark">Meet the Dedicated Team</h2>
        </div>

        <div class="row g-4 justify-content-center mb-5 pb-5 fade-in-up delay-1">
            <div class="col-lg-5 col-md-6">
                <div class="team-card">
                    <img src="assets/images/marron.png" class="team-img" alt="Marron Brimbuela">
                    <h5 class="fw-bold text-dark mb-1">Marron Brimbuela</h5>
                    <div class="team-role">Frontend Developer</div>
                    <p class="text-muted small mb-0">Focused on improving user experience and system presentation for
                        tourists and visitors.</p>
                </div>
            </div>
            <div class="col-lg-5 col-md-6">
                <div class="team-card">
                    <img src="assets/images/cloud.png" class="team-img" alt="Kevin Cloud Fajardo">
                    <h5 class="fw-bold text-dark mb-1">Kevin Cloud Fajardo</h5>
                    <div class="team-role">Backend Developer</div>
                    <p class="text-muted small mb-0">Supports the platform's technical development and helps strengthen
                        the reliability of tourist information.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. Mission and Objectives Section -->
<section class="py-5 bg-white mb-5">
    <div class="container fade-in-up delay-2">
        <div class="row g-5 align-items-center">
            <div class="col-lg-6">
                <div class="mission-card">
                    <div class="mb-4 text-white opacity-75">
                        <i class="fas fa-bullseye fs-1"></i>
                    </div>
                    <h2 class="fw-bold mb-4 brand-font text-white">Our Mission</h2>
                    <p class="fs-5 mb-0 opacity-100" style="line-height: 1.8; font-weight: 300;">
                        TouristDir Nagcarlan aims to bridge the gap between tourists and local destinations by providing
                        reliable, organized, and easy-to-access tourist information. The platform is designed to improve
                        destination discovery, promote local tourism, and enhance visitor convenience.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <div class="section-label">Goals</div>
                <h2 class="fw-bold mb-4 brand-font text-dark">Platform Objectives</h2>

                <div class="objective-item">
                    <div class="objective-icon"><i class="fas fa-check"></i></div>
                    <div class="text-muted">Make tourist spot discovery simple and accessible for visitors</div>
                </div>
                <div class="objective-item">
                    <div class="objective-icon"><i class="fas fa-check"></i></div>
                    <div class="text-muted">Provide updated and reliable information about local attractions</div>
                </div>
                <div class="objective-item">
                    <div class="objective-icon"><i class="fas fa-check"></i></div>
                    <div class="text-muted">Improve destination visibility through a centralized digital directory</div>
                </div>
                <div class="objective-item">
                    <div class="objective-icon"><i class="fas fa-check"></i></div>
                    <div class="text-muted">Help users explore operating hours, contact details, and descriptions easily
                    </div>
                </div>
                <div class="objective-item">
                    <div class="objective-icon"><i class="fas fa-check"></i></div>
                    <div class="text-muted">Promote local tourism development within Nagcarlan, Laguna</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. CTA Section -->
<section class="cta-section">
    <div class="container fade-in-up">
        <h2 class="display-5 fw-bold mb-4 brand-font">Ready to Explore the Best of Nagcarlan?</h2>
        <p class="lead mb-5 opacity-75 mx-auto" style="max-width: 600px;">
            Discover local attractions, hidden gems, and must-visit destinations through TouristDir Nagcarlan.
        </p>
        <a href="directory.php" class="btn btn-light rounded-pill px-5 py-3 fw-bold text-primary fs-5 shadow"><i
                class="fas fa-arrow-right me-2"></i> Explore Tourist Spots</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>