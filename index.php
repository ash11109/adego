<?php
$page_title = 'Adego Communication | GIS, Remote Sensing, and Survey Solutions Across India';
$page_description = 'ADEGO COMMUNICATION PRIVATE LIMITED (ADEGO) delivers GIS, Remote Sensing, Drone Surveying, Utility Mapping, Environmental Assessment, and Capacity Building solutions across India.';
require_once 'inc/header.php';

$clients = [
    ['name' => 'M/s Geoplan Solution Pvt Ltd', 'location' => 'Jharkhand'],
    ['name' => 'M/s Smartchem Technologies', 'location' => 'Pune'],
    ['name' => 'Ultratech Rawan', 'location' => 'Chhattisgarh'],
    ['name' => 'Ambuja Darlaghat Project', 'location' => 'Shimla'],
    ['name' => 'M/s D.D Surveys & Consultants', 'location' => 'Dehradun / Unity (P) Ltd, Pune'],
    ['name' => 'M/s Purbbuday Survey', 'location' => 'Tinsukia, Assam'],
    ['name' => 'GREd', 'location' => 'Guwahati'],
    ['name' => 'NIRD', 'location' => 'Panchayati Raj'],
    ['name' => 'Welfare Department', 'location' => 'Jharkhand'],
    ['name' => 'CRDS', 'location' => 'Arunachal Pradesh'],
    ['name' => 'Department Of Mines & Geology', 'location' => 'Jharkhand'],
    ['name' => 'Ministry of Electronics & Information Technology', 'location' => 'Government of India'],
    ['name' => 'Ranchi Pahari Mandir Vikash Samiti', 'location' => 'Ranchi, Jharkhand'],
    ['name' => 'Jascolampf', 'location' => 'Ranchi, Jharkhand'],
    ['name' => 'State Election Commission', 'location' => 'Jharkhand'],
    ['name' => 'Deepak Fertiliser and Petrochemicals Corporation Limited', 'location' => 'India'],
    ['name' => 'Smartchem Technologies Limited (STL)', 'location' => 'India'],
    ['name' => 'Indian Oil Corporation Ltd', 'location' => 'India'],
    ['name' => 'Patanjali Ayurved Limited', 'location' => 'Tezpur, Assam'],
    ['name' => 'L&T, Angul', 'location' => 'Odisha'],
];
?>

