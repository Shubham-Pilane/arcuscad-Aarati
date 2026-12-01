<?php
$page_title = "Our CAD Drafting & Design Services | ArcusCAD";
$meta_desc = "Explore our complete suite of 32 CAD services: Land Survey Drafting, Land Development, Piping Network Design, Architectural Drafting, and Mechanical Object Design.";
$active_page = "services_all";
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Drafting &amp; Design Services Directory</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Services</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Main Services Header -->
<section class="section-padding bg-light">
    <div class="container">
        <div class="text-center mb-5" style="max-width: 800px; margin: 0 auto;">
            <span class="section-subtitle">Comprehensive CAD &amp; Engineering Solutions</span>
            <h2>Precision Drafting &amp; Design for Engineering and Surveying Firms</h2>
            <p class="text-muted">
                ArcusCAD functions as a dedicated CAD drafting extension for land surveying, engineering, and architecture firms across the U.S. We adapt to your line weights, layer standards, block libraries, and county-specific templates.
            </p>
        </div>

        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-lg-3 mb-4 sticky-lg-top" style="top: 100px; height: fit-content; z-index: 10;">
                <div class="card border-0 shadow-sm p-3">
                    <h5 class="mb-3 text-primary fw-bold" style="font-family: 'Outfit', sans-serif;">Categories</h5>
                    <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link active mb-2" href="#land-surveying"><i class="fas fa-compass me-2"></i> Land Survey Drafting</a>
                        <a class="nav-link mb-2" href="#land-development"><i class="fas fa-map-marked-alt me-2"></i> Land Development</a>
                        <a class="nav-link mb-2" href="#piping-network"><i class="fas fa-project-diagram me-2"></i> Piping Network Design</a>
                        <a class="nav-link mb-2" href="#architectural"><i class="fas fa-pencil-ruler me-2"></i> Architectural Drafting</a>
                        <a class="nav-link mb-2" href="#mechanical"><i class="fas fa-cogs me-2"></i> Mechanical Object Design</a>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="col-lg-9">
                
                <!-- Section 1: Land Survey Drafting -->
                <div id="land-surveying" class="mb-5 py-3">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white p-3 rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-compass fa-lg"></i>
                        </div>
                        <h2 class="mb-0 fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Land Survey Drafting Services</h2>
                    </div>
                    <p class="lead text-muted">
                        Every closing, permit, and construction milestone depends on a survey drawing that is right the first time. We turn raw field shots, point cloud data, GPS coordinates, and total station files into clean, accurate, submission-ready drawings and plats.
                    </p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <img src="assets/img/boundary.jpg" alt="Boundary Survey Sample" class="img-fluid rounded mb-3" style="height: 160px; width: 100%; object-fit: cover;">
                                <h4 class="text-primary"><a href="service-boundary.php">1. Boundary Survey</a></h4>
                                <p class="small text-muted">A boundary survey defines the legal limits of a property. We convert deed research, recorded plats, and field monumentation into legally sound boundary drawings.</p>
                                <a href="service-boundary.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <img src="assets/img/ALTATOPO-1.png" alt="Topographic Survey Sample" class="img-fluid rounded mb-3" style="height: 160px; width: 100%; object-fit: cover;">
                                <h4 class="text-primary"><a href="service-topographic.php">2. Topographic Survey</a></h4>
                                <p class="small text-muted">We turn elevation shots, breaklines, and surface data into topographic drawings your engineering team can design from immediately.</p>
                                <a href="service-topographic.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <img src="assets/img/ALTA DRAWING-1.png" alt="ALTA Survey Sample" class="img-fluid rounded mb-3" style="height: 160px; width: 100%; object-fit: cover;">
                                <h4 class="text-primary"><a href="service-alta.php">3. ALTA Survey</a></h4>
                                <p class="small text-muted">Built to current ALTA/NSPS standards, incorporating flood zone data, setbacks, and Table A optional items.</p>
                                <a href="service-alta.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mortgage.php">4. Residential Mortgage Survey</a></h4>
                                <p class="small text-muted">Clear, lender-ready drawings produced quickly to keep pace with closing deadlines without sacrificing accuracy.</p>
                                <a href="service-mortgage.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-house-location.php">5. House Location Survey</a></h4>
                                <p class="small text-muted">No-frills zoning and setback compliance drawings for permitting, additions, or improvements.</p>
                                <a href="service-house-location.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-tree-location.php">6. Tree Location Survey</a></h4>
                                <p class="small text-muted">Precision mapping of trunk diameters, species, and canopy spreads to satisfy local tree preservation ordinances.</p>
                                <a href="service-tree-location.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-as-built.php">7. As-Built Survey</a></h4>
                                <p class="small text-muted">Documents constructed site improvements (utilities, structures, pavement) compared to original designs.</p>
                                <a href="service-as-built.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-subdivision.php">8. Subdivision Plat</a></h4>
                                <p class="small text-muted">Drafted methodically from geometry through blocks, matching local requirements for recording.</p>
                                <a href="service-subdivision.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- Section 2: Land Development -->
                <div id="land-development" class="mb-5 py-3">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white p-3 rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-map-marked-alt fa-lg"></i>
                        </div>
                        <h2 class="mb-0 fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Land Development</h2>
                    </div>
                    <p class="lead text-muted">
                        We help firms carry projects from raw parcel to shovel-ready site. Our team is built to absorb fast revision cycles driven by agency comments, client changes, and engineering design updates.
                    </p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-subdivision-layout.php">1. Subdivision Layout Plan</a></h4>
                                <p class="small text-muted">Lay out individual lots, blocks, road alignments, and easements compliant with zoning and subdivision codes.</p>
                                <a href="service-subdivision-layout.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-grading-drainage.php">2. Grading &amp; Drainage Plan</a></h4>
                                <p class="small text-muted">Communicating finished grade contours, spot elevations, and slope details for the construction crew.</p>
                                <a href="service-grading-drainage.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-utility-plan.php">3. Utility Plan</a></h4>
                                <p class="small text-muted">Proposed water, sewer, storm, and dry utility infrastructure layouts clearly formatted for field crews.</p>
                                <a href="service-utility-plan.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-erosion-control.php">4. Erosion &amp; Sediment Control Plan</a></h4>
                                <p class="small text-muted">Erosion control measures (silt fencing, stabilized entrances) matching the governing municipal BMPs.</p>
                                <a href="service-erosion-control.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-site-plan.php">5. Site Plan (Preliminary &amp; Final)</a></h4>
                                <p class="small text-muted">Feasibility preliminary site plans and final permit-ready drawings coordinating footprints and parking.</p>
                                <a href="service-site-plan.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-road-improvement.php">6. Road &amp; Street Improvement Plan</a></h4>
                                <p class="small text-muted">Horizontal/vertical road alignments, profile sheets showing grades, curves, lane widths, and intersections.</p>
                                <a href="service-road-improvement.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- Section 3: Piping Network Design -->
                <div id="piping-network" class="mb-5 py-3">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white p-3 rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-project-diagram fa-lg"></i>
                        </div>
                        <h2 class="mb-0 fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Piping Network Design</h2>
                    </div>
                    <p class="lead text-muted">
                        ArcusCAD prepares complete piping network drawings for water, sewer, and storm systems, coordinated closely with site grading, utility, and civil design.
                    </p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-water-network.php">1. Water Distribution Network</a></h4>
                                <p class="small text-muted">Plotting water mains, laterals, valves, hydrants, tie-in details, and backflow prevention devices.</p>
                                <a href="service-water-network.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-sewer-network.php">2. Sanitary Sewer Collection Network</a></h4>
                                <p class="small text-muted">Gravity sewer mains, manholes, cleanouts, laterals, structures, and precise invert/slope database plotting.</p>
                                <a href="service-sewer-network.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-storm-drainage.php">3. Storm Drainage Piping Network</a></h4>
                                <p class="small text-muted">Storm sewers, catch basins, junction structures, outfall details, and coordinate checks to avoid clashes.</p>
                                <a href="service-storm-drainage.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-fire-line.php">4. Fire Line &amp; Hydrant Layout</a></h4>
                                <p class="small text-muted">Dedicated fire service line routing, hydrant spacing compliance, post indicator valves, and Siamese connections.</p>
                                <a href="service-fire-line.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-pipe-profiles.php">5. Pipe Plan &amp; Profile Drawings</a></h4>
                                <p class="small text-muted">Detailed plan and profile sheets showing slopes, depths, crossings clearances, and rim/invert elevations.</p>
                                <a href="service-pipe-profiles.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-clash-review.php">6. Utility Coordination &amp; Clash Review</a></h4>
                                <p class="small text-muted">We overlay networks to detect crossing/clearance conflicts on paper before they ever reach construction crews.</p>
                                <a href="service-clash-review.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- Section 4: Architectural Drafting Services -->
                <div id="architectural" class="mb-5 py-3">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white p-3 rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-pencil-ruler fa-lg"></i>
                        </div>
                        <h2 class="mb-0 fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Architectural Drafting Services</h2>
                    </div>
                    <p class="lead text-muted">
                        We support architects, home builders, and design-build teams with construction documents built for permitting and the field.
                    </p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-schematic.php">1. Schematic &amp; Concept Drawings</a></h4>
                                <p class="small text-muted">Floor plans and massing studies from concept sketches or design notes, ready for preliminary client reviews.</p>
                                <a href="service-architectural-schematic.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-cd.php">2. Construction Document (CD) Sets</a></h4>
                                <p class="small text-muted">Plans, roof layouts, sections, schedules, notes, and details coordinated with structural/MEP sheets.</p>
                                <a href="service-architectural-cd.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-permit.php">3. Permit Set Preparation</a></h4>
                                <p class="small text-muted">Building codes checking, zoning setback evaluations, accessibility reports, and fast plan check responses.</p>
                                <a href="service-architectural-permit.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-asbuilt.php">4. As-Built &amp; Redline-to-CAD Conversion</a></h4>
                                <p class="small text-muted">Converting paper drawings, scanned TIFFs, and redlines into standardized, clean DWG formats.</p>
                                <a href="service-architectural-asbuilt.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-bim.php">5. CAD to BIM / Revit Modeling</a></h4>
                                <p class="small text-muted">Converting 2D assets into smart 3D Revit models, building custom families, templates, and layouts.</p>
                                <a href="service-architectural-bim.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-architectural-renovation.php">6. Renovation &amp; Addition Drafting</a></h4>
                                <p class="small text-muted">Specialized remodel drafting integrating existing field measures with new structural additions.</p>
                                <a href="service-architectural-renovation.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-5">

                <!-- Section 5: Mechanical Object Design -->
                <div id="mechanical" class="mb-5 py-3">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white p-3 rounded me-3 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-cogs fa-lg"></i>
                        </div>
                        <h2 class="mb-0 fw-bold text-dark" style="font-family: 'Outfit', sans-serif;">Mechanical Object Design</h2>
                    </div>
                    <p class="lead text-muted">
                        ArcusCAD provides high-precision component modeling, fabrication shop drawings, tolerance detailing, reverse engineering, and legacy archive digitization.
                    </p>
                    
                    <div class="row g-4 mt-2">
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-3d.php">1. 3D CAD Modeling</a></h4>
                                <p class="small text-muted">Parametric part models, assembly layouts, and functional meshes built from concept sketches or physical shapes.</p>
                                <a href="service-mechanical-3d.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-shop.php">2. 2D Fabrication &amp; Shop Drawings</a></h4>
                                <p class="small text-muted">Detailed views, cuts, callouts, and materials for machined, cast, or sheet metal parts ready for shop floors.</p>
                                <a href="service-mechanical-shop.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-assembly.php">3. Assembly Drawings &amp; Bill of Materials (BOM)</a></h4>
                                <p class="small text-muted">Exploded and isometric assembly views paired with accurate material counts and part schedules.</p>
                                <a href="service-mechanical-assembly.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-gdt.php">4. GD&amp;T Detailing</a></h4>
                                <p class="small text-muted">Applying Geometric Dimensioning and Tolerancing to ASME Y14.5 rules for perfect stack clearance.</p>
                                <a href="service-mechanical-gdt.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-reverse.php">5. Reverse Engineering</a></h4>
                                <p class="small text-muted">Digitizing physically measured mechanical parts into editable 3D and 2D CAD formats.</p>
                                <a href="service-mechanical-reverse.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-0 shadow-sm h-100 p-4 service-card-detailed">
                                <h4 class="text-primary"><a href="service-mechanical-conversion.php">6. CAD Conversion &amp; Legacy Drawing Digitization</a></h4>
                                <p class="small text-muted">Converting old paper archives, microfilms, or scans into clean, standardized CAD components.</p>
                                <a href="service-mechanical-conversion.php" class="btn btn-sm btn-outline-primary mt-auto align-self-start">Learn More <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<!-- Test Us Banner -->
<section class="py-5 text-white text-center" style="background-color: var(--primary-blue);">
    <div class="container py-2">
        <h3 class="text-white mb-3">Not Sure About Our Quality? Test Us Free!</h3>
        <p class="mx-auto mb-2" style="max-width: 650px; color: rgba(255, 255, 255, 0.9);">
            We will draft one standard residential mortgage or boundary survey absolutely free so you can evaluate our precision and turnaround.
        </p>
        <p class="mx-auto mb-4 small" style="max-width: 600px; color: var(--accent-orange); font-weight: 600;">
            Flexible Billing Models Available: $15/Hour Dedicated CAD Support OR Flat Rate Per Job Pricing.
        </p>
        <a href="contact.php?action=trial" class="btn btn-primary text-white btn-lg px-4">Get Started Today</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
