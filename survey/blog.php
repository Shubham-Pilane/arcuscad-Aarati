<?php
$page_title = "Geospatial & CAD Drafting Blog | ArcusCAD";
$meta_desc = "Insights, guides, and trends in land surveying, ALTA regulations, CAD drafting standards, and GIS technology for civil professionals.";
$active_page = "blog";
include 'includes/header.php';

// Define Blog Posts data array
$posts = [
    [
        'id' => 'understanding-alta-nsps-requirements',
        'title' => 'Understanding ALTA/NSPS Survey Requirements',
        'summary' => 'ALTA/NSPS land surveys are vital for commercial transactions. Learn about boundary standards, title package reviews, and Table A requirements.',
        'date' => 'June 10, 2026',
        'author' => 'Marcus Vance, PLS',
        'category' => 'ALTA Surveys',
        'img' => 'assets/img/ALTA DRAWING-1.png'
    ],
    [
        'id' => 'prepare-field-data-efficient-drafting',
        'title' => 'How to Prepare Field Data for Efficient Drafting',
        'summary' => 'Reduce CAD drafting revisions and turnarounds. Clean up point files, establish point codes, and format sketches before file dispatch.',
        'date' => 'May 28, 2026',
        'author' => 'Sanjay Rao',
        'category' => 'CAD Drafting',
        'img' => 'assets/img/cad_drafting.webp'
    ],
    [
        'id' => 'common-boundary-survey-mistakes-to-avoid',
        'title' => 'Common Boundary Survey Drafting Mistakes to Avoid',
        'summary' => 'Small drawing issues cause major review loops. Read about common boundary problems including closure errors, easement exceptions overlays, and labels.',
        'date' => 'May 14, 2026',
        'author' => 'Tyler Kovacs',
        'category' => 'Quality Control',
        'img' => 'assets/img/boundary.jpg'
    ],
    [
        'id' => 'technology-trends-in-land-surveying',
        'title' => 'Technology Trends in Land Surveying',
        'summary' => 'Explore how drone LiDAR scans, 3D point cloud models, mobile GIS data layers, and automated CAD checkers are transforming modern surveying.',
        'date' => 'April 22, 2026',
        'author' => 'Emily Laurent',
        'category' => 'GIS & Tech',
        'img' => 'assets/img/gis_mapping.webp'
    ],
    [
        'id' => 'state-specific-surveying-regulations-guide',
        'title' => 'State-Specific Surveying Regulations Guide',
        'summary' => 'US boundaries and plat recordings are governed by diverse state statutes. Learn how drafting teams adapt to specific state boundary laws.',
        'date' => 'April 05, 2026',
        'author' => 'Marcus Vance, PLS',
        'category' => 'Regulations',
        'img' => 'assets/img/drone_survey.webp'
    ]
];
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container">
        <h1>ArcusCAD Industry Blog</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Blog</li>
            </ol>
        </nav>
    </div>
</div>

<!-- Blog Listing -->
<section class="section-padding">
    <div class="container">
        <div class="row">
            <!-- Left Side Listing -->
            <div class="col-lg-8">
                <div class="row g-4">
                    <?php foreach ($posts as $post): ?>
                        <div class="col-md-12 mb-4">
                            <div class="card border-0 shadow-sm overflow-hidden h-100">
                                <div class="row g-0">
                                    <div class="col-md-4">
                                        <img src="<?php echo $post['img']; ?>" class="img-fluid h-100 w-100" alt="<?php echo htmlspecialchars($post['title']); ?>" style="object-fit: cover; min-height: 200px;">
                                    </div>
                                    <div class="col-md-8">
                                        <div class="card-body p-4 d-flex flex-column h-100">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge bg-light text-primary me-2"><?php echo htmlspecialchars($post['category']); ?></span>
                                                <span class="text-muted small"><i class="far fa-calendar me-1"></i> <?php echo $post['date']; ?></span>
                                            </div>
                                            <h3 class="h4 card-title mb-2"><a href="blog-detail.php?id=<?php echo $post['id']; ?>" class="text-primary"><?php echo htmlspecialchars($post['title']); ?></a></h3>
                                            <p class="card-text text-muted small mb-4"><?php echo htmlspecialchars($post['summary']); ?></p>
                                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                                <span class="small text-muted"><i class="far fa-user me-1"></i> By <?php echo htmlspecialchars($post['author']); ?></span>
                                                <a href="blog-detail.php?id=<?php echo $post['id']; ?>" class="text-warning fw-bold small">Read Full Article <i class="fas fa-arrow-right ms-1"></i></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Right Side Sidebar -->
            <div class="col-lg-4">
                <!-- Search Card -->
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h4 class="mb-3 text-primary">Search Articles</h4>
                    <form class="d-flex">
                        <input type="text" class="form-control rounded-start bg-light text-small" placeholder="Keywords...">
                        <button type="button" class="btn btn-primary text-white rounded-end py-1 px-3"><i class="fas fa-search"></i></button>
                    </form>
                </div>
                
                <!-- Category list -->
                <div class="card border-0 shadow-sm p-4 mb-4">
                    <h4 class="mb-3 text-primary">Categories</h4>
                    <ul class="list-unstyled footer-links">
                        <li class="mb-2"><a href="#" class="text-dark"><i class="fas fa-chevron-right me-2 text-warning"></i> ALTA Surveys (1)</a></li>
                        <li class="mb-2"><a href="#" class="text-dark"><i class="fas fa-chevron-right me-2 text-warning"></i> CAD Drafting (1)</a></li>
                        <li class="mb-2"><a href="#" class="text-dark"><i class="fas fa-chevron-right me-2 text-warning"></i> Quality Control (1)</a></li>
                        <li class="mb-2"><a href="#" class="text-dark"><i class="fas fa-chevron-right me-2 text-warning"></i> GIS &amp; Tech (1)</a></li>
                        <li class="mb-2"><a href="#" class="text-dark"><i class="fas fa-chevron-right me-2 text-warning"></i> Regulations (1)</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
