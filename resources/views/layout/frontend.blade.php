<!DOCTYPE html>
<html lang="en">

<meta http-equiv="content-type" content="text/html;charset=utf-8" />
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description"
    content="Chandan Business Management - Expert business consulting services including Business Analysis, Strategic Planning, HR Services, Financial Management, Legal Compliance, and more.">
<meta name="keywords"
    content="business consulting, business analysis, strategic planning, HR services, financial management, legal compliance, training and development, management consulting, business planning">
<meta name="author" content="Chandan Business Management">
<title>@yield('title', 'Chandan Business Management - Expert Business Consulting')</title>

<!--=====FAB ICON=======-->
<link rel="shortcut icon" href="../assets/img/logo/title3.svg" type="image/x-icon">

<!--=====CSS=======-->
<link rel="stylesheet" href="../assets/css/bootstrap.min.css">
<link rel="stylesheet" href="../assets/css/fontawesome.css">
<link rel="stylesheet" href="../assets/css/magnific-popup.css">
<link rel="stylesheet" href="../assets/css/nice-select.css">
<link rel="stylesheet" href="../assets/css/slick-slider.css">
<link rel="stylesheet" href="../assets/css/owl.carousel.min.css">
<link rel="stylesheet" href="../assets/css/aos.css">
<link rel="stylesheet" href="../unpkg.com/swiper%4012.1.1/swiper-bundle.min.css">
<link rel="stylesheet" href="../assets/css/mobile-menu.css">
<link rel="stylesheet" href="../assets/css/utility.css">
<link rel="stylesheet" href="../assets/css/main.css">

<!--=====JQUERY=======-->
<script src="../assets/js/jquery-3-7-1.min.js"></script>
<style>
    /* Fix for navbar text wrapping on medium-large screens (992px - 1199px) */
@media (min-width: 992px) and (max-width: 1199px) {
    .vl-main-menu nav > ul > li > a {
        font-size: 14px !important; /* Reduce font size */
        padding: 10px 8px !important; /* Adjust padding */
    }
    
    .vl-main-menu nav > ul > li.has-dropdown > a span i {
        font-size: 12px; /* Smaller dropdown arrow */
        margin-left: 2px;
    }
    
    /* Adjust submenu positioning if needed */
    .vl-main-menu nav > ul > li.has-dropdown .sub-menu {
        min-width: 200px; /* Slightly smaller submenu if needed */
    }
    
    /* Make the header container use more width */
    .container.header2-bg {
        max-width: 100%;
        padding-left: 15px;
        padding-right: 15px;
    }
    
    /* Adjust the spacing between menu items */
    .vl-main-menu nav > ul {
        gap: 5px; /* Reduce gap between menu items */
        justify-content: flex-end;
    }
    
    /* If you want to hide some non-essential menu items on this screen size */
    /* Uncomment below if needed */
    /*
    .vl-main-menu nav > ul > li:nth-last-child(2) {
        display: none;
    }
    */
}

/* Additional fix for screens between 1100px - 1199px if needed */
@media (min-width: 1100px) and (max-width: 1199px) {
    .vl-main-menu nav > ul > li > a {
        font-size: 15px !important;
        padding: 10px 10px !important;
    }
}

/* Make sure the header has proper spacing */
.vl-header-area15 .container.header2-bg {
    padding-top: 10px;
    padding-bottom: 10px;
}

/* Adjust the logo size on medium screens if needed */
@media (min-width: 992px) and (max-width: 1199px) {
    .vl-logo img {
        max-width: 180px; /* Slightly smaller logo */
        height: auto;
    }
    
    /* Adjust the consultation button */
    .theme-btn29 {
        font-size: 14px;
        padding: 10px 15px;
        white-space: nowrap;
    }
}
</style>
@yield('css')
</head>

