<?php
// Define Blog Posts data array
$posts = [
    'understanding-alta-nsps-requirements' => [
        'title' => 'Understanding ALTA/NSPS Survey Requirements',
        'date' => 'June 10, 2026',
        'author' => 'Marcus Vance, PLS',
        'category' => 'ALTA Surveys',
        'img' => 'assets/img/drone_survey.webp',
        'content' => '
            <p class="lead">ALTA/NSPS Land Title Surveys represent the gold standard of commercial land boundary mapping. They are mandatory for major real estate closings and refinancing packages across the United States.</p>
            <p>Unlike standard boundary surveys, ALTA surveys must strictly adhere to the national standards set jointly by the American Land Title Association and the National Society of Professional Surveyors. The drawing serves as an overlay of legal boundary configurations, physical field conditions, and title commitment restrictions.</p>
            
            <h4 class="mt-4">Critical Elements of an ALTA Survey Plat:</h4>
            <ul>
                <li><strong>Title Exceptions Mapping (Schedule B, Part II):</strong> The drafting team must read the title package exception items and physically plot all easements, setbacks, and land restrictions onto the survey boundary.</li>
                <li><strong>Table A Options:</strong> Table A lists optional requirements (such as parking slot counts, structural dimensions, overhead utility lines, and topographic contours) that the surveyor must map depending on lender requests.</li>
                <li><strong>Encroachments Checklist:</strong> Plotting fence lines, building encroachments, shared access ways, and utility pole easements that cross property limits.</li>
            </ul>
            
            <h4 class="mt-4">The Role of CAD Support:</h4>
            <p>Drafting an ALTA/NSPS survey requires extensive time because of the volume of title documents that must be translated into CAD lines. Outsourcing the drafting phase to ArcusCAD allows surveying firms to save up to 40% in project cycles, ensuring transaction closings occur on schedule.</p>
        '
    ],
    'prepare-field-data-efficient-drafting' => [
        'title' => 'How to Prepare Field Data for Efficient Drafting',
        'date' => 'May 28, 2026',
        'author' => 'Sanjay Rao',
        'category' => 'CAD Drafting',
        'img' => 'assets/img/cad_drafting.webp',
        'content' => '
            <p class="lead">Efficient CAD drafting relies on clean data collected in the field. When field crews capture coordinate points clearly, drafting cycles can occur overnight without delay.</p>
            <p>When coordinates contain error codes or point labels are missing, the drafting team must stop to request clarifications, leading to delayed project dispatches.</p>
            
            <h4 class="mt-4">Best Practices for Preparing Field Data:</h4>
            <ol>
                <li><strong>Establish Strict Point Code Standards (Description Keys):</strong> Maintain a uniform descriptor convention for monuments, fence corners, utility boxes, and tree trunks. AutoCAD Civil 3D uses these keys to automatically set symbols.</li>
                <li><strong>Clean Up Point Databases:</strong> Remove duplicate shots, index point descriptions in a standard PNEZD database layout, and split boundary markers from topographic shots.</li>
                <li><strong>Provide Clear Field Sketches:</strong> Even the best point databases benefit from quick sketches. Submit scanned copies of crew field notes showing easements, building shapes, and fence alignments.</li>
            </ol>
            
            <h4 class="mt-4">Summary:</h4>
            <p>A small investment in organizing coordinates at the end of a field collection shift pays off during the overnight drafting phase, enabling ArcusCAD to deliver finished drawings within 24 hours.</p>
        '
    ],
    'common-boundary-survey-mistakes-to-avoid' => [
        'title' => 'Common Boundary Survey Drafting Mistakes to Avoid',
        'date' => 'May 14, 2026',
        'author' => 'Tyler Kovacs',
        'category' => 'Quality Control',
        'img' => 'assets/img/cad_drafting.webp',
        'content' => '
            <p class="lead">Boundary plat drawings form legal land records. A minor mapping error can trigger costly disputes, building construction variances, or property litigation.</p>
            <p>At ArcusCAD, our Quality Control team audits every drawing. We have identified several recurring drafting errors that land surveyors must watch for.</p>
            
            <h4 class="mt-4">Common CAD Drafting Boundary Errors:</h4>
            <ul>
                <li><strong>Closure Errors:</strong> Boundary lines must meet mathematically. A tiny bearing error can cause closure issues. We run checks to verify closures.</li>
                <li><strong>Incorrect Easement Scaling:</strong> Plotting easements on the wrong side of property lines or misinterpreting deed offsets can cause building encroachments.</li>
                <li><strong>Incorrect Labeling Formats:</strong> Different counties require specific annotation styles for dimensions, angles, and monument markers. Using a generic style risks recording rejections.</li>
            </ul>
            
            <h4 class="mt-4">Quality Control checklist:</h4>
            <p>ArcusCAD avoids these issues by implementing a double-stage review checklist. A senior surveyor inspects all sheets against standard county recording statutes before final export.</p>
        '
    ],
    'technology-trends-in-land-surveying' => [
        'title' => 'Technology Trends in Land Surveying',
        'date' => 'April 22, 2026',
        'author' => 'Emily Laurent',
        'category' => 'GIS & Tech',
        'img' => 'assets/img/gis_mapping.webp',
        'content' => '
            <p class="lead">The surveying industry is changing rapidly due to new field capture technologies. Drones, laser scanners, and mobile GIS platforms are expanding capabilities.</p>
            <p>While traditional total stations remain essential, modern firms use combined datasets to model terrains, map utilities, and design subdivisions.</p>
            
            <h4 class="mt-4">Key Technological Shifts:</h4>
            <ul>
                <li><strong>Drone LiDAR Mapping:</strong> Airborne LiDAR systems capture millions of coordinates per second, providing dense canopy penetration and topographic details.</li>
                <li><strong>3D Point Cloud Processing:</strong> Processing terrestrial scanner scans into clean 3D surfaces and BIM structures.</li>
                <li><strong>Geodatabase Integration:</strong> Linking CAD drawings directly into city GIS systems, enabling municipal departments to access utility and boundary layouts instantly.</li>
            </ul>
            
            <h4 class="mt-4">How ArcusCAD Adapts:</h4>
            <p>We train our CAD specialists to process point clouds and georeferenced coordinates, converting raw geospatial data into high-precision, optimized vector formats.</p>
        '
    ],
    'state-specific-surveying-regulations-guide' => [
        'title' => 'State-Specific Surveying Regulations Guide',
        'date' => 'April 05, 2026',
        'author' => 'Marcus Vance, PLS',
        'category' => 'Regulations',
        'img' => 'assets/img/drone_survey.webp',
        'content' => '
            <p class="lead">Unlike other civil engineering fields, land boundary mapping is governed by local state statutes, not uniform federal rules.</p>
            <p>A boundary plat that meets standards in Texas will fail compliance reviews in Colorado or Ohio. The drafting team must understand these diverse legal environments.</p>
            
            <h4 class="mt-4">Examples of Regulatory Differences:</h4>
            <ul>
                <li><strong>Monument References:</strong> Certain states require specific notations for boundary corners and physical markers.</li>
                <li><strong>Filing Scales &amp; Sheet Layouts:</strong> County recorders set strict requirements for sheet dimensions, borders, and scale indicators.</li>
                <li><strong>Setback overlays:</strong> Regional municipal zoning codes dictate building setbacks, easements, and buffer requirements.</li>
            </ul>
            
            <h4 class="mt-4">The Advantage of Certified Partners:</h4>
            <p>ArcusCAD maps boundaries to conform with the rules of your local county or state, ensuring that files pass public recording audits without issues.</p>
        '
    ]
];

