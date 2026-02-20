@extends('layout.frontend')

@section('title', 'Training & Development - Chandan Business Management')

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Training & Development</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Services</li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Training & Development</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== INNER HERO AREA END =====-->


<div class="blog-details-area sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <article>
                    <div class="details-content">
                        <div class="image">
                            <img class="w-full" src="assets/img/service/training.png" alt="Training & Development">
                        </div>
                    </div>
                </article>
            </div>
            <!-- ===== SIDEBAR START ===== -->
            <div class="col-lg-4">
                <div class="sidebar-area mt-50">

                    <div class="_sidebar-widget _list mt-40">
                        <h3>Our Services</h3>
                        <div class="sidebar-list">
                            <ul>
                                <li><a href="{{ route('services.business-analysis') }}">Business Analysis <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.strategic-planning') }}">Strategic Planning <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.hr-services') }}">HR Services <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.financial-management') }}">Financial Management <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.legal-compliance') }}">Legal & Compliance <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.training') }}" class="active">Training & Development <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-consulting') }}">Business Consulting <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.management-consulting') }}">Management Consulting
                                        <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.organisational-strategy') }}">Organisational Strategy &
                                        Efficiency <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-planning') }}">Business Planning <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                            </ul>
                        </div>
                    </div>

                </div>
            </div>
            <!-- ===== SIDEBAR END ===== -->


            <!-- ===== MAIN CONTENT START ===== -->
            <div class="col-lg-8">
                <div class="blog-details-content mt-50">

                    <div class="heading2 mt-30">
                        <h3>Comprehensive Training Solutions for Business Excellence</h3>
                        <p class="mt-16">
                            At <strong>Chandan Business Management</strong>, we provide comprehensive Training & Development services designed to enhance skills, boost productivity, and drive business success. Our expert trainers deliver practical, hands-on training programs that empower individuals and organizations to achieve their full potential.
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Training & Development Programs Include</h3>
                    </div>

                    <div class="row pt-10">

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Business Training Programs</h4>
                                <p class="mt-12">
                                    Comprehensive training on business fundamentals, operations management, business planning, and entrepreneurial skills to help you build and grow your venture successfully.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Management Training</h4>
                                <p class="mt-12">
                                    Advanced training for managers and team leaders covering leadership skills, team management, conflict resolution, and effective decision-making strategies.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Run Business Training</h4>
                                <p class="mt-12">
                                    Practical training on day-to-day business operations, workflow management, process optimization, and operational efficiency to run your business smoothly.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Leadership Development</h4>
                                <p class="mt-12">
                                    Specialized programs to develop future leaders, focusing on strategic thinking, communication skills, and building high-performance teams.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Sales & Marketing Training</h4>
                                <p class="mt-12">
                                    Practical training on sales techniques, customer relationship management, digital marketing strategies, and brand building for business growth.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Soft Skills & Communication</h4>
                                <p class="mt-12">
                                    Essential training on interpersonal skills, business communication, presentation skills, and professional etiquette for workplace success.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Training Methodology</h3>
                        <div class="row pt-10">
                            <div class="col-md-12">
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>Practical & Hands-On Approach</h4>
                                    <p class="mt-12">
                                        Our training programs emphasize real-world applications with case studies, simulations, and interactive sessions that ensure participants can immediately apply what they learn.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>Customized Curriculum</h4>
                                    <p class="mt-12">
                                        We tailor our training content to address your specific business challenges, industry requirements, and skill gaps for maximum relevance and impact.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>Expert Trainers</h4>
                                    <p class="mt-12">
                                        Our trainers are industry professionals with years of practical experience, bringing real-world insights and proven strategies to every session.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>Ongoing Support</h4>
                                    <p class="mt-12">
                                        We provide post-training resources, follow-up sessions, and continuous support to ensure long-term application and skill retention.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="heading2 mt-50">
                        <h3>Why Choose Chandan Business Management?</h3>
                        <p class="mt-16">
                            ✔ Industry-experienced trainers with practical business knowledge<br>
                            ✔ Customized training programs for your specific needs<br>
                            ✔ Practical, hands-on learning approach<br>
                            ✔ Cost-effective training solutions<br>
                            ✔ Long-term partnership for continuous development
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Empower Your Team with Essential Skills</h3>
                        <p class="mt-16">
                            Whether you're a startup founder looking to build business acumen, a manager seeking leadership skills, or an established enterprise wanting to upskill your workforce, our Training & Development programs are designed to deliver measurable results and drive business success.
                        </p>
                        <p class="mt-16">
                            <strong>Ready to invest in your team's growth?</strong> Contact us today to discuss how our training programs can empower your organization.
                        </p>
                    </div>

                </div>
            </div>
            <!-- ===== MAIN CONTENT END ===== -->

        </div>
    </div>
</div>

@endsection