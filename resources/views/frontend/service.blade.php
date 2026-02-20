@extends('layout.frontend')

@section('title', 'Our Services - Chandan Business Management')

@section('meta')
    <meta name="description" content="Explore our comprehensive business services including Business Analysis, Strategic Planning, HR Services, Financial Management, Legal Compliance, Training, Business Consulting, Management Consulting, Organisational Strategy, and Business Planning.">
    <meta name="keywords" content="business services, business analysis, strategic planning, HR services, financial management, legal compliance, training, business consulting, management consulting, organisational strategy, business planning">
@endsection

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url(assets/img/bg/inner-hero-bg.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Our Services</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Our Services</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== INNER HERO AREA END =====-->

<!--===== SERVICE AREA START =====-->
<div class="service2 sp">
    <div class="container">
        <div class="row">
            <!-- Service 1: Business Analysis -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/business_analysis.png" alt="Business Analysis">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.business-analysis') }}">Business Analysis</a></h4>
                            <p class="mt-16">Data-driven insights and market analysis to help you make informed business decisions and identify growth opportunities.</p>
                            <a href="{{ route('services.business-analysis') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Service 2: Strategic Planning -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/strategic_plannin.png" alt="Strategic Planning">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.strategic-planning') }}">Strategic Planning</a></h4>
                            <p class="mt-16">Comprehensive strategic planning to align your business goals with actionable roadmaps for long-term success.</p>
                            <a href="{{ route('services.strategic-planning') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 3: HR Services -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/hr.png" alt="HR Services">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.hr-services') }}">HR Services</a></h4>
                            <p class="mt-16">Comprehensive human resource solutions including recruitment, policy development, payroll management, and employee engagement.</p>
                            <a href="{{ route('services.hr-services') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 4: Financial Management -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/financial_mamagement.png" alt="Financial Management">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.financial-management') }}">Financial Management</a></h4>
                            <p class="mt-16">Expert financial planning, cash flow management, risk assessment, and reporting to optimize your business finances.</p>
                            <a href="{{ route('services.financial-management') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 5: Legal & Compliance -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/legally.png" alt="Legal & Compliance">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.legal-compliance') }}">Legal & Compliance</a></h4>
                            <p class="mt-16">Regulatory compliance management, corporate governance, contract review, and employment law compliance.</p>
                            <a href="{{ route('services.legal-compliance') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 6: Training & Development -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/training.png" alt="Training & Development">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.training') }}">Training & Development</a></h4>
                            <p class="mt-16">Business training, management development, and practical skills training to empower your workforce.</p>
                            <a href="{{ route('services.training') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 7: Business Consulting -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/buscon.png" alt="Business Consulting">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.business-consulting') }}">Business Consulting</a></h4>
                            <p class="mt-16">Expert guidance for business growth, startup consulting, process improvement, and digital transformation.</p>
                            <a href="{{ route('services.business-consulting') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 8: Management Consulting -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/mancon.png" alt="Management Consulting">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.management-consulting') }}">Management Consulting</a></h4>
                            <p class="mt-16">Organizational design, change management, leadership development, and performance management systems.</p>
                            <a href="{{ route('services.management-consulting') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 9: Organisational Strategy & Efficiency -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/orsta.png" alt="Organisational Strategy & Efficiency">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.organisational-strategy') }}">Organisational Strategy & Efficiency</a></h4>
                            <p class="mt-16">Structure optimization, process improvement, resource allocation, and performance measurement for peak efficiency.</p>
                            <a href="{{ route('services.organisational-strategy') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Service 10: Business Planning -->
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30">
                    <div class="image image-anime reveal">
                        <img src="assets/img/service/busplan.png" alt="Business Planning">
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="service2-box mt-30 content-box">
                    <div class="with-content">
                        <div class="heading2">
                            <h4><a href="{{ route('services.business-planning') }}">Business Planning</a></h4>
                            <p class="mt-16">Startup business plans, investor-ready documents, financial projections, and feasibility studies for your venture.</p>
                            <a href="{{ route('services.business-planning') }}" class="learn text-16 leading-16 font-semibold title1">Read More <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== SERVICE AREA END =====-->

<!--===== COUNTER AREA START =====-->
<div class="inner-page-counter-sec bg-cover" style="background-image: url(assets/img/bg/about-page-count-bg.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="white-heading text-center">
                    <span class="sub-title"><img src="assets/img/icons/span1.svg" alt=""> CHANDAN BUSINESS MANAGEMENT FACTS</span>
                </div>
            </div>
        </div>
        <div class="row mt-10">
            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>500+</h3>
                    <p>Happy Clients</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>900+</h3>
                    <p>Projects Completed</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>10+</h3>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>50+</h3>
                    <p>Expert Consultants</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>100%</h3>
                    <p>Client Satisfaction</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== COUNTER AREA END =====-->

<!--===== TEAM AREA START =====-->
<!-- <div class="team2 sp sec-bg2">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="heading2">
                    <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900"><img src="assets/img/icons/span3.svg" alt="">OUR TEAM MEMBERS</span>
                   <h2 class="text-anime-style-3">Meet Our Expert Consultants</h2>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="button text-end sm:text-start md:text-start md:mt-30 sm:mt-30" data-aos="fade-left" data-aos-duration="1000">
                    <a class="theme-btn3" href="{{ route('about') }}">View All Team <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                </div>
            </div>
        </div>
        <div class="row mt-30">
            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
                <div class="team2-item mt-30">
                    <div class="team-image-area">
                        <div class="image">
                            <img src="assets/img/team/team2-image1.png" alt="Rajesh Kumar">
                        </div>
                        <div class="shape round-circle">
                            <img src="assets/img/shapes/team2-items-shape.png" alt="">
                        </div>
                        <div class="social-icons">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="team-content-area">
                        <div class="heading2">
                            <h4><a href="#">Rajesh Kumar</a></h4>
                            <p class="mt-2">Senior Business Consultant</p>
                        </div>
                        <div class="plue-icon">
                            <a href="#"><i class="fa-solid fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
                <div class="team2-item mt-30">
                    <div class="team-image-area">
                        <div class="image">
                            <img src="assets/img/team/team2-image2.png" alt="Priya Sharma">
                        </div>
                        <div class="shape round-circle">
                            <img src="assets/img/shapes/team2-items-shape.png" alt="">
                        </div>
                        <div class="social-icons">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="team-content-area">
                        <div class="heading2">
                            <h4><a href="#">Priya Sharma</a></h4>
                            <p class="mt-2">Financial Management Expert</p>
                        </div>
                        <div class="plue-icon">
                            <a href="#"><i class="fa-solid fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="400">
                <div class="team2-item mt-30">
                    <div class="team-image-area">
                        <div class="image">
                            <img src="assets/img/team/team2-image3.png" alt="Amit Patel">
                        </div>
                        <div class="shape round-circle">
                            <img src="assets/img/shapes/team2-items-shape.png" alt="">
                        </div>
                        <div class="social-icons">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="team-content-area">
                        <div class="heading2">
                            <h4><a href="#">Amit Patel</a></h4>
                            <p class="mt-2">HR & Training Specialist</p>
                        </div>
                        <div class="plue-icon">
                            <a href="#"><i class="fa-solid fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
                <div class="team2-item mt-30">
                    <div class="team-image-area">
                        <div class="image">
                            <img src="assets/img/team/team2-image4.png" alt="Neha Gupta">
                        </div>
                        <div class="shape round-circle">
                            <img src="assets/img/shapes/team2-items-shape.png" alt="">
                        </div>
                        <div class="social-icons">
                            <ul>
                                <li><a href="#"><i class="fa-brands fa-linkedin-in"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-x-twitter"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-youtube"></i></a></li>
                                <li><a href="#"><i class="fa-brands fa-instagram"></i></a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="team-content-area">
                        <div class="heading2">
                            <h4><a href="#">Neha Gupta</a></h4>
                            <p class="mt-2">Legal & Compliance Advisor</p>
                        </div>
                        <div class="plue-icon">
                            <a href="#"><i class="fa-solid fa-plus"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> -->
<!--===== TEAM AREA END =====-->

<!--===== CONTACT AREA START =====-->
 
<div class="contact2 sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="heading2">
                    <div class="contact2-form">
                        <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900">
                            <img src="assets/img/icons/span3.svg" alt="">CONTACT US
                        </span>
                        <h2 class="text-anime-style-3">Let's Work Together</h2>
                        <p class="mt-16" data-aos="fade-right" data-aos-duration="900">
                            Ready to take your business to the next level? Let's work together to create impactful strategies that drive growth, efficiency, and success for your organization.
                        </p>

                        {{-- Success Message --}}
                        @if(session('success'))
                            <div class="alert alert-success mt-16">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Validation Errors --}}
                        @if($errors->any())
                            <div class="alert alert-danger mt-16">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('service-request.store') }}" method="POST" data-aos="fade-right" data-aos-duration="1000">
                            @csrf
                            <div class="row mt-16">
                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="text" name="first_name" placeholder="First Name"
                                               value="{{ old('first_name') }}"
                                               class="{{ $errors->has('first_name') ? 'is-invalid' : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="text" name="last_name" placeholder="Last Name"
                                               value="{{ old('last_name') }}"
                                               class="{{ $errors->has('last_name') ? 'is-invalid' : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="email" name="email" placeholder="Email Address"
                                               value="{{ old('email') }}"
                                               class="{{ $errors->has('email') ? 'is-invalid' : '' }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="number" name="phone" placeholder="Phone Number"
                                               value="{{ old('phone') }}">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="single-input">
                                        <select name="service" class="wide {{ $errors->has('service') ? 'is-invalid' : '' }}">
                                            <option value="">Select Service</option>
                                            <option value="Business Analysis"       {{ old('service') == 'Business Analysis' ? 'selected' : '' }}>Business Analysis</option>
                                            <option value="Strategic Planning"      {{ old('service') == 'Strategic Planning' ? 'selected' : '' }}>Strategic Planning</option>
                                            <option value="HR Services"             {{ old('service') == 'HR Services' ? 'selected' : '' }}>HR Services</option>
                                            <option value="Financial Management"    {{ old('service') == 'Financial Management' ? 'selected' : '' }}>Financial Management</option>
                                            <option value="Legal & Compliance"      {{ old('service') == 'Legal & Compliance' ? 'selected' : '' }}>Legal & Compliance</option>
                                            <option value="Training & Development"  {{ old('service') == 'Training & Development' ? 'selected' : '' }}>Training & Development</option>
                                            <option value="Business Consulting"     {{ old('service') == 'Business Consulting' ? 'selected' : '' }}>Business Consulting</option>
                                            <option value="Management Consulting"   {{ old('service') == 'Management Consulting' ? 'selected' : '' }}>Management Consulting</option>
                                            <option value="Organisational Strategy" {{ old('service') == 'Organisational Strategy' ? 'selected' : '' }}>Organisational Strategy</option>
                                            <option value="Business Planning"       {{ old('service') == 'Business Planning' ? 'selected' : '' }}>Business Planning</option>
                                            <option value="others"       {{ old('service') == 'others Planning' ? 'selected' : '' }}>Others</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="single-input">
                                        <textarea name="message" rows="5" placeholder="How can we help you?">{{ old('message') }}</textarea>
                                    </div>
                                    <div class="button mt-30">
                                        <button class="theme-btn3" type="submit">
                                            Send Message
                                            <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="contact2-image image-anime reveal ml-40 md:ml-0 sm:ml-0 md:mt-30 sm:mt-30">
                    <img class="w-full" src="assets/img/others/contact2-image.png" alt="Contact">
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== CONTACT AREA END =====-->

@endsection