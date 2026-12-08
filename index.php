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

<!-- Futuristic Split Hero -->
<section class="hero-futuristic">
    <div class="hero-bg-photo"></div>
    <div class="hero-grid-pattern"></div>

    <div class="container position-relative" style="z-index: 2;">
        <div class="row g-5 align-items-center">
            <div class="col-lg-7">
                <span class="hero-eyebrow mb-4">
                    <span class="live-dot"></span> GIS &bull; REMOTE SENSING &bull; UAV SURVEYING
                </span>
                <h1 class="hero-title mb-4">
                    Mapping the Future for <span class="text-aurora">Tomorrow's World</span>
                </h1>
                <p class="hero-lead mb-4">
                    Cutting-edge Geographic Information Systems (GIS), Remote Sensing, UAV Aerial Surveying, and Environmental Consultancy delivering high-precision spatial intelligence across India.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="#services" class="btn btn-future">
                        Explore Capabilities <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="about.php" class="btn btn-future-ghost">
                        About ADEGO
                    </a>
                    <a href="contact.php" class="btn btn-future-ghost">
                        <i class="fas fa-paper-plane"></i> Request Proposal
                    </a>
                </div>

                <div class="row g-3 hero-stats-grid">
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-item h-100">
                            <div class="hero-stat-val">1 cm/px</div>
                            <div class="hero-stat-lbl">Drone GSD Precision</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-item h-100">
                            <div class="hero-stat-val">30x</div>
                            <div class="hero-stat-lbl">Faster Capture</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-item h-100">
                            <div class="hero-stat-val">Pan-India</div>
                            <div class="hero-stat-lbl">Project Delivery</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-3">
                        <div class="hero-stat-item h-100">
                            <div class="hero-stat-val">ISO</div>
                            <div class="hero-stat-lbl">Certified Quality</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual-stage">
                    <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
                        <span class="hero-telemetry-chip">
                            <span class="live-dot"></span> UAV TELEMETRY ACTIVE
                        </span>
                        <span class="hero-telemetry-chip">23.3441&deg; N, 85.3096&deg; E</span>
                    </div>
                    <div class="hero-visual-frame">
                        <img class="img-fluid w-100" src="assets/images/about/drone.png" alt="ADEGO UAV Drone Survey System" style="object-fit: cover; max-height: 350px;">
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-2 gap-2 flex-wrap">
                        <span class="hero-telemetry-chip">RTK / DGPS / LiDAR</span>
                        <span class="hero-telemetry-chip text-info">SURVEY READY</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section -->
