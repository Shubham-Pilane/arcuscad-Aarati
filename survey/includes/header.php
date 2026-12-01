<?php
if (!isset($page_title)) {
    $page_title = "ArcusCAD | Land Survey Drafting & CAD Support Services";
}
if (!isset($meta_desc)) {
    $meta_desc = "ArcusCAD provides high-precision land survey drafting, ALTA/NSPS, topographic CAD mapping, GIS, and geospatial support services for US land surveyors.";
}
if (!isset($active_page)) {
    $active_page = "home";
}
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    <meta name="description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    
    <!-- SEO Optimization -->
    <link rel="canonical" href="https://arcuscad.com/<?php echo ($active_page == 'home') ? '' : $active_page . '.php'; ?>">
    <meta name="robots" content="index, follow">
    
    <!-- Open Graph Metadata -->
    <meta property="og:locale" content="en_US">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    <meta property="og:url" content="https://arcuscad.com/<?php echo ($active_page == 'home') ? '' : $active_page . '.php'; ?>">
    <meta property="og:site_name" content="ArcusCAD">
    <meta property="og:image" content="https://arcuscad.com/assets/img/hero_bg.webp">
    
    <!-- Twitter Metadata -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($meta_desc); ?>">
    
    <!-- Stylesheets -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/img/logo.png">
    
    <!-- Local Business Schema -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ProfessionalService",
      "name": "ArcusCAD",
      "url": "https://arcuscad.com/",
      "logo": "https://arcuscad.com/assets/img/logo.png",
      "image": "https://arcuscad.com/assets/img/hero_bg.webp",
      "description": "Professional CAD drafting support, GIS data mapping, ALTA/NSPS survey drafting and engineering drafting outsourcing services tailored to US surveying standards.",
      "telephone": "+918766504113",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Mumbai",
        "addressLocality": "Mumbai",
        "addressRegion": "Maharashtra",
        "postalCode": "400001",
        "addressCountry": "IN"
      },
      "openingHours": "Mo-Sa 07:30-16:30",
      "sameAs": [
        "https://www.linkedin.com/company/arcuscad",
        "https://www.facebook.com/arcuscad",
        "https://www.instagram.com/arcuscad"
      ]
    }
    </script>