<body class="body1">
    <div class="paginacontainer">
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
            </svg>
        </div>
    </div>
    <!--=====progress END=======-->

    <!--=====PRELOADER START=======-->
    <div class="preloader5">
        <div id="preloader">
            <div class="progress-bar"></div>
            <div class="title-logo">
                <img src="../assets/img/logo/preloader-icon1.png" alt="Chandan Business Management Logo">
            </div>
        </div>
    </div>
    <!--=====PRELOADER END=======-->

    <!-- search popup start -->
    <div class="search__popup">
        <div class="container">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="search__wrapper">
                        <div class="search__top d-flex justify-content-between align-items-center">
                            <div class="search__logo">
                                <a href="{{ url('/') }}">
                                    <img src="../assets/img/logo/white-logo.png" alt="Chandan Business Management">
                                </a>
                            </div>
                            <div class="search__close">
                                <button type="button" class="search__close-btn search-close-btn">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17 1L1 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M1 1L17 17" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="search__form">
                            <form action="#">
                                <div class="search__input">
                                    <input class="search-input-field" type="text" placeholder="Search our services...">
                                    <span class="search-focus-border"></span>
                                    <button type="submit">
                                        <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M9.55 18.1C14.272 18.1 18.1 14.272 18.1 9.55C18.1 4.82797 14.272 1 9.55 1C4.82797 1 1 4.82797 1 9.55C1 14.272 4.82797 18.1 9.55 18.1Z"
                                                stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                            <path d="M19.0002 19.0002L17.2002 17.2002" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- search popup end -->

    <!--=====HEADER START=======-->
    <header>
        <div id="vl-header-sticky" class="vl-header-area15 header-tranperent">
            <div class="container header2-bg">
                <div class="row align-items-center">
                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="vl-logo">
                            <a href="{{ url('/') }}" class="header1-logo-block">
                                <img src="../assets/img/logo/black-logo.png" alt="Chandan Business Management">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7 d-none d-lg-block text-end">
                        <div class="vl-main-menu">
                            <nav class="vl-mobile-menu-active">
                                <ul>
                                    <li class="{{ request()->is('/') ? 'active' : '' }}">
                                        <a href="{{ url('/') }}">Home</a>
                                    </li>
                                    <li><a href="{{ route('about') }}">About Us</a></li>
                                    <li class="has-dropdown {{ request()->is('services*') ? 'active' : '' }}">
                                        <a href="/services">Services <span><i
                                                    class="fa-regular fa-angle-down"></i></span></a>
                                        <ul class="sub-menu">
                                            <li><a href="{{ route('services.business-analysis') }}">Business
                                                    Analysis</a></li>
                                            <li><a href="{{ route('services.strategic-planning') }}">Strategic
                                                    Planning</a></li>
                                            <li><a href="{{ route('services.hr-services') }}">HR Services</a></li>
                                            <li><a href="{{ route('services.financial-management') }}">Financial
                                                    Management</a></li>
                                            <li><a href="{{ route('services.legal-compliance') }}">Legal &
                                                    Compliance</a></li>
                                            <li><a href="{{ route('services.training') }}">Training & Development</a>
                                            </li>
                                            <li><a href="{{ route('services.business-consulting') }}">Business
                                                    Consulting</a></li>
                                            <li><a href="{{ route('services.management-consulting') }}">Management
                                                    Consulting</a></li>
                                            <li><a href="{{ route('services.organisational-strategy') }}">Organisational
                                                    Strategy</a></li>
                                            <li><a href="{{ route('services.business-planning') }}">Business
                                                    Planning</a></li>
                                        </ul>
                                    </li>

                                   

                                    <li  >
                                        <a href="/blog">Blogs <span><i class="fa-regular  "></i></span></a>
                                         
                                    </li>
                                    <li  >
                                        <a href="/contact">Contact Us <span><i class="fa-regular  "></i></span></a>
                                         
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-6">
                        <div class="vl-header3-btns text-end d-none d-lg-block">
                            <div class="button">
                                <a class="theme-btn29" href="{{ route('getconsult') }}">Get Consultation</a>
                            </div>
                        </div>
                        <div class="vl-header-action-item d-block d-lg-none">
                            <button type="button" class="vl-offcanvas-toggle">
                                <i class="fa-duotone fa-solid fa-bars-staggered"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
    <!--=====HEADER END =======-->

    <!--===== MOBILE HEADER STARTS =======-->
    <div class="vl-offcanvas vl-header-area1">
        <div class="vl-offcanvas-wrapper">
            <div class="vl-offcanvas-header d-flex justify-content-between align-items-center mb-90">
                <div class="vl-offcanvas-logo">
                    <a href="{{ url('/') }}" class="header1-logo-block">
                        <img src="../assets/img/logo/black-logo.png" alt="Chandan Business Management">
                    </a>
                </div>
                <div class="vl-offcanvas-close">
                    <button class="vl-offcanvas-close-toggle"><i class="fa-solid fa-xmark"></i></button>
                </div>
            </div>

            <div class="vl-offcanvas-menu d-lg-none mb-40">
                <nav></nav>
            </div>

            <div class="space20"></div>

            <!-- Quick Links for Mobile -->
            <div class="vl-footer-contact3 vl-footer-widget-black1 mb-20 sm:ml-0 md:ml-0">
                <h4>Our Services</h4>
                <div class="vl-footer-list">
                    <ul>
                        <li><a href="{{ route('services.business-analysis') }}">Business Analysis</a></li>
                        <li><a href="{{ route('services.strategic-planning') }}">Strategic Planning</a></li>
                        <li><a href="{{ route('services.hr-services') }}">HR Services</a></li>
                        <li><a href="{{ route('services.financial-management') }}">Financial Management</a></li>
                        <li><a href="{{ route('services.legal-compliance') }}">Legal & Compliance</a></li>
                        <li><a href="{{ route('services.training') }}">Training & Development</a></li>
                    </ul>
                </div>
            </div>

            <div class="space20"></div>

            <div class="vl-footer-contact3 vl-footer-widget-black1 mb-20 sm:ml-0 md:ml-0">
                <h4>Contact Information</h4>
                <div class="single-contact-item">
                    <div class="icon">
                        <img src="../assets/img/icons/footer-contact-icon1.svg" alt="">
                    </div>
                    <div class="text">
                        <a href="mailto:chandankumarpandabusiness@gmail.com">chandankumarpandabusiness@gmail.com</a>
                    </div>
                </div>

                <div class="single-contact-item">
                    <div class="icon">
                        <img src="../assets/img/icons/footer-contact-icon2.svg" alt="">
                    </div>
                    <div class="text">
                        <a href="#">Mumbai | Bhubaneswar</a>
                    </div>
                </div>

                <div class="single-contact-item">
                    <div class="icon">
                        <img src="../assets/img/icons/footer-contact-icon3.svg" alt="">
                    </div>
                    <div class="text">
                        <a href="tel:+918976552304">+91 89765 52304</a>
                    </div>
                </div>
            </div>

            <div class="vl-offcanvas-social">
                <h4>Follow Us</h4>
                <div class="vl-copyright-social2 text-start">
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#"><i class="fa-brands fa-x-twitter"></i></a>
                </div>
            </div>

        </div>
    </div>
    <div class="vl-offcanvas-overlay"></div>
    <!--===== MOBILE HEADER ENDS =======-->

    <main>
        @yield('content')
    </main>

    <!--===== CTA SECTION START =====-->
    <div class="cta-22-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="cta-22-bg-area"
                        style="background-image: url(assets/img/bg/cta22-bg1.png); background-position: center bottom; background-repeat: no-repeat; background-size: cover;">
                        <div class="row align-items-center">
                            <div class="col-lg-6"></div>
                            <div class="col-lg-6">
                                <div class="cta-22-heading">
                                    <h2>Ready to Transform Your Business?</h2>
                                    <div class="space16"></div>
                                    <p>Get expert business consulting tailored to your unique needs. Our team is ready
                                        to help you achieve sustainable growth and operational excellence.</p>
                                    <div class="space32"></div>
                                    <div class="btn-area1">
                                        <a href="{{ route('getconsult') }}" class="theme-btn40">Get Free Consultation <i
                                                class="fa-solid fa-arrow-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--===== CTA SECTION END =====-->

    <!--===== FOOTER START =====-->
    <footer class="vl-footer-area22" style="background-color: #0a1930; color: #ffffff; margin-top: 50px;">
        <!-- footer area start -->
        <div class="footer-bottom-content" style="padding-top: 60px; padding-bottom: 40px;">
            <div class="container">
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
                        <div class="vl-footer-widget-black6 vl-footer1-logo-area mr-50 mb-50" style="color: #ffffff;">
                            <div class="vl-footer-logo black-logo">
                                <a href="{{ url('/') }}">
                                    <img src="../assets/img/logo/white-logo.png" alt="Chandan Business Management"
                                        style="filter: brightness(0) invert(1);">
                                </a>
                            </div>
                            <div class="vl-footer-text heading6 mt-20">
                                <p class="mt-16" style="color: #b0c4de; line-height: 1.8;">Chandan Business Management
                                    is a premier business consulting firm dedicated to helping organizations achieve
                                    sustainable growth through expert guidance, tailored strategies, and comprehensive
                                    business solutions.</p>
                            </div>
                            <div class="vl-footer-social6 text-start mt-20">
                                <a href="#"
                                    style="display: inline-block; width: 40px; height: 40px; background-color: #1e3a5f; border-radius: 50%; text-align: center; line-height: 40px; margin-right: 8px; color: #ffffff; transition: all 0.3s ease;"
                                    onmouseover="this.style.backgroundColor='#ff6b35'"
                                    onmouseout="this.style.backgroundColor='#1e3a5f'"><i
                                        class="fa-brands fa-facebook-f"></i></a>
                                <a href="#"
                                    style="display: inline-block; width: 40px; height: 40px; background-color: #1e3a5f; border-radius: 50%; text-align: center; line-height: 40px; margin-right: 8px; color: #ffffff; transition: all 0.3s ease;"
                                    onmouseover="this.style.backgroundColor='#ff6b35'"
                                    onmouseout="this.style.backgroundColor='#1e3a5f'"><i
                                        class="fa-brands fa-instagram"></i></a>
                                <a href="#"
                                    style="display: inline-block; width: 40px; height: 40px; background-color: #1e3a5f; border-radius: 50%; text-align: center; line-height: 40px; margin-right: 8px; color: #ffffff; transition: all 0.3s ease;"
                                    onmouseover="this.style.backgroundColor='#ff6b35'"
                                    onmouseout="this.style.backgroundColor='#1e3a5f'"><i
                                        class="fa-brands fa-linkedin-in"></i></a>
                                <a href="#"
                                    style="display: inline-block; width: 40px; height: 40px; background-color: #1e3a5f; border-radius: 50%; text-align: center; line-height: 40px; margin-right: 8px; color: #ffffff; transition: all 0.3s ease;"
                                    onmouseover="this.style.backgroundColor='#ff6b35'"
                                    onmouseout="this.style.backgroundColor='#1e3a5f'"><i
                                        class="fa-brands fa-x-twitter"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 col-6">
                        <div class="vl-footer-widget-black6 mb-50 ml-20 md:ml-30 sm:ml-0" style="color: #ffffff;">
                            <h4
                                style="color: #ffffff; font-size: 20px; font-weight: 600; margin-bottom: 25px; position: relative; padding-bottom: 10px;">
                                Quick Links</h4>
                            <div class="vl-footer-list">
                                <ul style="list-style: none; padding: 0;">
                                    <li style="margin-bottom: 12px;"><a href="{{ url('/') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Home</a>
                                    </li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('about') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">About
                                            Us</a></li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('services') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Our
                                            Services</a></li>
                                    <li style="margin-bottom: 12px;"><a href="blog.html"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Blog</a>
                                    </li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('contact') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Contact
                                            Us</a></li>
                                    <li style="margin-bottom: 12px;"><a href="#"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Testimonials</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="vl-footer-widget-black6 mb-50 ml-70 md:ml-0 sm:ml-0" style="color: #ffffff;">
                            <h4
                                style="color: #ffffff; font-size: 20px; font-weight: 600; margin-bottom: 25px; position: relative; padding-bottom: 10px;">
                                Our Services</h4>
                            <div class="vl-footer-list">
                                <ul style="list-style: none; padding: 0;">
                                    <li style="margin-bottom: 12px;"><a href="{{ route('services.business-analysis') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Business
                                            Analysis</a></li>
                                    <li style="margin-bottom: 12px;"><a
                                            href="{{ route('services.strategic-planning') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Strategic
                                            Planning</a></li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('services.hr-services') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">HR
                                            Services</a></li>
                                    <li style="margin-bottom: 12px;"><a
                                            href="{{ route('services.financial-management') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Financial
                                            Management</a></li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('services.legal-compliance') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Legal
                                            & Compliance</a></li>
                                    <li style="margin-bottom: 12px;"><a href="{{ route('services.training') }}"
                                            style="color: #b0c4de; text-decoration: none; transition: all 0.3s ease; display: inline-block;"
                                            onmouseover="this.style.color='#ff6b35'; this.style.transform='translateX(5px)'"
                                            onmouseout="this.style.color='#b0c4de'; this.style.transform='translateX(0)'">Training
                                            & Development</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-8 col-sm-6">
                        <div class="vl-footer-contact6 vl-footer-widget-black6 mb-50 sm:ml-0 md:ml-0"
                            style="color: #ffffff;">
                            <h4
                                style="color: #ffffff; font-size: 20px; font-weight: 600; margin-bottom: 25px; position: relative; padding-bottom: 10px;">
                                Contact Information</h4>

                            <div class="single-contact-item"
                                style="display: flex; margin-bottom: 20px; align-items: flex-start;">
                                <div class="icon"
                                    style="min-width: 40px; height: 40px; background-color: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <img src="../assets/img/icons/footer-contact-icon1.svg" alt="Email"
                                        style="width: 20px; height: 20px; filter: brightness(0) invert(1);">
                                </div>
                                <div class="text">
                                    <a href="mailto:chandankumarpandabusiness@gmail.com"
                                        style="color: #b0c4de; text-decoration: none; word-break: break-all; font-size: 15px; line-height: 1.6;">chandankumarpandabusiness@gmail.com</a>
                                </div>
                            </div>

                            <div class="single-contact-item"
                                style="display: flex; margin-bottom: 20px; align-items: flex-start;">
                                <div class="icon"
                                    style="min-width: 40px; height: 40px; background-color: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <img src="../assets/img/icons/footer-contact-icon2.svg" alt="Location"
                                        style="width: 20px; height: 20px; filter: brightness(0) invert(1);">
                                </div>
                                <div class="text">
                                    <p style="color: #b0c4de; margin: 0; font-size: 15px; line-height: 1.6;"><strong
                                            style="color: #ffffff;">Head Office:</strong> Royal Palms Estate, Ofc No 138
                                        Master Mind 1 Building, Mayur Nagar, Goregaon East, Mumbai, Maharashtra 400065
                                    </p>
                                </div>
                            </div>

                            <div class="single-contact-item"
                                style="display: flex; margin-bottom: 20px; align-items: flex-start;">
                                <div class="icon"
                                    style="min-width: 40px; height: 40px; background-color: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <img src="../assets/img/icons/footer-contact-icon2.svg" alt="Location"
                                        style="width: 20px; height: 20px; filter: brightness(0) invert(1);">
                                </div>
                                <div class="text">
                                    <p style="color: #b0c4de; margin: 0; font-size: 15px; line-height: 1.6;"><strong
                                            style="color: #ffffff;">Branch Office:</strong> Nexus Esplanade, Rasulgarh,
                                        Bhubaneswar, Odisha 751010</p>
                                </div>
                            </div>

                            <div class="single-contact-item"
                                style="display: flex; margin-bottom: 20px; align-items: flex-start;">
                                <div class="icon"
                                    style="min-width: 40px; height: 40px; background-color: #ff6b35; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <img src="../assets/img/icons/footer-contact-icon3.svg" alt="Phone"
                                        style="width: 20px; height: 20px; filter: brightness(0) invert(1);">
                                </div>
                                <div class="text">
                                    <a href="tel:+918976552304"
                                        style="color: #b0c4de; text-decoration: none; font-size: 18px; font-weight: 600;">+91
                                        89765 52304</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- footer area end -->

        <!-- copy-right area start -->
        <div style="background-color: #051023; padding: 20px 0;">
            <div class="container">
                <div class="row vl-copyright6 align-items-center">
                    <div class="col-lg-6">
                        <div class="copyright-text left-side">
                            <p style="color: #b0c4de; margin: 0;">© Copyright {{ date('Y') }} Chandan Business
                                Management. All rights reserved</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="copyright-text right-side text-end sm:text-start md:text-start">
                            <a href="#"
                                style="color: #b0c4de; text-decoration: none; margin-right: 20px; transition: color 0.3s ease;"
                                onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#b0c4de'">Terms &
                                Conditions</a>
                            <a href="#" style="color: #b0c4de; text-decoration: none; transition: color 0.3s ease;"
                                onmouseover="this.style.color='#ff6b35'" onmouseout="this.style.color='#b0c4de'">Privacy
                                Policy</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- copy-right area end -->
    </footer>