<!-- Hero Section -->
<section class="master-header">
    <div class="container content">
        <div class="row justify-content-center text-center">
            <div class="col-lg-10 col-xl-9">
                <span class="hero-eyebrow mb-4">
                    <i class="fas fa-satellite"></i> GIS &bull; Remote Sensing &bull; Drone &amp; Engineering Surveys
                </span>
                <h1 class="hero-title mb-4">Mapping the Future for Tomorrow's World</h1>
                <p class="hero-subtitle mx-auto mb-5">
                    Cutting-edge Geographic Information Systems (GIS), Remote Sensing, UAV Surveying, and Environmental Consultancy delivering cost-effective, high-precision geospatial solutions across India.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="#services" class="btn btn-primary btn-lg rounded-pill px-4 py-3 fw-semibold shadow">
                        Explore Services <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="about.php" class="btn btn-outline-light btn-lg rounded-pill px-4 py-3 fw-semibold">
                        About ADEGO
                    </a>
                    <a href="contact.php" class="btn btn-light btn-lg rounded-pill px-4 py-3 fw-semibold text-dark">
                        Contact Us
                    </a>
                </div>

                <div class="row g-3 hero-metrics text-start">
                    <div class="col-6 col-md-3">
                        <div class="hero-metric-item h-100">
                            <div class="hero-metric-value">1 cm/px</div>
                            <div class="hero-metric-label">Drone Survey Precision</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-metric-item h-100">
                            <div class="hero-metric-value">30x Faster</div>
                            <div class="hero-metric-label">Aerial Data Collection</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-metric-item h-100">
                            <div class="hero-metric-value">Pan-India</div>
                            <div class="hero-metric-label">Govt. &amp; Enterprise Projects</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="hero-metric-item h-100">
                            <div class="hero-metric-value">ISO</div>
                            <div class="hero-metric-label">Certified Quality Standards</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="py-5 my-lg-4">
    <div class="container py-4">
        <div class="row g-5 align-items-center">
            <div class="col-12 col-lg-5 animatedFadeInUp">
                <div class="position-relative">
                    <img class="img-fluid rounded-4 shadow-lg w-100" loading="lazy" src="assets/images/about/drone.png" alt="ADEGO Drone and Geospatial Survey Operations">
                    <div class="position-absolute bottom-0 start-0 m-3 bg-white bg-opacity-95 rounded-3 px-3 py-2 shadow-sm border">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-check-circle text-success fs-5"></i>
                            <div class="small lh-sm">
                                <strong class="d-block text-dark">End-to-End Geospatial</strong>
                                <span class="text-muted">Survey, Mapping &amp; Analysis</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-7 animatedFadeInUp">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-heading mb-3">About Adego Communication Pvt Ltd</h2>
                <p class="lead text-secondary mb-4">
                    ADEGO COMMUNICATION PRIVATE LIMITED (ADEGO) is an emerging Geographic Information System (GIS), Remote Sensing (RS), Utility Mapping, Investigation &amp; Consultancy, and Engineering Surveying Company providing cost-effective and efficient solutions to clients across India.
                </p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary p-2 px-3">
                                <i class="fas fa-crosshairs"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Precision Engineering</h6>
                                <p class="small text-muted mb-0">High-accuracy UAV, DGPS, LiDAR, and utility mapping workflows.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <div class="rounded-3 bg-success bg-opacity-10 text-success p-2 px-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-1">Ethics &amp; TQM Approach</h6>
                                <p class="small text-muted mb-0">Committed to honesty, integrity, and Total Quality Management.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="about.php" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                        More Details <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                    <a href="credentials.php" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                        View Credentials
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="py-5 bg-surface" id="services">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">What We Offer</span>
                <h2 class="section-heading mb-3">Our Core Services</h2>
                <p class="lead text-muted">Delivering excellence with a comprehensive suite of geospatial, surveying, environmental, and training solutions tailored to your project requirements.</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6 col-xl-3 animatedFadeInUp">
                <div class="modern-card p-4 h-100 d-flex flex-column">
                    <div class="service-icon-box bg-success bg-opacity-10 text-success">
                        <i class="fas fa-drafting-compass"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Surveying</h5>
                    <p class="text-muted small flex-grow-1 mb-4">
                        End-to-end Topographic, Cadastral, Route, Utility, DGPS Control, Mining, and UAV Drone Surveys with 1 cm/px precision.
                    </p>
                    <a href="survey.php" class="service-link-arrow">
                        Explore Surveying <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 animatedFadeInUp">
                <div class="modern-card p-4 h-100 d-flex flex-column">
                    <div class="service-icon-box bg-info bg-opacity-10 text-info">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Disaster Mgmt. &amp; Environmental Assessment</h5>
                    <p class="text-muted small flex-grow-1 mb-4">
                        Scientific EIA, landslide hazard zonation, flood damage estimation, deforestation tracking, and natural resource management.
                    </p>
                    <a href="disaster_environment.php" class="service-link-arrow">
                        Explore Assessment <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 animatedFadeInUp">
                <div class="modern-card p-4 h-100 d-flex flex-column">
                    <div class="service-icon-box bg-danger bg-opacity-10 text-danger">
                        <i class="fas fa-map-marked-alt"></i>
                    </div>
                    <h5 class="fw-bold mb-2">GIS Mapping</h5>
                    <p class="text-muted small flex-grow-1 mb-4">
                        Spatial data organization, digitization, geo-referencing, LULC mapping, urban planning, and multi-disciplinary GIS analytics.
                    </p>
                    <a href="gis_mapping.php" class="service-link-arrow">
                        Explore GIS Mapping <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 col-xl-3 animatedFadeInUp">
                <div class="modern-card p-4 h-100 d-flex flex-column">
                    <div class="service-icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Training &amp; Capacity Building</h5>
                    <p class="text-muted small flex-grow-1 mb-4">
                        Hands-on individual and institutional training in GIS, Remote Sensing, drone operations, and advanced surveying equipment.
                    </p>
                    <a href="training_capacity.php" class="service-link-arrow">
                        Explore Training <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Our Leadership</span>
                <h2 class="section-heading mb-3">Meet the Team</h2>
                <p class="lead text-muted">
                    At Adego Communication Pvt Ltd, our strength lies in our specialists—seasoned researchers, environmental consultants, and geospatial engineers dedicated to precision and client success.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-5 animatedFadeInUp">
                <div class="team-card text-center">
                    <div class="mb-4">
                        <img class="team-avatar" src="assets/images/team/t3.png" alt="Rakesh Kumar Singh - CEO">
                    </div>
                    <h5 class="fw-bold mb-1">RAKESH KUMAR SINGH</h5>
                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">Chief Executive Officer (CEO)</span>
                    <ul class="list-unstyled text-muted small mb-0 d-grid gap-2">
                        <li><i class="fas fa-graduation-cap text-primary me-2"></i>PhD Scholar, IIT (ISM), Dhanbad</li>
                        <li><i class="fas fa-flask text-primary me-2"></i>Former Project Scientist, NERIST, Arunachal Pradesh</li>
                        <li><i class="fas fa-globe text-primary me-2"></i>Network Member, The Association for Geographic Information (United Kingdom)</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6 col-lg-5 animatedFadeInUp">
                <div class="team-card text-center">
                    <div class="mb-4">
                        <img class="team-avatar" src="assets/images/team/t1.png" alt="Dr Saji Baby - Chief Consultant">
                    </div>
                    <h5 class="fw-bold mb-1">DR SAJI BABY</h5>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 mb-3 fw-semibold">Chief Consultant</span>
                    <ul class="list-unstyled text-muted small mb-0 d-grid gap-2">
                        <li><i class="fas fa-leaf text-success me-2"></i>Environmentalist &amp; Environment Consultant</li>
                        <li><i class="fas fa-microscope text-success me-2"></i>Professional Researcher &amp; Scientist</li>
                        <li><i class="fas fa-tree text-success me-2"></i>Natural Resource Manager</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Banner Section -->