<section class="section-pad section-white">
    <div class="container">
        <div class="row g-5 align-items-center animatedFadeInUp">
            <div class="col-lg-5">
                <div class="media-frame">
                    <img class="img-fluid w-100" loading="lazy" src="assets/images/other/adego.jpg" alt="ADEGO Communication Pvt Ltd">
                </div>
            </div>
            <div class="col-lg-7">
                <span class="section-eyebrow"><i class="fas fa-satellite-dish"></i> Who We Are</span>
                <h2 class="section-heading mb-3">About Adego Communication Pvt Ltd</h2>
                <p class="lead text-secondary mb-4">
                    ADEGO COMMUNICATION PRIVATE LIMITED (ADEGO) is an emerging Geographic Information System (GIS), Remote Sensing (RS), Utility Mapping, Investigation &amp; Consultancy, and Engineering Surveying Company delivering cost-effective and high-precision solutions across India.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="fas fa-crosshairs text-accent"></i>
                                <h6 class="fw-bold mb-0">Precision Engineering</h6>
                            </div>
                            <p class="small text-muted mb-0">High-accuracy UAV, DGPS, LiDAR, cadastral, and utility mapping workflows.</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-4 border bg-light h-100">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <i class="fas fa-shield-alt text-success"></i>
                                <h6 class="fw-bold mb-0">TQM &amp; Integrity</h6>
                            </div>
                            <p class="small text-muted mb-0">Driven by Total Quality Management, engineering ethics, and timely execution.</p>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3">
                    <a href="about.php" class="btn btn-future">
                        More Details <i class="fas fa-arrow-right"></i>
                    </a>
                    <a href="credentials.php" class="btn btn-future-outline">
                        View Credentials
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dark Tech Bento Services Section -->
<section class="section-pad section-dark" id="services">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-between align-items-end mb-5 animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow"><i class="fas fa-cubes"></i> Core Capabilities</span>
                <h2 class="section-heading mb-2">Geospatial &amp; Engineering Services</h2>
                <p class="mb-0" style="color: #94a3b8;">Integrated aerial acquisition, spatial analytics, environmental science, and workforce capacity building.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="contact.php" class="service-arrow-link">Consult Our Engineers <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-md-6 animatedFadeInUp">
                <div class="bento-dark-card p-4 p-lg-5 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bento-icon-box">
                            <i class="fas fa-drafting-compass"></i>
                        </div>
                        <span class="bento-code">SYS // 01</span>
                    </div>
                    <h4 class="fw-bold mb-3">Surveying &amp; UAV Drone Mapping</h4>
                    <p class="mb-4 flex-grow-1" style="color: #cbd5e1;">
                        End-to-end Topographic, Cadastral, Route, Utility, DGPS Control, Mining Volumetric, and 1 cm/px UAV Drone Surveys for rapid, hazard-free engineering decisions.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="tech-pill-dark">UAV Photogrammetry</span>
                        <span class="tech-pill-dark">DGPS</span>
                        <span class="tech-pill-dark">3D Point Cloud</span>
                    </div>
                    <a href="survey.php" class="service-arrow-link">
                        Explore Surveying <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 animatedFadeInUp">
                <div class="bento-dark-card p-4 p-lg-5 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bento-icon-box" style="color: #34d399; border-color: rgba(52, 211, 153, 0.35); background: rgba(16, 185, 129, 0.14);">
                            <i class="fas fa-leaf"></i>
                        </div>
                        <span class="bento-code">SYS // 02</span>
                    </div>
                    <h4 class="fw-bold mb-3">Disaster Mgmt. &amp; Environmental Assessment</h4>
                    <p class="mb-4 flex-grow-1" style="color: #cbd5e1;">
                        Scientific Environmental Impact Analysis (EIA), landslide hazard zonation, flood damage modeling, deforestation tracking, and natural resource sustainability.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="tech-pill-dark">EIA</span>
                        <span class="tech-pill-dark">Hazard Zonation</span>
                        <span class="tech-pill-dark">LULC Analysis</span>
                    </div>
                    <a href="disaster_environment.php" class="service-arrow-link">
                        Explore Assessment <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 animatedFadeInUp">
                <div class="bento-dark-card p-4 p-lg-5 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bento-icon-box">
                            <i class="fas fa-map-marked-alt"></i>
                        </div>
                        <span class="bento-code">SYS // 03</span>
                    </div>
                    <h4 class="fw-bold mb-3">GIS Mapping &amp; Spatial Analytics</h4>
                    <p class="mb-4 flex-grow-1" style="color: #cbd5e1;">
                        Spatial data digitization, geo-referencing, utility facility planning, urban town mapping, and enterprise geospatial database engineering across India.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="tech-pill-dark">Digitization</span>
                        <span class="tech-pill-dark">Geo-Referencing</span>
                        <span class="tech-pill-dark">Utility GIS</span>
                    </div>
                    <a href="gis_mapping.php" class="service-arrow-link">
                        Explore GIS Mapping <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-12 col-md-6 animatedFadeInUp">
                <div class="bento-dark-card p-4 p-lg-5 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div class="bento-icon-box" style="color: #fbbf24; border-color: rgba(251, 191, 36, 0.35); background: rgba(245, 158, 11, 0.14);">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <span class="bento-code">SYS // 04</span>
                    </div>
                    <h4 class="fw-bold mb-3">Training &amp; Capacity Building</h4>
                    <p class="mb-4 flex-grow-1" style="color: #cbd5e1;">
                        Hands-on individual, academic, and government department training in GIS, Remote Sensing, drone operations, and modern field surveying instrumentation.
                    </p>
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <span class="tech-pill-dark">On-Site Workshops</span>
                        <span class="tech-pill-dark">UAV Ops</span>
                        <span class="tech-pill-dark">Certification</span>
                    </div>
                    <a href="training_capacity.php" class="service-arrow-link">
                        Explore Training <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Leadership Section -->
