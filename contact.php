<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us | Gold Nest 369</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assest/css/style.css">
</head>

<body>
    <!-- HEADER -->
    <?php include 'assest/component/header.php'; ?>

    <!-- ================= BANNER ================= -->
    <section class="contact-banner">
        <div class="contact-banner-overlay"></div>
        <div class="container text-white">
            <nav aria-label="breadcrumb" class="contact-breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
                </ol>
            </nav>
            <h1 class="contact-title">Get In Touch</h1>
            <p class="contact-subtitle-banner">We're here to help you find your dream property</p>
        </div>
    </section>

    <!-- ================= CONTACT INFO CARDS ================= -->
    <section class="contact-info-cards-section py-5">
        <div class="container">
            <div class="row g-4">
                <?php
                include 'admin/includes/functions.php';
                $contact_phones = getContactInfo('phone');
                $contact_emails = getContactInfo('email');
                $contact_address = getContactInfo('address');
                
                // Phone Card
                if(!empty($contact_phones)):
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-telephone-fill"></i>
                        </div>
                        <h4 class="contact-card-title">Call Us</h4>
                        <p class="contact-card-text">Speak with our property experts</p>
                        <?php foreach($contact_phones as $phone): ?>
                            <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $phone['value']); ?>" class="contact-card-link">
                                <i class="bi bi-phone"></i> <?php echo htmlspecialchars($phone['value']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php
                // Email Card
                if(!empty($contact_emails)):
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <h4 class="contact-card-title">Email Us</h4>
                        <p class="contact-card-text">Send us your queries anytime</p>
                        <?php foreach($contact_emails as $email): ?>
                            <a href="mailto:<?php echo htmlspecialchars($email['value']); ?>" class="contact-card-link">
                                <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($email['value']); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php
                // Address Card
                if(!empty($contact_address)):
                    $address = $contact_address[0];
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="contact-info-card">
                        <div class="contact-card-icon">
                            <i class="bi bi-geo-alt-fill"></i>
                        </div>
                        <h4 class="contact-card-title">Visit Us</h4>
                        <p class="contact-card-text">Our office location</p>
                        <div class="contact-card-address">
                            <i class="bi bi-geo-alt"></i>
                            <span><?php echo nl2br(htmlspecialchars($address['value'])); ?></span>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ================= CONTACT FORM & MAP SECTION ================= -->
    <section class="contact-form-map-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Send Us a Message</h2>
                <p class="section-subtitle">Fill out the form below and we'll get back to you as soon as possible</p>
            </div>
            <div class="row g-5">
                <!-- Contact Form -->
                <div class="col-lg-7">
                    <div class="contact-form-wrapper">
                        <form id="contactForm" class="contact-form" method="POST">
                        <input type="hidden" name="property_id" value="">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="contactName" class="form-label">
                                        <i class="bi bi-person"></i> Full Name *
                                    </label>
                                    <input type="text" name="name" class="form-control contact-input" id="contactName" placeholder="Enter your full name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactEmail" class="form-label">
                                        <i class="bi bi-envelope"></i> Email Address *
                                    </label>
                                    <input type="email" name="email" class="form-control contact-input" id="contactEmail" placeholder="Enter your email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactPhone" class="form-label">
                                        <i class="bi bi-phone"></i> Phone Number *
                                    </label>
                                    <input type="tel" name="phone" class="form-control contact-input" id="contactPhone" placeholder="Enter your phone number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="contactBudget" class="form-label">
                                        <i class="bi bi-tag"></i> Budget Range
                                    </label>
                                    <select name="budget_range" class="form-control contact-input" id="contactBudget">
                                        <option value="">Select Budget</option>
                                        <option value="1-2cr">₹ 1 - 2 Crore</option>
                                        <option value="2-3cr">₹ 2 - 3 Crore</option>
                                        <option value="3-5cr">₹ 3 - 5 Crore</option>
                                        <option value="5cr+">₹ 5+ Crore</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <label for="contactMessage" class="form-label">
                                        <i class="bi bi-chat-left-text"></i> Message *
                                    </label>
                                    <textarea name="message" class="form-control contact-input" id="contactMessage" rows="5" placeholder="Tell us about your requirements..." required></textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" name="submit_enquiry" class="btn-submit-contact">
                                        <i class="bi bi-send"></i> Send Message
                                    </button>
                                </div>
                                <input type="hidden" name="property_id" value="">
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Map & Office Info -->
                <div class="col-lg-5">
                    <div class="map-info-wrapper">
                        <div class="map-container mb-4">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3503.5395938245015!2d77.3125310755408!3d28.58358497569146!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce51ee5d79db7%3A0x685544a078523ffb!2sHRN%20Tech%20Solutions!5e0!3m2!1sen!2sin" 
                                width="100%" 
                                height="300" 
                                style="border:0; border-radius: 12px;" 
                                allowfullscreen="" 
                                loading="lazy">
                            </iframe>
                        </div>
                        
                        <div class="office-info-card">
                            <h4 class="office-info-title">
                                <i class="bi bi-building"></i> Office Information
                            </h4>
                            <?php
                            $working_hours = getContactInfo('working_hours');
                            $whatsapp = getContactInfo('whatsapp');
                            
                            if(!empty($working_hours)):
                                $hours = $working_hours[0];
                            ?>
                            <div class="office-info-item">
                                <i class="bi bi-clock"></i>
                                <div>
                                    <strong>Working Hours</strong>
                                    <p><?php echo nl2br(htmlspecialchars($hours['value'])); ?></p>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(!empty($whatsapp)): 
                                $wa = $whatsapp[0];
                                $wa_number = preg_replace('/[^0-9]/', '', $wa['value']);
                            ?>
                            <div class="office-info-item">
                                <i class="bi bi-whatsapp"></i>
                                <div>
                                    <strong>WhatsApp</strong>
                                    <a href="https://wa.me/<?php echo $wa_number; ?>" target="_blank" class="whatsapp-link">
                                        <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($wa['value']); ?>
                                    </a>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <div class="office-info-item">
                                <i class="bi bi-share"></i>
                                <div>
                                    <strong>Follow Us</strong>
                                    <div class="social-links-contact">
                                        <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                                        <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                                        <a href="#" aria-label="Twitter"><i class="bi bi-twitter-x"></i></a>
                                        <a href="#" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TEAM CONTACTS SECTION ================= -->
    <?php
    $team_members = getActiveTeamMembers();
    if(!empty($team_members)):
    ?>
    <section class="team-contacts-section py-5">
        <div class="container">
            <div class="section-header text-center mb-5">
                <h2 class="section-heading">Our Team</h2>
                <p class="section-subtitle">Connect with our property experts</p>
            </div>
            <div class="row g-4 justify-content-center">
                <?php foreach($team_members as $member): 
                    $member_image = !empty($member['image']) ? $member['image'] : 'assest/images/features/gallery1.png';
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="team-member-card">
                        <div class="team-member-image">
                            <img src="<?php echo htmlspecialchars($member_image); ?>" alt="<?php echo htmlspecialchars($member['name']); ?>">
                            <div class="team-member-overlay">
                                <?php if($member['email']): ?>
                                <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>" class="team-email-btn">
                                    <i class="bi bi-envelope"></i>
                                </a>
                                <?php endif; ?>
                                <?php if($member['phone']): ?>
                                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $member['phone']); ?>" class="team-call-btn">
                                    <i class="bi bi-telephone"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="team-member-info">
                            <h5 class="team-member-name"><?php echo htmlspecialchars($member['name']); ?></h5>
                            <p class="team-member-role"><?php echo htmlspecialchars($member['role'] ?? 'Team Member'); ?></p>
                            <div class="team-member-contact">
                                <?php if($member['email']): ?>
                                <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>">
                                    <i class="bi bi-envelope"></i> <?php echo htmlspecialchars($member['email']); ?>
                                </a>
                                <?php endif; ?>
                                <?php if($member['phone']): ?>
                                <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', $member['phone']); ?>">
                                    <i class="bi bi-phone"></i> <?php echo htmlspecialchars($member['phone']); ?>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <!-- ================= CTA SECTION ================= -->
    <section class="cta-section py-5">
        <div class="container">
            <div class="row justify-content-center g-4">
                <div class="col-lg-5 col-md-6">
                    <div class="cta-box">
                        <div class="cta-icon">🏠</div>
                        <h4>Looking for a New Home?</h4>
                        <p>10+ new offers daily. Trusted by thousands.</p>
                        <a href="properties.php" class="cta-btn">Browse Properties</a>
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <div class="cta-box">
                        <div class="cta-icon">💰</div>
                        <h4>Want to Sell Property?</h4>
                        <p>Get best market value instantly.</p>
                        <a href="contact.php" class="cta-btn">List Your Property</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <?php include 'assest/component/footer.php'; ?>

    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <?php
    // Handle contact form submission
    if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_enquiry'])) {
        include 'admin/includes/functions.php';
        
        $data = [
            'property_id' => $_POST['property_id'] ?? null,
            'name' => $_POST['name'] ?? '',
            'email' => $_POST['email'] ?? '',
            'phone' => $_POST['phone'] ?? '',
            'budget_range' => $_POST['budget_range'] ?? '',
            'message' => $_POST['message'] ?? ''
        ];
        
        if(saveEnquiry($data)) {
            $success_message = "Thank you for your enquiry! We will contact you soon.";
        } else {
            $error_message = "Error submitting enquiry. Please try again.";
        }
    }
    ?>
    
    <script>
        // Contact Form Submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            formData.append('submit_enquiry', '1');
            
            fetch('contact.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(html => {
                alert('Thank you for your message! We will contact you soon.');
                this.reset();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Thank you for your message! We will contact you soon.');
                this.reset();
            });
        });
    </script>

</body>

</html>
