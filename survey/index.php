<?php
$page_title = "ArcusCAD | Land Survey Drafting & CAD Support Services";
$meta_desc = "ArcusCAD provides professional civil drafting, ALTA/NSPS surveys, topographic CAD maps, and GIS services. 24-48 hours turnaround, 99.9% accuracy.";
$active_page = "home";
include 'includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-scanline"></div>
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start">
                <div class="hero-text-slider">
                    <!-- Slide 1 -->
                    <div class="hero-slide active">
                        <h1 class="hero-title">Professional CAD Drafting for US Land Surveyors</h1>
                        <p class="hero-subtitle">
                            Accurate, timely, and cost-effective drafting solutions that help your surveying firm scale without limits. We deliver 99.9% precise DWG drawings in 24–48 hours.
                        </p>
                    </div>
                    <!-- Slide 2 -->
                    <div class="hero-slide">
                        <h1 class="hero-title">ALTA/NSPS &amp; Boundary Survey Plats Made Simple</h1>
                        <p class="hero-subtitle">
                            Outsource your survey drafting to US-standards experts. From raw field codes to production-ready plats, we handle the heavy lifting while you focus on fieldwork.
                        </p>
                    </div>
                    <!-- Slide 3 -->
                    <div class="hero-slide">
                        <h1 class="hero-title">High-Precision GIS Mapping &amp; Topographic Modeling</h1>
                        <p class="hero-subtitle">
                            Generate accurate contour maps, utility networks, and 3D surface models. Scale your team instantly with on-demand geospatial drafting experts.
                        </p>
                    </div>
                </div>
                <div class="hero-slider-dots">
                    <button class="hero-dot active" data-slide="0" aria-label="Slide 1"></button>
                    <button class="hero-dot" data-slide="1" aria-label="Slide 2"></button>
                    <button class="hero-dot" data-slide="2" aria-label="Slide 3"></button>
                </div>
                <div class="d-flex flex-column flex-sm-row justify-content-center justify-content-lg-start gap-3" data-aos="fade-up" data-aos-delay="400">
                    <a href="contact.php" class="btn btn-primary text-white btn-lg">Estimate Project</a>
                    <a href="services.php" class="btn btn-secondary btn-lg">View Our Services</a>
                </div>
            </div>
            <div class="col-lg-5 mt-5 mt-lg-0 text-center" data-aos="zoom-in" data-aos-delay="300">
                <!-- CAD Target Graphic Visual -->
                <div class="position-relative d-inline-block hero-drone-wrapper">
                    <div class="hero-drone-container">
                        <img src="assets/img/drone_survey.webp" alt="CAD Drone Surveying">
                        <div class="scan-laser-line"></div>
                        <div class="scan-radar-pulse"></div>
                    </div>
                    <div class="position-absolute top-50 start-50 translate-middle rotating-circle-orange" style="width: 380px; height: 380px; border: 2px dashed var(--accent-orange); border-radius: 50%; pointer-events: none;"></div>
                    <div class="position-absolute top-50 start-50 translate-middle rotating-circle-teal" style="width: 340px; height: 340px; border: 1.5px dashed var(--secondary-teal); border-radius: 50%; pointer-events: none;"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats counters section -->
