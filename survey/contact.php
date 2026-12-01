<?php
// Save correct answer in session (in static HTML compile we will mock this, in PHP we use sessions)
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

$page_title = "Contact Us | ArcusCAD - Land Survey Drafting Support";
$meta_desc = "Contact ArcusCAD for professional land survey drafting support, ALTA surveys, contour mapping, and GIS. Phone, email, address, and quick quote form.";
$active_page = "contact";
include 'includes/header.php';

// Generate dynamic numbers for math captcha spam protection
$num1 = rand(1, 9);
$num2 = rand(1, 9);
$correct_answer = $num1 + $num2;

$_SESSION['math_captcha_ans'] = $correct_answer;

// Check if we have dynamic inputs from the calculator action
$action = isset($_GET['action']) ? $_GET['action'] : '';
$prefilled_msg = '';
$prefilled_service = 'boundary';

if ($action == 'calc') {
    $prefilled_msg = "I calculated an instant estimate using your quote tool. I would like to confirm my project details for boundary/topo drafting support.";
} elseif ($action == 'trial') {
    $prefilled_msg = "I would like to claim my free trial drawing for our surveying firm. Please contact me with onboarding instructions.";
}
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Contact ArcusCAD</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Left Side Contact Form -->
            <div class="col-lg-7 mb-5 mb-lg-0">
                <div class="card border-0 shadow p-4 p-md-5">
                    <h2 class="h3 mb-2 text-primary">Get a Free Drafting Proposal</h2>
                    <p class="text-muted mb-4 small">We typically respond with custom quotes and proposal documents within 24 hours.</p>
                    
                    <!-- Submission Alert -->
                    <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Success!</strong> Your request was received. Our CAD specialists will contact you shortly.
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php elseif (isset($_GET['status']) && $_GET['status'] == 'error'): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <strong>Submission Error!</strong> <?php echo htmlspecialchars($_GET['error_msg'] ?? 'Validation failed.'); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form action="contact-submit.php" method="POST" enctype="multipart/form-data">
                        <!-- Honeypot anti-spam field -->
                        <div class="d-none">
                            <label for="honeypot">Leave blank</label>
                            <input type="text" name="honeypot" id="honeypot">
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label font-weight-bold">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control bg-light" name="name" id="name" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label font-weight-bold">Email Address <span class="text-danger">*</span></label>
                                <input type="email" class="form-control bg-light" name="email" id="email" required>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label font-weight-bold">Phone Number</label>
                                <input type="tel" class="form-control bg-light" name="phone" id="phone">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="company" class="form-label font-weight-bold">Company Name</label>
                                <input type="text" class="form-control bg-light" name="company" id="company">
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="service" class="form-label font-weight-bold">Service Required <span class="text-danger">*</span></label>
                            <select class="form-select bg-light" name="service" id="service" required>
                                <option value="boundary" <?php echo ($prefilled_service == 'boundary') ? 'selected' : ''; ?>>Boundary Survey Drafting</option>
                                <option value="alta" <?php echo ($prefilled_service == 'alta') ? 'selected' : ''; ?>>ALTA/NSPS Land Title Survey Drafting</option>
                                <option value="topographic" <?php echo ($prefilled_service == 'topographic') ? 'selected' : ''; ?>>Topographic Survey Drafting</option>
                                <option value="easement" <?php echo ($prefilled_service == 'easement') ? 'selected' : ''; ?>>Easement &amp; Right-of-Way Mapping</option>
                                <option value="mortgage" <?php echo ($prefilled_service == 'mortgage') ? 'selected' : ''; ?>>Mortgage &amp; House Location Survey</option>
                                <option value="subdivision" <?php echo ($prefilled_service == 'subdivision') ? 'selected' : ''; ?>>Subdivision &amp; Plat Drafting</option>
                                <option value="site" <?php echo ($prefilled_service == 'site') ? 'selected' : ''; ?>>Site &amp; Land Development Drafting</option>
                                <option value="structural" <?php echo ($prefilled_service == 'structural') ? 'selected' : ''; ?>>Structural Drafting</option>
                                <option value="architectural" <?php echo ($prefilled_service == 'architectural') ? 'selected' : ''; ?>>Architectural Drafting</option>
                                <option value="other" <?php echo ($prefilled_service == 'other') ? 'selected' : ''; ?>>Not Sure — I'll Describe in the Message</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label font-weight-bold">Message <span class="text-danger">*</span></label>
                            <textarea class="form-control bg-light" name="message" id="message" rows="4" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label for="file_upload" class="form-label font-weight-bold">Attach Field Data / Sketches (Optional, Max 10MB)</label>
                            <input type="file" class="form-control bg-light" name="file_upload" id="file_upload">
                            <div class="form-text small text-muted">Submit CSV points database, layout drawings, or templates.</div>
                        </div>

                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="sample_project" id="sample_project" value="yes">
                            <label class="form-check-label small text-muted font-weight-bold" for="sample_project">
                                I am ready to submit a sample project and have materials to attach.
                            </label>
                        </div>
                        
                        <!-- Math Captcha Spam Protection -->
                        <div class="mb-4">
                            <label for="captcha_ans" class="form-label font-weight-bold">Spam Protection: What is <?php echo $num1; ?> + <?php echo $num2; ?>? <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-center">
                                <input type="number" class="form-control bg-light style-captcha" name="captcha_ans" id="captcha_ans" required style="max-width: 120px;">
                                <input type="hidden" name="captcha_num1" value="<?php echo $num1; ?>">
                                <input type="hidden" name="captcha_num2" value="<?php echo $num2; ?>">
                                <span class="ms-3 text-muted small"><i class="fas fa-shield-alt text-warning"></i> Securing submissions</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary text-white">Submit Proposal Request</button>
                    </form>
                </div>
            </div>
            
            <!-- Right Side Info -->
            <div class="col-lg-5 ps-lg-5">
                <div class="card border-0 bg-light p-4 mb-4">
                    <h3 class="h4 mb-3 text-primary"><i class="fas fa-headset text-warning me-2"></i> Contact Information</h3>
                    
                    <div class="footer-contact-info text-dark mb-3">
                        <i class="fas fa-map-marker-alt text-warning me-2"></i> <strong>Office:</strong><br>
                        Mumbai, Maharashtra, India - 400001
                    </div>
                    <div class="footer-contact-info text-dark mb-3">
                        <i class="fas fa-phone-alt text-warning me-2"></i> <strong>Phone:</strong><br>
                        +91 8766504113
                    </div>
                    <div class="footer-contact-info text-dark mb-3">
                        <i class="fas fa-envelope text-warning me-2"></i> <strong>Email inquiries:</strong><br>
                        info@arcuscad.com<br>
                        services@arcuscad.com
                    </div>
                </div>
                
                <div class="card border-0 bg-light p-4 mb-4">
                    <h3 class="h4 mb-3 text-primary"><i class="far fa-clock text-warning me-2"></i> Working Hours</h3>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between mb-2"><span>Monday - Saturday</span> <strong>7:30 AM - 4:30 PM</strong></li>
                        <li class="d-flex justify-content-between"><span>Sunday</span> <strong class="text-muted">Closed</strong></li>
                    </ul>
                    <div class="alert alert-warning mt-3 py-2 small mb-0">
                        <i class="fas fa-info-circle me-1"></i><strong>Notice:</strong> Production draft teams operate 24/7. Overnight dispatches execute continuously.
                    </div>
                </div>
                
                <div class="card border-0 bg-light p-4 mb-4">
                    <h3 class="h4 mb-3 text-primary"><i class="fas fa-tags text-warning me-2"></i> Flexible Billing Options</h3>
                    <p class="small text-muted mb-0">
                        We offer versatile engagement models: choose <strong>$15/Hour Dedicated CAD Drafting</strong> or <strong>Flat Rate Per Job</strong> for simple, predictable budgeting.
                    </p>
                </div>

                <div class="card border-0 bg-light p-4">
                    <h3 class="h4 mb-3 text-primary"><i class="fas fa-shield-alt text-warning me-2"></i> Quality Guarantee</h3>
                    <p class="small text-muted mb-0">
                        We commit to revising drawings within 12 hours if layout details require adjustments according to your instructions.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Google Map Embed Section -->
<section class="w-100" style="height: 400px; border-top: 4px solid var(--accent-orange);">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d241317.1160982348!2d72.74109928562145!3d19.08219783961448!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7c6306644edc1%3A0x5da4ed8f8d648c69!2sMumbai%2C%20Maharashtra!5e0!3m2!1sen!2sin!4v1721320000000!5m2!1sen!2sin" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="ArcusCAD Corporate Office Map Location"></iframe>
</section>

<?php include 'includes/footer.php'; ?>
