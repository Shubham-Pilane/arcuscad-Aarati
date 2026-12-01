<?php
$page_title = "About Us | ArcusCAD - Land Survey Drafting Support";
$meta_desc = "Learn about the mission, vision, core values, and expert civil engineering & GIS drafting team at ArcusCAD.com, serving US surveyors.";
$active_page = "about";
include 'includes/header.php';
?>

<!-- Breadcrumbs Header -->
<div class="page-header">
    <div class="container">
        <h1>About ArcusCAD</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Story Section -->
<section class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-5 mb-4 mb-lg-0">
                <span class="section-subtitle">Our Journey</span>
                <h2 class="mb-4">Empowering US Surveyors Since Inception</h2>
                <p>
                    ArcusCAD was founded to address a critical bottleneck faced by licensed land surveyors and engineering firms across the United States: the massive backlog of field data waiting to be drafted into final delivery drawings.
                </p>
                <p>
                    By providing reliable, high-precision, and cost-effective CAD drafting solutions, we enable surveying firms to keep their crews active in the field and focus on client relationships while we handle the heavy technical drafting workload overnight.
                </p>
                <p>
                    Today, ArcusCAD is a trusted operational partner to over 100+ surveying and engineering companies nationwide, utilizing standard-compliant workflows to process thousands of plats every month.
                </p>
            </div>
            <div class="col-lg-7">
                <img src="assets/img/survey_3d_render.png" alt="ArcusCAD 3D Site Survey Plan" class="img-fluid float-slow">
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision Banner -->
<section class="py-5 text-white" style="background-color: var(--primary-blue); border-top: 4px solid var(--secondary-teal);">
    <div class="container py-3">
        <div class="row">
            <div class="col-md-6 mb-4 mb-md-0 border-end border-secondary border-opacity-25">
                <div class="p-3">
                    <span class="text-warning text-uppercase font-weight-bold letter-spacing-2" style="font-size: 13px;">Our Mission</span>
                    <h3 class="text-white mt-2 mb-3">To Empower Surveying Professionals</h3>
                    <p class="mb-0 text-white-50" style="font-size: 15px; line-height: 1.8;">
                        "To empower land surveying professionals with exceptional drafting support, enabling them to deliver superior results to their clients while optimizing their operations."
                    </p>
                </div>
            </div>
            <div class="col-md-6">
                <div class="p-3">
                    <span class="text-warning text-uppercase font-weight-bold letter-spacing-2" style="font-size: 13px;">Our Vision</span>
                    <h3 class="text-white mt-2 mb-3">The Industry Gold Standard</h3>
                    <p class="mb-0 text-white-50" style="font-size: 15px; line-height: 1.8;">
                        "To be the most trusted drafting partner for land surveyors across the United States, recognized for absolute precision, fast turnaround, and seamless workflow integration."
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Core Values Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title-wrapper">
            <span class="section-subtitle">Our Principles</span>
            <h2 class="section-title">Core Values</h2>
        </div>
        
        <div class="row g-4">
            <!-- 1. Accuracy -->
            <div class="col-lg-4 col-md-6">
                <div class="core-value-card">
                    <div class="core-value-icon-box">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h4>Accuracy First</h4>
                    <p>Every line, every coordinate point, every measurement, and every detail matters. We double-check drawings using stringent checklists.</p>
                </div>
            </div>
            
            <!-- 2. Reliability -->
            <div class="col-lg-4 col-md-6">
                <div class="core-value-card">
                    <div class="core-value-icon-box">
                        <i class="far fa-clock"></i>
                    </div>
                    <h4>Uncompromising Reliability</h4>
                    <p>Consistent quality and guaranteed on-time delivery. We operate overnight to deliver standard residential plats in 24–48 hours.</p>
                </div>
            </div>
            
            <!-- 3. Partnership -->
            <div class="col-lg-4 col-md-6">
                <div class="core-value-card">
                    <div class="core-value-icon-box">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                    <h4>Collaborative Partnership</h4>
                    <p>We view ourselves as an extension of your team. Our success is entirely tied to the productivity and success of your land surveying firm.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Company Strengths section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <img src="assets/img/drone_survey.webp" alt="US Surveying Standards" class="img-fluid rounded shadow">
            </div>
            <div class="col-lg-6 ps-lg-5">
                <span class="section-subtitle">Why We Focus on US Surveyors</span>
                <h2 class="mb-4">Deep Understanding of US Surveying Standards</h2>
                <p>
                    Different states have diverse boundary regulations, plat drawing guidelines, and label formatting expectations. ArcusCAD excels because our specialists undergo rigorous continuous training in:
                </p>
                <ul class="list-unstyled">
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>State-Specific Requirements:</strong> Metes and bounds plotting, lot/block labels, easement definitions.</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>ALTA/NSPS Specifications:</strong> Precise compliance with commercial survey requirements.</li>
                    <li class="mb-3"><i class="fas fa-check-circle text-warning me-2"></i> <strong>Local Municipal Codes:</strong> Building setbacks, flood elevations (FEMA certificates support), zoning overlaps.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
