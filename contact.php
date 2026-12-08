<?php
$page_title = 'Contact Us | Adego Communication Pvt Ltd';
$page_description = 'Get in touch with Adego Communication Pvt Ltd for GIS mapping, drone surveying, environmental consultancy, or specialized training inquiries.';
require_once 'inc/header.php';
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Contact</span>
        </div>
        <div>
            <span class="page-banner-eyebrow"><span class="live-dot"></span> May We Help You?</span>
        </div>
        <h1 class="mb-3">Contact Us</h1>
        <p class="lead">Get in touch! We are always here to answer your questions and discuss your project or training requirements.</p>
    </div>
</section>

<!-- Main Contact Section -->
<section class="section-pad section-soft">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-5 animatedFadeInUp">
                <div class="future-card-static p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="media-frame mb-4 p-2">
                            <img class="img-fluid w-100" src="assets/images/other/contact.png" alt="Contact Adego Communication">
                        </div>
                        <span class="section-eyebrow">Registered Office</span>
                        <h4 class="fw-bold mb-3">Ranchi Headquarters</h4>
                        <ul class="list-unstyled text-muted d-grid gap-3 mb-0">
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 bg-primary bg-opacity-10 text-accent p-2 px-3 flex-shrink-0"><i class="fas fa-map-marker-alt"></i></div>
                                <div>
                                    <strong class="d-block text-dark">Address</strong>
                                    Block-A5-3F Sail City, New Pundag, Ranchi, Jharkhand - 834004
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 bg-primary bg-opacity-10 text-accent p-2 px-3 flex-shrink-0"><i class="fas fa-phone-alt"></i></div>
                                <div>
                                    <strong class="d-block text-dark">Phone</strong>
                                    <a href="tel:+917004551533" class="text-decoration-none text-muted">+91-7004551533</a>,
                                    <a href="tel:+918787526521" class="text-decoration-none text-muted">+91-8787526521</a>
                                </div>
                            </li>
                            <li class="d-flex align-items-start gap-3">
                                <div class="rounded-3 bg-primary bg-opacity-10 text-accent p-2 px-3 flex-shrink-0"><i class="fas fa-envelope"></i></div>
                                <div>
                                    <strong class="d-block text-dark">Email</strong>
                                    <a href="mailto:adegocommunication@gmail.com" class="text-decoration-none text-muted d-block">adegocommunication@gmail.com</a>
                                    <a href="mailto:info@adego.in" class="text-decoration-none text-muted d-block">info@adego.in</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 animatedFadeInUp">
                <div class="future-card-static p-4 p-md-5 h-100">
                    <span class="section-eyebrow">Send an Enquiry</span>
                    <h3 class="fw-bold mb-2">Write to Us</h3>
                    <p class="text-muted small mb-4">Fill out the form below and our team will respond promptly.</p>

                    <div id="msg"></div>

                    <?php if (isset($_GET['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
                            <strong>Success!</strong> <?= htmlspecialchars($_GET['success']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (isset($_GET['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
                            <strong>Error!</strong> <?= htmlspecialchars($_GET['error']) ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form id="contact-form" class="row g-3 mt-1">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" id="form_name" name="name" class="form-control" placeholder="Full Name" required />
                                <label for="form_name">Full Name <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" id="form_email" name="email" class="form-control" placeholder="Email Address" required />
                                <label for="form_email">Email Address <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" id="form_phone" name="phone" class="form-control" placeholder="10-digit Phone Number" maxlength="10" pattern="[0-9]{10}" />
                                <label for="form_phone">Phone Number</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" id="form_address" name="address" class="form-control" placeholder="Address" />
                                <label for="form_address">Address / City</label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <input type="text" id="form_interest" name="interest" class="form-control" placeholder="Service or Training Program of Interest" required />
                                <label for="form_interest">Service / Training Program of Interest <span class="text-danger">*</span></label>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="form-floating">
                                <textarea class="form-control" id="form_message" name="message" placeholder="Message / Enquiry" style="height: 140px"></textarea>
                                <label for="form_message">Message / Enquiry</label>
                            </div>
                        </div>
                        <div class="col-12 mt-3">
                            <button type="submit" class="w-100 btn btn-future py-3" id="contact-btn">
                                Send Message <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Social Media -->
<section class="section-pad-sm section-white border-top">
    <div class="container text-center animatedFadeInUp">
        <span class="section-eyebrow">Follow Us</span>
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