<section class="bg-light py-4 border-bottom border-top" style="overflow: hidden;">
    <div class="container">
        <div class="hero-stats-row">
            <div class="hero-stat-col reveal-left">
                <div class="hero-stat-card">
                    <div class="hero-stat-number counter-value" data-target="10000" data-suffix="+">0</div>
                    <div class="hero-stat-label">Projects Completed</div>
                </div>
            </div>
            <div class="hero-stat-col reveal-right">
                <div class="hero-stat-card">
                    <div class="hero-stat-number counter-value" data-target="99" data-suffix=".9%">0</div>
                    <div class="hero-stat-label">Accuracy Rate</div>
                </div>
            </div>
            <div class="hero-stat-col reveal-left">
                <div class="hero-stat-card">
                    <div class="hero-stat-number counter-value" data-target="24" data-suffix="-48 hr">0</div>
                    <div class="hero-stat-label">Turnaround Time</div>
                </div>
            </div>
            <div class="hero-stat-col reveal-right">
                <div class="hero-stat-card">
                    <div class="hero-stat-number counter-value" data-target="50" data-suffix="%+">0</div>
                    <div class="hero-stat-label">Operational Savings</div>
                </div>
            </div>
            <div class="hero-stat-col reveal-left">
                <div class="hero-stat-card">
                    <div class="hero-stat-number counter-value" data-target="100" data-suffix="+">0</div>
                    <div class="hero-stat-label">Active Clients</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title-wrapper text-center">
            <span class="section-subtitle">Our Specializations</span>
            <h2 class="section-title">Comprehensive CAD Drafting &amp; Design Services</h2>
        </div>
        
        <div class="row g-4 justify-content-center">
            <!-- 1. Land Survey Drafting -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="service-icon"><i class="fas fa-compass"></i></div>
                    <h3>Land Survey Drafting</h3>
                    <p>Defensible property boundary plats, ALTA/NSPS title surveys, and topographic contour maps processed from raw field coordinates files.</p>
                    <a href="services.php#land-surveying" class="service-readmore mt-auto">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            
            <!-- 2. Land Development Drafting -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="service-icon"><i class="fas fa-map-marked-alt"></i></div>
                    <h3>Land Development</h3>
                    <p>Subdivision layout design, grading, stormwater drainage plans, utility networks, and road improvement packages ready for permit submissions.</p>
                    <a href="service-site.php" class="service-readmore mt-auto">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            
            <!-- 3. Piping Network Design -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="service-icon"><i class="fas fa-project-diagram"></i></div>
                    <h3>Piping Network Design</h3>
                    <p>Water distribution layouts, sanitary gravity sewers, storm piping networks, fire lines, and comprehensive underground utilities clash reviews.</p>
                    <a href="service-piping.php" class="service-readmore mt-auto">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            
            <!-- 4. Architectural Drafting -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="service-icon"><i class="fas fa-pencil-ruler"></i></div>
                    <h3>Architectural Drafting</h3>
                    <p>Schematic concepts, complete construction documents (CD) sets, building codes permit packages, and 3D CAD-to-BIM Revit conversions.</p>
                    <a href="service-architectural.php" class="service-readmore">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
            
            <!-- 5. Mechanical Object Design -->
            <div class="col-lg-4 col-md-6">
                <div class="service-card h-100 d-flex flex-column">
                    <div class="service-icon"><i class="fas fa-cogs"></i></div>
                    <h3>Mechanical Object Design</h3>
                    <p>Parametric 3D part models, 2D shop drawings, exploded assembly views, Bills of Materials (BOM), reverse engineering, and legacy digitization.</p>
                    <a href="service-mechanical.php" class="service-readmore mt-auto">Read More <i class="fas fa-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-5">
            <a href="services.php" class="btn btn-outline-primary btn-lg">Explore All 32 Drafting Services</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <span class="section-subtitle">Why Choose Us</span>
                <h2 class="mb-4">Streamline Your CAD Workload &amp; Focus on Fieldwork</h2>
                <p class="lead text-muted mb-4">
                    ArcusCAD serves as an extension of your office. While your crew collects data in the field, our team drafts to your exact standard guidelines overnight.
                </p>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon-box"><i class="fas fa-check-circle"></i></div>
                            <div class="feature-content">
                                <h4>US Standards Expertise</h4>
                                <p>Deep understanding of state-specific guidelines, boundary logic, and ALTA/NSPS rules.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon-box"><i class="fas fa-bolt"></i></div>
                            <div class="feature-content">
                                <h4>24-48 Hr Turnaround</h4>
                                <p>Overnight drafting ensures you deliver projects to clients ahead of schedule.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon-box"><i class="fas fa-dollar-sign"></i></div>
                            <div class="feature-content">
                                <h4>Save 40%-60%</h4>
                                <p>Reduce overhead costs significantly compared to hiring in-house draftspeople.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="feature-card">
                            <div class="feature-icon-box"><i class="fas fa-shield-alt"></i></div>
                            <div class="feature-content">
                                <h4>Double-Stage QC</h4>
                                <p>Every drawing passes through a senior surveyor checklist reviews before dispatch.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <a href="about.php" class="btn btn-primary text-white me-3">About Company</a>
                    <a href="contact.php" class="btn btn-outline-primary">Claim Free Trial</a>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="assets/img/boundary.jpg" alt="Boundary Survey Drafting" class="img-fluid rounded shadow-sm mb-3" style="height: 180px; width: 100%; object-fit: cover;">
                        <img src="assets/img/ALTATOPO-1.png" alt="Topographic GIS Mapping" class="img-fluid rounded shadow-sm" style="height: 180px; width: 100%; object-fit: cover;">
                    </div>
                    <div class="col-6" style="margin-top: 30px;">
                        <img src="assets/img/ALTA DRAWING-1.png" alt="ALTA Land Title Surveying" class="img-fluid rounded shadow-sm mb-3" style="height: 180px; width: 100%; object-fit: cover;">
                        <div class="p-4 bg-primary text-white rounded text-center shadow-lg">
                            <h3 class="text-warning font-weight-bold mb-2">Free Trial</h3>
                            <p class="small mb-0">Test our team with 1 residential survey drawing at <strong>$0 Cost</strong>.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="section-padding">
    <div class="container">
        <div class="section-title-wrapper">
            <span class="section-subtitle">Workflow</span>
            <h2 class="section-title">How It Works</h2>
        </div>
        
        <div class="row workflow-row">
            <!-- 1. Submit Field Data -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center reveal-left">
                <div class="workflow-card">
                    <div class="workflow-badge">1</div>
                    <h4>Submit Field Data</h4>
                    <p>Send us your raw survey point codes (ASCII, CSV, TXT), field sketches, and CAD templates.</p>
                </div>
            </div>
            
            <!-- 2. Drafting Phase -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0 text-center reveal-right">
                <div class="workflow-card">
                    <div class="workflow-badge">2</div>
                    <h4>Drafting Phase</h4>
                    <p>Our CAD experts map out coordinates, establish boundaries, and plot features according to your template standards.</p>
                </div>
            </div>
            
            <!-- 3. Quality Control -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0 text-center reveal-left">
                <div class="workflow-card">
                    <div class="workflow-badge">3</div>
                    <h4>Quality Control</h4>
                    <p>A dedicated Quality Control surveyor cross-references drawings against standard regulatory checksheets.</p>
                </div>
            </div>
            
            <!-- 4. Final Delivery -->
            <div class="col-lg-3 col-md-6 text-center reveal-right">
                <div class="workflow-card">
                    <div class="workflow-badge">4</div>
                    <h4>Final Delivery</h4>
                    <p>Get high-precision production-ready files (.DWG, .DGN, and .PDF) directly inside your inbox or server.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Sectors We Serve Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title-wrapper">
            <span class="section-subtitle">Industries Served</span>
            <h2 class="section-title">Sectors We Serve</h2>
        </div>
        
        <div class="row">
            <!-- Residential -->
            <div class="col-lg-4 col-md-6">
                <div class="industry-card" style="background-image: url('assets/img/boundary.jpg');">
                    <div class="industry-card-content">
                        <h4>Residential Surveying</h4>
                        <p>Plats for homeowners, private developers, mortgage boundary closings, and parcel subdivisions.</p>
                    </div>
                </div>
            </div>
            
            <!-- Commercial -->
            <div class="col-lg-4 col-md-6">
                <div class="industry-card" style="background-image: url('assets/img/ALTA DRAWING-1.png');">
                    <div class="industry-card-content">
                        <h4>Commercial Development</h4>
                        <p>High-complexity ALTA/NSPS maps for retail shopping plazas, malls, warehouses, and commercial leases.</p>
                    </div>
                </div>
            </div>
            
            <!-- Civil Engineering -->
            <div class="col-lg-4 col-md-6">
                <div class="industry-card" style="background-image: url('assets/img/ALTATOPO-1.png');">
                    <div class="industry-card-content">
                        <h4>Civil Engineering Support</h4>
                        <p>Topographical models, contour designs, surface meshes, utility mapping, and corridor layout surveys.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Interactive Quote Calculator Section -->
