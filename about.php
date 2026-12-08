<?php
$page_title = 'About Us | Adego Communication Pvt Ltd';
$page_description = 'Learn about ADEGO COMMUNICATION PRIVATE LIMITED — our mission, vision, Total Quality Management approach, core values, and leadership in GIS, Remote Sensing, and Surveying.';
require_once 'inc/header.php';

$about_services = [
    'Geo-referencing & Reprocessing',
    'Land Based Survey',
    'Land Use / Land Cover Mapping',
    'Environmental Applications',
    'Environment Modeling',
    'Environment Impact Assessment',
    'Wildlife Management',
    'Utility Services',
    'Urban / Town Planning & Mapping',
    'Natural Resources Management',
    'Watershed Management',
    'Utility / Facility Planning',
    'Digitization Work',
    'Drone Survey',
    'Power Transmission Line Survey',
    'Electric Tower Inspection',
    'Mines Survey',
    'Forest Land Survey',
    'LiDAR Survey',
    'GPR Survey',
    'GIS Mapping and Digitization',
    'Hydrological Survey',
];
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>About Us</span>
        </div>
        <div>
            <span class="page-banner-eyebrow"><span class="live-dot"></span> Our Story</span>
        </div>
        <h1 class="mb-3">About Us</h1>
        <p class="lead">Delivering accurate GIS, Remote Sensing, and Utility Mapping for smarter project insights across India.</p>
    </div>
</section>

<!-- Company Overview -->
<section class="section-pad section-white">
    <div class="container">
        <div class="row g-5 align-items-center animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow">Who We Are</span>
                <h2 class="section-heading mb-3">ADEGO Communication Pvt Ltd</h2>
                <p class="text-secondary fs-5 mb-3">
                    ADEGO COMMUNICATION PRIVATE LIMITED (ADEGO) is an emerging Geographic Information System (GIS), Remote Sensing (RS), Utility Mapping, Investigation &amp; Consultancy, Engineering Surveying Company to provide cost effective and efficient solutions to the customers/clients across India as a whole.
                </p>
                <p class="text-muted mb-4">
                    We have professionals who are empowering this company with their extensive experience and core competencies in providing project consultancy services and implementation in GIS, Remote Sensing (RS), Design Consultancy, Engineering Surveying, Mapping and Investigation, and Environmental Impact Assessment.
                </p>
                <div class="future-card-static p-4 bg-light">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <h6 class="fw-bold text-accent mb-1"><i class="fas fa-graduation-cap me-2"></i>Capacity Building</h6>
                            <p class="small text-muted mb-0">Training collegians, university students, working professionals, and government employees.</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold text-accent mb-1"><i class="fas fa-clock me-2"></i>Client-First Delivery</h6>
                            <p class="small text-muted mb-0">Aligned closely with client timelines to understand requirements and exceed expectations.</p>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold text-success mb-1"><i class="fas fa-handshake me-2"></i>Honesty &amp; Integrity</h6>
                            <p class="small text-muted mb-0">Earning client trust and respect through uncompromising ethics and professionalism.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="media-frame">
                    <img class="img-fluid w-100" src="assets/images/other/adego.jpg" alt="ADEGO Communication Office and Operations">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Comprehensive Services Matrix (Dark Showcase Band) -->
<section class="section-pad section-dark">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Capabilities Matrix</span>
                <h2 class="section-heading mb-2">Our Services Include</h2>
                <p class="mb-0" style="color: #94a3b8;">Comprehensive geospatial, engineering survey, and environmental solutions spanning field data acquisition to spatial analytics.</p>
            </div>
        </div>
        <div class="row g-3 animatedFadeInUp">
            <?php foreach ($about_services as $idx => $service_name): ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="bento-dark-card p-3 h-100 d-flex align-items-center gap-3">
                        <span class="bento-code flex-shrink-0"><?= str_pad($idx + 1, 2, '0', STR_PAD_LEFT) ?></span>
                        <div class="bento-icon-box flex-shrink-0" style="width: 36px; height: 36px; font-size: 0.9rem; border-radius: 10px;">
                            <i class="fas fa-globe-asia"></i>
                        </div>
                        <span class="fw-medium text-white small"><?= htmlspecialchars($service_name) ?></span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Mission & Vision + Management Approach -->
