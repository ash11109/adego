<?php
$page_title = 'Training & Capacity Building | Adego Communication Pvt Ltd';
$page_description = 'On-site and custom GIS, Remote Sensing, UAV, and Surveying training & capacity building programs for teams, students, and government departments.';
require_once 'inc/header.php';

$why_choose_us = [
    'Virtual extended arm of the customer',
    'Significant reduction of product lifecycle time and cost',
    'Innovative solutions',
    'Quality assurance and timely delivery',
    'Proven GIS domain expertise',
    'Robust security & business continuity',
    'Flexible operating models',
    'Ability to engage with customers in large & critical programmes',
];

$our_strengths = [
    'Customer focus',
    'Well-trained workforce',
    'Rich domain knowledge',
    'Strict quality and information security standards',
    'Professionalism & ethics',
    'Long-term stability and relations',
    'Financial strength',
    'State-of-the-art infrastructure',
    'Excellent project management skills',
];
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Services</span> <span>/</span> <span>Training &amp; Capacity Building</span>
        </div>
        <div>
            <span class="page-banner-eyebrow">Products &amp; Services</span>
        </div>
        <h1 class="mb-3">Training &amp; Capacity Building</h1>
        <p class="lead">Empowering organizations, government personnel, and students with practical GIS, Remote Sensing, and Survey expertise.</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-5">
    <div class="container py-3">
        <div class="row g-5 align-items-center mb-5 animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow">Skill Development</span>
                <h2 class="section-heading mb-3">Custom &amp; On-Site GIS Training</h2>
                <p class="text-secondary fs-5 mb-3">
                    Our GIS Consultants and Trainers are available to support your organization's capacity-building goals through individual and on-site group training. Whether training small teams of 4–5 specialists or larger cohorts of 20–25 participants, we design project-specific curricula tailored to your technical needs and budget.
                </p>
                <p class="text-muted mb-0">
                    From spatial data collection, DGPS and UAV drone workflows to Environmental Impact Analysis, Landslide Hazard Zonation, LULC mapping, and Natural Resources Management, our programs combine theoretical rigor with hands-on field and software practice.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="modern-card p-2">
                    <img class="img-fluid rounded-4 w-100" src="assets/images/services/s5.jpg" alt="ADEGO Training and Capacity Building">
                </div>
            </div>
        </div>

        <div class="row g-5 align-items-center flex-lg-row-reverse mb-5 animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow">Value Proposition</span>
                <h2 class="section-heading mb-3">Why Choose Us?</h2>
                <p class="text-muted mb-3">We add measurable value to our customers' processes and projects through:</p>
                <div class="row g-2">
                    <?php foreach ($why_choose_us as $item): ?>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-start gap-2 p-2 rounded bg-surface">
                                <i class="fas fa-check-circle text-primary mt-1 flex-shrink-0"></i>
                                <span class="small text-dark fw-medium"><?= htmlspecialchars($item) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="modern-card p-2">
                    <img class="img-fluid rounded-4 w-100" src="assets/images/services/s6.jpg" alt="Why Choose ADEGO">
                </div>
            </div>
        </div>

        <!-- Strengths -->
        <div class="mb-5 animatedFadeInUp">
            <div class="modern-card p-4 p-md-5 bg-surface">
                <span class="section-eyebrow">Organizational Pillars</span>
                <h3 class="fw-bold mb-3">Strengths We Have</h3>
                <p class="text-muted mb-4">Our core institutional strengths enable us to stay focused on delivering consistent excellence to every client:</p>
                <div class="row g-3">
                    <?php foreach ($our_strengths as $strength): ?>
                        <div class="col-sm-6 col-lg-4">
                            <div class="bg-white border rounded-3 p-3 d-flex align-items-center gap-3 h-100">
                                <i class="fas fa-star text-warning"></i>
                                <span class="small fw-semibold text-dark"><?= htmlspecialchars($strength) ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="animatedFadeInUp">
            <div class="modern-card p-2">
                <img class="img-fluid rounded-4 w-100" src="assets/images/services/s7.jpg" alt="Capacity Building Sessions">
            </div>
        </div>
    </div>
</section>

<!-- CTA Strip -->
<section class="pb-5">
    <div class="container animatedFadeInUp">
        <div class="cta-strip p-4 p-md-5 text-center">
            <span class="section-eyebrow">Custom Quotes Available</span>
            <h3 class="fw-bold mb-2">Plan a Training Workshop for Your Team</h3>
            <p class="text-muted mb-4">Share your group size and focus areas, and we will prepare a custom training schedule and quote.</p>
            <a href="contact.php" class="btn btn-primary btn-lg rounded-pill px-5 fw-semibold">Request Training Quote <i class="fas fa-arrow-right ms-2"></i></a>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>
