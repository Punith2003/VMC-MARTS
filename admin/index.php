<?php
session_start();
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']);
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VMC</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css" />

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="style.css">
    <style>
        .category-card {
            transition: all 0.3s ease-in-out;
        }

        .category-card:hover {
            transform: scale(1.05);
        }

        .social-links {
            display: flex;
            justify-content: right;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
            list-style: none;
        }

        .social-links a {
            display: inline-block;
            transition: transform 0.3s ease-in-out;
        }

        .social-links a:hover {
            transform: scale(1.1);
        }

        .social-links img {
            width: 21px;
            height: auto;
        }

        .fixed-card-height {
            min-height: 450px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .navbar-nav .nav-link:hover {
            color: #ffc107 !important;
            /* Yellow color on hover */
            transition: color 0.3s ease;
        }

        .cart-badge {
            position: absolute;
            top: 0;
            right: -8px;
            background: red;
            color: white;
            font-size: 0.7rem;
            border-radius: 50%;
            padding: 2px 6px;
        }

        .cart-icon-container {
            position: relative;
            display: inline-block;
        }
    </style>
</head>

<body>
    <!-- Top Scrolling Alert Bar -->
    <div class="bg-success py-3 overflow-hidden position-relative" style="height: 50px;">
        <div class="marquee-text text-white fw-bold">
            🚨 Closing Alert! 1st Weekly Closing - 7th Aug 🚨
        </div>
    </div>







    <!-- Second Bar with Social Links and Clock -->
    <div class="container">
        <div class="row">
            <div class="col-md-2 text-center mt-5">
                <a href="index.php" class="logo">
                    <img src="images/LOGO-VMC.jpg" width="130px" class="img-fluid shadow rounded" alt="Saarvasri">
                </a>
            </div>

            <!-- Start of Right Side Content -->
            <div class="col-md-10">

                <!-- 1st Row: Social Links + Clock -->
                <div class="row">
                    <div class="col-md-12">


                        <ul class="social-links">
                            <li>
                                <a href="#" target="_blank">
                                    <img src="https://myshpl.com/user-assets/images/PLAY-STORE.png" alt="Play Store">
                                </a>
                            </li>
                            <li>
                                <a href="#" target="_blank">
                                    <img src="https://myshpl.com/user-assets/images/FACEBOOK.png" alt="Facebook">
                                </a>
                            </li>
                            <li>
                                <a href="#" target="_blank">
                                    <img src="https://myshpl.com/user-assets/images/INSTAGRAM.png" alt="Instagram">
                                </a>
                            </li>
                            <li>
                                <a href="#" target="_blank">
                                    <img src="https://myshpl.com/user-assets/images/TWITTER.png" alt="Twitter">
                                </a>
                            </li>
                            <li>
                                <a href="#" target="_blank">
                                    <img src="https://myshpl.com/user-assets/images/YOUTUBE.png" alt="YouTube">
                                </a>
                            </li>
                            <li>
                                <span id="clockbox">Loading Time...</span>
                            </li>
                        </ul>

                        <script>
                            const tday = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
                            const tmonth = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];

                            function GetClock() {
                                const d = new Date();
                                let nday = d.getDay(), nmonth = d.getMonth(), ndate = d.getDate(), nyear = d.getFullYear();
                                let nhour = d.getHours(), nmin = d.getMinutes(), nsec = d.getSeconds();
                                let ap = nhour >= 12 ? " PM" : " AM";

                                nhour = nhour % 12 || 12;
                                nmin = nmin < 10 ? "0" + nmin : nmin;
                                nsec = nsec < 10 ? "0" + nsec : nsec;

                                document.getElementById('clockbox').innerHTML = `${tday[nday]}, ${tmonth[nmonth]} ${ndate}, ${nyear} ${nhour}:${nmin}:${nsec}${ap}`;
                            }

                            window.onload = () => {
                                GetClock();
                                setInterval(GetClock, 1000);
                            }
                        </script>

                    </div>
                </div>

                <!-- 2nd Row: Search and Login -->
                <div class="row mt-2">
                    <div class="col-md-5">
                        <div class="search__container">
                            <input class="form-control" type="text" placeholder="Search for your Favourite VMC Product"
                                id="shpl_product_search">
                            <div id="suggestion-list"></div>
                        </div>
                    </div>

                    <div class="col-md-7 text-end">
                        <div class="login-links d-flex justify-content-end flex-wrap gap-2 align-items-center">
                            <a href="#"><span>SIGN UP</span></a>
                            <a href="#">ORDER ONLINE</a>
                            <a href="#" target="_blank">IBO LOGIN</a>
                            <a href="#" target="_blank">GALLERY LOGIN</a>
                            <div id="google_translate_element"></div>
                        </div>
                    </div>
                </div>

                <!-- Google Translate Script -->
                <script type="text/javascript">
                    function googleTranslateElementInit() {
                        new google.translate.TranslateElement({
                            pageLanguage: 'en',
                            layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
                            includedLanguages: "hi,mr,ml,ta,te,bn,kn,en"
                        }, 'google_translate_element');
                    }
                </script>
                <script type="text/javascript"
                    src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

            </div>
            <!-- End of Right Side Content -->
        </div>
    </div>




    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-primary mt-3">
        <div class="container">
            <!-- Toggler -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse w-100" id="navbarNav">
                <!-- Center nav links inside a flexbox -->
                <div class="d-flex justify-content-center flex-grow-1">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link text-white" href="#">Home</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Products</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">About Us</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="#">Contact</a></li>
                    </ul>
                </div>

                <!-- Right icons -->
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item me-3">
                        <a class="nav-link text-white position-relative" href="add-cart.php">
                            <i class="bi bi-cart3 fs-5"></i>
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle <?= $cartCount == 0 ? 'd-none' : '' ?>" id="cart-count">
                                <?= $cartCount ?>
                            </span>
                        </a>

                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="#">
                            <i class="bi bi-person-circle"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Add to Cart Success Toast -->
    <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 9999">
        <div id="cartToast" class="toast align-items-center text-bg-success border-0" role="alert" aria-live="assertive"
            aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ✅ Item added to cart successfully!
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>


    <!-- Simulated Add to Cart Button for Testing -->


    <script>
        let cartCount = 0;

        function addToCart() {
            cartCount++;
            const badge = document.getElementById("cart-count");
            badge.textContent = cartCount;
            badge.classList.remove("d-none");
        }
    </script>

    




    <!-- Hero Carousel Section -->
    <section class="hero-section mt-1">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="2000">
            <div class="carousel-inner">

                <!-- Slide 1 -->
                <div class="carousel-item active">
                    <img src="images/c1.jpg" class="d-block w-100" alt="Slide 1">
                </div>

                <!-- Slide 2 -->
                <div class="carousel-item">
                    <img src="images/c2.jpg" class="d-block w-100" alt="Slide 2">
                </div>

                <!-- Slide 3 -->
                <div class="carousel-item">
                    <img src="images/c3.jpg" class="d-block w-100" alt="Slide 3">
                </div>

            </div>
        </div>
    </section>


    <!-- Category Cards Section -->
    <section class="container my-3">
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-md-3 col-sm-6" data-aos="zoom-in">
                <div class="card category-card text-white text-center shadow-lg"
                    style="background-image: url('images/ca1.avif'); background-size: cover; background-position: center; height: 220px;">
                    <div class="bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-center px-3 rounded">
                        <h5 class="fw-bold">Current Offers</h5>
                        <p>Explore exciting deals available this week.</p>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="card category-card text-white text-center shadow-lg"
                    style="background-image: url('images/ca2.jpg'); background-size: cover; background-position: center; height: 220px;">
                    <div class="bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-center px-3 rounded">
                        <h5 class="fw-bold">Upcoming Events</h5>
                        <p>Stay updated with SHPL's latest events.</p>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="card category-card text-white text-center shadow-lg"
                    style="background-image: url('images/ca3.jpg'); background-size: cover; background-position: center; height: 220px;">
                    <div class="bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-center px-3 rounded">
                        <h5 class="fw-bold">SHPL Education</h5>
                        <p>Learn more through exclusive training programs.</p>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-md-3 col-sm-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="card category-card text-white text-center shadow-lg"
                    style="background-image: url('images/ca4.jpg'); background-size: cover; background-position: center; height: 220px;">
                    <div class="bg-dark bg-opacity-50 h-100 d-flex flex-column justify-content-center px-3 rounded">
                        <h5 class="fw-bold">Wellness Products</h5>
                        <p>Browse our handpicked wellness categories.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- AOS CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet" />

    <!-- NEW ARRIVALS SECTION -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary" data-aos="fade-down">NEW ARRIVALS</h2>
                <p class="text-muted" data-aos="fade-up">
                    Have a visit to our just born babies, enjoy the mind-blowing look.
                </p>
            </div>

            <div class="new-arrivals-carousel owl-carousel owl-theme">
                <?php
                include "../db.php";

                $query = "SELECT p.*, c.category_name 
                        FROM `add-products` p 
                        LEFT JOIN `categories` c ON p.category = c.id 
                        ORDER BY p.id DESC 
                        LIMIT 20";

                $result = mysqli_query($conn, $query);

                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                        $image1 = !empty($row['image1']) ? '../' . $row['image1'] : 'default.jpg';
                        $image2 = !empty($row['image2']) ? '../' . $row['image2'] : '';
                        $image3 = !empty($row['image3']) ? '../' . $row['image3'] : '';
                ?>
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="zoom-in">
                    <a href="#">
                        <img src="<?= htmlspecialchars($image1) ?>" class="card-img-top img-fluid"
                            style="height: 200px; object-fit: cover;"
                            alt="<?= htmlspecialchars($row['product_name']) ?>">
                    </a>
                    <div class="card-body text-center">
                        <h6 class="text-muted mb-1">
                            <?= htmlspecialchars($row['category_name']) ?>
                        </h6>
                        <h5 class="card-title mb-1 fw-semibold">
                            <a href="#" class="text-decoration-none text-dark">
                                <?= htmlspecialchars($row['product_name']) ?>
                            </a>
                        </h5>
                        <p class="fw-bold text-success mb-2">
                            ₹
                            <?= number_format($row['actual_price']) ?>
                            <small class="text-danger ms-2">
                                <?= $row['discount'] ?>% OFF
                            </small>
                        </p>

                        <!-- Mini Image Thumbnails -->
                        <div class="d-flex justify-content-center gap-2 mb-2">
                            <?php if ($image2): ?>
                            <img src="<?= htmlspecialchars($image2) ?>" width="40" height="40" class="rounded border"
                                style="object-fit: cover; cursor: pointer;"
                                onclick="openImageModal('<?= htmlspecialchars($image2) ?>')">
                            <?php endif; ?>
                            <?php if ($image3): ?>
                            <img src="<?= htmlspecialchars($image3) ?>" width="40" height="40" class="rounded border"
                                style="object-fit: cover; cursor: pointer;"
                                onclick="openImageModal('<?= htmlspecialchars($image3) ?>')">
                            <?php endif; ?>
                        </div>

                        <!-- Action Icons -->
                        <div class="d-flex justify-content-center gap-4 mt-3">
                            <button class="btn p-0 border-0 bg-transparent text-success icon-hover"
                                onclick="addToCart(<?= $row['id'] ?>)" title="Add to Cart">
                                <i class="bi bi-cart-plus-fill fs-5"></i>
                            </button>

                            <a href="quickview.php?id=<?= $row['id'] ?>" class="text-primary icon-hover"
                                title="Quick View">
                                <i class="bi bi-eye-fill fs-5"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <?php endwhile; else: ?>
                <div class="col-12 text-center">
                    <p>No new arrivals found.</p>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </section>


    <section class="image-section">
        <img src="images/c4.webp" alt="Banner" class="img-fluid w-100">
    </section>


    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary" data-aos="fade-down">Daily Essientals</h2>
                <p class="text-muted" data-aos="fade-up">Have a visit to our just born babies, enjoy the mind blowing
                    look.</p>
            </div>

            <div class="new-arrivals-carousel owl-carousel owl-theme">
                <!-- Product Card -->
                <div class="card border-0 shadow-sm fixed-card-height" data-aos="zoom-in">
                    <a href="#">
                        <img src="images/N1.jpg" class="card-img-top img-fluid"
                            style="height: 200px; object-fit: cover;" alt="Product Image">
                    </a>
                    <div class="card-body text-center">
                        <h6 class="text-secondary mb-1">LIFESTYLE PRODUCTS</h6>
                        <h5 class="card-title mb-1">
                            <a href="#" class="text-decoration-none text-dark">Colgate Tooth Paste</a>
                        </h5>
                        <p class="fw-bold text-success"><i class="fa fa-inr"></i> 500</p>
                        <a href="products/single_product.php?product_id=445"
                            class="btn btn-outline-primary btn-sm mt-2">Quick View</a>
                    </div>
                </div>

                <!-- Repeat Product Cards -->
                <div class="card border-0 shadow-sm fixed-card-height" data-aos="zoom-in">
                    <a href="#"><img src="images/N2.jpg" class="card-img-top img-fluid"
                            style="height: 200px; object-fit: cover;" alt="Product Image"></a>
                    <div class="card-body text-center">
                        <h6 class="text-secondary mb-1">PERSONAL CARE</h6>
                        <h5 class="card-title mb-1"><a href="#" class="text-decoration-none text-dark">ASCORBIC ACID
                                GLUTATHIONE FACE SERUM 30 ML</a></h5>
                        <p class="fw-bold text-success"><i class="fa fa-inr"></i> 950</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-2">Quick View</a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm fixed-card-height" data-aos="zoom-in">
                    <a href="#"><img src="images/N3.jpg" class="card-img-top img-fluid"
                            style="height: 200px; object-fit: cover;" alt="Product Image"></a>
                    <div class="card-body text-center">
                        <h6 class="text-secondary mb-1">ANIMAL CARE</h6>
                        <h5 class="card-title mb-1"><a href="#" class="text-decoration-none text-dark">CALSIMORE </a>
                        </h5>
                        <p class="fw-bold text-success"><i class="fa fa-inr"></i> 950</p>
                        <a href="#" class="btn btn-outline-primary btn-sm mt-2">Quick View</a>
                    </div>
                </div>

                <!-- More cards can be repeated similarly -->
            </div>
        </div>
    </section>









    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
        &copy; 2025 SHPL Wellness | All Rights Reserved
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    <script>
        AOS.init();
        function GetClock() {
            const d = new Date();
            const days = ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"];
            const months = ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November", "December"];
            let h = d.getHours(), m = d.getMinutes(), s = d.getSeconds(), ap = h >= 12 ? "PM" : "AM";
            h = h % 12 || 12;
            m = m < 10 ? "0" + m : m;
            s = s < 10 ? "0" + s : s;
            document.getElementById('clockbox').textContent = `${days[d.getDay()]}, ${months[d.getMonth()]} ${d.getDate()}, ${d.getFullYear()} ${h}:${m}:${s} ${ap}`;
        }
        setInterval(GetClock, 1000);
    </script>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            $('.new-arrivals-carousel').owlCarousel({
                loop: false,
                margin: 20,
                autoHeight: true,
                autoplay: true,
                dots: false,
                nav: true,
                navText: ["<i class='icon-angle-left'></i>", "<i class='icon-angle-right'></i>"],
                responsive: {
                    0: { items: 2 },
                    576: { items: 2 },
                    768: { items: 3 },
                    1024: { items: 4 },
                    1200: { items: 5 },
                    1400: { items: 6 }
                }
            });
        });
    </script>

    <!-- Auto-show Popup Modal -->
    <div id="popupModel296" class="modal fade" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content" style="text-align: -webkit-center;">
                <div class="modal-body">
                    <button type="button" class="btn-close float-end" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                    <img src="images/pop.jpg" alt="Popup Image" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popupModal = new bootstrap.Modal(document.getElementById('popupModel296'));
            popupModal.show();
        });
    </script>

    <!-- Image Preview Modal -->
    <!-- Image Preview Modal -->
    <div class="modal fade" id="imgPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content position-relative bg-white border-0 rounded-4 shadow-lg">

                <!-- Close Button Positioned Over Image -->
                <button type="button" class="btn-close position-absolute top-0 end-0 m-2 z-3" data-bs-dismiss="modal"
                    aria-label="Close"></button>

                <img id="modalImage" src="" class="img-fluid rounded-bottom"
                    style="max-height: 80vh; object-fit: contain;">
            </div>
        </div>
    </div>


    <script>
        function openImageModal(src) {
            const modalImg = document.getElementById('modalImage');
            modalImg.src = src;
            new bootstrap.Modal(document.getElementById('imgPreviewModal')).show();
        }
    </script>

    <script>
                        function addToCart(productId) {
                    $.ajax({
                        url: 'add-cart.php',
                        method: 'GET',
                        data: { id: productId },
                        success: function (response) {
                            // Update cart count
                            let badge = document.getElementById("cart-count");
                            let count = parseInt(badge.textContent) || 0;
                            badge.textContent = count + 1;
                            badge.classList.remove("d-none");

                            // Show the toast
                            const toastEl = document.getElementById('cartToast');
                            const toast = new bootstrap.Toast(toastEl);
                            toast.show();
                        },
                        error: function () {
                            alert("Failed to add to cart.");
                        }
                    });
                }

    </script>






</body>

</html>