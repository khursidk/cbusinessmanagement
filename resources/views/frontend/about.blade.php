@extends('layout.frontend')

@section('title', 'About Us - Chandan Business Management')

@section('meta')
    <meta name="description" content="Chandan Business Management is a premier business consulting firm dedicated to helping organizations achieve sustainable growth through expert guidance, tailored strategies, and comprehensive business solutions.">
    <meta name="keywords" content="business consulting, about us, business management, strategic partners, business consultants, Chandan Business Management">
@endsection

@section('content')
<!--===== HERO AREA START =====-->
<div class="inner-hero" style="background-image: url(assets/img/bg/inner-hero-bg.jpg);">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>About Us</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>About Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== HERO AREA END =====-->

<!--===== ABOUT AREA START =====-->
<div class="about2 sp">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="about2-images">
                    <div class="image1 image-anime reveal">
                        <img src="assets/img/about/about-page-sec1-image1.png" alt="Chandan Business Management Team">
                    </div>
                    <div class="image2 image-anime reveal">
                        <img src="assets/img/about/about-page-sec1-image2.png" alt="Business Consulting Session">
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="heading2 ml-30 md:ml-0 sm:ml-0 md:mt-30 sm:mt-30">
                    <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900"><img src="assets/img/icons/span3.svg" alt=""> ABOUT US </span>
                    <h2 class="text-anime-style-3">Strategic Partners in Your Business Growth Journey</h2>
                    <p class="mt-16" data-aos="fade-left" data-aos-duration="700">Welcome to Chandan Business Management, where expertise meets innovation. We are a premier business consulting firm dedicated to empowering organizations across diverse industries with tailored solutions that drive growth, enhance efficiency, and ensure sustainable success. With a proven track record of delivering measurable results, we bring passion, creativity, and strategic thinking to every client partnership.</p>
                    <p class="mt-16" data-aos="fade-left" data-aos-duration="700">We believe in turning visions into reality. As a versatile consulting firm, we specialize in empowering businesses of all sizes—from startups to established enterprises—across various sectors including manufacturing, retail, healthcare, technology, and professional services. Our team of expert consultants is passionate about crafting innovative strategies that drive growth, optimize operations, and build strong, resilient organizations.</p>
                    <div class="button mt-30" data-aos="fade-left" data-aos-duration="1000">
                        <a class="theme-btn3" href="{{ route('contact') }}">Contact Us <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== ABOUT AREA END =====-->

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
                    <h3>50+</h3>
                    <p>Expert Consultants</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>500+</h3>
                    <p>Projects Completed</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>98%</h3>
                    <p>Client Satisfaction</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>15+</h3>
                    <p>Years Experience</p>
                </div>
            </div>

            <div class="col-lg col-md-4">
                <div class="inner-counter-box mt-30">
                    <h3>25+</h3>
                    <p>Industries Served</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== COUNTER AREA END =====-->

<!--===== CHOOSE AREA START =====-->
<div class="about-page-choose sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="heading2">
                    <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900"><img src="assets/img/icons/span3.svg" alt="">WHY CHOOSE US </span>
                   <h2 class="text-anime-style-3">Empowering Your Business Every Step of the Way</h2>
                   <p class="mt-16">Because we understand that every business, industry, and goal is unique. Our client-centric approach ensures customized strategies that align with your vision and deliver measurable results that drive sustainable growth.</p>
                   
                   <div class="about-choose-box mt-24">
                    <h3>Our Mission</h3>
                    <p class="mt-12">"To empower businesses across industries by delivering innovative, impactful, and results-driven consulting solutions that foster growth, optimize operations, and create lasting value."</p>
                   </div>

                   <div class="about-choose-box mt-24">
                    <h3>Our Vision</h3>
                    <p class="mt-12">"To be the most trusted partner for businesses worldwide, recognized for our expertise, integrity, and commitment to driving sustainable success for our clients."</p>
                   </div>

                   <div class="about-choose-box mt-24">
                    <h3>Our Values</h3>
                    <p class="mt-12">✓ Excellence in everything we do<br>✓ Integrity and transparency<br>✓ Client-centric approach<br>✓ Innovation and continuous improvement<br>✓ Long-term partnership mindset</p>
                   </div>

                   <div class="button mt-30">
                    <a class="theme-btn3" href="{{ route('contact') }}">Contact Us <span class="arrow1"><i class="fa-solid fa-arrow-right"></i></span><span class="arrow2"><i class="fa-solid fa-arrow-right"></i></span></a>
                   </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="about-choose-images ml-50 md:ml-0 sm:ml-0">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="image mt-30 image-anime reveal">
                                <img class="w-full" src="assets/img/about/about-choose-sec-image1.png" alt="Business Strategy Meeting">
                            </div>
                            <div class="image mt-30 image-anime reveal">
                                <img class="w-full" src="assets/img/about/about-choose-sec-image2.png" alt="Consulting Team">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="image image-anime reveal md:mt-30 sm:mt-30">
                                <img class="w-full" src="assets/img/about/about-choose-sec-image3.png" alt="Business Planning Session">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== CHOOSE AREA END =====-->

