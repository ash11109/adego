<?php
$page_title = 'Careers | Adego Communication Pvt Ltd';
$page_description = 'Build your career in GIS, Forestry, Statistics, and Field Surveying with Adego Communication Pvt Ltd. Explore current openings and apply online.';
require_once 'inc/header.php';

$total_positions = 0;
foreach ($job_openings as $job) {
    $total_positions += (int)($job['total_post'] ?? 0);
}
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Careers</span>
        </div>
        <div>
            <span class="page-banner-eyebrow">Join Our Team</span>
        </div>
        <h1 class="mb-3">Careers at ADEGO</h1>
        <p class="lead mb-4">Build your future with us. Explore current openings across field surveying, forestry, statistics, and team leadership.</p>
        <div class="d-inline-flex flex-wrap justify-content-center gap-3">
            <span class="badge bg-white bg-opacity-10 border border-light border-opacity-25 px-3 py-2 rounded-pill fs-6 fw-normal">
                <i class="fas fa-briefcase me-2 text-info"></i><?= count($job_openings) ?> Active Roles
            </span>
            <span class="badge bg-white bg-opacity-10 border border-light border-opacity-25 px-3 py-2 rounded-pill fs-6 fw-normal">
                <i class="fas fa-users me-2 text-info"></i><?= $total_positions ?>+ Total Posts
            </span>
        </div>
    </div>
</section>

<!-- Current Openings -->
<section class="py-5">
    <div class="container py-3">
        <div class="row justify-content-center text-center mb-5 animatedFadeInUp">
            <div class="col-lg-8">
                <span class="section-eyebrow">Opportunities</span>
                <h2 class="section-heading mb-2">Current Openings</h2>
                <p class="text-muted">Click any position below to inspect qualifications, responsibilities, compensation, and selection process.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion career-accordion" id="careerAccordion">
                    <?php foreach ($job_openings as $index => $job):
                        $collapseId = "job" . $index;
                    ?>
                        <div class="accordion-item mb-3">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed fw-semibold d-flex flex-wrap align-items-center gap-2" type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#<?= $collapseId ?>"
                                    aria-expanded="false">
                                    <span class="me-auto"><?= htmlspecialchars($job['title']) ?></span>
                                    <?php if (!empty($job['total_post'])): ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-dark rounded-pill fw-medium">
                                            <?= htmlspecialchars($job['total_post']) ?> Posts
                                        </span>
                                    <?php endif; ?>
                                    <span class="badge bg-primary rounded-pill fw-medium">
                                        <i class="fas fa-map-marker-alt me-1"></i><?= htmlspecialchars($job['location']) ?>
                                    </span>
                                </button>
                            </h3>

                            <div id="<?= $collapseId ?>" class="accordion-collapse collapse" data-bs-parent="#careerAccordion">
                                <div class="accordion-body">
                                    <div class="row g-3 mb-4 pb-3 border-bottom">
                                        <?php if (!empty($job['total_post'])): ?>
                                            <div class="col-sm-6 col-md-3">
                                                <small class="text-muted d-block">No. of Posts</small>
                                                <strong class="text-dark"><?= htmlspecialchars($job['total_post']) ?></strong>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($job['experience'])): ?>
                                            <div class="col-sm-6 col-md-3">
                                                <small class="text-muted d-block">Experience</small>
                                                <strong class="text-dark"><?= htmlspecialchars($job['experience']) ?></strong>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($job['salary'])): ?>
                                            <div class="col-sm-6 col-md-3">
                                                <small class="text-muted d-block">Salary</small>
                                                <strong class="text-dark"><?= htmlspecialchars($job['salary']) ?></strong>
                                            </div>
                                        <?php endif; ?>
                                        <?php if (!empty($job['selection_mode'])): ?>
                                            <div class="col-sm-6 col-md-3">
                                                <small class="text-muted d-block">Selection Mode</small>
                                                <strong class="text-dark"><?= htmlspecialchars($job['selection_mode']) ?></strong>
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <?php if (!empty($job['qualification'])): ?>
                                        <h6 class="fw-bold text-primary mb-2"><i class="fas fa-graduation-cap me-2"></i>Qualification</h6>
                                        <ul class="text-muted mb-3">
                                            <?php foreach ($job['qualification'] as $qual): ?>
                                                <li><?= htmlspecialchars($qual) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <?php if (!empty($job['responsibilities'])): ?>
                                        <h6 class="fw-bold text-primary mb-2"><i class="fas fa-tasks me-2"></i>Key Responsibilities</h6>
                                        <ul class="text-muted mb-3">
                                            <?php foreach ($job['responsibilities'] as $res): ?>
                                                <li><?= htmlspecialchars($res) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <?php if (!empty($job['skills'])): ?>
                                        <h6 class="fw-bold text-primary mb-2"><i class="fas fa-tools me-2"></i>Skills Required</h6>
                                        <ul class="text-muted mb-4">
                                            <?php foreach ($job['skills'] as $skill): ?>
                                                <li><?= htmlspecialchars($skill) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>

                                    <a href="#apply"
                                        class="btn btn-primary rounded-pill px-4 btn-sm fw-semibold"
                                        onclick="document.getElementById('position').value='<?= htmlspecialchars($job['title'], ENT_QUOTES) ?>'">
                                        Apply for this position <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Application Form -->
