<section>
    <nav class="navbar navbar-expand-lg gold-header sticky-top">

            <div class="container">

                <!-- Logo / Brand -->
                <a class="navbar-brand gold-brand" href="index.php">
                    <img src="assest/images/logo/logo.png" alt="Gold Nest 369 Logo">
                </a>

                <!-- Mobile Toggle -->
                <button class="navbar-toggler text-white border-0"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mainNav">

                    <i class="fa fa-bars"></i>
                </button>

                <!-- Menu -->
                <div class="collapse navbar-collapse" id="mainNav">

                    <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gold-nav">

                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href="index.php">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#">About Us</a>
                        </li>

                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle <?php echo (basename($_SERVER['PHP_SELF']) == 'properties.php' || basename($_SERVER['PHP_SELF']) == 'properties_data.php') ? 'active' : ''; ?>" href="#" id="propertiesDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                Properties
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="propertiesDropdown">
                                <li><a class="dropdown-item" href="properties_data.php">All Properties</a></li>
                                <li><a class="dropdown-item" href="properties_data.php?type=residential">Residential</a></li>
                                <li><a class="dropdown-item" href="properties_data.php?type=commercial">Commercial</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php
                                // Show featured properties in menu
                                if(file_exists('admin/includes/functions.php')) {
                                    include 'admin/includes/functions.php';
                                    $featured_properties = getAllProperties(null, 5, true);
                                    if(!empty($featured_properties)) {
                                        foreach($featured_properties as $prop) {
                                            echo "<li><a class='dropdown-item' href='properties.php?slug={$prop['slug']}'>{$prop['title']}</a></li>";
                                        }
                                    }
                                }
                                ?>
                            </ul>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="#">Features</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact.php">Contact Us</a>
                        </li>

                    </ul>

                    <!-- Call Button -->
                    <a href="tel:+91987650369" class="call-btn d-none d-lg-inline-flex align-items-center gap-1">

                        <i class="fa fa-phone"></i>
                        +91 98765 43210

                    </a>

                </div>

            </div>

    </nav>
</section>