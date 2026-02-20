@extends('layout.frontend')

@section('title', 'Get Consult - Chandan Business Management')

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
                    <h1>Get Consult</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Get Consult</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
 
 
<div class="contact2 sp">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="heading2">
                    <div class="contact2-form">
                        <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900">
                            <img src="assets/img/icons/span3.svg" alt="">Get Consult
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
                                               value="{{ old('phone') }}" maxlength="10">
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