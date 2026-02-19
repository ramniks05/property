<?php
/**
 * Property Listing Page
 * Shows all properties with filters
 */
include 'admin/includes/functions.php';

$type = $_GET['type'] ?? null;
$city = $_GET['city'] ?? null;
$search = $_GET['search'] ?? null;

$properties = getAllProperties($type, null, false, $city);

// Filter by search if provided
if($search) {
    $properties = array_filter($properties, function($property) use ($search) {
        return stripos($property['title'], $search) !== false || 
               stripos($property['location'], $search) !== false;
    });
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Properties | Gold Nest 369</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assest/css/style.css">
</head>
<body>
    <?php include 'assest/component/header.php' ?>

    <!-- Banner -->
    <section class="contact-banner">
        <div class="contact-banner-overlay"></div>
        <div class="container text-white">
            <nav aria-label="breadcrumb" class="contact-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active">All Properties</li>
                </ol>
            </nav>
            <h1 class="contact-title">All Properties</h1>
            <p class="contact-subtitle-banner">Discover our complete property portfolio</p>
        </div>
    </section>

    <!-- Filters -->
    <section class="property-filters-section py-4">
        <div class="container">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-white">Property Type</label>
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="residential" <?php echo $type == 'residential' ? 'selected' : ''; ?>>Residential</option>
                        <option value="commercial" <?php echo $type == 'commercial' ? 'selected' : ''; ?>>Commercial</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-white">City</label>
                    <input type="text" name="city" class="form-control" placeholder="Enter city" value="<?php echo htmlspecialchars($city ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search properties..." value="<?php echo htmlspecialchars($search ?? ''); ?>">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-warning w-100">
                        <i class="bi bi-search"></i> Filter
                    </button>
                </div>
            </form>
        </div>
    </section>

    <!-- Properties Grid -->
    <section class="property-listing-section py-5">
        <div class="container">
            <div class="row g-4">
                <?php if(empty($properties)): ?>
                    <div class="col-12 text-center py-5">
                        <h3 class="text-white">No properties found</h3>
                        <p class="text-white-50">Try adjusting your filters or check back later.</p>
                    </div>
                <?php else: ?>
                    <?php foreach($properties as $property): 
                        $image = !empty($property['image']) ? $property['image'] : 'assest/images/features/gallery1.png';
                        $price = formatPrice($property['starting_price']);
                        $status = getPropertyStatusText($property['status']);
                        $type = getPropertyTypeText($property['property_type']);
                        $badge_class = $property['status'] == 'ready_to_move' ? 'sale' : 'rent';
                    ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="property-card-listing">
                                <div class="property-img">
                                    <span class="property-badge <?php echo $badge_class; ?>"><?php echo $status; ?></span>
                                    <img src="<?php echo htmlspecialchars($image); ?>" alt="<?php echo htmlspecialchars($property['title']); ?>">
                                </div>
                                <div class="property-body">
                                    <div class="property-builder-name">
                                        <i class="bi bi-building"></i> <?php echo htmlspecialchars($property['builder_name'] ?? 'Unknown Builder'); ?>
                                    </div>
                                    <h5 class="property-title">
                                        <a href="properties.php?slug=<?php echo $property['slug']; ?>">
                                            <?php echo htmlspecialchars($property['title']); ?>
                                        </a>
                                    </h5>
                                    <p class="property-location">
                                        <i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($property['location'] ?? 'N/A'); ?>
                                    </p>
                                    <div class="property-specs mb-2">
                                        <?php if($property['rooms']): ?>
                                            <span><i class="bi bi-door-open"></i> <?php echo htmlspecialchars($property['rooms']); ?></span>
                                        <?php endif; ?>
                                        <?php if($property['sq_fit']): ?>
                                            <span><i class="bi bi-rulers"></i> <?php echo htmlspecialchars($property['sq_fit']); ?> Sq. Ft.</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="property-price"><?php echo $price; ?></p>
                                    <a href="properties.php?slug=<?php echo $property['slug']; ?>" class="btn-view-details">
                                        View Details <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <?php include 'assest/component/footer.php' ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
