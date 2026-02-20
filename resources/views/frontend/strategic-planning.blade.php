@extends('layout.frontend')

@section('title', 'Strategic Planning - Chandan Business Management')

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Strategic Planning</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Services</li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Strategic Planning</li>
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
  <div class="image">
                        <img class="w-full" src="{{ asset('assets/img/service/strategic_plannin.png') }}" alt="Strategic Planning">
                    </div>
            <!-- ===== SIDEBAR START ===== -->
            <div class="col-lg-4">
                <div class="sidebar-area mt-50">

                    <div class="_sidebar-widget _list mt-40">
                        <h3>Our Services</h3>
                        <div class="sidebar-list">
                            <ul>
                                <li><a href="{{ route('services.business-analysis') }}">Business Analysis <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.strategic-planning') }}" class="active">Strategic Planning <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.hr-services') }}">HR Services <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.financial-management') }}">Financial Management <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.legal-compliance') }}">Legal & Compliance <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.training') }}">Training & Development <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-consulting') }}">Business Consulting <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.management-consulting') }}">Management Consulting <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.organisational-strategy') }}">Organisational Strategy & Efficiency <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-planning') }}">Business Planning <span><i class="fa-solid fa-angle-right"></i></span></a></li>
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
                        <h3>Strategic Planning for Long-Term Business Success</h3>
                        <p class="mt-16">
                            At <strong>Chandan Business Management</strong>, we help organizations develop
                            clear, actionable, and results-driven strategies. Our strategic planning services
                            are designed to align your vision, mission, and operational capabilities with
                            measurable business goals.
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Strategic Planning Services Include</h3>
                    </div>

                    <div class="row pt-10">

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Vision & Mission Development</h4>
                                <p class="mt-12">
                                    Defining clear organizational direction that guides decision-making and growth.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Market & Competitive Analysis</h4>
                                <p class="mt-12">
                                    Evaluating market trends, competitors, and opportunities to gain strategic advantage.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Business Growth Strategy</h4>
                                <p class="mt-12">
                                    Developing structured expansion plans for revenue growth and market penetration.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Risk Assessment & Management</h4>
                                <p class="mt-12">
                                    Identifying potential risks and creating mitigation strategies for sustainable stability.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Operational Strategy Alignment</h4>
                                <p class="mt-12">
                                    Aligning internal processes and resources with overall strategic objectives.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Performance Monitoring & KPIs</h4>
                                <p class="mt-12">
                                    Setting measurable key performance indicators to track progress and ensure accountability.
                                </p>
                            </div>
                        </div>

                    </div>


                    <div class="heading2 mt-50">
                        <h3>Why Choose Chandan Business Management?</h3>
                        <p class="mt-16">
                            ✔ Data-driven decision-making approach<br>
                            ✔ Customized strategic frameworks<br>
                            ✔ Industry-focused insights<br>
                            ✔ Long-term sustainability planning<br>
                            ✔ Measurable and actionable results
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Plan Today, Lead Tomorrow</h3>
                        <p class="mt-16">
                            Our expert strategic planning services empower your organization to move
                            confidently toward future growth. With structured guidance and actionable
                            roadmaps, we help you transform ideas into measurable success.
                        </p>
                    </div>

                </div>
            </div>
            <!-- ===== MAIN CONTENT END ===== -->

        </div>
    </div>
</div>

@endsection
