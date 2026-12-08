<?php
$page_title = 'Disaster Management & Environmental Assessment | Adego Communication Pvt Ltd';
$page_description = 'GIS and Remote Sensing driven Environmental Impact Analysis, Landslide Hazard Zonation, Flood Estimation, and Disaster Mitigation solutions.';
require_once 'inc/header.php';

$disaster_services = [
    'Environmental Impact Analysis (EIA)',
    'Disaster Management and Mitigation',
    'Landslide Hazard Zonation using GIS',
    'Land Use / Land Cover (LULC) Change Analysis',
    'Flood Damage Estimation & Mapping',
    'Natural Resources Management',
    'Deforestation & Forest Cover Analysis',
    'Rangeland Resources Monitoring',
    'Forest Fire Hazard Zone Mapping',
    'Disaster & Business Continuity Planning',
];
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Services</span> <span>/</span> <span>Disaster &amp; Environment</span>
        </div>
        <div>
            <span class="page-banner-eyebrow">We Offer</span>
        </div>
        <h1 class="mb-3">Disaster Management &amp; Environmental Assessment</h1>
        <p class="lead">Scientific GIS &amp; Remote Sensing analysis to safeguard communities, infrastructure, and natural ecosystems.</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container py-3">
        <div class="row g-5 align-items-center mb-5 animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow">Scientific Risk Mitigation</span>
                <h2 class="section-heading mb-3">Protecting Lives &amp; Ecosystems Through Spatial Science</h2>
                <p class="text-secondary fs-5 mb-3">
                    Environmental disasters pose critical risks to human lives, public infrastructure, and government authorities. Our multidisciplinary team of Geologists and Environmentalists researches, models, and analyzes hazard vulnerabilities using modern GIS and Remote Sensing technologies.
                </p>
                <p class="text-muted mb-0">
                    At ADEGO, we are committed to protecting the environment and delivering actionable, science-backed spatial intelligence to government agencies and private organizations across India.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="modern-card p-2">
                    <img class="img-fluid rounded-4 w-100" src="assets/images/services/s2.jpg" alt="Disaster Management and Environmental Assessment">
                </div>
            </div>
        </div>

        <div class="animatedFadeInUp">
            <h3 class="fw-bold mb-4">Key Assessment &amp; Mitigation Services</h3>
            <div class="row g-3">
                <?php foreach ($disaster_services as $item): ?>
                    <div class="col-md-6">
                        <div class="modern-card p-3 d-flex align-items-center gap-3 h-100">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 40px; height: 40px;">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <span class="fw-semibold text-dark"><?= htmlspecialchars($item) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- CTA Strip -->
<section class="pb-5">
    <div class="container animatedFadeInUp">
        <div class="cta-strip p-4 p-md-5 text-center">
            <span class="section-eyebrow">Feel Free to Ask</span>
            <h3 class="fw-bold mb-2">Need Environmental or Hazard Assessment Support?</h3>
            <p class="text-muted mb-4">Connect with our environmental specialists for tailored GIS &amp; EIA project proposals.</p>
            <a href="contact.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-semibold">Contact Us <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>
