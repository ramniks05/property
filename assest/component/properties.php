<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Properties</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <section class="project-hero d-flex align-items-center">
        <div class="container text-center text-light">
            <h1 class="hero-title">Our Premium Projects</h1>
            <p class="hero-subtitle">
                Explore Luxury Developments Crafted by Renowned Builders
            </p>
        </div>
    </section>

    <section class="company-intro py-5">
        <div class="container text-center">

            <h2 class="section-heading mb-4">Building Trust. Creating Luxury.</h2>

            <p class="section-content mb-4">
                Gold Nest 369 is a premium real estate consultancy dedicated to
                delivering world-class residential and commercial properties.
                With a strong network of trusted developers and transparent
                dealings, we help clients invest in prime locations with
                confidence and elegance.
            </p>
            <a href="#" class="gold-btn">Contact Us</a>


        </div>
    </section>

    <section class="project-gallery py-5">
        <div class="container">
            <h2 class="gallery-heading text-center mb-5">Project Gallery</h2>

            <div class="row g-4 align-items-stretch">

                <!-- LEFT LARGE IMAGE -->
                <div class="col-lg-7">
                    <div class="gallery-box large-box">
                        <img src="images/gallery1.png" onclick="openGallery(0)" alt="">
                    </div>
                </div>

                <!-- RIGHT SMALL GRID -->
                <div class="col-lg-5">
                    <div class="row g-4">

                        <div class="col-6">
                            <div class="gallery-box small-box">
                                <img src="images/gallery2.png" onclick="openGallery(1)" alt="">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="gallery-box small-box">
                                <img src="images/gallery3.png" onclick="openGallery(2)" alt="">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="gallery-box small-box">
                                <img src="images/gallery4.png" onclick="openGallery(3)" alt="">
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="gallery-box small-box">
                                <img src="images/gallery5.png" onclick="openGallery(4)" alt="">
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </section>

    <div class="modal fade" id="galleryModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">

                <div class="modal-body p-0">
                    <div class="gallery-modal-wrapper">

                        <!-- LEFT THUMBNAILS -->
                        <div class="thumbnail-column">
                            <img src="images/gallery1.png" onclick="changeImage(0)">
                            <img src="images/gallery2.png" onclick="changeImage(1)">
                            <img src="images/gallery3.png" onclick="changeImage(2)">
                            <img src="images/gallery4.png" onclick="changeImage(3)">
                            <img src="images/gallery5.png" onclick="changeImage(4)">
                        </div>

                        <!-- MAIN IMAGE AREA -->
                        <div class="main-image-area position-relative">

                            <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                                data-bs-dismiss="modal"></button>

                            <button class="nav-btn left-btn" onclick="prevImage()">❮</button>

                            <img id="modalImage" class="modal-img">

                            <button class="nav-btn right-btn" onclick="nextImage()">❯</button>

                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>

    <section class="luxury-floor-section py-5">
        <div class="container text-center">

            <h2 class="luxury-floor-heading mb-5">FLOOR PLANS</h2>

            <div class="row justify-content-center g-3">


                <div class="col-lg-5 col-md-6">
                    <div class="luxury-floor-card">
                        <!-- <h5 class="tower-title">PLAN – A</h5> -->
                        <img src="images/plan1.png"
                            class="img-fluid"
                            onclick="openFloorPlan('images/plan1.png')">
                    </div>
                </div>


                <div class="col-lg-5 col-md-6">
                    <div class="luxury-floor-card">
                        <!-- <h5 class="tower-title">PLAN – B</h5> -->
                        <img src="images/plan2.png"
                            class="img-fluid"
                            onclick="openFloorPlan('images/plan2.png')">
                    </div>
                </div>


                <div class="col-lg-5 col-md-6">
                    <div class="luxury-floor-card">
                        <!-- <h5 class="tower-title">PLAN – C</h5> -->
                        <img src="images/plan3.png"
                            class="img-fluid"
                            onclick="openFloorPlan('images/plan3.png')">
                    </div>
                </div>
                <div class="col-lg-5 col-md-6">
                    <div class="luxury-floor-card">
                        <!-- <h5 class="tower-title">PLAN – C</h5> -->
                        <img src="images/plan3.png"
                            class="img-fluid"
                            onclick="openFloorPlan('images/plan3.png')">
                    </div>
                </div>

            </div>

        </div>
    </section>

    <div class="modal fade" id="floorPlanModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-dark">
                <div class="modal-body text-center position-relative">

                    <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                        data-bs-dismiss="modal"></button>

                    <img id="floorPlanImage" class="img-fluid">

                </div>
            </div>
        </div>
    </div>

    <section class="masterplan-section py-5">
        <div class="container text-center">

            <h2 class="masterplan-heading mb-5">MASTER PLAN</h2>

            <div class="masterplan-wrapper">
                <img src="images/masterplan.png"
                    class="img-fluid masterplan-img"
                    onclick="openMasterPlan()">
            </div>
            <div class="masterplan-wrapper mt-5">
                <img src="images/masterplan2.png"
                    class="img-fluid masterplan-img"
                    onclick="openMasterPlan()">
            </div>

        </div>
    </section>

    <div class="modal fade" id="masterPlanModal" tabindex="-1">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content bg-dark">
                <div class="modal-body text-center position-relative">

                    <button class="btn-close btn-close-white position-absolute top-0 end-0 m-4"
                        data-bs-dismiss="modal"></button>

                    <img id="masterPlanImage"
                        src="images/masterplan.png"
                        class="img-fluid">
                    <img id="masterPlanImage2"
                        src="images/masterplan2.png"
                        class="img-fluid">

                </div>
            </div>
        </div>
    </div>

    <section class="luxury-contact-section py-5">
        <div class="container">

            <h2 class="contact-heading text-center mb-5">Get In Touch</h2>

            <div class="row align-items-stretch g-5">

                <!-- LEFT SIDE MAP -->
                <div class="col-lg-6">
                    <div class="map-box">
                        <iframe
                            src="https://www.google.com/maps?q=Gurgaon,India&output=embed"
                            width="100%"
                            height="100%"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                </div>

                <!-- RIGHT SIDE CONTENT -->
                <div class="col-lg-6">
                    <div class="contact-content">

                        <h4 class="contact-subtitle mb-4">Gold Nest 369</h4>

                        <p class="contact-description">
                            Experience premium living crafted with elegance and precision.
                            Our team is committed to delivering transparent deals and
                            world-class real estate solutions tailored to your needs.
                        </p>

                        <div class="contact-info mt-4">

                            <p>
                                <strong>📍 Address:</strong><br>
                                Golf Course Road, Sector 54,<br>
                                Gurgaon, Haryana – 122002
                            </p>

                            <p>
                                <strong>📞 Phone:</strong><br>
                                +91 98765 0369
                            </p>

                            <p>
                                <strong>✉ Email:</strong><br>
                                info@goldnest369.com
                            </p>

                        </div>

                    </div>
                </div>

            </div>

        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <script>
        const images = [
            "images/gallery1.png",
            "images/gallery2.png",
            "images/gallery3.png",
            "images/gallery4.png",
            "images/gallery5.png"
        ];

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
    </script>

    <script>
        function openFloorPlan(imageSrc) {
            document.getElementById("floorPlanImage").src = imageSrc;
            const modal = new bootstrap.Modal(document.getElementById('floorPlanModal'));
            modal.show();
        }
    </script>

    <script>
        function openMasterPlan() {
            const modal = new bootstrap.Modal(document.getElementById('masterPlanModal'));
            modal.show();
        }
    </script>

</body>

</html>