<section class="section-pad section-white">
    <div class="container">
        <div class="row g-5 align-items-center mb-5 pb-lg-2 animatedFadeInUp">
            <div class="col-lg-5">
                <div class="media-frame">
                    <img class="img-fluid w-100" src="assets/images/about/a1.jpg" alt="ADEGO Mission and Vision">
                </div>
            </div>
            <div class="col-lg-7">
                <span class="section-eyebrow">Our Mission &amp; Vision</span>
                <h2 class="section-heading mb-3">Our Vision</h2>
                <p class="text-muted fs-5 mb-0">
                    We have the ambition and drive required to stay at the front line of the evolutionary chain and to create a unique identity and place in the industry where we can deliver irreplaceable Solutions and Services for our valuable customers and clients. To create an environment where satisfied clients, customers, employees, and partners will trust us and work with us again over the long term.
                </p>
            </div>
        </div>

        <div class="row g-5 align-items-center flex-lg-row-reverse mb-5 pb-lg-2 animatedFadeInUp">
            <div class="col-lg-5">
                <div class="media-frame">
                    <img class="img-fluid w-100" src="assets/images/about/a2.png" alt="ADEGO Total Quality Management Approach">
                </div>
            </div>
            <div class="col-lg-7">
                <span class="section-eyebrow">Our Approach</span>
                <h2 class="section-heading mb-3">Our Management</h2>
                <p class="text-muted fs-5 mb-0">
                    We follow the Total Quality Management (TQM) approach, a comprehensive and structured framework for organizational management that achieves the highest quality of products and services through continuous refinement in response to feedback—delivering maximum value to our customers and clients while achieving our long-term objectives.
                </p>
            </div>
        </div>

        <!-- Core Values -->
        <div class="animatedFadeInUp pt-2">
            <div class="text-center mb-4">
                <span class="section-eyebrow">Guiding Principles</span>
                <h2 class="section-heading mb-0">Our Core Values</h2>
            </div>
            <div class="media-frame">
                <img class="img-fluid w-100" src="assets/images/about/a3.jpg" alt="ADEGO Core Values">
            </div>
        </div>
    </div>
</section>

<!-- Director's Message -->
<section class="section-pad section-soft border-top">
    <div class="container animatedFadeInUp">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="future-card-static p-4 p-md-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-3 text-center">
                            <img class="team-avatar mb-3" src="assets/images/team/t2.png" alt="Deo Singh - Director" style="width: 118px; height: 118px;">
                            <h5 class="fw-bold mb-1">Deo Singh</h5>
                            <span class="tech-pill-light">DIRECTOR</span>
                        </div>
                        <div class="col-md-9">
                            <span class="section-eyebrow">Director's Message</span>
                            <blockquote class="blockquote mb-0">
                                <p class="fs-5 text-secondary fst-italic mb-0">
                                    &ldquo;We have a clear vision about building on our strengths and our achievements while holding dear to us our basic principles. The journey of the company is never ending. But with the support of my team and clients, I am confident that the company will continue to scale milestones of excellence for years to come.&rdquo;
                                </p>
                            </blockquote>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Connect to Social Media -->
<section class="section-pad-sm section-white border-top">
    <div class="container text-center animatedFadeInUp">
        <span class="section-eyebrow">Stay Connected</span>
        <h2 class="section-heading mb-4">Connect on Social Media</h2>
        <div class="social-links-modern">
            <a href="https://www.facebook.com/adegocommunications/" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="https://www.instagram.com/adegocommunications/" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="https://www.youtube.com/@Adegocommunication" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube"></i></a>
            <a href="#!" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>
