<?php
// index.php
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Fetch featured spots with rating aggregation
$stmt = $pdo->query("SELECT ts.*, c.name as category_name, 
                     (SELECT AVG(rating) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as avg_rating,
                     (SELECT COUNT(id) FROM reviews r WHERE r.spot_id = ts.id AND r.status='Approved') as review_count
                     FROM tourist_spots ts 
                     LEFT JOIN categories c ON ts.category_id = c.id 
                     WHERE ts.status = 'Active' 
                     ORDER BY ts.created_at DESC LIMIT 3");
$spots = $stmt->fetchAll(PDO::FETCH_ASSOC);

require_once 'includes/header.php';
?>

<style>
    /* VetConnect-like Unified Layout Adaptations */
    .section-spacing {
        padding: 90px 0;
    }

    .bg-light-gray {
        background-color: #f8fafc;
    }

    /* Section Headers */
    .vc-section-label {
        font-size: 0.75rem;
        font-weight: 800;
        letter-spacing: 2.5px;
        text-transform: uppercase;
        color: var(--primary-color);
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .vc-section-label::before {
        content: '';
        display: inline-block;
        width: 30px;
        height: 2px;
        background-color: var(--primary-color);
        margin-right: 12px;
    }

    .vc-section-label.left-aligned {
        justify-content: flex-start;
    }

    /* Featured Cards Match */
    .vc-card {
        border: 1px solid rgba(0, 0, 0, 0.06);
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: white;
        height: 100%;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .vc-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.08);
    }

    .vc-card-img {
        height: 200px;
        object-fit: cover;
        width: 100%;
    }

    .vc-card-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background-color: var(--primary-color);
        color: white;
        font-size: 0.7rem;
        padding: 6px 14px;
        border-radius: 30px;
        font-weight: 700;
        letter-spacing: 0.5px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .vc-card-btn {
        background-color: #e8f4fd;
        color: #0d6efd;
        font-weight: 600;
        font-size: 0.9rem;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .vc-card-btn:hover {
        background-color: #d0e8fc;
        color: #0a58ca;
    }

    /* How it works */
    .how-it-works-step {
        position: relative;
        text-align: center;
        padding: 0 20px;
        z-index: 2;
    }

    .how-it-works-icon {
        width: 80px;
        height: 80px;
        background-color: white;
        border: 2px solid #e2e8f0;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        color: var(--primary-color);
        margin: 0 auto 20px;
        position: relative;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.02);
    }

    .how-line {
        position: absolute;
        top: 40px;
        left: 50%;
        width: 100%;
        height: 2px;
        background-color: #e2e8f0;
        z-index: 1;
    }

    /* Why Choose grid */
    .why-card {
        background: white;
        border: 1px solid rgba(0, 0, 0, 0.08);
        border-radius: 12px;
        padding: 25px;
        height: 100%;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
    }

    .why-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        margin-bottom: 20px;
    }

    /* Dark CTA */
    .dark-cta {
        background-color: #2b3a4a;
        color: white;
        padding: 90px 0;
        text-align: center;
    }
</style>

<!-- Hero Section -->
<section class="hero-section text-center">
    <!-- Video Background -->
    <video id="bgVideo" autoplay loop playsinline class="hero-video">
        <source src="assets/videos/nagcarlan-videos.mp4" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>
    <div class="container hero-content py-5 fade-in-up">
        <span class="title-badge badge-video-mode mb-3"><i class="fas fa-leaf me-2"></i>Discover Nature & History</span>
        <h1 class="display-3 fw-bold mb-4 brand-font text-white">Explore the Beauty of <span
                class="text-gradient-light">Nagcarlan</span></h1>
        <p class="lead mb-5 text-light mx-auto" style="max-width: 700px;">
            Your ultimate guide to discovering natural attractions, historical landmarks, eco-tourism sites, and hidden
            gems within the municipality of Nagcarlan, Laguna.
        </p>
        <div class="d-flex justify-content-center gap-3">
            <a href="directory.php" class="btn btn-primary btn-lg px-4 fs-6 py-3"><i
                    class="fas fa-compass me-2"></i>Explore Now</a>
            <a href="#featured" class="btn btn-outline-primary btn-lg px-4 bg-white fs-6 py-3 text-dark border-0"><i
                    class="fas fa-arrow-down me-2"></i>Scroll Down</a>
        </div>
    </div>
</section>

<!-- 1. Featured Destinations Area -->
<section id="featured" class="section-spacing bg-white">
    <div class="container">
        <div class="text-center mb-5 fade-in-up">
            <div class="vc-section-label">FEATURED DESTINATIONS</div>
            <h2 class="fw-bold brand-font text-dark mb-3">Discover Tourist Spots</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Find the best attractions for your next trip. View
                details, read reviews, and plan your adventure.</p>
        </div>

        <div class="row g-4 mb-5">
            <?php foreach ($spots as $index => $spot): ?>
                <?php
                $delay = "delay-" . ($index + 1);
                $imgUrl = 'uploads/' . $spot['image'];
                if (empty($spot['image']) || !file_exists($imgUrl)) {
                    $imgUrl = 'https://images.unsplash.com/photo-1549488344-c6a655717da2?auto=format&fit=crop&w=500&q=60';
                }
                $rating = $spot['avg_rating'] ? number_format($spot['avg_rating'], 1) : 'New';
                $reviews = $spot['review_count'] ? '(' . $spot['review_count'] . ')' : '';
                ?>
                <div class="col-md-4 fade-in-up <?= $delay ?>">
                    <div class="vc-card position-relative">
                        <span class="vc-card-badge"><i class="fas fa-star me-1"></i> TOP RATED</span>
                        <img src="<?= $imgUrl ?>" class="vc-card-img" alt="<?= htmlspecialchars($spot['name']) ?>">
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <h5 class="fw-bold text-dark mb-2 text-truncate"><?= htmlspecialchars($spot['name']) ?></h5>
                            <p class="text-muted small mb-4 description-clamp"
                                style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; line-height:1.6;">
                                <?= htmlspecialchars($spot['description']) ?>
                            </p>

                            <div class="mt-auto d-flex justify-content-between align-items-center mb-3">
                                <div class="small fw-semibold text-muted text-truncate w-50" style="font-size: 0.8rem;">
                                    <i class="fas fa-map-marker-alt text-primary me-1"></i>
                                    <?= htmlspecialchars(explode(',', $spot['address'])[0]) ?>
                                </div>
                                <div class="small fw-bold text-warning" style="font-size: 0.85rem;">
                                    <i class="fas fa-star me-1"></i> <?= $rating ?> <span
                                        class="text-muted fw-normal"><?= $reviews ?></span>
                                </div>
                            </div>
                            <a href="details.php?id=<?= $spot['id'] ?>" class="btn vc-card-btn w-100 py-2">View Details <i
                                    class="fas fa-arrow-right ms-2" style="font-size: 0.75rem;"></i></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center pt-2">
            <a href="directory.php" class="btn btn-primary px-5 py-3 fw-bold rounded-pill shadow-sm">View All
                Destinations <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<!-- 2. How It Works -->
<section class="section-spacing bg-light-gray">
    <div class="container overflow-hidden">
        <div class="text-center mb-5 fade-in-up">
            <div class="vc-section-label">SIMPLE PROCESS</div>
            <h2 class="fw-bold brand-font text-dark mb-3">How It Works</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">Planning your trip is easy with TouristDir
                Nagcarlan. Just follow these three simple steps.</p>
        </div>

        <div class="row position-relative pt-4 fade-in-up delay-1 mt-4">
            <div class="col-md-4 mb-5 mb-md-0 position-relative">
                <div class="how-line d-none d-md-block"></div>
                <div class="how-it-works-step">
                    <div class="how-it-works-icon border-0 shadow-sm"><i class="fas fa-search"></i></div>
                    <h6 class="fw-bold text-dark mb-2">Search Destination</h6>
                    <p class="text-muted small px-lg-3" style="line-height: 1.6;">Explore our directory or use the map
                        locator to find nature parks, historical sites, and resorts.</p>
                </div>
            </div>
            <div class="col-md-4 mb-5 mb-md-0 position-relative">
                <div class="how-line d-none d-md-block"></div>
                <div class="how-it-works-step">
                    <div class="how-it-works-icon border-0 shadow-sm"><i class="far fa-list-alt"></i></div>
                    <h6 class="fw-bold text-dark mb-2">Compare Details</h6>
                    <p class="text-muted small px-lg-3" style="line-height: 1.6;">Review entrance fees, operating hours,
                        and read authentic feedback from other travelers.</p>
                </div>
            </div>
            <div class="col-md-4 position-relative">
                <div class="how-it-works-step">
                    <div class="how-it-works-icon border-0 shadow-sm"><i class="fas fa-map-marked-alt"></i></div>
                    <h6 class="fw-bold text-dark mb-2">Plan Your Visit</h6>
                    <p class="text-muted small px-lg-3" style="line-height: 1.6;">Travel confidently with verified map
                        directions and instantly reach destinations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3. Why Choose Us Grid -->
<section class="section-spacing bg-white">
    <div class="container fade-in-up">
        <div class="row g-5 align-items-center">
            <div class="col-lg-4 text-center text-lg-start mb-4 mb-lg-0 pe-lg-4">
                <div class="vc-section-label left-aligned ms-auto ms-lg-0 me-auto me-lg-0">WHY TOURISTDIR</div>
                <h2 class="fw-bold brand-font text-dark mb-4">Why Choose<br>TouristDir?</h2>
                <p class="text-muted" style="line-height: 1.8;">We're dedicated to making local tourism accessible,
                    transparent, and trustworthy for every traveler and visitor.</p>
            </div>

            <div class="col-lg-8">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div class="why-card">
                            <div class="why-icon bg-primary-subtle text-primary"><i class="fas fa-check-shield"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-2">Verified Destinations</h6>
                            <p class="text-muted small mb-0" style="line-height:1.6;">Every tourist spot is verified to
                                ensure accurate attraction standards.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-card">
                            <div class="why-icon bg-success-subtle text-success"><i class="fas fa-comments"></i></div>
                            <h6 class="fw-bold text-dark mb-2">Real User Reviews</h6>
                            <p class="text-muted small mb-0" style="line-height:1.6;">Read authentic feedback from real
                                tourists in the community.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-card">
                            <div class="why-icon bg-info-subtle text-info"><i class="fas fa-sync-alt"></i></div>
                            <h6 class="fw-bold text-dark mb-2">Updated Information</h6>
                            <p class="text-muted small mb-0" style="line-height:1.6;">Always current operating hours,
                                entrance fees, and contact details.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="why-card">
                            <div class="why-icon bg-warning-subtle text-warning"><i class="fas fa-map-location-dot"></i>
                            </div>
                            <h6 class="fw-bold text-dark mb-2">Easy Navigation</h6>
                            <p class="text-muted small mb-0" style="line-height:1.6;">Find and reach tourist spots
                                seamlessly with full map integration.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4. About & Founders -->
<section class="section-spacing bg-light-gray">
    <div class="container fade-in-up">
        <div class="text-center mb-5 pb-3">
            <div class="vc-section-label">ABOUT US</div>
            <h2 class="fw-bold brand-font text-dark mb-4">Get to Know TouristDir Nagcarlan</h2>
            <p class="text-muted mx-auto" style="max-width: 800px; font-size: 1.1rem; line-height: 1.8;">
                We are on a mission to make local tourism accessible, organized, and discoverable through a centralized
                digital platform for visitors and travelers.
            </p>
        </div>

        <div class="row align-items-center g-5 mb-5 pb-5">
            <div class="col-lg-4 offset-lg-1">
                <div class="founder-img-wrapper">
                    <img src="assets/images/yvez_profile.png" alt="Founder Image" class="w-100 rounded-4"
                        style="box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5">
                <div class="vc-section-label left-aligned">OUR STORY</div>
                <h3 class="fw-bold mb-3 brand-font text-dark">Meet the Founder</h3>
                <h6 class="text-primary mb-4 fw-bold">Yvez Gesmundo &mdash; <span
                        class="text-muted fw-normal ms-1">Founder / Full Stack Developer</span></h6>

                <div class="quote-highlight fs-6 fw-medium mb-4" style="position: relative;">
                    <i class="fas fa-quote-left position-absolute text-primary opacity-25"
                        style="font-size: 2rem; top: -10px; left: -10px;"></i>
                    <span class="position-relative z-1">"Our mission is to help tourists and visitors discover the
                        beauty of Nagcarlan through a simple, accessible, and informative digital platform."</span>
                </div>

                <p class="text-muted small" style="line-height: 1.8;">
                    Our team founded TouristDir Nagcarlan with a passion for integrating technology into local tourism.
                    We
                    believe that accessible information and verified reviews lead to better travel decisions — and
                    ultimately, happier tourists.
                </p>
            </div>
        </div>

        <!-- Team Section -->
        <div class="text-center mt-5 pt-3 mb-5 fade-in-up">
            <div class="vc-section-label">OUR TEAM</div>
            <h3 class="fw-bold brand-font text-dark">Meet the Dedicated Team</h3>
        </div>

        <div class="row g-4 justify-content-center pt-2 fade-in-up delay-1">
            <div class="col-lg-5 col-md-6">
                <div class="why-card text-center d-flex flex-column align-items-center py-5">
                    <img src="assets/images/marron.png" class="rounded-circle mb-3"
                        style="width: 100px; height: 100px; object-fit:cover; border: 4px solid #f0f7f5; padding:3px;"
                        alt="Marron Brimbuela">
                    <h6 class="fw-bold text-dark mb-1">Marron Brimbuela</h6>
                    <div class="text-primary fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 1px;">Frontend
                        Developer
                    </div>
                    <p class="text-muted small px-3 mb-0" style="line-height:1.6;">Dedicated to ensuring a smooth
                        experience for both spot owners and visitors.</p>
                </div>
            </div>
            <div class="col-lg-5 col-md-6">
                <div class="why-card text-center d-flex flex-column align-items-center py-5">
                    <img src="assets/images/cloud.png" class="rounded-circle mb-3"
                        style="width: 100px; height: 100px; object-fit:cover; border: 4px solid #f0f7f5; padding:3px;"
                        alt="Kevin Cloud Fajardo">
                    <h6 class="fw-bold text-dark mb-1">Kevin Cloud Fajardo</h6>
                    <div class="text-primary fw-bold mb-3" style="font-size: 0.7rem; letter-spacing: 1px;">Backend
                        Developer
                    </div>
                    <p class="text-muted small px-3 mb-0" style="line-height:1.6;">Passionate about technology and
                        tourism welfare, driving the platform's mission forward.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 5. Mission and Objectives Section -->
<section class="section-spacing bg-white">
    <div class="container fade-in-up">
        <div class="row g-5 align-items-stretch">
            <div class="col-lg-6">
                <div class="rounded-4 p-5 h-100 d-flex flex-column justify-content-center shadow-sm"
                    style="background-color: var(--primary-color); position:relative; overflow:hidden;">
                    <!-- Decor background -->
                    <div class="position-absolute" style="top:-50px; right:-50px; opacity:0.1;"><i
                            class="fas fa-compass" style="font-size: 250px; color:white;"></i></div>

                    <div class="mb-4 position-relative z-1">
                        <div
                            style="background: rgba(255,255,255,0.2); width: 55px; height: 55px; border-radius: 12px; display:flex; align-items:center; justify-content:center;">
                            <i class="fas fa-bullseye text-white fs-4"></i>
                        </div>
                    </div>
                    <h2 class="fw-bold mb-4 brand-font text-white position-relative z-1">Our Mission</h2>
                    <p class="mb-0 text-white position-relative z-1"
                        style="line-height: 1.9; font-size: 1.05rem; opacity: 0.95;">
                        TouristDir's mission is to bridge the gap between visitors and quality local destinations. We
                        strive to make destination discovery effortless, provide transparent reviews, and ensure every
                        traveler gets the reliable information they deserve — all through a simple, accessible platform.
                    </p>
                </div>
            </div>
            <div class="col-lg-6 ps-lg-5 d-flex flex-column justify-content-center">
                <div class="vc-section-label left-aligned">GOALS</div>
                <h3 class="fw-bold mb-4 brand-font text-dark">Platform Objectives</h3>

                <div class="d-flex align-items-start py-3 border-bottom">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 flex-shrink-0"
                        style="width: 24px; height: 24px; font-size: 10px;"><i class="fas fa-check"></i></div>
                    <div class="text-muted small fw-medium" style="line-height: 1.6;">Make finding trusted tourist
                        destinations simple and fast for every visitor.</div>
                </div>
                <div class="d-flex align-items-start py-3 border-bottom">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 flex-shrink-0"
                        style="width: 24px; height: 24px; font-size: 10px;"><i class="fas fa-check"></i></div>
                    <div class="text-muted small fw-medium" style="line-height: 1.6;">Provide verified, up-to-date
                        information on entrance fees, hours, and locations.</div>
                </div>
                <div class="d-flex align-items-start py-3 border-bottom">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 flex-shrink-0"
                        style="width: 24px; height: 24px; font-size: 10px;"><i class="fas fa-check"></i></div>
                    <div class="text-muted small fw-medium" style="line-height: 1.6;">Enable real, authentic community
                        reviews for informed decision-making.</div>
                </div>
                <div class="d-flex align-items-start py-3">
                    <div class="bg-success-subtle text-success rounded-circle d-flex align-items-center justify-content-center me-3 mt-1 flex-shrink-0"
                        style="width: 24px; height: 24px; font-size: 10px;"><i class="fas fa-check"></i></div>
                    <div class="text-muted small fw-medium" style="line-height: 1.6;">Continuously expand our directory
                        to cover more areas and attractions.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 6. Dark CTA Section (Footer Pre-hook) -->
<section class="dark-cta border-bottom border-dark">
    <div class="container fade-in-up">
        <h2 class="display-5 fw-bold mb-4 brand-font text-white">Ready to Find the Best Spots<br>for Your Trip?</h2>
        <p class="mb-5 mx-auto" style="max-width: 600px; color: #a0aec0; font-size: 1.05rem; line-height: 1.8;">
            Join thousands of travelers who trust TouristDir to discover amazing destinations. It's free, fast, and
            easy.
        </p>
        <?php if (!isset($_SESSION['user_logged_in'])): ?>
            <a href="register.php" class="btn btn-light rounded-pill px-5 py-3 fw-bold shadow-lg"
                style="color: var(--primary-color) !important; font-size: 1rem;"><i class="fas fa-user-plus me-2"></i>
                Create Free Account</a>
        <?php else: ?>
            <a href="directory.php" class="btn btn-light rounded-pill px-5 py-3 fw-bold shadow-lg"
                style="color: var(--primary-color) !important; font-size: 1rem;"><i class="fas fa-compass me-2"></i> Explore
                Directory</a>
        <?php endif; ?>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const video = document.getElementById('bgVideo');
        const heroSection = document.querySelector('.hero-section');
        const maxVolume = 0.1;
        let isUserInteracted = false;

        if (video && heroSection) {
            video.volume = maxVolume;

            // Interaction handler to unmute
            const handleInteraction = () => {
                if (!isUserInteracted) {
                    isUserInteracted = true;
                    video.muted = false;
                    updateVolumeOnScroll(); // Set correct volume based on current scroll
                }
                // Cleanup listeners once interaction is registered
                document.body.removeEventListener('click', handleInteraction);
                document.body.removeEventListener('touchstart', handleInteraction);
                document.body.removeEventListener('keydown', handleInteraction);
            };

            // Attempt unmuted autoplay
            const playPromise = video.play();
            if (playPromise !== undefined) {
                playPromise.then(() => {
                    // Autoplay with sound actually succeeded without interaction
                    isUserInteracted = true;
                    video.muted = false;
                    updateVolumeOnScroll();
                }).catch(error => {
                    // Browser prevented unmuted autoplay (expected modern browser behavior)
                    video.muted = true;
                    // Safely attempt muted autoplay
                    video.play().catch(e => {
                        // Suppress further promise errors quietly
                    });

                    // Listen for the absolute first interaction anywhere on screen to unmute
                    document.body.addEventListener('click', handleInteraction);
                    document.body.addEventListener('touchstart', handleInteraction);
                    document.body.addEventListener('keydown', handleInteraction);
                });
            }

            // Scroll-based smooth volume fading logic
            const updateVolumeOnScroll = () => {
                if (!isUserInteracted || video.muted) return;

                const scrollY = window.scrollY || window.pageYOffset;
                const heroHeight = heroSection.offsetHeight;

                // Calculate how much of the hero has disappeared (0 = top, 1 = scrolled past)
                let fadeRatio = 1 - (scrollY / heroHeight);

                // Clamp strictly between 0 and 1
                if (fadeRatio < 0) fadeRatio = 0;
                if (fadeRatio > 1) fadeRatio = 1;

                // Scale against the required maximum 10% volume smoothly
                video.volume = maxVolume * fadeRatio;
            };

            // Use requestAnimationFrame to highly optimize scroll performance
            let ticking = false;
            window.addEventListener('scroll', function () {
                if (!ticking) {
                    window.requestAnimationFrame(function () {
                        updateVolumeOnScroll();
                        ticking = false;
                    });
                    ticking = true;
                }
            }, { passive: true });
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>