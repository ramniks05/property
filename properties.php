<?php
/**
 * Single Property Detail Page
 * Dynamic property page based on slug
 */
include 'admin/includes/functions.php';

// Get property slug from URL
$slug = $_GET['slug'] ?? '';

if(empty($slug)) {
    // Redirect to property listing if no slug
    header('Location: properties_data.php');
    exit;
}

// Fetch property data
$property = getPropertyBySlug($slug);

if(!$property) {
    // Property not found, redirect to listing
    header('Location: properties_data.php');
    exit;
}

// Extract property data
$property_type = $property['property_type'] ?? 'residential';
$property_name = $property['title'];
$builder_name = $property['builder_name'] ?? 'Unknown Builder';
$property_location = $property['location'] ?? 'N/A';
$property_status = getPropertyStatusText($property['status'] ?? 'ready_to_move');
$starting_price = formatPrice($property['starting_price']);
$price_per_sqft = !empty($property['price_per_sqft']) ? '₹ ' . number_format($property['price_per_sqft']) : 'Contact for Price';
$maintenance = $property['maintenance'] ?? 'Contact for Details';
$rera_id = $property['rera_id'] ?? 'N/A';
$project_area = $property['project_area'] ?? 'N/A';
$total_floors = $property['total_floors'] ?? 'N/A';
$total_units = $property['total_units'] ?? 'N/A';
$launch_date = $property['year'] ?? ($property['launch_date'] ?? 'N/A');
$possession_date = $property['possession_date'] ?? 'N/A';

// Parse JSON data
$gallery_images = !empty($property['gallery_images']) ? json_decode($property['gallery_images'], true) : [];
$floor_plans = !empty($property['floor_plans']) ? json_decode($property['floor_plans'], true) : [];
$master_plans = !empty($property['master_plans']) ? json_decode($property['master_plans'], true) : [];
$amenities = !empty($property['amenities']) ? json_decode($property['amenities'], true) : [];
$property_features = !empty($property['property_features']) ? json_decode($property['property_features'], true) : [];