<!--===== SERVICE AREA START =====-->
<div class="service1 sp sp sec-bg2">
    <div class="container">
       <div class="row">
          <div class="col-lg-6">
            <div class="heading2">
                <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900"><img src="assets/img/icons/span3.svg" alt="">WHAT WE DO </span>
               <h2 class="text-anime-style-3">Comprehensive Business Solutions for Every Need</h2>
               <p class="mt-16">At Chandan Business Management, we specialize in delivering innovative and tailored solutions to empower businesses across a wide range of industries. From strategic planning and financial management to HR services and legal compliance, our expertise spans every aspect of business operations to help you achieve sustainable success.</p>
            </div>
          </div>
          <div class="col-lg-6">
             <div class="overflow-hidden">
                <div class="service1-image image-anime reveal md:mt-30 sm:mt-30">
                   <img src="assets/img/service/service1-image.png" alt="Chandan Business Management Services">
                </div>
             </div>
          </div>
       </div>
       <div class="row mt-30">
          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="200">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>1</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.business-analysis') }}">Business Analysis</a></h5>
                   <p class="mt-16">Data-driven insights and market analysis to help you make informed business decisions and identify growth opportunities.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>2</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.strategic-planning') }}">Strategic Planning</a></h5>
                   <p class="mt-16">Comprehensive strategic planning to align your business goals with actionable roadmaps for long-term success.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="400">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>3</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.hr-services') }}">HR Services</a></h5>
                   <p class="mt-16">Comprehensive human resource solutions including recruitment, policy development, payroll management, and employee engagement.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>4</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.financial-management') }}">Financial Management</a></h5>
                   <p class="mt-16">Expert financial planning, cash flow management, risk assessment, and reporting to optimize your business finances.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="300">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>5</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.legal-compliance') }}">Legal & Compliance</a></h5>
                   <p class="mt-16">Regulatory compliance management, corporate governance, contract review, and employment law compliance.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
             <div class="about-service-box mt-30">
                <div class="">
                   <div class="num">
                      <p>6</p>
                   </div>
                </div>
                <div class="heading2">
                   <h5><a href="{{ route('services.training') }}">Training & Development</a></h5>
                   <p class="mt-16">Business training, management development, and practical skills training to empower your workforce.</p>
                </div>
             </div>
          </div>

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
            <div class="about-service-box mt-30">
               <div class="">
                  <div class="num">
                     <p>7</p>
                  </div>
               </div>
               <div class="heading2">
                  <h5><a href="{{ route('services.business-consulting') }}">Business Consulting</a></h5>
                  <p class="mt-16">Expert guidance for business growth, startup consulting, process improvement, and digital transformation.</p>
               </div>
            </div>
         </div>

         <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
            <div class="about-service-box mt-30">
               <div class="">
                  <div class="num">
                     <p>8</p>
                  </div>
               </div>
               <div class="heading2">
                  <h5><a href="{{ route('services.management-consulting') }}">Management Consulting</a></h5>
                  <p class="mt-16">Organizational design, change management, leadership development, and performance management systems.</p>
               </div>
            </div>
         </div>

         <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
            <div class="about-service-box mt-30">
               <div class="">
                  <div class="num">
                     <p>9</p>
                  </div>
               </div>
               <div class="heading2">
                  <h5><a href="{{ route('services.organisational-strategy') }}">Organisational Strategy</a></h5>
                  <p class="mt-16">Structure optimization, process improvement, resource allocation, and performance measurement for peak efficiency.</p>
               </div>
            </div>
         </div>

         <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-duration="900" data-aos-delay="500">
            <div class="about-service-box mt-30">
               <div class="">
                  <div class="num">
                     <p>10</p>
                  </div>
               </div>
               <div class="heading2">
                  <h5><a href="{{ route('services.business-planning') }}">Business Planning</a></h5>
                  <p class="mt-16">Startup business plans, investor-ready documents, financial projections, and feasibility studies for your venture.</p>
               </div>
            </div>
         </div>

       </div>
    </div>
 </div>
