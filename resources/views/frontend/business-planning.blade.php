@extends('layout.frontend')

@section('title', 'Business Planning - Chandan Business Management')

@section('content')

<!--===== INNER HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Business Planning</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Services</li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Business Planning</li>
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
                            <img class="w-full" src="assets/img/service/busplan.png" alt="Business Planning">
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
                                <li><a href="{{ route('services.training') }}">Training & Development <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-consulting') }}">Business Consulting <span><i
                                                class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.management-consulting') }}">Management Consulting
                                        <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.organisational-strategy') }}">Organisational Strategy &
                                        Efficiency <span><i class="fa-solid fa-angle-right"></i></span></a></li>
                                <li><a href="{{ route('services.business-planning') }}" class="active">Business Planning <span><i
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
                        <h3>Comprehensive Business Plans for Success & Growth</h3>
                        <p class="mt-16">
                            At <strong>Chandan Business Management</strong>, we provide expert Business Planning services designed to help entrepreneurs, startups, and established businesses create comprehensive roadmaps for success. Our professional business planners work closely with you to develop detailed, actionable plans that secure funding, guide operations, and drive sustainable growth.
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Business Planning Services Include</h3>
                    </div>

                    <div class="row pt-10">

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Startup Business Plans</h4>
                                <p class="mt-12">
                                    Comprehensive business plans for new ventures, including executive summaries, company descriptions, market analysis, and operational strategies to launch successfully.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Investor-Ready Business Plans</h4>
                                <p class="mt-12">
                                    Professionally crafted business plans designed to attract investors, secure funding, and demonstrate the full potential of your business opportunity.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Financial Projections & Modeling</h4>
                                <p class="mt-12">
                                    Detailed financial forecasts, including profit & loss statements, cash flow projections, balance sheets, and break-even analysis for informed decision-making.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Market Research & Analysis</h4>
                                <p class="mt-12">
                                    In-depth market research, competitor analysis, and customer segmentation to validate business concepts and identify growth opportunities.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Strategic Business Plans</h4>
                                <p class="mt-12">
                                    Long-term strategic plans for established businesses, outlining growth strategies, expansion opportunities, and operational improvements.
                                </p>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="details-content-text-box heading2 mt-30">
                                <h4>Feasibility Studies</h4>
                                <p class="mt-12">
                                    Comprehensive feasibility assessments for new business ideas, products, or ventures to determine viability and potential for success.
                                </p>
                            </div>
                        </div>

                    </div>

                    <div class="heading2 mt-40">
                        <h3>Our Business Planning Process</h3>
                        <div class="row pt-10">
                            <div class="col-md-12">
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>1. Discovery & Consultation</h4>
                                    <p class="mt-12">
                                        We begin with in-depth discussions to understand your business vision, goals, target market, and specific requirements for your business plan.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>2. Research & Data Collection</h4>
                                    <p class="mt-12">
                                        Our team conducts thorough market research, competitor analysis, and financial modeling to gather accurate data for your plan.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>3. Plan Development</h4>
                                    <p class="mt-12">
                                        We craft a comprehensive business plan with all essential components, including executive summary, company overview, market analysis, organization structure, product/service line, marketing strategy, and financial projections.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>4. Review & Refinement</h4>
                                    <p class="mt-12">
                                        We work with you to review the draft plan, gather feedback, and make necessary refinements to ensure it accurately represents your vision and goals.
                                    </p>
                                </div>
                                <div class="details-content-text-box heading2 mt-20">
                                    <h4>5. Finalization & Presentation</h4>
                                    <p class="mt-12">
                                        We deliver a polished, professional business plan ready for presentation to investors, banks, or internal stakeholders.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>What's Included in Your Business Plan</h3>
                        <div class="row pt-10">
                            <div class="col-md-6">
                                <ul style="list-style-type: disc; padding-left: 20px; margin-top: 10px; color: #666;">
                                    <li style="margin-bottom: 8px;">Executive Summary</li>
                                    <li style="margin-bottom: 8px;">Company Description & Vision</li>
                                    <li style="margin-bottom: 8px;">Market Analysis & Trends</li>
                                    <li style="margin-bottom: 8px;">Competitor Analysis</li>
                                    <li style="margin-bottom: 8px;">Customer Segmentation</li>
                                    <li style="margin-bottom: 8px;">Products/Services Description</li>
                                </ul>
                            </div>
                            <div class="col-md-6">
                                <ul style="list-style-type: disc; padding-left: 20px; margin-top: 10px; color: #666;">
                                    <li style="margin-bottom: 8px;">Marketing & Sales Strategy</li>
                                    <li style="margin-bottom: 8px;">Operations Plan</li>
                                    <li style="margin-bottom: 8px;">Management & Organization</li>
                                    <li style="margin-bottom: 8px;">Financial Projections (3-5 years)</li>
                                    <li style="margin-bottom: 8px;">Funding Requirements</li>
                                    <li style="margin-bottom: 8px;">Implementation Timeline</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Types of Business Plans We Create</h3>
                        <div class="row pt-10">
                            <div class="col-md-4">
                                <div class="service-highlight-box" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; border-bottom: 3px solid #ff6b35;">
                                    <h4 style="color: #0a1930; margin-bottom: 10px;">Startup Plans</h4>
                                    <p style="color: #666; font-size: 14px;">For new ventures seeking funding and guidance</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-highlight-box" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; border-bottom: 3px solid #ff6b35;">
                                    <h4 style="color: #0a1930; margin-bottom: 10px;">Growth Plans</h4>
                                    <p style="color: #666; font-size: 14px;">For businesses planning expansion</p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="service-highlight-box" style="background: #f8f9fa; padding: 20px; border-radius: 10px; margin-bottom: 20px; text-align: center; border-bottom: 3px solid #ff6b35;">
                                    <h4 style="color: #0a1930; margin-bottom: 10px;">Investor Plans</h4>
                                    <p style="color: #666; font-size: 14px;">For pitching to investors and banks</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="heading2 mt-50">
                        <h3>Why Choose Chandan Business Management?</h3>
                        <p class="mt-16">
                            ✔ Experienced business planners with diverse industry knowledge<br>
                            ✔ Investor-focused plans that secure funding<br>
                            ✔ Comprehensive market research and financial modeling<br>
                            ✔ Customized plans tailored to your specific business needs<br>
                            ✔ Clear, professional, and actionable documents<br>
                            ✔ Affordable pricing for businesses of all sizes<br>
                            ✔ Ongoing support and plan updates as needed
                        </p>
                    </div>

                    <div class="heading2 mt-40">
                        <h3>Turn Your Vision into a Viable Business</h3>
                        <p class="mt-16">
                            Whether you're launching a startup, seeking investment, or planning for expansion, our Business Planning services provide the roadmap you need to succeed. Let us help you create a comprehensive, professional business plan that communicates your vision and drives results.
                        </p>
                        <p class="mt-16">
                            <strong>Ready to plan your business success?</strong> Contact us today to discuss how our Business Planning services can help you achieve your entrepreneurial dreams.
                        </p>
                    </div>

                </div>
            </div>
            <!-- ===== MAIN CONTENT END ===== -->

        </div>
    </div>
</div>

 

@endsection