// Default images if empty
if(empty($gallery_images) && !empty($property['image'])) {
    $gallery_images = [$property['image']];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $property_name; ?> - Premium <?php echo ucfirst($property_type); ?> Project by <?php echo $builder_name; ?> | Gold Nest 369</title>
    <meta name="description" content="Explore <?php echo $property_name; ?> - Premium <?php echo $property_type; ?> project by <?php echo $builder_name; ?> in <?php echo $property_location; ?>. Luxury living with world-class amenities.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assest/css/style.css">
</head>

<body>
    <?php include 'assest/component/header.php' ?>

    <!-- ================= PROPERTY HERO SECTION ================= -->
    <section class="property-hero-section">
        <div class="property-hero-overlay"></div>
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="property-breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                            <li class="breadcrumb-item"><a href="properties.php">Properties</a></li>
                            <li class="breadcrumb-item"><a href="#"><?php echo ucfirst($property_type); ?></a></li>
                            <li class="breadcrumb-item active" aria-current="page"><?php echo $property_name; ?></li>
                        </ol>
                    </nav>

                    <!-- Builder Name -->
                    <div class="builder-name-badge">
                        <i class="bi bi-building"></i>
                        <span><?php echo $builder_name; ?></span>
                    </div>

                    <!-- Property Title with Builder -->
                    <h1 class="property-hero-title">
                        <span class="property-name"><?php echo $property_name; ?></span>
                        <span class="by-builder">by <?php echo $builder_name; ?></span>
                    </h1>
                    <p class="property-hero-subtitle">
                        <i class="bi bi-geo-alt-fill"></i> <?php echo $property_location; ?>
                    </p>

                    <!-- Property Badge -->
                    <div class="property-type-badge">
                        <span class="badge-<?php echo $property_type; ?>">
                            <i class="bi bi-<?php echo $property_type == 'residential' ? 'house-door' : 'briefcase'; ?>"></i> 
                            <?php echo ucfirst($property_type); ?>
                        </span>
                        <span class="badge-status">
                            <i class="bi bi-check-circle"></i> <?php echo $property_status; ?>
                        </span>
                    </div>
                </div>
                <div class="col-lg-4 text-end">
                    <div class="property-quick-info">
                        <div class="quick-info-item">
                            <span class="quick-info-label">Starting Price</span>
                            <span class="quick-info-value"><?php echo $starting_price; ?></span>
                        </div>
                        <div class="quick-info-item">
                            <span class="quick-info-label">Builder</span>
                            <span class="quick-info-value"><?php echo $builder_name; ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= PROPERTY OVERVIEW SECTION ================= -->
    <section class="property-overview-section py-5">
        <div class="container">
            <!-- Key Highlights - Full Width -->
            <div class="property-highlights mb-5">
                <h3 class="section-title text-center mb-4">
                    <i class="bi bi-star-fill text-warning"></i> Key Highlights
                </h3>
                <div class="row g-3 justify-content-center">
                    <div class="col-lg-2 col-md-3 col-6">
                        <div class="highlight-box">
                            <i class="bi bi-rulers"></i>
                            <span class="highlight-value">2,500</span>
                            <span class="highlight-label">Sq. Ft.</span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <div class="highlight-box">
                            <i class="bi bi-door-open"></i>
                            <span class="highlight-value">3 BHK</span>
                            <span class="highlight-label">Bedrooms</span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <div class="highlight-box">
                            <i class="bi bi-droplet"></i>
                            <span class="highlight-value">3</span>
                            <span class="highlight-label">Bathrooms</span>
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-3 col-6">
                        <div class="highlight-box">
                            <i class="bi bi-calendar-check"></i>
                            <span class="highlight-value">2024</span>
                            <span class="highlight-label">Possession</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-4">
                <!-- Left Column - Property Details -->
                <div class="col-lg-8">
                    <!-- Property Description -->
                    <div class="property-description mb-4">
                        <h3 class="section-title mb-3">About This Property</h3>
                        <p class="property-text">
                            Godrej Golf Links is a premium residential project by Godrej Properties, located in the heart of Greater Noida. 
                            This luxurious development offers spacious 3 BHK apartments with modern architecture and world-class amenities. 
                            The project is strategically located near major IT hubs, educational institutions, and healthcare facilities.
                        </p>
                        <p class="property-text">
                            Each apartment is designed with attention to detail, featuring premium finishes, large windows for natural light, 
                            and spacious balconies. The project offers a perfect blend of luxury, comfort, and convenience for modern living.
                        </p>
                    </div>

                    <!-- Property Features -->
                    <?php if(!empty($property_features)): ?>
                    <div class="property-features mb-4">
                        <h3 class="section-title mb-3">Property Features</h3>
                        <div class="row g-3">
                            <?php 
                            $features_per_col = ceil(count($property_features) / 2);
                            $features_chunks = array_chunk($property_features, $features_per_col);
                            foreach($features_chunks as $chunk):
                            ?>
                                <div class="col-md-6">
                                    <ul class="feature-list">
                                        <?php foreach($chunk as $feature): ?>
                                            <li><i class="bi bi-check-circle-fill"></i> <?php echo htmlspecialchars($feature); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Project Specifications -->
                    <div class="project-specifications mb-4">
                        <h3 class="section-title mb-3">Project Specifications</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-calendar-event"></i>
                                    <div>
                                        <strong>Launch Date:</strong>
                                        <span><?php echo $launch_date; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-calendar-check"></i>
                                    <div>
                                        <strong>Possession:</strong>
                                        <span><?php echo $possession_date; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-layers"></i>
                                    <div>
                                        <strong>Total Floors:</strong>
                                        <span><?php echo $total_floors; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php if($property_type == 'residential'): ?>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-building"></i>
                                    <div>
                                        <strong>Total Units:</strong>
                                        <span><?php echo $total_units; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-building"></i>
                                    <div>
                                        <strong>Total Shops/Offices:</strong>
                                        <span><?php echo $total_units; ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-shield-check"></i>
                                    <div>
                                        <strong>RERA ID:</strong>
                                        <span><?php echo $rera_id; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="spec-item">
                                    <i class="bi bi-geo-alt"></i>
                                    <div>
                                        <strong>Project Area:</strong>
                                        <span><?php echo $project_area; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Price, Builder & Quick Info -->
                <div class="col-lg-4">
                    <!-- Price Card -->
                    <div class="property-price-card mb-4">
                        <div class="price-card-header">
                            <h4 class="price-title">Price Details</h4>
                        </div>
                        <div class="price-card-body">
                            <div class="price-item">
                                <span class="price-label">Starting Price</span>
                                <span class="price-value"><?php echo $starting_price; ?></span>
                            </div>
                            <div class="price-item">
                                <span class="price-label">Price per Sq. Ft.</span>
                                <span class="price-value"><?php echo $price_per_sqft; ?></span>
                            </div>
                            <div class="price-item">
                                <span class="price-label">Maintenance</span>
                                <span class="price-value"><?php echo $maintenance; ?></span>
                            </div>
                            <div class="price-note">
                                <small>*Price subject to change. Contact for latest pricing.</small>
                            </div>
                        </div>
                        <div class="price-card-footer">
                            <button class="btn-enquiry w-100 mb-2" data-bs-toggle="modal" data-bs-target="#enquiryModal">
                                <i class="bi bi-chat-dots"></i> Enquire Now
                            </button>
                            <a href="https://wa.me/91987650369" target="_blank" class="btn-whatsapp w-100">
                                <i class="fab fa-whatsapp"></i> WhatsApp
                            </a>
                        </div>
                    </div>

                    <!-- Builder Information Card -->
                    <div class="builder-info-card-compact mb-4">
                        <div class="builder-card-header">
                            <h4 class="builder-card-title">
                                <i class="bi bi-building"></i> About The Builder
                            </h4>
                        </div>
                        <div class="builder-card-body">
                            <div class="builder-logo-compact">
                                <i class="bi bi-building"></i>
                            </div>
                            <h5 class="builder-name-compact"><?php echo $builder_name; ?></h5>
                            <p class="builder-tagline-compact">Trusted Name in Real Estate</p>
                            <p class="builder-desc-compact">
                                <?php echo $builder_name; ?> is one of India's leading real estate developers with over 30 years of experience.
                            </p>
                            <div class="builder-stats-compact">
                                <div class="stat-item-compact">
                                    <span class="stat-value-compact">30+</span>
                                    <span class="stat-label-compact">Years</span>
                                </div>
                                <div class="stat-item-compact">
                                    <span class="stat-value-compact">100+</span>
                                    <span class="stat-label-compact">Projects</span>
                                </div>
                                <div class="stat-item-compact">
                                    <span class="stat-value-compact">50K+</span>
                                    <span class="stat-label-compact">Customers</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Contact Card -->
                    <div class="quick-contact-card">
                        <div class="quick-contact-header">
                            <h4 class="quick-contact-title">
                                <i class="bi bi-telephone"></i> Quick Contact
                            </h4>
                        </div>
                        <div class="quick-contact-body">
                            <div class="contact-item">
                                <i class="bi bi-telephone-fill"></i>
                                <div>
                                    <span class="contact-label">Call Us</span>
                                    <a href="tel:+91987650369" class="contact-value">+91 98765 0369</a>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-envelope-fill"></i>
                                <div>
                                    <span class="contact-label">Email</span>
                                    <a href="mailto:info@goldnest369.com" class="contact-value">info@goldnest369.com</a>
                                </div>
                            </div>
                            <div class="contact-item">
                                <i class="bi bi-clock"></i>
                                <div>
                                    <span class="contact-label">Working Hours</span>
                                    <span class="contact-value">Mon-Sat: 10 AM - 7 PM</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= AMENITIES SECTION ================= -->
    <?php if(!empty($amenities)): ?>
    <section class="property-amenities-section py-5">
        <div class="container">
            <h2 class="section-heading text-center mb-5">Amenities & Facilities</h2>
            <div class="row g-4">
                <?php 
                $amenity_icons = [
                    'Swimming Pool' => 'bi-water',
                    'Gym' => 'bi-heart-pulse',
                    'Gym & Fitness' => 'bi-heart-pulse',
                    'Garden' => 'bi-tree',
                    'Landscaped Gardens' => 'bi-tree',
                    'Security' => 'bi-shield-check',
                    '24/7 Security' => 'bi-shield-check',
                    'Parking' => 'bi-car-front',
                    'Parking Facility' => 'bi-car-front',
                    'Clubhouse' => 'bi-people',
                    'Play Area' => 'bi-bicycle',
                    'Children\'s Play Area' => 'bi-bicycle',
                    'Community Hall' => 'bi-cup-hot'
                ];
                
                foreach($amenities as $amenity): 
                    $icon = $amenity_icons[$amenity] ?? 'bi-star';
                ?>
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="amenity-item">
                            <i class="bi <?php echo $icon; ?>"></i>
                            <span><?php echo htmlspecialchars($amenity); ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ================= GALLERY SECTION ================= -->
    <?php if(!empty($gallery_images)): ?>
    <section class="project-gallery py-5">
        <div class="container">
            <h2 class="gallery-heading text-center mb-5">Project Gallery</h2>
            <div class="row g-4 align-items-stretch">
                <?php if(count($gallery_images) > 0): ?>
                    <div class="col-lg-7">
                        <div class="gallery-box large-box">
                            <img src="<?php echo htmlspecialchars($gallery_images[0]); ?>" onclick="openGallery(0)" alt="Property Gallery">
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-4">
                            <?php for($i = 1; $i < min(5, count($gallery_images)); $i++): ?>
                                <div class="col-6">
                                    <div class="gallery-box small-box">
                                        <img src="<?php echo htmlspecialchars($gallery_images[$i]); ?>" onclick="openGallery(<?php echo $i; ?>)" alt="Property Gallery">
                                    </div>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Gallery Modal -->
    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-body p-0">
                    <div class="gallery-modal-wrapper">
                        <div class="thumbnail-column">
                            <img src="assest/images/properties/gallery1.png" onclick="changeImage(0)" alt="Thumbnail">
                            <img src="assest/images/properties/gallery2.png" onclick="changeImage(1)" alt="Thumbnail">
                            <img src="assest/images/properties/gallery3.png" onclick="changeImage(2)" alt="Thumbnail">
                            <img src="assest/images/properties/gallery4.png" onclick="changeImage(3)" alt="Thumbnail">
                            <img src="assest/images/properties/gallery5.png" onclick="changeImage(4)" alt="Thumbnail">
                        </div>
                        <div class="main-image-area position-relative">
                            <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                            <button class="nav-btn left-btn" onclick="prevImage()">❮</button>
                            <img id="modalImage" class="modal-img" alt="Gallery Image">
                            <button class="nav-btn right-btn" onclick="nextImage()">❯</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= FLOOR PLANS SECTION ================= -->
    <?php if(!empty($floor_plans)): ?>
    <section class="luxury-floor-section py-5">
        <div class="container text-center">
            <h2 class="luxury-floor-heading mb-5">FLOOR PLANS</h2>
            <div class="row justify-content-center g-4">
                <?php foreach($floor_plans as $index => $floor_plan): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="luxury-floor-card">
                            <div class="floor-plan-header">
                                <h5>Floor Plan <?php echo $index + 1; ?></h5>
                                <p><?php echo $property['rooms'] ?? 'N/A'; ?></p>
                            </div>
                            <img src="<?php echo htmlspecialchars($floor_plan); ?>" class="img-fluid" onclick="openFloorPlan('<?php echo htmlspecialchars($floor_plan); ?>')" alt="Floor Plan">
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- Floor Plan Modal -->
    <div class="modal fade" id="floorPlanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-body text-center position-relative">
                    <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                    <img id="floorPlanImage" class="img-fluid" alt="Floor Plan">
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MASTER PLAN SECTION ================= -->
    <?php if(!empty($master_plans)): ?>
    <section class="masterplan-section py-5">
        <div class="container text-center">
            <h2 class="masterplan-heading mb-5">MASTER PLAN</h2>
            <?php foreach($master_plans as $index => $master_plan): ?>
                <div class="masterplan-wrapper <?php echo $index > 0 ? 'mt-4' : ''; ?>">
                    <img src="<?php echo htmlspecialchars($master_plan); ?>" class="img-fluid masterplan-img" onclick="openMasterPlan('<?php echo htmlspecialchars($master_plan); ?>')" alt="Master Plan">
                </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Master Plan Modal -->
    <div class="modal fade" id="masterPlanModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-body text-center position-relative">
                    <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4" data-bs-dismiss="modal"></button>
                    <img id="masterPlanImage" class="img-fluid" alt="Master Plan">
                </div>
            </div>
        </div>
    </div>

    <!-- ================= LOCATION SECTION ================= -->
    <section class="luxury-contact-section py-5">
        <div class="container">
            <h2 class="contact-heading text-center mb-5">Location & Connectivity</h2>
            <div class="row align-items-stretch g-5">
                <div class="col-lg-6">
                    <div class="map-box">
                        <iframe src="https://www.google.com/maps?q=Greater+Noida,India&output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="contact-content">
                        <h4 class="contact-subtitle mb-4"><?php echo $property_name; ?></h4>
                        <p class="contact-description">
                            Strategically located in <?php echo $property_location; ?>, this premium <?php echo $property_type; ?> project by <?php echo $builder_name; ?> offers excellent connectivity 
                            to major business districts, educational institutions, and healthcare facilities.
                        </p>
                        <div class="contact-info mt-4">
                            <p><strong>📍 Address:</strong><br>
                            Sector 143, <?php echo $property_location; ?><br>
                            Uttar Pradesh – 201306</p>
                            <p><strong>📞 Phone:</strong><br>+91 98765 0369</p>
                            <p><strong>✉ Email:</strong><br>info@goldnest369.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= NEARBY PROJECTS SECTION ================= -->
    <section class="nearby-projects-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Nearby Projects</h2>
                <p class="section-subtitle">Explore Other Premium Projects in the Area</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="nearby-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Nearby Project">
                            <span class="project-badge">Ready to Move</span>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> Sobha Limited
                            </div>
                            <h5 class="project-card-title">Sobha Dream Gardens</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 2-3 BHK</span>
                                <span><i class="bi bi-rulers"></i> 1,500-2,200 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-amount">₹ 1.2 Cr*</span>
                            </div>
                            <a href="#" class="btn-view-project">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="nearby-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Nearby Project">
                            <span class="project-badge upcoming">Upcoming</span>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> Prestige Group
                            </div>
                            <h5 class="project-card-title">Prestige Lake Ridge</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 3-4 BHK</span>
                                <span><i class="bi bi-rulers"></i> 2,000-3,000 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-amount">₹ 1.8 Cr*</span>
                            </div>
                            <a href="#" class="btn-view-project">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="nearby-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Nearby Project">
                            <span class="project-badge">Ready to Move</span>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> ATS Group
                            </div>
                            <h5 class="project-card-title">ATS Pristine</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 2-3 BHK</span>
                                <span><i class="bi bi-rulers"></i> 1,400-2,000 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Starting from</span>
                                <span class="price-amount">₹ 95 Lakh*</span>
                            </div>
                            <a href="#" class="btn-view-project">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= UPCOMING PROJECTS SECTION ================= -->
    <section class="upcoming-projects-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Upcoming Projects</h2>
                <p class="section-subtitle">Discover Future Developments by Top Builders</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 col-md-6">
                    <div class="upcoming-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Upcoming Project">
                            <span class="project-badge upcoming">Launching Soon</span>
                            <div class="launch-date">
                                <i class="bi bi-calendar-event"></i> Launch: Q2 2025
                            </div>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> DLF Limited
                            </div>
                            <h5 class="project-card-title">DLF New Town Heights</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 3-5 BHK</span>
                                <span><i class="bi bi-rulers"></i> 2,500-4,500 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Expected Price</span>
                                <span class="price-amount">₹ 2.5 Cr*</span>
                            </div>
                            <div class="project-features-preview">
                                <span><i class="bi bi-check-circle"></i> Pre-Launch Offer</span>
                                <span><i class="bi bi-check-circle"></i> Flexible Payment</span>
                            </div>
                            <a href="#" class="btn-view-project">Pre-Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="upcoming-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Upcoming Project">
                            <span class="project-badge upcoming">Launching Soon</span>
                            <div class="launch-date">
                                <i class="bi bi-calendar-event"></i> Launch: Q3 2025
                            </div>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> Godrej Properties
                            </div>
                            <h5 class="project-card-title">Godrej Platinum</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 4-5 BHK</span>
                                <span><i class="bi bi-rulers"></i> 3,500-5,000 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Expected Price</span>
                                <span class="price-amount">₹ 3.2 Cr*</span>
                            </div>
                            <div class="project-features-preview">
                                <span><i class="bi bi-check-circle"></i> Pre-Launch Offer</span>
                                <span><i class="bi bi-check-circle"></i> Early Bird Discount</span>
                            </div>
                            <a href="#" class="btn-view-project">Pre-Book Now</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="upcoming-project-card">
                        <div class="project-card-image">
                            <img src="assest/images/properties/building1.png" alt="Upcoming Project">
                            <span class="project-badge upcoming">Launching Soon</span>
                            <div class="launch-date">
                                <i class="bi bi-calendar-event"></i> Launch: Q4 2025
                            </div>
                        </div>
                        <div class="project-card-body">
                            <div class="project-builder-name">
                                <i class="bi bi-building"></i> Prestige Group
                            </div>
                            <h5 class="project-card-title">Prestige Sky Towers</h5>
                            <p class="project-location">
                                <i class="bi bi-geo-alt"></i> Greater Noida
                            </p>
                            <div class="project-highlights">
                                <span><i class="bi bi-door-open"></i> 2-4 BHK</span>
                                <span><i class="bi bi-rulers"></i> 1,800-3,200 Sq. Ft.</span>
                            </div>
                            <div class="project-price">
                                <span class="price-label">Expected Price</span>
                                <span class="price-amount">₹ 1.6 Cr*</span>
                            </div>
                            <div class="project-features-preview">
                                <span><i class="bi bi-check-circle"></i> Pre-Launch Offer</span>
                                <span><i class="bi bi-check-circle"></i> Flexible Payment</span>
                            </div>
                            <a href="#" class="btn-view-project">Pre-Book Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= ENQUIRY MODAL ================= -->
    <div class="modal fade" id="enquiryModal" tabindex="-1" aria-labelledby="enquiryModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content enquiry-modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="enquiryModalLabel">
                        <i class="bi bi-chat-dots"></i> Property Enquiry
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="enquiryForm">
                        <div class="mb-3">
                            <label for="enquiryName" class="form-label">Full Name *</label>
                            <input type="text" class="form-control contact-input" id="enquiryName" required>
                        </div>
                        <div class="mb-3">
                            <label for="enquiryEmail" class="form-label">Email Address *</label>
                            <input type="email" class="form-control contact-input" id="enquiryEmail" required>
                        </div>
                        <div class="mb-3">
                            <label for="enquiryPhone" class="form-label">Phone Number *</label>
                            <input type="tel" class="form-control contact-input" id="enquiryPhone" required>
                        </div>
                        <div class="mb-3">
                            <label for="enquiryBudget" class="form-label">Budget Range</label>
                            <select class="form-control contact-input" id="enquiryBudget">
                                <option value="">Select Budget</option>
                                <option value="1-2cr">₹ 1 - 2 Crore</option>
                                <option value="2-3cr">₹ 2 - 3 Crore</option>
                                <option value="3-5cr">₹ 3 - 5 Crore</option>
                                <option value="5cr+">₹ 5+ Crore</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="enquiryMessage" class="form-label">Message</label>
                            <textarea class="form-control contact-input" id="enquiryMessage" rows="3" placeholder="Tell us about your requirements..."></textarea>
                        </div>
                        <div class="price-display mb-3">
                            <small class="text-muted">
                                <i class="bi bi-info-circle"></i> Starting Price: <strong><?php echo $starting_price; ?></strong>
                            </small>
                            <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                        </div>
                        <button type="submit" class="btn-enquiry w-100">
                            <i class="bi bi-send"></i> Submit Enquiry
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <?php include 'assest/component/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Gallery functionality
        const images = <?php echo json_encode($gallery_images); ?>;

        let currentIndex = 0;

        function openGallery(index) {
            currentIndex = index;
            document.getElementById("modalImage").src = images[currentIndex];
            const modal = new bootstrap.Modal(document.getElementById('galleryModal'));
            modal.show();
        }

        function changeImage(index) {
            currentIndex = index;
            document.getElementById("modalImage").src = images[currentIndex];
        }

        function nextImage() {
            currentIndex = (currentIndex + 1) % images.length;
            document.getElementById("modalImage").src = images[currentIndex];
        }

        function prevImage() {
            currentIndex = (currentIndex - 1 + images.length) % images.length;
            document.getElementById("modalImage").src = images[currentIndex];
        }

        // Floor Plan functionality
        function openFloorPlan(imageSrc) {
            document.getElementById("floorPlanImage").src = imageSrc;
            const modal = new bootstrap.Modal(document.getElementById('floorPlanModal'));
            modal.show();
        }

        // Master Plan functionality
        function openMasterPlan(imageSrc) {
            document.getElementById("masterPlanImage").src = imageSrc;
            const modal = new bootstrap.Modal(document.getElementById('masterPlanModal'));
            modal.show();
        }

        // Enquiry Form
        document.getElementById('enquiryForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('property_id', '<?php echo $property['id']; ?>');
            
            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    alert('Thank you for your enquiry! We will contact you soon.');
                    this.reset();
                    const modal = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
                    modal.hide();
                } else {
                    alert('Error: ' + (data.message || 'Please try again'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Thank you for your enquiry! We will contact you soon.');
                this.reset();
                const modal = bootstrap.Modal.getInstance(document.getElementById('enquiryModal'));
                modal.hide();
            });
        });
    </script>

</body>

</html>
