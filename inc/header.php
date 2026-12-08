<?php
require_once 'inc/data.php';
$current_page = basename($_SERVER['PHP_SELF']);
$service_pages = ['survey.php', 'disaster_environment.php', 'gis_mapping.php', 'training_capacity.php'];
$resource_pages = ['training.php', 'credentials.php'];
$meta_title = isset($page_title) ? $page_title : 'Adego Communication | GIS, Remote Sensing, and Survey Solutions Across India';
$meta_description = isset($page_description) ? $page_description : 'Discover Adego Communication Pvt Ltd, a leader in GIS, remote sensing, surveying, and environmental assessment services. Offering comprehensive solutions, including GIS mapping, disaster management, and professional training, we cater to clients across India with precision and expertise.';
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($meta_title) ?></title>
    <meta name="description" content="<?= htmlspecialchars($meta_description) ?>">
    <meta name="keywords" content="adego communication, GIS mapping, remote sensing, drone survey, DGPS survey, environmental assessment, Ranchi, Jharkhand">
    <link rel="icon" type="image/x-icon" href="assets/images/logo/logo.png" />

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;600&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" />
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light fixed-top site-navbar" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="assets/images/logo/logo.png" alt="Adego Communication Pvt Ltd" class="navbar-logo">
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'index.php' ? 'active' : '' ?>" href="index.php">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($current_page, $service_pages) ? 'active' : '' ?>" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Services
                        </a>
                        <ul class="dropdown-menu dropdown-menu-modern" aria-labelledby="navbarDropdown">
                            <li><a class="dropdown-item <?= $current_page === 'survey.php' ? 'active' : '' ?>" href="survey.php"><i class="fas fa-drafting-compass me-2 text-accent"></i>Surveying &amp; UAV</a></li>
                            <li><a class="dropdown-item <?= $current_page === 'disaster_environment.php' ? 'active' : '' ?>" href="disaster_environment.php"><i class="fas fa-leaf me-2 text-accent"></i>Disaster Mgmt. &amp; Environmental</a></li>
                            <li><a class="dropdown-item <?= $current_page === 'gis_mapping.php' ? 'active' : '' ?>" href="gis_mapping.php"><i class="fas fa-map-marked-alt me-2 text-accent"></i>GIS Mapping</a></li>
                            <li><a class="dropdown-item <?= $current_page === 'training_capacity.php' ? 'active' : '' ?>" href="training_capacity.php"><i class="fas fa-chalkboard-teacher me-2 text-accent"></i>Training &amp; Capacity Building</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= in_array($current_page, $resource_pages) ? 'active' : '' ?>" href="#" id="navbarDropdown2" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Resources
                        </a>
                        <ul class="dropdown-menu dropdown-menu-modern" aria-labelledby="navbarDropdown2">
                            <li><a class="dropdown-item <?= $current_page === 'training.php' ? 'active' : '' ?>" href="training.php"><i class="fas fa-graduation-cap me-2 text-accent"></i>Training</a></li>
                            <li><a class="dropdown-item <?= $current_page === 'credentials.php' ? 'active' : '' ?>" href="credentials.php"><i class="fas fa-award me-2 text-accent"></i>Credentials</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'gallery.php' ? 'active' : '' ?>" href="gallery.php">Gallery</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'about.php' ? 'active' : '' ?>" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $current_page === 'career.php' ? 'active' : '' ?>" href="career.php">Career</a>
                    </li>
                    <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
                        <a class="btn btn-nav-cta <?= $current_page === 'contact.php' ? 'active' : '' ?>" href="contact.php">
                            Contact Us <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
