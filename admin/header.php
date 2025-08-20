<?php
//session_start();
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = array_sum($_SESSION['cart']); // Total quantity in cart
}
?>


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
                        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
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