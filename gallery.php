<?php
$page_title = 'Gallery | Adego Communication Pvt Ltd';
$page_description = 'Explore photos from ADEGO Communication Pvt Ltd field surveys, mining drone projects, team dedication, and certifications.';
require_once 'inc/header.php';

$galleryPath = 'assets/images/gallery';
$categories = [];

if (is_dir($galleryPath)) {
    $folders = scandir($galleryPath);
    foreach ($folders as $folder) {
        if ($folder !== '.' && $folder !== '..' && is_dir($galleryPath . '/' . $folder)) {
            $images = [];
            $files = scandir($galleryPath . '/' . $folder);
            foreach ($files as $file) {
                $fullPath = $galleryPath . '/' . $folder . '/' . $file;
                $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
                if (is_file($fullPath) && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $images[] = $fullPath;
                }
            }
            if (!empty($images)) {
                $categories[] = [
                    'slug' => preg_replace('/[^a-z0-9]+/', '-', strtolower($folder)),
                    'name' => ucfirst($folder),
                    'images' => $images,
                ];
            }
        }
    }
}
?>

<!-- Page Banner -->
<section class="page-banner text-center">
    <div class="container">
        <div class="breadcrumb-banner">
            <a href="index.php">Home</a> <span>/</span> <span>Gallery</span>
        </div>
        <div>
            <span class="page-banner-eyebrow"><span class="live-dot"></span> Discover the Highlights</span>
        </div>
        <h1 class="mb-3">Project &amp; Field Gallery</h1>
        <p class="lead">A showcase of our GIS, drone mapping, mining surveys, certifications, and fieldwork dedication.</p>
    </div>
</section>

<!-- Gallery Section -->
<section class="section-pad section-soft">
    <div class="container">
        <?php if (!empty($categories)): ?>
            <!-- Filter Pills -->
            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5">
                <button type="button" class="gallery-filter-btn active" data-filter="all">All Categories</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="gallery-filter-btn" data-filter="<?= htmlspecialchars($cat['slug']) ?>">
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="gallery">
                <?php foreach ($categories as $cat): ?>
                    <div class="gallery-category-section mb-5" data-category="<?= htmlspecialchars($cat['slug']) ?>">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 pb-3 mb-4 border-bottom">
                            <h3 class="fw-bold mb-0"><?= htmlspecialchars($cat['name']) ?></h3>
                            <span class="tech-pill-light fw-semibold">
                                <?= count($cat['images']) ?> Photos
                            </span>
                        </div>
                        <div class="row g-4">
                            <?php foreach ($cat['images'] as $index => $imagePath): ?>
                                <div class="col-sm-6 col-lg-4">
                                    <div class="gallery-card">
                                        <img src="<?= htmlspecialchars($imagePath) ?>"
                                            alt="<?= htmlspecialchars($cat['name'] . ' - Photo ' . ($index + 1)) ?>"
                                            data-bs-toggle="modal"
                                            data-bs-target="#imageModal"
                                            loading="lazy">
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info text-center">No gallery images found.</div>
        <?php endif; ?>
    </div>
</section>

<!-- Lightbox Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg overflow-hidden">
            <div class="modal-header text-white border-0" style="background: #061325;">
                <h6 class="modal-title text-white fw-semibold" id="imageModalLabel">Gallery Preview</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img id="modalImage" src="" class="img-fluid rounded" alt="Full Size Image" style="max-height: 78vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<?php require_once 'inc/footer.php'; ?>