<section class="section-pad section-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Our Leadership</span>
                <h2 class="section-heading mb-3">Meet the Team</h2>
                <p class="text-muted mb-0">
                    At Adego Communication Pvt Ltd, our strength lies in our specialists—seasoned researchers, environmental consultants, and geospatial engineers dedicated to precision and client success.
                </p>
            </div>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-5 animatedFadeInUp">
                <div class="future-card p-4 p-lg-5 text-center h-100">
                    <div class="mb-4">
                        <img class="team-avatar" src="assets/images/team/t3.png" alt="Rakesh Kumar Singh - CEO">
                    </div>
                    <h4 class="fw-bold mb-2">RAKESH KUMAR SINGH</h4>
                    <span class="tech-pill-light mb-4">CHIEF EXECUTIVE OFFICER (CEO)</span>
                    <ul class="list-unstyled text-muted small mb-0 d-grid gap-2 text-start bg-light p-3 rounded-3 border">
                        <li><i class="fas fa-graduation-cap text-accent me-2"></i>PhD Scholar, IIT (ISM), Dhanbad</li>
                        <li><i class="fas fa-flask text-accent me-2"></i>Former Project Scientist, NERIST, Arunachal Pradesh</li>
                        <li><i class="fas fa-globe text-accent me-2"></i>Network Member, The Association for Geographic Information (United Kingdom)</li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6 col-lg-5 animatedFadeInUp">
                <div class="future-card p-4 p-lg-5 text-center h-100">
                    <div class="mb-4">
                        <img class="team-avatar" src="assets/images/team/t1.png" alt="Dr Saji Baby - Chief Consultant">
                    </div>
                    <h4 class="fw-bold mb-2">DR SAJI BABY</h4>
                    <span class="tech-pill-light mb-4" style="color: #047857; background: #ecfdf5; border-color: #a7f3d0;">CHIEF CONSULTANT</span>
                    <ul class="list-unstyled text-muted small mb-0 d-grid gap-2 text-start bg-light p-3 rounded-3 border">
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
<section class="cta-banner text-center">
    <div class="container animatedFadeInUp">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="hero-eyebrow mb-3"><span class="live-dot"></span> READY FOR DEPLOYMENT</span>
                <h2 class="display-5 fw-bold text-white mb-3">Ready to Elevate Your Next Project?</h2>
                <p class="lead mb-4" style="color: #cbd5e1;">
                    Partner with ADEGO for accurate GIS mapping, UAV drone surveys, environmental assessments, and specialized technical training across India.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a class="btn btn-future" href="contact.php">
                        Contact Us <i class="fas fa-envelope"></i>
                    </a>
                    <a class="btn btn-future-ghost" href="career.php">
                        Explore Careers
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Visual Content Section -->
<section class="section-pad section-white">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-9">
                <span class="section-eyebrow">Visual Experience</span>
                <h2 class="section-heading mb-3">Project Highlights &amp; On-Site Insights</h2>
                <p class="text-muted mb-0">
                    Experience ADEGO Communication Pvt Ltd’s work in action! Through our collection of site videos, witness how our team tackles complex Geographic Information System (GIS) projects, Remote Sensing operations, and utility mapping with precision and expertise.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="media-frame">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/7eobT7UoJyI" title="ADEGO Site Project Highlight 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="media-frame">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/OhMX-sPNcTc" title="ADEGO Site Project Highlight 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-4 animatedFadeInUp">
                <div class="media-frame">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe src="https://www.youtube.com/embed/Gvttu1RnOMs" title="ADEGO Site Project Highlight 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest News Section -->
<section class="section-pad section-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Announcements</span>
                <h2 class="section-heading mb-2">Latest News &amp; Updates</h2>
                <p class="text-muted mb-0">Stay updated with our latest activities, placement drives, and organizational announcements.</p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($news as $news_data): ?>
                <div class="col-12 col-lg-6 animatedFadeInUp">
                    <article class="future-card h-100 d-flex flex-column">
                        <div class="news-img-box">
                            <img src="assets/images/news/<?= htmlspecialchars($news_data['image']) ?>" alt="<?= htmlspecialchars($news_data['title']) ?>" loading="lazy">
                        </div>
                        <div class="p-4 d-flex flex-column flex-grow-1">
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <span class="tech-pill-light fw-semibold"><?= htmlspecialchars($news_data['type']) ?></span>
                                <span class="text-muted small font-mono">
                                    <i class="far fa-calendar-alt me-1 text-accent"></i><?= htmlspecialchars($news_data['date']) ?>
                                </span>
                                <span class="text-muted small font-mono">
                                    <i class="fas fa-map-marker-alt me-1 text-accent"></i><?= htmlspecialchars($news_data['place']) ?>
                                </span>
                            </div>
                            <h4 class="fw-bold mb-3"><?= htmlspecialchars($news_data['title']) ?></h4>
                            <p class="text-muted mb-0 flex-grow-1"><?= htmlspecialchars($news_data['description']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Certificate Section -->
<section class="section-pad section-soft border-top">
    <div class="container">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Accreditations &amp; Recognition</span>
                <h2 class="section-heading mb-2">Merits of <span class="text-main">Excellence</span></h2>
                <p class="text-muted mb-0">ISO certifications and industry recognitions validating our commitment to quality and professional standards.</p>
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
                                <span class="small text-accent fw-semibold"><i class="fas fa-search-plus me-1"></i>Click to preview</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Client Section -->
<section class="section-pad section-white border-top">
    <div class="container">
        <div class="row justify-content-center text-center mb-4 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Our Clients</span>
                <h2 class="section-heading mb-2">Trusted by Leading Organizations</h2>
                <p class="text-muted mb-0">Government departments, PSUs, and private enterprises across India rely on our precision and delivery.</p>
            </div>
        </div>
    </div>

    <div class="client-marquee animatedFadeInUp">
        <div class="client-track">
            <?php foreach (array_merge($clients, $clients) as $client): ?>
                <div class="client-card">
                    <h6><?= htmlspecialchars($client['name']) ?></h6>
                    <span><i class="fas fa-map-pin me-1"></i><?= htmlspecialchars($client['location']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Modal for Certificates -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background: #061325;">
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
