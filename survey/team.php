<?php
$page_title = "Meet Our Team | ArcusCAD - CAD & GIS Support";
$meta_desc = "Get to know the land surveyors, CAD drafting professionals, and GIS specialists managing geospatial projects at ArcusCAD.com.";
$active_page = "team";
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Our Team</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Our Team</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Team Quote Section -->
<section class="section-padding">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">

                <!-- Quote Card -->
                <div class="text-center mb-5" style="max-width: 680px; margin: 0 auto;">
                    <span class="section-subtitle">The People Behind the Precision</span>
                    <h2 class="mt-2 mb-4">Driven by Craft. Defined by Results.</h2>
                </div>

                <div style="
                    background: linear-gradient(135deg, var(--navy-deep, #0f172a) 0%, #1e293b 100%);
                    border-radius: 20px;
                    padding: 60px 50px;
                    position: relative;
                    overflow: hidden;
                    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.25);
                    border: 1px solid rgba(255,255,255,0.06);
                ">
                    <!-- Decorative quote mark -->
                    <div style="
                        position: absolute;
                        top: -10px;
                        left: 30px;
                        font-size: 160px;
                        line-height: 1;
                        color: var(--accent-orange, #f97316);
                        opacity: 0.12;
                        font-family: Georgia, serif;
                        pointer-events: none;
                        user-select: none;
                    ">"</div>

                    <!-- Accent line -->
                    <div style="
                        width: 56px;
                        height: 4px;
                        background: var(--accent-orange, #f97316);
                        border-radius: 2px;
                        margin: 0 auto 32px;
                    "></div>

                    <p style="
                        font-size: 1.35rem;
                        line-height: 1.85;
                        color: #e2e8f0;
                        font-style: italic;
                        font-weight: 400;
                        margin-bottom: 36px;
                        position: relative;
                        z-index: 1;
                    ">
                        "We are a focused, skilled team of CAD drafters and geospatial professionals who operate quietly behind the scenes — letting the precision of our drawings speak louder than any roster ever could. Our team profiles are coming soon."
                    </p>

                    <div style="
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        gap: 14px;
                    ">
                        <div style="
                            width: 48px;
                            height: 48px;
                            border-radius: 50%;
                            background: linear-gradient(135deg, var(--accent-orange, #f97316), #fb923c);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            flex-shrink: 0;
                        ">
                            <i class="fas fa-drafting-compass" style="color: #fff; font-size: 18px;"></i>
                        </div>
                        <div style="text-align: left;">
                            <div style="color: #fff; font-weight: 700; font-size: 0.95rem; letter-spacing: 0.3px;">The ArcusCAD Team</div>
                            <div style="color: var(--accent-orange, #f97316); font-size: 0.82rem; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">CAD &amp; Geospatial Professionals</div>
                        </div>
                    </div>
                </div>

                <!-- CTA nudge -->
                <div class="text-center mt-5">
                    <p class="text-muted mb-4" style="font-size: 1rem;">Want to work with us or learn more about our capabilities?</p>
                    <a href="contact.php" class="btn btn-primary px-5 py-3" style="border-radius: 50px; font-weight: 600; letter-spacing: 0.4px;">
                        <i class="fas fa-envelope me-2"></i> Get in Touch
                    </a>
                </div>

            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