<!--===== WHATSAPP BUTTON START =====-->
<a href="https://wa.me/918976552304?text=Hello%2C%20I%20would%20like%20to%20know%20more%20about%20your%20business%20consulting%20services."
   class="whatsapp-float"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat on WhatsApp">
    <div class="whatsapp-icon">
        <i class="fa-brands fa-whatsapp"></i>
    </div>
    <div class="whatsapp-tooltip">
        <span>Chat with us!</span>
    </div>
    <div class="whatsapp-pulse"></div>
</a>

<style>
/* ── WhatsApp Float Button ── */
.whatsapp-float {
    position: fixed;
    bottom: 100px;
    right: 30px;
    z-index: 9999;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 0;
}

.whatsapp-icon {
    width: 58px;
    height: 58px;
    background: #25d366;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 30px;
    color: #fff;
    box-shadow: 0 6px 20px rgba(37, 211, 102, 0.45);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    position: relative;
    z-index: 2;
    flex-shrink: 0;
}

.whatsapp-float:hover .whatsapp-icon {
    transform: scale(1.12);
    box-shadow: 0 10px 28px rgba(37, 211, 102, 0.55);
}

/* Tooltip */
.whatsapp-tooltip {
    background: #fff;
    color: #111;
    font-size: 13px;
    font-weight: 600;
    padding: 8px 14px;
    border-radius: 8px 0 0 8px;
    box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    white-space: nowrap;
    opacity: 0;
    transform: translateX(10px);
    transition: all 0.3s ease;
    pointer-events: none;
    order: -1;
    margin-right: -6px;
}

