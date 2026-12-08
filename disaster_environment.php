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
            <span class="page-banner-eyebrow"><span class="live-dot"></span> SYS // 02 &bull; We Offer</span>
        </div>
        <h1 class="mb-3">Disaster Management &amp; Environmental Assessment</h1>
        <p class="lead">Scientific GIS &amp; Remote Sensing analysis to safeguard communities, infrastructure, and natural ecosystems.</p>
    </div>
</section>

<!-- Main Content -->
<section class="section-pad section-white">
    <div class="container">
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
                <div class="media-frame">
                    <img class="img-fluid w-100" src="assets/images/services/s2.jpg" alt="Disaster Management and Environmental Assessment">
                </div>
            </div>
        </div>

        <div class="animatedFadeInUp">
            <span class="section-eyebrow">Assessment Scope</span>
            <h3 class="fw-bold mb-4">Key Assessment &amp; Mitigation Services</h3>
            <div class="row g-3">
                <?php foreach ($disaster_services as $idx => $item): ?>
                    <div class="col-md-6">
                        <div class="future-card p-3 d-flex align-items-center gap-3 h-100">
                            <span class="font-mono small text-accent"><?= str_pad($idx + 1, 2, '0', STR_PAD_LEFT) ?></span>
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center flex-shrink-0" style="width: 38px; height: 38px;">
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
<section class="section-pad-sm section-soft border-top">
    <div class="container animatedFadeInUp">
        <div class="cta-strip p-4 p-md-5 text-center">
            <span class="hero-eyebrow mb-3">Feel Free to Ask</span>
            <h3 class="fw-bold mb-2">Need Environmental or Hazard Assessment Support?</h3>
            <p class="mb-4" style="color: #cbd5e1;">Connect with our environmental specialists for tailored GIS &amp; EIA project proposals.</p>
            <a href="contact.php" class="btn btn-future">Contact Us <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>