<section class="cta-banner text-center text-white">
    <div class="container animatedFadeInUp">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <h2 class="display-5 fw-bold text-white mb-3">Ready to Elevate Your Next Project?</h2>
                <p class="lead text-white-50 mb-4">
                    Partner with ADEGO for accurate GIS mapping, UAV drone surveys, environmental assessments, and specialized technical training across India.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a class="btn btn-light btn-lg rounded-pill px-4 fw-semibold text-dark shadow" href="contact.php">
                        Contact Us <i class="fas fa-envelope ms-2"></i>
                    </a>
                    <a class="btn btn-outline-light btn-lg rounded-pill px-4 fw-semibold" href="career.php">
                        Explore Careers
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visual Content Section -->
<section class="py-5">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-9">
                <span class="section-eyebrow">Visual Experience</span>
                <h2 class="section-heading mb-3">Project Highlights &amp; On-Site Insights</h2>
                <p class="text-muted">
                    Experience ADEGO Communication Pvt Ltd’s work in action! Through our collection of site videos, witness how our team tackles complex Geographic Information System (GIS) projects, Remote Sensing operations, and utility mapping with precision and expertise. Explore how we bring impactful solutions to life across India.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="modern-card p-2">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/7eobT7UoJyI" title="ADEGO Site Project Highlight 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="modern-card p-2">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/OhMX-sPNcTc" title="ADEGO Site Project Highlight 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="modern-card p-2">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/Gvttu1RnOMs" title="ADEGO Site Project Highlight 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="py-5 latest-news-section">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Announcements</span>
                <h2 class="section-heading mb-2">Latest News &amp; Updates</h2>
                <p class="text-muted">Stay updated with our latest activities, placement drives, and organizational announcements.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($news as $news_data): ?>
                <div class="col-12 col-lg-6 animatedFadeInUp">
                    <article class="news-feature-card d-flex flex-column">
                        <div class="news-feature-img-wrap">
                            <img src="assets/images/news/<?= htmlspecialchars($news_data['image']) ?>" alt="<?= htmlspecialchars($news_data['title']) ?>" loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2 fw-semibold">
                                    <?= htmlspecialchars($news_data['type']) ?>
                                </span>
                                <span class="text-muted small">
                                    <i class="far fa-calendar-alt me-1 text-primary"></i><?= htmlspecialchars($news_data['date']) ?>
                                </span>
                                <span class="text-muted small">
                                    <i class="fas fa-map-marker-alt me-1 text-primary"></i><?= htmlspecialchars($news_data['place']) ?>
                                </span>
                            </div>
                            <h4 class="fw-bold mb-3"><?= htmlspecialchars($news_data['title']) ?></h4>
                            <p class="text-secondary mb-0 flex-grow-1"><?= htmlspecialchars($news_data['description']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Certificate Section -->
<section class="py-5 certificate-section">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Accreditations &amp; Recognition</span>
                <h2 class="section-heading mb-2">Merits of <span class="text-main">Excellence</span></h2>
                <p class="text-muted">ISO certifications and industry recognitions validating our commitment to quality and professional standards.</p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <?php foreach ($certificates as $certificate): ?>
                <div class="col-lg-4 col-md-6 animatedFadeInUp">
                    <div class="certificate-card" data-bs-toggle="modal" data-bs-target="#imageModal">
                        <div class="certificate-image-wrapper">
                            <img src="assets/images/certificate/<?= htmlspecialchars($certificate['url']) ?>"
                                alt="<?= htmlspecialchars($certificate['alt'] ?: $certificate['name']) ?>"
                                class="certificate-image" loading="lazy">
                        </div>
                        <div class="certificate-info">
                            <h3 class="certificate-title"><?= htmlspecialchars($certificate['name']) ?></h3>
                            <?php if (!empty($certificate['desciption'])): ?>
                                <p class="text-muted small mb-0"><?= htmlspecialchars($certificate['desciption']) ?></p>
                            <?php else: ?>
                                <span class="small text-primary fw-medium"><i class="fas fa-search-plus me-1"></i>Click to preview</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Client Section -->
<section class="py-5 bg-white">
    <div class="container py-4">
        <div class="row justify-content-center text-center mb-4 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Our Clients</span>
                <h2 class="section-heading mb-2">Trusted by Leading Organizations</h2>
                <p class="lead text-muted">Government departments, PSUs, and private enterprises across India rely on our precision and delivery.</p>
            </div>
        </div>
    </div>

    <div class="client-marquee mb-4 animatedFadeInUp">
        <div class="client-track">
            <?php foreach (array_merge($clients, $clients) as $client): ?>
                <div class="client-card">
                    <h6><?= htmlspecialchars($client['name']) ?></h6>
                    <span><i class="fas fa-map-pin me-1 text-primary"></i><?= htmlspecialchars($client['location']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal for Certificates -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header bg-navy text-white border-0">
                <h6 class="modal-title text-white fw-semibold" id="imageModalLabel">Certificate Preview</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img id="modalImage" src="" class="img-fluid rounded" alt="Full Size Image" style="max-height: 78vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
