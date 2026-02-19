# Gold Nest 369 - Admin Panel Implementation Guide

## Table of Contents
1. [Overview](#overview)
2. [Database Schema](#database-schema)
3. [Admin Panel Features](#admin-panel-features)
4. [Frontend-Backend Integration](#frontend-backend-integration)
5. [Implementation Steps](#implementation-steps)
6. [File Structure](#file-structure)
7. [API Endpoints & Forms](#api-endpoints--forms)
8. [Image Upload Handling](#image-upload-handling)
9. [Security Considerations](#security-considerations)

---

## Overview

This document outlines the complete implementation guide for making the Gold Nest 369 website fully dynamic through an admin panel. All static content should be manageable through the admin interface.

**Current Status:**
- Basic property management exists
- Blog management exists
- User authentication exists
- Need to extend for all frontend sections

---

## Database Schema

### 1. Properties Table (Extended)

```sql
CREATE TABLE `property` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `builder_id` INT(11),
  `property_type` ENUM('residential', 'commercial') DEFAULT 'residential',
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `para` TEXT,
  `description` TEXT,
  `featured1` VARCHAR(255),
  `featured2` VARCHAR(255),
  `sq_fit` VARCHAR(50),
  `rooms` VARCHAR(50),
  `bathroom` INT(11),
  `garage` INT(11),
  `year` YEAR,
  `launch_date` DATE,
  `possession_date` DATE,
  `total_floors` VARCHAR(50),
  `total_units` INT(11),
  `rera_id` VARCHAR(100),
  `project_area` VARCHAR(100),
  `location` VARCHAR(255),
  `city` VARCHAR(100),
  `state` VARCHAR(100),
  `pincode` VARCHAR(10),
  `starting_price` DECIMAL(15,2),
  `price_per_sqft` DECIMAL(10,2),
  `maintenance` VARCHAR(100),
  `status` ENUM('ready_to_move', 'under_construction', 'upcoming') DEFAULT 'ready_to_move',
  `image` VARCHAR(255),
  `gallery_images` TEXT, -- JSON array of image paths
  `floor_plans` TEXT, -- JSON array of floor plan images
  `master_plans` TEXT, -- JSON array of master plan images
  `amenities` TEXT, -- JSON array of amenities
  `property_features` TEXT, -- JSON array of features
  `nearby_projects` TEXT, -- JSON array of related property IDs
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (`builder_id`) REFERENCES `builders`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 2. Builders Table

```sql
CREATE TABLE `builders` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `logo` VARCHAR(255),
  `description` TEXT,
  `tagline` VARCHAR(255),
  `years_experience` INT(11),
  `total_projects` INT(11),
  `happy_customers` INT(11),
  `website` VARCHAR(255),
  `email` VARCHAR(255),
  `phone` VARCHAR(20),
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 3. Cities Table

```sql
CREATE TABLE `cities` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(100) UNIQUE NOT NULL,
  `state` VARCHAR(100),
  `image` VARCHAR(255),
  `property_count` INT(11) DEFAULT 0,
  `description` TEXT,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 4. Statistics Table

```sql
CREATE TABLE `statistics` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `stat_type` VARCHAR(50) NOT NULL, -- 'properties_listed', 'happy_clients', 'top_builders', 'years_experience'
  `stat_value` INT(11) NOT NULL,
  `stat_label` VARCHAR(255),
  `icon` VARCHAR(100),
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 5. Testimonials Table

```sql
CREATE TABLE `testimonials` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `client_name` VARCHAR(255) NOT NULL,
  `client_role` VARCHAR(255),
  `client_image` VARCHAR(255),
  `rating` INT(1) DEFAULT 5,
  `testimonial_text` TEXT NOT NULL,
  `property_id` INT(11),
  `is_featured` TINYINT(1) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`property_id`) REFERENCES `property`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 6. Enquiries Table

```sql
CREATE TABLE `enquiries` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `property_id` INT(11),
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL,
  `phone` VARCHAR(20) NOT NULL,
  `budget_range` VARCHAR(50),
  `message` TEXT,
  `status` ENUM('new', 'contacted', 'converted', 'closed') DEFAULT 'new',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`property_id`) REFERENCES `property`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 7. Contact Information Table

```sql
CREATE TABLE `contact_info` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `info_type` VARCHAR(50) NOT NULL, -- 'phone', 'email', 'address', 'working_hours', 'whatsapp'
  `title` VARCHAR(255),
  `value` TEXT NOT NULL,
  `icon` VARCHAR(100),
  `display_order` INT(11) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 8. Team Members Table

```sql
CREATE TABLE `team_members` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `role` VARCHAR(255),
  `email` VARCHAR(255),
  `phone` VARCHAR(20),
  `image` VARCHAR(255),
  `display_order` INT(11) DEFAULT 0,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 9. Site Settings Table

```sql
CREATE TABLE `site_settings` (
  `id` INT(11) PRIMARY KEY AUTO_INCREMENT,
  `setting_key` VARCHAR(100) UNIQUE NOT NULL,
  `setting_value` TEXT,
  `setting_type` VARCHAR(50), -- 'text', 'textarea', 'image', 'number'
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

---

## Admin Panel Features

### 1. Dashboard
- **Location:** `admin/pages/dashboard.php`
- **Features:**
  - Total properties count
  - Total enquiries count
  - Recent enquiries
  - Statistics overview
  - Quick actions

### 2. Property Management
- **Location:** `admin/pages/property_page.php` (Extend existing)
- **Features:**
  - Add/Edit/Delete Properties
  - Upload multiple gallery images
  - Upload floor plans
  - Upload master plans
  - Manage amenities (checkboxes/multi-select)
  - Set property features
  - Set pricing information
  - Set property status (Ready/Under Construction/Upcoming)
  - Link to builder
  - Link to city
  - Mark as featured
  - SEO fields (meta title, meta description, slug)

### 3. Builder Management
- **Location:** `admin/pages/builder_page.php` (New)
- **Features:**
  - Add/Edit/Delete Builders
  - Upload builder logo
  - Set builder statistics
  - Builder description and tagline
  - Link builder to properties

### 4. City Management
- **Location:** `admin/pages/city_page.php` (New)
- **Features:**
  - Add/Edit/Delete Cities
  - Upload city image
  - Set property count (auto-calculated or manual)
  - City description

### 5. Statistics Management
- **Location:** `admin/pages/statistics_page.php` (New)
- **Features:**
  - Update statistics values
  - Set icons for each stat
  - Enable/Disable statistics

### 6. Testimonials Management
- **Location:** `admin/pages/testimonials_page.php` (New)
- **Features:**
  - Add/Edit/Delete Testimonials
  - Upload client image
  - Set rating (1-5 stars)
  - Link to property (optional)
  - Mark as featured

### 7. Enquiries Management
- **Location:** `admin/pages/enquiries_page.php` (New)
- **Features:**
  - View all enquiries
  - Filter by status
  - Update enquiry status
  - Export enquiries
  - View enquiry details
  - Delete enquiries

### 8. Contact Information Management
- **Location:** `admin/pages/contact_info_page.php` (New)
- **Features:**
  - Manage phone numbers
  - Manage email addresses
  - Manage office address
  - Manage working hours
  - Manage WhatsApp number
  - Set display order

### 9. Team Members Management
- **Location:** `admin/pages/team_page.php` (New)
- **Features:**
  - Add/Edit/Delete Team Members
  - Upload team member photo
  - Set contact information
  - Set display order

### 10. Site Settings
- **Location:** `admin/pages/settings_page.php` (New)
- **Features:**
  - Site title
  - Site description
  - Logo upload
  - Social media links
  - Google Maps API key
  - Email settings
  - Other global settings

---

## Frontend-Backend Integration

### 1. Home Page (index.php)

**Sections to Make Dynamic:**

#### Hero Section
```php
// Fetch from site_settings table
$hero_title = getSetting('hero_title');
$hero_subtitle = getSetting('hero_subtitle');
$hero_tagline = getSetting('hero_tagline');
$hero_description = getSetting('hero_description');
$hero_image = getSetting('hero_image');
```

#### Statistics Section
```php
// Fetch from statistics table
$stats = getStatistics();
foreach($stats as $stat) {
    // Display stat cards
}
```

#### Property Types Section
```php
// Fetch featured properties by type
$residential_properties = getPropertiesByType('residential', 1, true);
$commercial_properties = getPropertiesByType('commercial', 1, true);
```

#### Cities Section
```php
// Fetch from cities table
$cities = getActiveCities();
foreach($cities as $city) {
    // Display city cards
}
```

#### Testimonials Section
```php
// Fetch from testimonials table
$testimonials = getFeaturedTestimonials(3);
foreach($testimonials as $testimonial) {
    // Display testimonial cards
}
```

### 2. Properties Page (properties.php)

**Dynamic Implementation:**

```php
<?php
// Get property slug from URL
$slug = $_GET['slug'] ?? '';

if($slug) {
    // Fetch single property
    $property = getPropertyBySlug($slug);
    if(!$property) {
        header('Location: properties.php');
        exit;
    }
    
    // Extract data
    $property_name = $property['title'];
    $builder_name = getBuilderName($property['builder_id']);
    $property_type = $property['property_type'];
    $starting_price = formatPrice($property['starting_price']);
    // ... etc
} else {
    // Show property listing page
    $properties = getAllProperties();
}
?>
```

### 3. Contact Page (contact.php)

**Dynamic Implementation:**

```php
<?php
// Fetch contact information
$contact_info = getContactInfo();

// Fetch team members
$team_members = getActiveTeamMembers();

// Process contact form submission
if($_POST) {
    saveEnquiry($_POST);
}
?>
```

---

## Implementation Steps

### Step 1: Database Setup
1. Create all database tables using SQL scripts above
2. Insert initial data (builders, cities, statistics, contact info)
3. Test database connections

### Step 2: Create Helper Functions
Create `admin/includes/functions.php`:

```php
<?php
// Database connection
function getDBConnection() {
    include 'config.php';
    return $conn;
}

// Get Property by Slug
function getPropertyBySlug($slug) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM property WHERE slug = ? AND is_active = 1");
    $stmt->bind_param("s", $slug);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->fetch_assoc();
}

// Get All Properties
function getAllProperties($type = null, $limit = null, $featured = false) {
    $conn = getDBConnection();
    $sql = "SELECT * FROM property WHERE is_active = 1";
    
    if($type) {
        $sql .= " AND property_type = '$type'";
    }
    if($featured) {
        $sql .= " AND is_featured = 1";
    }
    $sql .= " ORDER BY created_at DESC";
    
    if($limit) {
        $sql .= " LIMIT $limit";
    }
    
    $result = $conn->query($sql);
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Builder Name
function getBuilderName($builder_id) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT name FROM builders WHERE id = ?");
    $stmt->bind_param("i", $builder_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $builder = $result->fetch_assoc();
    return $builder['name'] ?? 'Unknown Builder';
}

// Get Statistics
function getStatistics() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM statistics WHERE is_active = 1 ORDER BY id");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Cities
function getActiveCities() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM cities WHERE is_active = 1 ORDER BY property_count DESC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Testimonials
function getFeaturedTestimonials($limit = 3) {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM testimonials WHERE is_active = 1 AND is_featured = 1 ORDER BY created_at DESC LIMIT $limit");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Contact Info
function getContactInfo() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM contact_info WHERE is_active = 1 ORDER BY display_order");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Get Team Members
function getActiveTeamMembers() {
    $conn = getDBConnection();
    $result = $conn->query("SELECT * FROM team_members WHERE is_active = 1 ORDER BY display_order");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Save Enquiry
function saveEnquiry($data) {
    $conn = getDBConnection();
    $property_id = $data['property_id'] ?? null;
    $name = $data['name'];
    $email = $data['email'];
    $phone = $data['phone'];
    $budget = $data['budget'] ?? null;
    $message = $data['message'] ?? null;
    
    $stmt = $conn->prepare("INSERT INTO enquiries (property_id, name, email, phone, budget_range, message) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssss", $property_id, $name, $email, $phone, $budget, $message);
    return $stmt->execute();
}

// Get Setting
function getSetting($key) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT setting_value FROM site_settings WHERE setting_key = ?");
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    $setting = $result->fetch_assoc();
    return $setting['setting_value'] ?? '';
}

// Format Price
function formatPrice($price) {
    if($price >= 10000000) {
        return '₹ ' . number_format($price / 10000000, 2) . ' Cr*';
    } elseif($price >= 100000) {
        return '₹ ' . number_format($price / 100000, 2) . ' Lakh*';
    }
    return '₹ ' . number_format($price) . '*';
}
?>
```

### Step 3: Update Frontend Pages

#### Update index.php
```php
<?php
include 'admin/includes/functions.php';
$stats = getStatistics();
$cities = getActiveCities();
$testimonials = getFeaturedTestimonials(3);
?>
```

#### Update properties.php
```php
<?php
include 'admin/includes/functions.php';

$slug = $_GET['slug'] ?? '';
if($slug) {
    $property = getPropertyBySlug($slug);
    if(!$property) {
        header('Location: properties.php');
        exit;
    }
    // Use $property data
} else {
    // Show listing
    $type = $_GET['type'] ?? null;
    $city = $_GET['city'] ?? null;
    $properties = getAllProperties($type);
}
?>
```

### Step 4: Create Admin Pages

Create admin pages for each management section following the existing pattern in `admin/pages/property_page.php`.

---

## File Structure

```
Golden_Nest_369/
├── admin/
│   ├── config.php
│   ├── Dashboard.php
│   ├── index.php (Login)
│   ├── login_register.php
│   ├── logout.php
│   ├── insert.php
│   ├── update.php
│   ├── update1.php
│   ├── delete.php
│   ├── includes/
│   │   └── functions.php (NEW - Helper functions)
│   ├── pages/
│   │   ├── dashboard.php
│   │   ├── property_page.php (EXTEND)
│   │   ├── builder_page.php (NEW)
│   │   ├── city_page.php (NEW)
│   │   ├── statistics_page.php (NEW)
│   │   ├── testimonials_page.php (NEW)
│   │   ├── enquiries_page.php (NEW)
│   │   ├── contact_info_page.php (NEW)
│   │   ├── team_page.php (NEW)
│   │   ├── settings_page.php (NEW)
│   │   └── blog_pages.php
│   └── uploadimage/
│       └── (Image uploads)
├── assest/
│   ├── component/
│   ├── css/
│   ├── images/
│   └── js/
├── index.php (UPDATE - Add dynamic data)
├── properties.php (UPDATE - Add dynamic data)
├── contact.php (UPDATE - Add dynamic data)
└── properties_data.php (NEW - Property listing page)
```

---

## API Endpoints & Forms

### Property Management

**Insert Property:**
- **File:** `admin/insert.php`
- **Method:** POST
- **Action:** `upload_property`
- **Fields:**
  - builder_id
  - property_type
  - title
  - slug
  - para
  - description
  - featured1, featured2
  - sq_fit, rooms, bathroom, garage
  - year, launch_date, possession_date
  - total_floors, total_units
  - rera_id, project_area
  - location, city, state, pincode
  - starting_price, price_per_sqft, maintenance
  - status
  - image (file)
  - gallery_images (multiple files)
  - floor_plans (multiple files)
  - master_plans (multiple files)
  - amenities (JSON array)
  - property_features (JSON array)
  - is_featured

**Update Property:**
- **File:** `admin/update1.php`
- **Method:** POST
- **Action:** `update_property`
- **Fields:** Same as insert

**Delete Property:**
- **File:** `admin/delete.php`
- **Method:** GET
- **Parameter:** `id`

### Enquiry Form

**Submit Enquiry:**
- **File:** `contact.php` or `properties.php`
- **Method:** POST
- **Action:** `submit_enquiry`
- **Fields:**
  - property_id (optional)
  - name
  - email
  - phone
  - budget_range
  - message

---

## Image Upload Handling

### Multiple Image Upload Function

Create `admin/includes/image_upload.php`:

```php
<?php
function uploadMultipleImages($files, $upload_dir = 'uploadimage/') {
    $uploaded_files = [];
    
    if(!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    foreach($files['name'] as $key => $name) {
        if($files['error'][$key] === UPLOAD_ERR_OK) {
            $tmp_name = $files['tmp_name'][$key];
            $file_extension = pathinfo($name, PATHINFO_EXTENSION);
            $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
            $destination = $upload_dir . $new_filename;
            
            if(move_uploaded_file($tmp_name, $destination)) {
                $uploaded_files[] = $destination;
            }
        }
    }
    
    return $uploaded_files;
}

function uploadSingleImage($file, $upload_dir = 'uploadimage/') {
    if(!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }
    
    if($file['error'] === UPLOAD_ERR_OK) {
        $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $new_filename = uniqid() . '_' . time() . '.' . $file_extension;
        $destination = $upload_dir . $new_filename;
        
        if(move_uploaded_file($file['tmp_name'], $destination)) {
            return $destination;
        }
    }
    
    return null;
}
?>
```

### Usage in Property Insert:

```php
<?php
// Single image
$main_image = uploadSingleImage($_FILES['image']);

// Multiple gallery images
$gallery_images = uploadMultipleImages($_FILES['gallery_images']);
$gallery_json = json_encode($gallery_images);

// Floor plans
$floor_plans = uploadMultipleImages($_FILES['floor_plans']);
$floor_plans_json = json_encode($floor_plans);

// Master plans
$master_plans = uploadMultipleImages($_FILES['master_plans']);
$master_plans_json = json_encode($master_plans);

// Save to database
$stmt = $conn->prepare("INSERT INTO property (..., gallery_images, floor_plans, master_plans) VALUES (..., ?, ?, ?)");
$stmt->bind_param("sss", $gallery_json, $floor_plans_json, $master_plans_json);
?>
```

---

## Security Considerations

### 1. SQL Injection Prevention
- Always use prepared statements
- Never use direct variable interpolation in SQL queries

### 2. File Upload Security
```php
// Validate file types
$allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
$file_type = $_FILES['image']['type'];

if(!in_array($file_type, $allowed_types)) {
    die("Invalid file type");
}

// Validate file size (max 5MB)
$max_size = 5 * 1024 * 1024; // 5MB
if($_FILES['image']['size'] > $max_size) {
    die("File too large");
}

// Sanitize filename
$filename = preg_replace("/[^a-zA-Z0-9._-]/", "", $filename);
```

### 3. XSS Prevention
```php
// Always escape output
echo htmlspecialchars($user_input, ENT_QUOTES, 'UTF-8');

// For JSON data
$json_data = json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
```

### 4. CSRF Protection
```php
// Generate CSRF token
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

// In form
<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

// Validate on submit
if($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    die("Invalid CSRF token");
}
```

### 5. Authentication & Authorization
```php
// Check admin session
if(!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header('Location: index.php');
    exit;
}
```

---

## Implementation Checklist

### Phase 1: Database Setup
- [ ] Create all database tables
- [ ] Insert initial data (builders, cities, statistics)
- [ ] Test database connections

### Phase 2: Helper Functions
- [ ] Create `admin/includes/functions.php`
- [ ] Implement all helper functions
- [ ] Test functions

### Phase 3: Admin Pages
- [ ] Extend property management (add missing fields)
- [ ] Create builder management page
- [ ] Create city management page
- [ ] Create statistics management page
- [ ] Create testimonials management page
- [ ] Create enquiries management page
- [ ] Create contact info management page
- [ ] Create team members management page
- [ ] Create site settings page

### Phase 4: Frontend Integration
- [ ] Update index.php with dynamic data
- [ ] Update properties.php with dynamic data
- [ ] Update contact.php with dynamic data
- [ ] Create properties_data.php (listing page)
- [ ] Implement enquiry form submission

### Phase 5: Image Handling
- [ ] Implement multiple image upload
- [ ] Create image upload functions
- [ ] Test image uploads
- [ ] Implement image deletion

### Phase 6: Testing
- [ ] Test all CRUD operations
- [ ] Test image uploads
- [ ] Test form submissions
- [ ] Test frontend display
- [ ] Security testing

---

## Additional Notes

### Slug Generation
```php
function generateSlug($title) {
    $slug = strtolower(trim($title));
    $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
    $slug = preg_replace('/-+/', '-', $slug);
    $slug = trim($slug, '-');
    
    // Check if slug exists
    $conn = getDBConnection();
    $counter = 1;
    $original_slug = $slug;
    while(checkSlugExists($slug)) {
        $slug = $original_slug . '-' . $counter;
        $counter++;
    }
    
    return $slug;
}
```

### JSON Data Handling
For amenities, features, etc. stored as JSON:

```php
// Save
$amenities = json_encode(['Swimming Pool', 'Gym', 'Parking']);

// Retrieve
$amenities_array = json_decode($property['amenities'], true);
foreach($amenities_array as $amenity) {
    echo $amenity;
}
```

### Pagination
```php
function getPropertiesPaginated($page = 1, $per_page = 12, $type = null) {
    $offset = ($page - 1) * $per_page;
    $conn = getDBConnection();
    
    $sql = "SELECT * FROM property WHERE is_active = 1";
    if($type) {
        $sql .= " AND property_type = '$type'";
    }
    $sql .= " LIMIT $per_page OFFSET $offset";
    
    return $conn->query($sql)->fetch_all(MYSQLI_ASSOC);
}
```

---

## Support & Contact

For implementation questions or clarifications, refer to:
- Database schema documentation
- Existing admin panel code structure
- Frontend component structure

**Important:** Always backup database before making changes. Test in development environment first.

---

**Document Version:** 1.0  
**Last Updated:** 2024  
**Prepared for:** Gold Nest 369 Development Team
