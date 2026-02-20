@extends('layout.frontend')

@section('title', 'HR Services - Chandan Business Management')

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>HR Services</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Services</li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>HR Services</li>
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
                            <img class="w-full" src="assets/img/service/hr.png" alt="">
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
                                <li><a href="{{ route('services.hr-services') }}" class="active">HR Services <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.financial-management') }}">Financial Management <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.legal-compliance') }}">Legal & Compliance <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.training') }}">Training & Development <span><i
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
                        <h3>Professional HR Solutions for Sustainable Growth</h3>
                        <p class="mt-16">
                            At <strong>Chandan Business Management</strong>, we provide comprehensive Human Resource
                            services designed to help businesses build, manage, and retain high-performing teams.
                            Our HR strategies align workforce management with your business goals to ensure
                            long-term success and operational excellence.
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our HR Services Include</h3>
                    </div>

                    <div class="row pt-10">

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Recruitment & Talent Acquisition</h4>
                                <p class="mt-12">
                                    Finding and onboarding skilled professionals who match your company culture and
                                    objectives.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>HR Policy & Compliance Management</h4>
                                <p class="mt-12">
                                    Development of legally compliant HR policies and ensuring adherence to statutory
                                    regulations.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Payroll & Benefits Administration</h4>
                                <p class="mt-12">
                                    Streamlined payroll processing and employee benefits management for smooth
                                    operations.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Performance Management Systems</h4>
                                <p class="mt-12">
                                    Implementing structured performance review systems to improve productivity and
                                    accountability.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Employee Engagement & Retention</h4>
                                <p class="mt-12">
                                    Strategies to enhance workplace culture, employee satisfaction, and reduce
                                    attrition.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Workforce Planning & HR Consulting</h4>
                                <p class="mt-12">
                                    Strategic HR planning aligned with your business expansion and long-term goals.
                                </p>
                            </div>
                        </div>

                    </div>


                    <div class="heading2 mt-50">
                        <h3>Why Choose Chandan Business Management?</h3>
                        <p class="mt-16">
                            ✔ Industry-focused HR expertise<br>
                            ✔ Customized workforce strategies<br>
                            ✔ Strong compliance and legal knowledge<br>
                            ✔ Cost-effective HR solutions<br>
                            ✔ Long-term partnership approach
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Build a Strong Workforce Today</h3>
                        <p class="mt-16">
                            Whether you're a startup or an established enterprise, our HR services are designed
                            to simplify workforce management and empower your organization with the right talent
                            and structured HR systems.
                        </p>
                    </div>

                </div>
            </div>
            <!-- ===== MAIN CONTENT END ===== -->

        </div>
    </div>
</div>

@endsection