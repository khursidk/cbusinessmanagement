@extends('layout.frontend')

@section('title', 'Chandan Business Management - Home')

@section('meta')
<meta name="description"
    content="Chandan Business Management provides expert business consulting services including Business Analysis, Strategic Planning, HR Services, Financial Management, Legal Compliance, Training, and more. Unlock your business potential with our tailored solutions.">
<meta name="keywords"
    content="business consulting, business analysis, strategic planning, HR services, financial management, legal compliance, training and development, management consulting, business planning, Chandan Business Management">
@endsection

@section('content')

<!--=== HERO AREA START === -->
<div class="hero22-arrows">
    <div class="hero22-slider-area">
        <div class="hero22-section"
            style="background-image: url(assets/img/hero/hero22-img1.png); background-position: center; background-repeat: no-repeat; background-size: cover;">
            <img src="assets/img/shapes/hero22-shape1.png" alt="" class="hero22-shape1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="heading26">
                            <h5><img src="assets/img/icons/span22.svg" alt=""> Delivering Results That Matter</h5>
                            <div class="space16"></div>
                            <h1>Expert Business Consulting For Sustainable Growth</h1>
                            <div class="space16"></div>
                            <p>We specialize in providing tailored business consulting services that drive success,
                                optimize operations, and transform organizations of all sizes.</p>
                            <div class="space32"></div>
                            <div class="hero22-btnarea1">
                                <a href="{{ route('contact') }}" class="theme-btn40">Schedule A Consultation <i
                                        class="fa-solid fa-arrow-right"></i></a>
                                 
                            </div>
                        </div>
                        <div class="space24"></div>
                        <div class="counter-boxarea">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="counter22-boxarea">
                                        <h3>500+</h3>
                                        <div class="space16"></div>
                                        <p>Successful Projects</p>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="counter22-boxarea">
                                        <h3>50+</h3>
                                        <div class="space16"></div>
                                        <p>Expert Consultants</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero22-section"
            style="background-image: url(assets/img/hero/hero22-img2.png); background-position: center; background-repeat: no-repeat; background-size: cover;">
            <img src="assets/img/shapes/hero22-shape1.png" alt="" class="hero22-shape1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div class="heading26">
                            <h5><img src="assets/img/icons/span22.svg" alt=""> Strategic Partners For Your Success</h5>
                            <div class="space16"></div>
                            <h1>Comprehensive Business Solutions Tailored For You</h1>
                            <div class="space16"></div>
                            <p>From financial management to HR services, we provide end-to-end business solutions that
                                help you overcome challenges and achieve your goals.</p>
                            <div class="space32"></div>
                            <div class="hero22-btnarea1">
                                <a href="{{ route('contact') }}" class="theme-btn40">Get Started Today <i
                                        class="fa-solid fa-arrow-right"></i></a>
                                
                            </div>
                        </div>
                        <div class="space24"></div>
                        <div class="counter-boxarea">
                            <div class="row">
                                <div class="col-lg-5">
                                    <div class="counter22-boxarea">
                                        <h3>98%</h3>
                                        <div class="space16"></div>
                                        <p>Client Satisfaction</p>
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="counter22-boxarea">
                                        <h3>15+</h3>
                                        <div class="space16"></div>
                                        <p>Years Experience</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="testimonial-arrows">
        <div class="testimonial-prev22-arrow">
            <button><i class="fa-solid fa-angle-left"></i></button>
        </div>
        <div class="testimonial-next22-arrow">
            <button><i class="fa-solid fa-angle-right"></i></button>
        </div>
    </div>
</div>
<!--=== HERO AREA END === -->