<!--===== SERVICE AREA END =====-->

<!--===== TESTIMONIAL AREA START =====-->
 <div class="tes11 sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="heading2">
                    <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900"><img src="assets/img/icons/span3.svg" alt="">TESTIMONIALS </span>
                   <h2 class="text-anime-style-3">Success Stories From Our Clients</h2>
                </div>
            </div>
        </div>
        <div class="row mt-30 align-items-center">
            <div class="col-lg-4">
                <div class="tes11-left-side-images mt-30" data-aos="fade-up" data-aos-duration="900">
                    <div class="image">
                        <img src="assets/img/testimonial/tes3-big-image.png" alt="Happy Clients">
                    </div>
                    <div class="review-box">
                        <div class="review-image">
                            <img src="assets/img/testimonial/tes3-reviews.png" alt="Reviews">
                        </div>
                        <div class="review-starts">
                            <p>500+ Reviews</p>
                            <div class="stars">
                                <ul>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                    <li><i class="fa-solid fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="tes11-slider-all mt-30 _relative" data-aos="fade-up" data-aos-duration="900">
                    <div class="tes11-slider">
                        <div class="tes11-single-slider-items">
                            <p>"Working with Chandan Business Management has been transformative for our organization. Their strategic planning and business analysis helped us identify growth opportunities we hadn't considered. The team's expertise and professional approach made the entire process seamless. We've seen significant improvement in our operational efficiency and profitability. Highly recommended!"</p>
                            <div class="tes11-dv-top"></div>
                            <div class="author-area">
                                <div class="author-thumb">
                                    <img src="assets/img/testimonial/team2-image1.png" alt="Rajesh Mehta">
                                </div>
                                <div class="author-text">
                                    <a href="#">Rajesh Mehta</a>
                                    <p>CEO, Mehta Enterprises</p>
                                </div>
                            </div>
                        </div>

                        <div class="tes11-single-slider-items">
                            <p>"The HR services provided by Chandan Business Management completely transformed our workforce management. From recruitment to policy development, they handled everything with utmost professionalism. Our employee satisfaction has improved dramatically, and we've reduced attrition by 40%. Truly a game-changer for our business."</p>
                            <div class="tes11-dv-top"></div>
                            <div class="author-area">
                                <div class="author-thumb">
                                    <img src="assets/img/testimonial/team2-image2.png" alt="Priya Sharma">
                                </div>
                                <div class="author-text">
                                    <a href="#">Priya Sharma</a>
                                    <p>Director, Tech Solutions Ltd</p>
                                </div>
                            </div>
                        </div>

                        <div class="tes11-single-slider-items">
                            <p>"Their financial management expertise helped us navigate a challenging period with confidence. The team developed a comprehensive financial strategy that optimized our cash flow and reduced costs. Thanks to Chandan Business Management, we're now on a solid growth trajectory. Their commitment to our success is unmatched."</p>
                            <div class="tes11-dv-top"></div>
                            <div class="author-area">
                                <div class="author-thumb">
                                    <img src="assets/img/testimonial/team2-image3.png" alt="Amit Patel">
                                </div>
                                <div class="author-text">
                                    <a href="#">Amit Patel</a>
                                    <p>Founder, Patel Industries</p>
                                </div>
                            </div>
                        </div>

                        <div class="tes11-single-slider-items">
                            <p>"As a startup, we needed guidance on business planning and legal compliance. Chandan Business Management provided end-to-end support that was invaluable. Their investor-ready business plan helped us secure funding, and their compliance expertise ensured we started on solid ground. Couldn't have asked for a better partner."</p>
                            <div class="tes11-dv-top"></div>
                            <div class="author-area">
                                <div class="author-thumb">
                                    <img src="assets/img/testimonial/team2-image4.png" alt="Neha Gupta">
                                </div>
                                <div class="author-text">
                                    <a href="#">Neha Gupta</a>
                                    <p>Co-Founder, Innovate Startup</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div>
<!--===== TESTIMONIAL AREA END =====-->

<!--===== TEAM AREA START =====-->
 
<!--===== TEAM AREA END =====-->

 
<!--===== CONTACT AREA END =====-->

@endsection