.whatsapp-tooltip::after {
    content: '';
    position: absolute;
    right: -6px;
    top: 50%;
    transform: translateY(-50%);
    border-width: 6px 0 6px 6px;
    border-style: solid;
    border-color: transparent transparent transparent #fff;
}

.whatsapp-float:hover .whatsapp-tooltip {
    opacity: 1;
    transform: translateX(0);
}

/* Pulse ring animation */
.whatsapp-pulse {
    position: absolute;
    right: 0;
    bottom: 0;
    width: 58px;
    height: 58px;
    border-radius: 50%;
    background: rgba(37, 211, 102, 0.4);
    animation: whatsapp-pulse 2s ease-out infinite;
    z-index: 1;
}

@keyframes whatsapp-pulse {
    0%   { transform: scale(1);   opacity: 0.8; }
    70%  { transform: scale(1.6); opacity: 0;   }
    100% { transform: scale(1.6); opacity: 0;   }
}

/* Mobile adjustments */
@media (max-width: 576px) {
    .whatsapp-float {
        bottom: 90px;
        right: 30px;
    }
    .whatsapp-icon {
        width: 52px;
        height: 52px;
        font-size: 26px;
    }
    .whatsapp-pulse {
        width: 52px;
        height: 52px;
    }
    .whatsapp-tooltip {
        display: none;
    }
}
</style>
<!--===== WHATSAPP BUTTON END =====-->
    <!-- Add this CSS to make the footer responsive and add hover effects -->
    <style>
    .vl-footer-area22 {
        position: relative;
        overflow: hidden;
    }

    .vl-footer-area22::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #ff6b35, #ffa500, #ff6b35);
        animation: gradientShift 3s ease infinite;
    }

    @keyframes gradientShift {
        0% {
            background-position: 0% 50%;
        }

        50% {
            background-position: 100% 50%;
        }

        100% {
            background-position: 0% 50%;
        }
    }

    .vl-footer-widget-black6 h4::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 50px;
        height: 2px;
        background-color: #ff6b35;
    }

    @media (max-width: 768px) {
        .vl-footer-widget-black6 {
            margin-left: 0 !important;
            margin-bottom: 30px !important;
        }

        .single-contact-item {
            flex-wrap: wrap;
        }

        .copyright-text {
            text-align: center !important;
        }

        .copyright-text.right-side {
            margin-top: 10px;
        }
    }
    </style>
    <!--===== FOOTER END =====-->

    <!--===== JS SCRIPTS =====-->
    <script src="../assets/js/bootstrap.min.js"></script>
    <script src="../assets/js/fontawesome.js"></script>
    <script src="../assets/js/mobile-menu.js"></script>
    <script src="../assets/js/jquery.magnific-popup.js"></script>
    <script src="../assets/js/owl.carousel.min.js"></script>
    <script src="../assets/js/jquery.countup.js"></script>
    <script src="../assets/js/slick-slider.js"></script>
    <script src="../assets/js/circle-progress.js"></script>
    <script src="../assets/js/jquery.nice-select.js"></script>
    <script src="../assets/js/gsap.min.js"></script>
    <script src="../assets/js/ScrollTrigger.min.js"></script>
    <script src="../assets/js/swiper-bundle.js"></script>
    <script src="../assets/js/Splitetext.js"></script>
    <script src="../assets/js/text-animation.js"></script>
    <script src="../assets/js/aos.js"></script>
    <script src="../assets/js/SmoothScroll.js"></script>
    <script src="../assets/js/jaquery-ripples.js"></script>
    <script src="../assets/js/jquery.lineProgressbar.js"></script>
    <script src="../assets/js/animation.js"></script>
    <script src="../assets/js/main.js"></script>

    @yield('js')
</body>

</html>