<!--=== ABOUT AREA START === -->
<div class="about22-section sp">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2">
                <div class="about22-couter-box">
                    <h3>500+</h3>
                    <div class="space16"></div>
                    <p>Projects Completed</p>
                </div>

                <div class="about22-couter-box">
                    <h3>98%</h3>
                    <div class="space16"></div>
                    <p>Client Satisfaction</p>
                </div>

                <div class="about22-couter-box">
                    <h3>25+</h3>
                    <div class="space16"></div>
                    <p>Industries Served</p>
                </div>

                <div class="about22-couter-box">
                    <h3>15+</h3>
                    <div class="space16"></div>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="about22-images-area">
                    <div class="about22-content">
                        <h4>500+</h4>
                        <div class="space8"></div>
                        <p>Happy Clients</p>
                    </div>
                    <div class="row">
                        <div class="col-lg-6 col-md-6">
                            <div class="img1">
                                <img src="assets/img/about/about22-img1.png" alt="Business Consulting">
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6">
                            <div class="space100"></div>
                            <div class="img1">
                                <img src="assets/img/about/about22-img2.png" alt="Strategic Planning">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="heading27">
                    <h5><img src="assets/img/icons/span23.svg" alt=""> About Us</h5>
                    <div class="space16"></div>
                    <h2>Strategic Partners: The Heart of Our Success</h2>
                    <div class="space16"></div>
                    <p>Chandan Business Management is a premier business consulting firm dedicated to helping
                        organizations achieve sustainable growth through expert guidance, tailored strategies, and
                        comprehensive business solutions.</p>
                    <div class="space32"></div>
                    <div class="btn-area1">
                        <a href="{{ route('about') }}" class="theme-btn40">Get To Know Us <i
                                class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--=== ABOUT AREA END === -->

<!--===== SERVICE AREA STARTS =======-->

<!--===== SERVICE AREA ENDS =======-->

<!--===== CASE STUDIES AREA STARTS =======-->
<div class="case22-section-area sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="heading27">
                    <h5><img src="assets/img/icons/span23.svg" alt=""> Case Studies</h5>
                    <div class="space16"></div>
                    <h2 class="text-anime-style-3">Transformative Solutions We've Delivered</h2>
                </div>
            </div>
        </div>
        <div class="row mt-60">
            <div class="col-lg-12">
                <div class="case22-slider-area owl-carousel">
                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img1.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#Business Analysis</p>
                            <div class="space12"></div>
                            <a href="/services">Digital Transformation for <br class="d-lg-block d-none"> Operational
                                Efficiency</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img2.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#Strategic Planning</p>
                            <div class="space12"></div>
                            <a href="/services">Strategic Growth Plan for <br class="d-lg-block d-none"> Manufacturing
                                Company</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img3.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#Financial Management</p>
                            <div class="space12"></div>
                            <a href="/services">Financial Restructuring <br class="d-lg-block d-none"> for Retail
                                Chain</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img1.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#HR Services</p>
                            <div class="space12"></div>
                            <a href="/services">HR Transformation for <br class="d-lg-block d-none"> Technology Firm</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img2.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#Legal Compliance</p>
                            <div class="space12"></div>
                            <a href="/services">Compliance Framework <br class="d-lg-block d-none"> for Healthcare
                                Provider</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="case22-boxarea">
                        <div class="img1 image-anime">
                            <img src="assets/img/work/case20-img3.png" alt="">
                        </div>
                        <div class="content22-area">
                            <p>#Business Consulting</p>
                            <div class="space12"></div>
                            <a href="/services">Market Entry Strategy <br class="d-lg-block d-none"> for International
                                Brand</a>
                            <div class="arrow20">
                                <a href="/services"><i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== CASE STUDIES AREA ENDS =======-->

