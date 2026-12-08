<?php
$page_title = 'Credentials | Adego Communication Pvt Ltd';
$page_description = 'Explore Adego Communication Pvt Ltd work orders, industry seminar participations, and geospatial project credentials.';
require_once 'inc/header.php';
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Resources</span> <span>/</span> <span>Credentials</span>
        </div>
        <div>
            <span class="page-banner-eyebrow"><span class="live-dot"></span> Resources We Have</span>
        </div>
        <h1 class="mb-3">Credentials</h1>
        <p class="lead">Showcasing our expertise, work orders, and achievements in delivering quality and reliability.</p>
    </div>
</section>

<!-- Overview -->
<section class="section-pad section-white">
    <div class="container">
        <div class="row g-5 align-items-center mb-5 animatedFadeInUp">
            <div class="col-lg-7">
                <span class="section-eyebrow">Verified Track Record</span>
                <h2 class="section-heading mb-3">Our Portfolio &amp; Recognitions</h2>
                <p class="text-secondary fs-5 mb-0">
                    ADEGO Communication Pvt Ltd is dedicated to excellence, backed by our portfolio of work orders and participation in industry seminars and workshops. Our credentials reflect our commitment to delivering quality solutions and staying at the forefront of Geographic Information Systems (GIS), Remote Sensing (RS), and Engineering Surveying. Browse through our work orders and certificates below to explore our active role in industry advancements.
                </p>
            </div>
            <div class="col-lg-5">
                <div class="media-frame">
                    <img class="img-fluid w-100" src="assets/images/resources/credential.png" alt="ADEGO Credentials">
                </div>
            </div>
        </div>

        <!-- Credentials Grid -->
        <div class="row g-4 gallery">
            <?php for ($i = 1; $i <= 12; $i++): ?>
                <div class="col-sm-6 col-lg-4 animatedFadeInUp">
                    <div class="gallery-card">
                        <img src="assets/images/resources/r<?= $i ?>.jpg"
                            alt="ADEGO Credential Document <?= $i ?>"
                            data-bs-toggle="modal"
                            data-bs-target="#imageModal"
                            loading="lazy">
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- Explore Gallery & CTA -->
<section class="section-pad-sm section-soft border-top">
    <div class="container animatedFadeInUp">
        <div class="text-center mb-4">
            <p class="text-muted mb-2">Want to see our field operations and project highlights?</p>
            <a href="gallery.php" class="btn btn-future-outline">View Project Gallery <i class="fas fa-images"></i></a>
        </div>
        <div class="cta-strip p-4 p-md-5 text-center">
            <span class="hero-eyebrow mb-3">Feel Free to Ask</span>
            <h3 class="fw-bold mb-2">Need Official Credentials for Tender or Vendor Evaluation?</h3>
            <p class="mb-4" style="color: #cbd5e1;">Reach out to our team for verified project documentation and capability statements.</p>
            <a href="contact.php" class="btn btn-future">Contact Us <i class="fas fa-arrow-right"></i></a>
        </div>
    </div>
</section>

<!-- Bootstrap Lightbox Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background: #061325;">
                <h6 class="modal-title text-white fw-semibold" id="imageModalLabel">Credential Preview</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img id="modalImage" src="" class="img-fluid rounded" alt="Full Size Image" style="max-height: 78vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
