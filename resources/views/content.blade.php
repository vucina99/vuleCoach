<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>Index - BizLand Bootstrap Template</title>
    <meta name="description" content="">
    <meta name="keywords" content="">

    <!-- Favicons -->
    <link href="{{asset("img/favicon.png")}}" rel="icon">
    <link href="{{asset("img/apple-touch-icon.png")}}" rel="apple-touch-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,300;1,400;1,500;1,600;1,700;1,800&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{asset("vendor/bootstrap/css/bootstrap.min.css")}}" rel="stylesheet">
    <link href="{{asset("vendor/bootstrap-icons/bootstrap-icons.css")}}" rel="stylesheet">
    <link href="{{asset("vendor/fontawesome-free/css/all.min.css")}}" rel="stylesheet">

    <link href="{{asset("vendor/aos/aos.css")}}" rel="stylesheet">
    <link href="{{asset("vendor/glightbox/css/glightbox.min.css")}}" rel="stylesheet">
    <link href="{{asset("vendor/swiper/swiper-bundle.min.css")}}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.css" rel="stylesheet" />
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <!-- Main CSS File -->
    <link href="{{asset("css/main.css")}}" rel="stylesheet">
    <link href="{{asset("css/style.css")}}" rel="stylesheet">


</head>

<body class="index-page">
<header id="header" class="header sticky-top">

    <div class="topbar d-flex align-items-center">
        <div class="container d-flex justify-content-center justify-content-md-between">
            <div class="contact-info d-flex align-items-center">
                <i class="bi bi-envelope d-flex align-items-center"><a href="mailto:vkeselj99@gmail.com" title="Send e-mail to Vukasin Kešelj">vkeselj99@gmail.com</a></i>
                <i class="bi bi-phone d-flex align-items-center ms-4"><span><a href="tel:+17734103775" title="Vukasin Keselj's mobile phone number">+1 7734103775</a></span></i>
            </div>
            <div class="social-links d-none d-md-flex align-items-center">
                <a href="https://www.instagram.com/coach_vule?utm_source=qr&igsh=a2kwZHZ6cDQ2MHJv" target="_blank" class="instagram" title="Instagram profile"><i class="bi bi-instagram"></i></a>
                <a href="https://www.linkedin.com/in/vukasin-keselj-ms-cscs-nsca-cpt-351255204?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank" class="linkedin" title="Linkedin profile"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>
    </div><!-- End Top Bar -->

    <div class="branding d-flex align-items-cente">

        <div class="container position-relative d-flex align-items-center justify-content-between">
            <a href="/" class="logo d-flex align-items-center">
                <!-- Uncomment the line below if you also wish to use an image logo -->
                <!-- <img src="img/logo.png" alt=""> -->
                <h1 class="sitename">VuleVu.</h1>
            </a>

            <nav id="navmenu" class="navmenu">
                <ul>
                    <li><a href="#hero" class="active">Home</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#tabs">What makes me different</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#gallery">Gallery</a></li>
                    <li><a href="#faq">Faq</a></li>
                    <li><a href="#contact">Contact</a></li>
                    @guest
                        <li><a href="/login">Login</a></li>

                    @else
                        <li><a  href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Logout</a></li>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>

                    @endguest
                    <li><a href="/get-your-plan"><button class="btn btn-primary btn-sm">Get your plan</button></a></li>

                </ul>
                <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
            </nav>

        </div>

    </div>

</header>

<main class="main">
    @yield("content")


</main>

<footer id="footer" class="footer">



    <div class="container footer-top ">
        <div class="row gy-4">
            <div class="col-lg-4 col-md-6 footer-about">
                <a href="/" class="d-flex align-items-center">
                    <span class="sitename">VuleVu.</span>
                </a>
                <div class="footer-contact pt-3">
                    <p><strong>Address:</strong> Chicago, IL 60660</p>
                    <p><strong>Phone:</strong> <span>+1 7734103775</span></p>
                    <p><strong>Email:</strong> <span>vkeselj99@gmail.com</span></p>
                </div>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>Useful Links</h4>
                <ul>
                    <li><i class="bi bi-chevron-right"></i> <a href="#hero" class="active">Home</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#about">About me</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#tabs">What makes me different</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#testimonials">Testimonials</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#gallery">Gallery</a></li>
                    <li><i class="bi bi-chevron-right"></i> <a href="#faq">Faq</a></li>

                </ul>
            </div>

            <div class="col-lg-2 col-md-3 footer-links">
                <h4>My Services</h4>
                <ul>




                    <li><i class="bi bi-chevron-right"></i> <a href="#contact">Contact</a></li>
                    <li><i class="bi bi-chevron-right"></i><a href="/get-your-plan">Get your plan</a></li>

                    @guest
                        <li><i class="bi bi-chevron-right"></i><a href="/login">Login</a></li>

                    @else
                        <li><i class="bi bi-chevron-right"></i><a  href="{{ route('logout') }}"
                                onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">Logout</a></li>

                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>

                    @endguest
                </ul>
            </div>

            <div class="col-lg-4 col-md-12">
                <h4>Follow Me</h4>
                <p>Stay connected through my social channels</p>
                <div class="social-links d-flex">
                    <a href="https://www.instagram.com/coach_vule?utm_source=qr&igsh=a2kwZHZ6cDQ2MHJv" target="_blank"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.linkedin.com/in/vukasin-keselj-ms-cscs-nsca-cpt-351255204?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=android_app" target="_blank"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">VuleVu</strong> <span>All Rights Reserved</span></p>
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you've purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
            Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
        </div>
    </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader">
    <div></div>
    <div></div>
    <div></div>
    <div></div>
</div>

<!-- Vendor JS Files -->
<script src="{{asset("vendor/bootstrap/js/bootstrap.bundle.min.js")}}"></script>
<script src="{{asset("vendor/php-email-form/validate.js")}}"></script>
<script src="{{asset("vendor/aos/aos.js")}}"></script>
<script src="{{asset("vendor/glightbox/js/glightbox.min.js")}}"></script>
<script src="{{asset("vendor/waypoints/noframework.waypoints.js")}}"></script>
<script src="{{asset("vendor/purecounter/purecounter_vanilla.js")}}"></script>
<script src="{{asset("vendor/swiper/swiper-bundle.min.js")}}"></script>
<script src="{{asset("vendor/imagesloaded/imagesloaded.pkgd.min.js")}}"></script>
<script src="{{asset("vendor/isotope-layout/isotope.pkgd.min.js")}}"></script>

<!-- Main JS File -->
<script src="{{asset("js/main.js")}}"></script>

</body>

</html>
