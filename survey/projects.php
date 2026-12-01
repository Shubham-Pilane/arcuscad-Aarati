<?php
$page_title = "Work Portfolio | ArcusCAD - CAD Samples";
$meta_desc = "Browse completed CAD and GIS land survey drawing samples. Anonymized boundary, topographic, ALTA/NSPS, and utility profiles.";
$active_page = "projects";
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>Completed Projects Portfolio</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Portfolio</li>
            </ol>
        </nav>
    </div>
</div>

<section class="section-padding">
    <div class="container">
        <div class="text-center mb-5" style="max-width: 700px; margin: 0 auto;">
            <span class="section-subtitle">Our Work</span>
            <h2>Precision Drafting Demonstrations</h2>
            <p class="text-muted">
                Explore samples of CAD maps we have drafted for land surveying firms. Toggle categories to filter by project type.
            </p>
            <div class="alert alert-info mt-3 py-2 small text-start">
                <i class="fas fa-info-circle me-2"></i><strong>Client Confidentiality Note:</strong> All client names, coordinates, bearings, and location descriptions in these portfolio samples have been anonymized or redacted to protect client privacy.
            </div>
        </div>
        
        <!-- Filter buttons -->
        <div class="text-center mb-5">
            <button class="portfolio-filter-btn active" data-filter="all">All Projects</button>
            <button class="portfolio-filter-btn" data-filter="boundary">Boundary Surveys</button>
            <button class="portfolio-filter-btn" data-filter="alta">ALTA/NSPS Surveys</button>
            <button class="portfolio-filter-btn" data-filter="topo">Topographic Maps</button>
            <button class="portfolio-filter-btn" data-filter="utility">Utility / SUE Maps</button>
        </div>
        
        <!-- Portfolio Grid -->
        <div class="row" id="portfolio-grid">
            <!-- Project 1: Boundary -->
            <div class="col-lg-4 col-md-6 portfolio-item boundary">
                <div class="portfolio-wrapper">
                    <img src="assets/img/boundary.jpg" class="img-fluid w-100" alt="Boundary Survey Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>Residential Subdivision Lot Plat</h5>
                        <p>Detailed property lines, easements, building corners, and coordinate tables.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 24h Turnaround</span>
                            <span class="badge bg-warning text-dark">Boundary</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">Residential Subdivision Lot Plat</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> Conflicting monument pins. Resolved via deed closures analysis.</p>
                </div>
            </div>
            
            <!-- Project 2: ALTA -->
            <div class="col-lg-4 col-md-6 portfolio-item alta">
                <div class="portfolio-wrapper">
                    <img src="assets/img/ALTA DRAWING-1.png" class="img-fluid w-100" alt="ALTA Survey Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>Commercial Shopping Center ALTA</h5>
                        <p>Plotting shopping plaza, parking spaces, access lanes, setbacks, and Schedule B exceptions.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 48h Turnaround</span>
                            <span class="badge bg-warning text-dark">ALTA/NSPS</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">Commercial Shopping Center ALTA</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> 22 easement exceptions mapped according to title papers.</p>
                </div>
            </div>
            
            <!-- Project 3: Topographic -->
            <div class="col-lg-4 col-md-6 portfolio-item topo">
                <div class="portfolio-wrapper">
                    <img src="assets/img/ALTATOPO-1.png" class="img-fluid w-100" alt="Topographic Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>50-Acre Mountain Valley Topo</h5>
                        <p>Civil 3D contour lines, spot elevations, surface TIN modeling, and water flow lines.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 48h Turnaround</span>
                            <span class="badge bg-warning text-dark">Topographic</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">50-Acre Mountain Valley Topo</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> 3D modeling on steep slopes with breaklines corrections.</p>
                </div>
            </div>
            
            <!-- Project 4: Utility -->
            <div class="col-lg-4 col-md-6 portfolio-item utility">
                <div class="portfolio-wrapper">
                    <img src="assets/img/gis_mapping.webp" class="img-fluid w-100" alt="Utility Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>Urban Downtown Utility Grid (SUE)</h5>
                        <p>Mapping gas lines, electrical conduits, optical fibers, and water mains with invert offsets.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 72h Turnaround</span>
                            <span class="badge bg-warning text-dark">Utility Mapping</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">Urban Downtown Utility Grid (SUE)</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> Complex clash analysis on overlapping conduits networks.</p>
                </div>
            </div>
            
            <!-- Project 5: Boundary -->
            <div class="col-lg-4 col-md-6 portfolio-item boundary">
                <div class="portfolio-wrapper">
                    <img src="assets/img/boundary.jpg" class="img-fluid w-100" alt="Boundary Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>10-Lot Rural Division Plat</h5>
                        <p>Drafting subdivision lines, access access road paths, utility corridors, and bearings table.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 24h Turnaround</span>
                            <span class="badge bg-warning text-dark">Boundary</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">10-Lot Rural Division Plat</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> Legal description generation from field points.</p>
                </div>
            </div>
            
            <!-- Project 6: ALTA -->
            <div class="col-lg-4 col-md-6 portfolio-item alta">
                <div class="portfolio-wrapper">
                    <img src="assets/img/ALTA DRAWING-1.png" class="img-fluid w-100" alt="ALTA Sample" style="height: 250px; object-fit: cover;">
                    <div class="portfolio-overlay">
                        <h5>Industrial Warehouse Park ALTA</h5>
                        <p>Complete land boundaries, shipping bays, dock alignments, and utility access pathways.</p>
                        <div class="portfolio-meta">
                            <span><i class="far fa-clock me-1 text-warning"></i> 48h Turnaround</span>
                            <span class="badge bg-warning text-dark">ALTA/NSPS</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-light rounded-bottom border-top-0 border">
                    <h5 class="h6 mb-1">Industrial Warehouse Park ALTA</h5>
                    <p class="small text-muted mb-0"><strong>Challenge:</strong> Complex railway right-of-way easement exception calculations.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