// Fetch matching post ID
$post_id = isset($_GET['id']) ? $_GET['id'] : 'understanding-alta-nsps-requirements';
if (!array_key_exists($post_id, $posts)) {
    $post_id = 'understanding-alta-nsps-requirements';
}

$post = $posts[$post_id];
$page_title = $post['title'] . " | ArcusCAD Blog";
$meta_desc = substr(strip_tags($post['content']), 0, 150) . "...";
$active_page = "blog";
include 'includes/header.php';
?>

<!-- Breadcrumbs Header -->
<div class="page-header">
    <div class="container">
        <h1 style="font-size: 32px;"><?php echo htmlspecialchars($post['title']); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item"><a href="blog.php">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page">Article</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Article Detail Section -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Article Body -->
            <div class="col-lg-8">
                <div class="mb-4">
                    <img src="<?php echo $post['img']; ?>" class="img-fluid rounded shadow w-100 mb-4" alt="<?php echo htmlspecialchars($post['title']); ?>" style="max-height: 400px; object-fit: cover;">
                    <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                        <span class="badge bg-primary text-white me-3"><?php echo htmlspecialchars($post['category']); ?></span>
                        <span class="text-muted me-3"><i class="far fa-calendar me-1"></i> <?php echo $post['date']; ?></span>
                        <span class="text-muted"><i class="far fa-user me-1"></i> By <?php echo htmlspecialchars($post['author']); ?></span>
                    </div>
                    <div class="article-content">
                        <?php echo $post['content']; ?>
                    </div>
                </div>
                
                <!-- Comments Placeholder or Related CTA -->
                <div class="p-4 bg-light rounded mt-5 border border-start-5 border-warning">
                    <h4 class="h5 mb-2">Have a question or mapping request?</h4>
                    <p class="small text-muted mb-3">Our civil CAD engineers can help you clean point data and configure drawing sheets.</p>
                    <a href="contact.php" class="btn btn-sm btn-primary text-white">Contact Our Team</a>
                </div>
            </div>
            
            <!-- Sidebar -->
            <div class="col-lg-4 mt-5 mt-lg-0">
                <!-- Related Articles Card -->
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h4 class="mb-3 text-primary">Other Articles</h4>
                    <ul class="list-unstyled footer-links">
                        <?php foreach ($posts as $key => $p): ?>
                            <?php if ($key !== $post_id): ?>
                                <li class="mb-3">
                                    <a href="blog-detail.php?id=<?php echo $key; ?>" class="text-dark fw-bold" style="font-size: 14px;">
                                        <i class="fas fa-chevron-right me-2 text-warning"></i> <?php echo htmlspecialchars($p['title']); ?>
                                    </a>
                                    <div class="text-muted small ms-3"><?php echo $p['date']; ?></div>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
