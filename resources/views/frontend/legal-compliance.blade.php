@extends('layout.frontend')

@section('title', 'Legal & Compliance - Chandan Business Management')

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Legal & Compliance</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Services</li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Legal & Compliance</li>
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
                            <img class="w-full" src="assets/img/service/legally.png" alt="Legal & Compliance">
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
                                <li><a href="{{ route('services.legal-compliance') }}" class="active">Legal & Compliance <span><i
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
                        <h3>Expert Legal Guidance & Regulatory Compliance Solutions</h3>
                        <p class="mt-16">
                            At <strong>Chandan Business Management</strong>, we provide comprehensive Legal & Compliance services designed to help businesses navigate complex regulatory landscapes, mitigate legal risks, and ensure adherence to all applicable laws. Our expert consultants work closely with you to develop robust compliance frameworks that protect your business and promote sustainable operations.
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Legal & Compliance Services Include</h3>
                    </div>

                    <div class="row pt-10">

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Regulatory Compliance Management</h4>
                                <p class="mt-12">
                                    Comprehensive compliance solutions to ensure your business adheres to industry-specific regulations, licensing requirements, and statutory obligations.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Corporate Governance</h4>
                                <p class="mt-12">
                                    Development of robust governance frameworks, board policies, and procedures to ensure transparent and accountable business operations.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Contract Review & Drafting</h4>
                                <p class="mt-12">
                                    Expert review, drafting, and negotiation of business contracts, agreements, and legal documents to protect your interests.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Business Entity Formation</h4>
                                <p class="mt-12">
                                    Guidance on legal structure selection, company registration, and incorporation processes for new and expanding businesses.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Risk Assessment & Mitigation</h4>
                                <p class="mt-12">
                                    Identification of legal and compliance risks with development of strategies to minimize exposure and protect your business.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Employment Law Compliance</h4>
                                <p class="mt-12">
                                    Ensuring your HR practices, contracts, and policies comply with labor laws, workplace safety regulations, and employment standards.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="heading2 mt-50">
                        <h3>Why Choose Chandan Business Management?</h3>
                        <p class="mt-16">
                            ✔ Industry-focused legal and compliance expertise<br>
                            ✔ Customized compliance strategies for your business<br>
                            ✔ Strong regulatory knowledge across multiple sectors<br>
                            ✔ Cost-effective legal solutions<br>
                            ✔ Long-term partnership approach
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Protect Your Business with Expert Compliance</h3>
                        <p class="mt-16">
                            Whether you're a startup or an established enterprise, our Legal & Compliance services are designed to protect your business from legal risks, ensure regulatory adherence, and empower your organization with the right compliance frameworks and systems.
                        </p>
                    </div>

                </div>
            </div>
            <!-- ===== MAIN CONTENT END ===== -->

        </div>
    </div>
</div>

@endsection