<!--===== FAQ AREA STARTS =======-->
<div class="faq22-section-area sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 m-auto">
                <div class="heading27 text-center">
                    <h5><img src="assets/img/icons/span23.svg" alt=""> Help & FAQ's</h5>
                    <div class="space16"></div>
                    <h2 class="text-anime-style-3">Your Questions, Answered</h2>
                </div>
            </div>
        </div>
        <div class="row mt-60">
            <div class="col-lg-8 m-auto">
                <div class="accordion22-area">
                    <div class="accordion" id="accordionExample">
                        <div class="accordion-item" data-aos="fade-left" data-aos-duration="700">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                    What types of businesses do you work with?
                                </button>
                            </h2>
                            <div id="collapseOne" class="accordion-collapse collapse show"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>We work with businesses of all sizes, from startups and small businesses to
                                        established enterprises across various industries including manufacturing,
                                        retail, healthcare, technology, and professional services.</p>
                                </div>
                            </div>
                        </div>
                        <div class="space20"></div>
                        <div class="accordion-item" data-aos="fade-left" data-aos-duration="800">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                    How do you tailor your services to meet our specific needs?
                                </button>
                            </h2>
                            <div id="collapseTwo" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>We begin with a comprehensive discovery process to understand your unique
                                        challenges, goals, and industry dynamics. Based on this assessment, we develop
                                        customized strategies and solutions tailored specifically to your business.</p>
                                </div>
                            </div>
                        </div>
                        <div class="space20"></div>
                        <div class="accordion-item" data-aos="fade-left" data-aos-duration="900">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                    What is your consulting process?
                                </button>
                            </h2>
                            <div id="collapseThree" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Our process typically involves five key phases: Discovery & Assessment, Analysis
                                        & Strategy Development, Implementation Planning, Execution Support, and
                                        Performance Monitoring & Optimization. We work closely with you throughout each
                                        phase.</p>
                                </div>
                            </div>
                        </div>
                        <div class="space20"></div>
                        <div class="accordion-item" data-aos="fade-left" data-aos-duration="1000">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                    How do I contact you for more information or to start a project?
                                </button>
                            </h2>
                            <div id="collapseFour" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>You can contact us through our website contact form, email us at
                                        chandankumarpandabusiness@gmail.com, or call us at +91 1234567890. We typically
                                        respond within 24 hours during business days.</p>
                                </div>
                            </div>
                        </div>
                        <div class="space20"></div>
                        <div class="accordion-item" data-aos="fade-left" data-aos-duration="1100">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                                    Do you offer ongoing support after the project is completed?
                                </button>
                            </h2>
                            <div id="collapseFive" class="accordion-collapse collapse"
                                data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p>Yes, we believe in building long-term partnerships with our clients. We offer
                                        ongoing support, maintenance, and periodic review services to ensure continued
                                        success and adapt to changing business needs.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== FAQ AREA ENDS =======-->

<!--===== CONTACT AREA STARTS =======-->
<div class="contact22-section-area sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 m-auto">
                <div class="heading27 text-center">
                    <h5><img src="assets/img/icons/span23.svg" alt=""> Contact Us Now</h5>
                    <div class="space24"></div>
                    <h2 class="text-anime-style-3">How Can We Assist You?</h2>
                </div>
            </div>
        </div>
        <div class="row mt-60">

            <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                <div class="mapouter">
                    <div class="gmap_canvas">
                        <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1884.4582854977118!2d72.88318059839474!3d19.155128899999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b700705b7635%3A0xa1180185c0129a79!2sMastermind%201%2CRoyal%20palm!5e0!3m2!1sen!2sin!4v1771481665856!5m2!1sen!2sin"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">
                <div class="contact22-boxarea">
                    <h3>Send Us A Message</h3>
                    <div class="space16"></div>
                    <p>Our response time is within 30 minutes during business hours</p>
                    <div class="space8"></div>

                    <form action="{{ route('service-request.store') }}" method="POST">
                        @csrf

                        {{-- Success Message --}}
                        @if(session('success'))
                        <div class="alert alert-success mb-3">
                            {{ session('success') }}
                        </div>
                        @endif

                        {{-- Validation Errors --}}
                        @if($errors->any())
                        <div class="alert alert-danger mb-3">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        @endif

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="input-area">
                                    <input type="text" name="first_name" placeholder="First Name"
                                        value="{{ old('first_name') }}"
                                        class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="input-area">
                                    <input type="text" name="last_name" placeholder="Last Name"
                                        value="{{ old('last_name') }}"
                                        class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="input-area">
                                    <input type="number" name="phone" placeholder="Phone Number"
                                        value="{{ old('phone') }}">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="input-area">
                                    <input type="email" name="email" placeholder="Email Address"
                                        value="{{ old('email') }}"
                                        class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="input-area">
                                    <select name="service"
                                        class="country-area nice-select6 {{ $errors->has('service') ? 'is-invalid' : '' }}">
                                        <option value="">Service Type</option>
                                        <option value="Business Analysis"
                                            {{ old('service') == 'Business Analysis' ? 'selected' : '' }}>Business
                                            Analysis</option>
                                        <option value="Strategic Planning"
                                            {{ old('service') == 'Strategic Planning' ? 'selected' : '' }}>Strategic
                                            Planning</option>
                                        <option value="HR Services"
                                            {{ old('service') == 'HR Services' ? 'selected' : '' }}>HR Services</option>
                                        <option value="Financial Management"
                                            {{ old('service') == 'Financial Management' ? 'selected' : '' }}>Financial
                                            Management</option>
                                        <option value="Legal & Compliance"
                                            {{ old('service') == 'Legal & Compliance' ? 'selected' : '' }}>Legal &
                                            Compliance</option>
                                        <option value="Training & Development"
                                            {{ old('service') == 'Training & Development' ? 'selected' : '' }}>Training
                                            & Development</option>
                                        <option value="Business Consulting"
                                            {{ old('service') == 'Business Consulting' ? 'selected' : '' }}>Business
                                            Consulting</option>
                                        <option value="Management Consulting"
                                            {{ old('service') == 'Management Consulting' ? 'selected' : '' }}>Management
                                            Consulting</option>
                                        <option value="Organisational Strategy"
                                            {{ old('service') == 'Organisational Strategy' ? 'selected' : '' }}>
                                            Organisational Strategy</option>
                                        <option value="Business Planning"
                                            {{ old('service') == 'Business Planning' ? 'selected' : '' }}>Business
                                            Planning</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <div class="input-area">
                                    <textarea name="message" placeholder="Message">{{ old('message') }}</textarea>
                                </div>
                            </div>

                            <div class="space32"></div>

                            <div class="col-lg-12">
                                <div class="input-area text-end">
                                    <button type="submit" class="theme-btn40">
                                        Submit Now <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>



                </div>
            </div>
        </div>
    </div>