<section class="py-5 bg-surface" id="apply">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="text-center mb-4">
                    <span class="section-eyebrow">Online Application</span>
                    <h2 class="section-heading">Apply Now</h2>
                    <p class="text-muted">Submit your details and upload your resume in PDF format (max 2MB).</p>
                </div>

                <div id="msg"></div>

                <div class="modern-card p-4 p-md-5">
                    <form id="career-application-form" enctype="multipart/form-data" class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="applicant_name">Full Name <span class="text-danger">*</span></label>
                            <input type="text" id="applicant_name" name="name" class="form-control form-control-lg" placeholder="Enter your full name" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="applicant_email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" id="applicant_email" name="email" class="form-control form-control-lg" placeholder="example@email.com" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="applicant_mobile">Mobile Number <span class="text-danger">*</span></label>
                            <input type="tel" id="applicant_mobile" name="mobile" class="form-control form-control-lg" placeholder="10-digit mobile number" maxlength="10" pattern="[0-9]{10}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="position">Applying For <span class="text-danger">*</span></label>
                            <select name="position" id="position" class="form-select form-select-lg" required>
                                <option value="">-- Select Position --</option>
                                <?php foreach ($job_openings as $job): ?>
                                    <option value="<?= htmlspecialchars($job['title']) ?>">
                                        <?= htmlspecialchars($job['title']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold" for="resume">Upload Resume <small class="text-muted fw-normal">(PDF only, max 2MB)</small> <span class="text-danger">*</span></label>
                            <input type="file" name="resume" id="resume" class="form-control form-control-lg" accept="application/pdf" required>
                        </div>

                        <div class="col-12 text-center mt-4">
                            <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5 fw-semibold" id="career-btn">
                                Submit Application <i class="fas fa-paper-plane ms-2"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Concern Person Card -->
                <div class="mt-4 cta-strip p-4 text-center">
                    <span class="small text-uppercase fw-bold text-primary d-block mb-1">Concern Person</span>
                    <h5 class="fw-bold mb-1">Rakesh Kumar Singh</h5>
                    <p class="text-muted small mb-2">PhD Scholar IIT (ISM) &amp; CEO, ADEGO COMMUNICATION PVT LTD</p>
                    <div class="d-flex flex-wrap justify-content-center gap-3 fw-semibold">
                        <a href="tel:+918001100128" class="text-decoration-none text-dark"><i class="fas fa-phone-alt text-primary me-1"></i>8001100128</a>
                        <span class="text-muted">/</span>
                        <a href="tel:+917004551533" class="text-decoration-none text-dark"><i class="fas fa-phone-alt text-primary me-1"></i>7004551533</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once 'inc/footer.php'; ?>
