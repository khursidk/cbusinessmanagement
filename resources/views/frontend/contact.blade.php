@extends('layout.frontend')

@section('title', ' chandan bussiness management - Contact Us')

@section('content')

<!--===== HERO AREA START =====-->
<div class="inner-hero" style="background-image: url({{ asset('assets/img/bg/inner-hero-bg.jpg') }});">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 m-auto text-center">
                <div class="inner-main-heading">
                    <h1>Contact Us</h1>
                    <div class="breadcrumbs-pages">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li class="angle"><i class="fa-solid fa-angle-right"></i></li>
                            <li>Contact Us</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!--===== HERO AREA END =====-->


<!--===== CONTACT AREA START =====-->
<div class="contact2 sp">
    <div class="container">

        {{-- Top Contact Boxes --}}
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="contact-page-box">
                    <div class="icon">
                        <img src="{{ asset('assets/img/icons/contact-page-icon1.svg') }}" alt="">
                    </div>
                    <div class="content">
                        <h3>Email Address</h3>
                        <a href="mailto:chandankumarpandabusiness@gmail.com">chandankumarpandabusiness@gmail.com</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-page-box">
                    <div class="icon">
                        <img src="{{ asset('assets/img/icons/contact-page-icon2.svg') }}" alt="">
                    </div>
                    <div class="content">
                        <h3>Phone Number</h3>
                        <a href="tel:+918976552304">+91 8976552304</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6">
                <div class="contact-page-box">
                    <div class="icon">
                        <img src="{{ asset('assets/img/icons/contact-page-icon3.svg') }}" alt="">
                    </div>
                    <div class="content">
                        <h3>Head Office </h3>
                        <a href="#">Royal Palms Estate, Ofc No
                            138 <br> Master Mind 1 Building, Aarey Colony, Mayur
                            Nagar, Goregaon East, Mumbai, Maharashtra ,
                            400065.</a>
                        
                    </div>
                </div>
            </div>
        </div>


        {{-- Form + Image --}}
        <div class="row">
            <div class="col-lg-6 mt-60">
                <div class="heading2">
                    <div class="contact2-form">

                        <span class="sub-title" data-aos="zoom-in-left" data-aos-duration="900">
                            <img src="{{ asset('assets/img/icons/span3.svg') }}" alt=""> CONTACT US
                        </span>

                        <h2 class="text-anime-style-3">Lets Work Together</h2>

                        <p class="mt-16" data-aos="fade-right" data-aos-duration="900">
                            Ready to grow your business? Send us your details and we’ll get back to you soon.
                        </p>

                        {{-- Global Alert (for AJAX) --}}
                        <div id="formAlert" class="alert d-none mt-3" role="alert"></div>

                        {{-- Session success (non-AJAX fallback) --}}
                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        {{-- Validation errors (non-AJAX fallback) --}}
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <form id="contactForm" method="POST" action="{{ route('contact.submit') }}"
                            data-aos="fade-right" data-aos-duration="1000">
                            @csrf

                            <div class="row mt-16">
                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="text" placeholder="Your Name *" id="name" name="name"
                                            value="{{ old('name') }}" class="@error('name') is-invalid @enderror"
                                            required>
                                        <div class="invalid-feedback" id="nameError"></div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="single-input">
                                        <input type="email" placeholder="Email Address *" id="email" name="email"
                                            value="{{ old('email') }}" class="@error('email') is-invalid @enderror"
                                            required>
                                        <div class="invalid-feedback" id="emailError"></div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="single-input">
                                        <input type="tel" placeholder="Phone Number *" id="phone" name="phone"
                                            value="{{ old('phone') }}" class="@error('phone') is-invalid @enderror"
                                            maxlength="13" required>
                                        <div class="invalid-feedback" id="phoneError"></div>
                                    </div>
                                </div>

                                <div class="col-md-12">
                                    <div class="single-input">
                                        <textarea rows="5" placeholder="How can we help you? *" id="message"
                                            name="message" class="@error('message') is-invalid @enderror"
                                            required>{{ old('message') }}</textarea>
                                        <div class="invalid-feedback" id="messageError"></div>
                                    </div>

                                    <div class="button mt-30">
                                        <button id="submitBtn" class="theme-btn3" type="submit">
                                            <span id="submitText">Send</span>
                                            <span id="spinner" class="spinner-border spinner-border-sm d-none"
                                                role="status" aria-hidden="true"></span>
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
                <div class="contact2-image mt-60 image-anime reveal ml-40 md:ml-0 sm:ml-0 md:mt-30 sm:mt-30">
                    <img class="w-full" src="{{ asset('assets/img/others/contact2-image.png') }}" alt="">
                </div>
            </div>
        </div>

    </div>
</div>
<!--===== CONTACT AREA END =====-->


<!--===== MAP AREA START =====-->
<div class="contact-map-page">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1884.4582854977118!2d72.88318059839474!3d19.155128899999998!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be7b700705b7635%3A0xa1180185c0129a79!2sMastermind%201%2CRoyal%20palm!5e0!3m2!1sen!2sin!4v1771481665856!5m2!1sen!2sin"
        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>
<!--===== MAP AREA END =====-->

@endsection