<section id="quote-estimator-section" class="section-padding">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <span class="section-subtitle">Estimation Tool</span>
                <h2>Get a Free Instant Quote Estimate</h2>
                <p class="text-muted mb-4">
                    Every surveying project is unique, but our custom algorithm provides an instant estimation for standard drafting support. Adjust the sliders below to calculate your rate immediately!
                </p>
                <div class="p-4 bg-light rounded border border-start-5 border-warning mb-3">
                    <h5 class="mb-2"><i class="fas fa-tags text-warning me-2"></i>Flexible Pricing Models</h5>
                    <p class="small mb-0">Choose between <strong>$15/Hour Dedicated CAD Drafting</strong> or <strong>Flat Rate Per Job</strong> for transparent, predictable project costs.</p>
                </div>
                <div class="p-4 bg-light rounded border border-start-5 border-primary">
                    <h5 class="mb-2"><i class="fas fa-info-circle text-primary me-2"></i>Volume Discount Policy</h5>
                    <p class="small mb-0">Survey firms sending more than 15 drawings per month qualify for dedicated volume discounts and custom subscription pricing.</p>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="calc-card">
                    <div class="calc-header">
                        <h3>Interactive Project Calculator</h3>
                        <p class="small mb-0 text-white-50">Select parameters to project drafting cost</p>
                    </div>
                    <div class="calc-body">
                        <form id="quote-calc-form" onsubmit="return false;">
                            <div class="mb-3">
                                <label for="calc-service" class="form-label font-weight-bold">Survey Type Required</label>
                                <select class="form-select" id="calc-service">
                                    <option value="boundary">Boundary Survey Drafting</option>
                                    <option value="topographic">Topographic Survey Drafting</option>
                                    <option value="alta">ALTA/NSPS Survey Drafting</option>
                                    <option value="asbuilt">As-Built Survey Drafting</option>
                                    <option value="utility">Utility mapping / SUE support</option>
                                    <option value="tree">Tree Location / Species Mapping</option>
                                    <option value="mortgage">Residential Mortgage Survey</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="calc-acreage" class="form-label font-weight-bold">Project Area (Acres): <span id="acreage-val" class="text-warning fw-bold">1</span></label>
                                <input type="range" class="form-range" min="1" max="100" step="1" value="1" id="calc-acreage" oninput="document.getElementById('acreage-val').innerText = this.value">
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="calc-complexity" class="form-label font-weight-bold">Terrain / Site Complexity</label>
                                    <select class="form-select" id="calc-complexity">
                                        <option value="low">Low (Standard lot/Flat)</option>
                                        <option value="medium">Medium (Moderate trees/Structures)</option>
                                        <option value="high">High (Dense foliage/Severe slope)</option>
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="calc-turnaround" class="form-label font-weight-bold">Delivery Priority</label>
                                    <select class="form-select" id="calc-turnaround">
                                        <option value="standard">Standard (3-5 Days)</option>
                                        <option value="48h">48 Hours Rush (+20%)</option>
                                        <option value="24h">24 Hours Rush (+40%)</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="row mt-4">
                                <div class="col-md-6 mb-3 mb-md-0">
                                    <div class="calc-result-box">
                                        <span class="small text-uppercase font-weight-bold text-muted">Estimated Cost</span>
                                        <div class="calc-price-display" id="est-price">$120</div>
                                        <span class="small text-muted">*Subject to final review</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="calc-result-box">
                                        <span class="small text-uppercase font-weight-bold text-muted">Estimated Time</span>
                                        <div class="fs-4 fw-bold text-primary my-2" id="est-time">3-5 Days</div>
                                        <span class="small text-muted">Guaranteed dispatch</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-4 text-center">
                                <a href="contact.php?action=calc" class="btn btn-primary text-white w-100 btn-lg">Submit Request with Estimate</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="section-title-wrapper">
            <span class="section-subtitle">Reviews</span>
            <h2 class="section-title">Trusted By Land Surveyors</h2>
        </div>
        
        <div id="reviewsCarousel" class="carousel slide reviews-carousel" data-bs-ride="carousel">
            <div class="carousel-inner">
                <!-- Review 1 -->
                <div class="carousel-item active">
                    <div class="review-card">
                        <div class="review-quote-icon"><i class="fas fa-quote-left"></i></div>
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">"ArcusCAD has completely transformed our operations. We submit our raw coordinate field point databases in the evening, and we wake up to high-quality completed DWG boundaries ready for stamp review. It has saved us thousands in drafting overhead."</p>
                        <div class="review-author-info">
                            <div class="review-avatar-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h5 class="review-author-name">Robert Carter, PLS</h5>
                                <span class="review-author-meta">Apex Boundary Surveyors (Dallas, TX)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 2 (Featured Card) -->
                <div class="carousel-item">
                    <div class="review-card featured">
                        <div class="review-quote-icon"><i class="fas fa-quote-left"></i></div>
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">"The precision of their ALTA/NSPS survey drafting is exemplary. They capture all Table A items and zoning requirements down to the millimeter. Our review loops have dropped by 80% since partner-shipping with them."</p>
                        <div class="review-author-info">
                            <div class="review-avatar-icon review-avatar-icon--female">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h5 class="review-author-name">Sarah Jenkins</h5>
                                <span class="review-author-meta">Summit GIS &amp; Civil Engineering (Denver, CO)</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 3 -->
                <div class="carousel-item">
                    <div class="review-card">
                        <div class="review-quote-icon"><i class="fas fa-quote-left"></i></div>
                        <div class="review-stars">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-text">"Exceptional turnaround and communication. Their topographic models are flawless and import directly into civil 3D with clean surfaces. They are a true extension of our engineering office."</p>
                        <div class="review-author-info">
                            <div class="review-avatar-icon">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h5 class="review-author-name">Michael Diaz, PE</h5>
                                <span class="review-author-meta">Coastal Site Development (Miami, FL)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Carousel indicators at bottom (visible on mobile only) -->
            <div class="carousel-indicators reviews-carousel-indicators position-relative mt-4 mb-0">
                <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#reviewsCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
        </div>
        </div>
    </div>
</section>

<!-- Call To Action banner -->
<section class="py-5 text-white text-center" style="background-color: var(--primary-blue); border-top: 4px solid var(--accent-orange);">
    <div class="container py-3">
        <h3 class="font-weight-bold text-white mb-3">Ready to Streamline Your Surveying Workflow?</h3>
        <p class="mx-auto mb-4" style="max-width: 600px; color: rgba(255, 255, 255, 0.8);">
            Join over 100+ surveying firms across the United States. Start with our no-obligation Free Trial drafting.
        </p>
        <a href="contact.php" class="btn btn-primary btn-lg text-white px-4">Claim Your Free Trial Drawing</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