</head>
<body>

    <!-- Top Info Bar -->
    <div class="header-top d-none d-md-block">
        <div class="container d-flex justify-content-between align-items-center">
            <div>
                <span class="me-3"><i class="fas fa-phone-alt me-1 text-warning"></i> +91 8766504113</span>
                <span class="me-3"><i class="fas fa-envelope me-1 text-warning"></i> info@arcuscad.com</span>
                <span><i class="fas fa-envelope me-1 text-warning"></i> services@arcuscad.com</span>
            </div>
            <div>
                <a href="contact.php" class="me-3"><i class="far fa-clock me-1 text-warning"></i> Mon-Sat: 7:30 AM - 4:30 PM</a>
                <a href="https://www.linkedin.com/company/arcuscad" target="_blank" class="ms-2"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://facebook.com/arcuscad" target="_blank" class="ms-2"><i class="fab fa-facebook-f"></i></a>
                <a href="https://instagram.com/arcuscad" target="_blank" class="ms-2"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Navigation Header -->
    <nav class="navbar navbar-expand-lg main-navbar <?php echo ($active_page == 'home') ? 'navbar-light bg-transparent position-absolute w-100' : 'navbar-dark bg-dark sticky-top'; ?>">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/img/logo.png" alt="ArcusCAD Logo" style="height: 48px; width: auto; margin-right: 10px;">
                <span class="brand-text fw-bold text-white" style="font-family: 'Outfit', sans-serif; font-size: 24px; letter-spacing: 0.5px;">Arcus<span style="color: var(--accent-orange);">CAD</span></span>
            </a>
            
            <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbarCollapse" aria-controls="mainNavbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="mainNavbarCollapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'home') ? 'active' : ''; ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'about') ? 'active' : ''; ?>" href="about.php">About Us</a>
                    </li>
                    
                    <!-- Mega Menu for Services -->
                    <li class="nav-item dropdown dropdown-large">
                        <a class="nav-link dropdown-toggle <?php echo (strpos($active_page, 'service') !== false) ? 'active' : ''; ?>" href="services.php" id="navbarDropdownServices" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Services
                        </a>
                        <div class="dropdown-menu dropdown-menu-large container" aria-labelledby="navbarDropdownServices">
                            <div class="row">
                                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0" style="max-height: 480px; overflow-y: auto;">
                                    <div class="megamenu-column-title">Land Surveying</div>
                                    <a class="megamenu-link" href="service-boundary.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Boundary Survey</a>
                                    <a class="megamenu-link" href="service-topographic.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Topographic Survey</a>
                                    <a class="megamenu-link" href="service-alta.php"><i class="fas fa-chevron-right me-1 text-warning"></i> ALTA/NSPS Survey</a>
                                    <a class="megamenu-link" href="service-mortgage.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Residential Mortgage</a>
                                    <a class="megamenu-link" href="service-house-location.php"><i class="fas fa-chevron-right me-1 text-warning"></i> House Location Survey</a>
                                    <a class="megamenu-link" href="service-tree-location.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Tree Location Survey</a>
                                    <a class="megamenu-link" href="service-as-built.php"><i class="fas fa-chevron-right me-1 text-warning"></i> As-Built Survey</a>
                                    <a class="megamenu-link" href="service-subdivision.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Subdivision Plat</a>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0" style="max-height: 480px; overflow-y: auto;">
                                    <div class="megamenu-column-title">Land Development</div>
                                    <a class="megamenu-link" href="service-subdivision-layout.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Subdivision Layout Plan</a>
                                    <a class="megamenu-link" href="service-grading-drainage.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Grading &amp; Drainage Plan</a>
                                    <a class="megamenu-link" href="service-utility-plan.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Utility Plan</a>
                                    <a class="megamenu-link" href="service-erosion-control.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Erosion &amp; Sediment Control</a>
                                    <a class="megamenu-link" href="service-site-plan.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Site Plan (Prelim &amp; Final)</a>
                                    <a class="megamenu-link" href="service-road-improvement.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Road &amp; Street Improvement</a>
                                    
                                    <div class="megamenu-column-title mt-3">Piping Network Design</div>
                                    <a class="megamenu-link" href="service-water-network.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Water Distribution Network</a>
                                    <a class="megamenu-link" href="service-sewer-network.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Sanitary Sewer Collection</a>
                                    <a class="megamenu-link" href="service-storm-drainage.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Storm Drainage Piping</a>
                                    <a class="megamenu-link" href="service-fire-line.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Fire Line &amp; Hydrant Layout</a>
                                    <a class="megamenu-link" href="service-pipe-profiles.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Pipe Plan &amp; Profile Drawings</a>
                                    <a class="megamenu-link" href="service-clash-review.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Utility Coordination &amp; Clash</a>
                                </div>
                                <div class="col-lg-3 col-md-6 mb-3 mb-lg-0" style="max-height: 480px; overflow-y: auto;">
                                    <div class="megamenu-column-title">Architectural Drafting</div>
                                    <a class="megamenu-link" href="service-architectural-schematic.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Schematic &amp; Concept</a>
                                    <a class="megamenu-link" href="service-architectural-cd.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Construction Document Sets</a>
                                    <a class="megamenu-link" href="service-architectural-permit.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Permit Set Preparation</a>
                                    <a class="megamenu-link" href="service-architectural-asbuilt.php"><i class="fas fa-chevron-right me-1 text-warning"></i> As-Built &amp; Redline-to-CAD</a>
                                    <a class="megamenu-link" href="service-architectural-bim.php"><i class="fas fa-chevron-right me-1 text-warning"></i> CAD to BIM / Revit Modeling</a>
                                    <a class="megamenu-link" href="service-architectural-renovation.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Renovation &amp; Addition</a>

                                    <div class="megamenu-column-title mt-3">Mechanical Object Design</div>
                                    <a class="megamenu-link" href="service-mechanical-3d.php"><i class="fas fa-chevron-right me-1 text-warning"></i> 3D CAD Modeling</a>
                                    <a class="megamenu-link" href="service-mechanical-shop.php"><i class="fas fa-chevron-right me-1 text-warning"></i> 2D Fabrication &amp; Shop</a>
                                    <a class="megamenu-link" href="service-mechanical-assembly.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Assembly &amp; Bill of Materials</a>
                                    <a class="megamenu-link" href="service-mechanical-gdt.php"><i class="fas fa-chevron-right me-1 text-warning"></i> GD&amp;T Tolerancing</a>
                                    <a class="megamenu-link" href="service-mechanical-reverse.php"><i class="fas fa-chevron-right me-1 text-warning"></i> Reverse Engineering</a>
                                    <a class="megamenu-link" href="service-mechanical-conversion.php"><i class="fas fa-chevron-right me-1 text-warning"></i> CAD Conversion &amp; Digitization</a>
                                </div>
                                <div class="col-lg-3 col-md-6">
                                    <div class="megamenu-column-title">ArcusCAD Advantage</div>
                                    <p class="text-muted small">Professional CAD drafting solutions with guaranteed 24-48 hours turnaround and 99.9% precision.</p>
                                    <a href="services.php" class="btn btn-sm btn-primary text-white py-1 px-3">All Services</a>
                                </div>
                            </div>
                        </div>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'team') ? 'active' : ''; ?>" href="team.php">Team</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'projects') ? 'active' : ''; ?>" href="projects.php">Projects</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'blog') ? 'active' : ''; ?>" href="blog.php">Blog</a>
                    </li> -->
                    <li class="nav-item">
                        <a class="nav-link <?php echo ($active_page == 'contact') ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                    </li>
                    <li class="nav-item ms-lg-3 mt-3 mt-lg-0">
                        <a href="contact.php" class="btn btn-primary text-white py-2 px-3">Estimate Project</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
