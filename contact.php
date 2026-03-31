<?php
// contact.php
require_once 'includes/db.php';
require_once 'includes/header.php';
?>

<div class="container py-5 mt-4 fade-in-up">
    <div class="text-center mb-5">
        <h1 class="fw-bold brand-font display-5 mb-3">Contact <span class="text-gradient">Us</span></h1>
        <p class="text-muted">Have a question or feedback? We'd love to hear from you.</p>
    </div>

    <div class="row g-5 justify-content-center">
        <!-- Contact Info -->
        <div class="col-lg-5">
            <div class="glass-card p-5 h-100 bg-gradient-primary text-white" style="border: none;">
                <h3 class="fw-bold mb-4 brand-font text-white">Get In Touch</h3>
                <p class="mb-4 text-white-50" style="line-height: 1.6;">
                    Whether you are an aspiring tourist needing guidance or a local stakeholder wanting to register a new destination, our team is ready to assist you.
                </p>
                
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-map-marker-alt fs-5"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1 text-white">Address</h6>
                        <p class="mb-0 text-white-50 small">Municipal Hall, Poblacion, Nagcarlan, Laguna</p>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-phone-alt fs-5"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1 text-white">Phone</h6>
                        <p class="mb-0 text-white-50 small">+63 912 345 6789</p>
                    </div>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="fas fa-envelope fs-5"></i>
                    </div>
                    <div class="ms-3">
                        <h6 class="fw-bold mb-1 text-white">Email</h6>
                        <p class="mb-0 text-white-50 small">tourism@nagcarlan.gov.ph</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-6">
            <div class="glass-card p-5 shadow-sm bg-white h-100">
                <h4 class="fw-bold mb-4">Send a Message</h4>
                <form method="POST" action="">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Your Name</label>
                            <input type="text" class="form-control" placeholder="Juan Dela Cruz" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email Address</label>
                            <input type="email" class="form-control" placeholder="juan@example.com" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-semibold">Subject</label>
                            <input type="text" class="form-control" placeholder="Inquiry about..." required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label text-muted small fw-semibold">Message</label>
                            <textarea class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-primary px-4 py-2 w-100" onclick="alert('Message sent successfully! (Demo)'); return false;">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