</div>
<!--===== CONTACT AREA ENDS =======-->

<!--=== BLOG AREA START === -->
<div class="blog22-section sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-5 m-auto">
                <div class="heading27 text-center">
                    <h5><img src="{{ asset('assets/img/icons/span23.svg') }}" alt=""> Our Blog</h5>
                    <div class="space16"></div>
                    <h2>Strategic Insights: Your Guide to Business Success</h2>
                </div>
            </div>
        </div>

        <div class="row mt-30">
            @forelse($latestBlogs as $blog)
            <div class="col-lg-6 col-md-6" data-aos="fade-left" data-aos-duration="800">
                <div class="blog22-boxarea">
                    <ul>
                        <li>
                            <a href="#">
                                <i class="fa-regular fa-calendar-days"></i>
                                {{ $blog->published_at->format('d F Y') }}
                            </a>
                        </li>
                        <li class="m-0">
                            <a href="#">
                                <i class="fa-regular fa-user"></i>
                                {{ $blog->author->name ?? 'Admin' }}
                            </a>
                        </li>
                    </ul>
                    <div class="space16"></div>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="head">
                        {{ Str::limit($blog->title, 75) }}
                    </a>
                    <div class="space16"></div>
                    <p>{{ Str::limit($blog->excerpt ?: strip_tags($blog->content), 140) }}</p>
                    <div class="space16"></div>
                    <a href="{{ route('blog.show', $blog->slug) }}" class="readmore">
                        Learn More <i class="fa-solid fa-arrow-right"></i>
                    </a>
                    <div class="space24"></div>
                    <div class="img1">
                        <img src="{{ $blog->thumbnail_url }}" alt="{{ $blog->title }}"
                             style="width:100%; height:260px; object-fit:cover; border-radius:12px;">
                    </div>
                </div>
            </div>
            @empty
            {{-- Fallback placeholder if no blogs published yet --}}
            <div class="col-12 text-center py-40">
                <p class="text-secondary">No blog posts published yet. Check back soon!</p>
            </div>
            @endforelse
        </div>

        {{-- View All Button --}}
        @if($latestBlogs->count() > 0)
        <div class="row mt-40">
            <div class="col-12 text-center">
                <a href="{{ route('blog.index') }}" class="theme-btn3">
                    View All Posts
                    <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span>
                    <span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
        @endif

    </div>
</div>
<!--=== BLOG AREA END === -->

@endsection