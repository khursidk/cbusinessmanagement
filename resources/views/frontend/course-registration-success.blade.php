@extends('layout.frontend')

@section('title', 'Registration Successful')

@section('content')
<section class="py-8 py-md-11">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 text-center">
                
                <!-- Success Icon Section -->
                <div class="position-relative mb-6">
                    <div class="icon-xl bg-success bg-opacity-10 rounded-circle mb-4 mx-auto">
                        <div class="icon-xxl bg-success rounded-circle text-white d-flex align-items-center justify-content-center mx-auto">
                            <i class="fas fa-check fa-2x"></i>
                        </div>
                    </div>
                    
                    <!-- Animated Circles -->
                   
                </div>
                
                <!-- Title -->
                <h1 class="display-5 fw-bold mb-4">Registration Successful!</h1>
                
                <!-- Main Message -->
                <p class="lead text-muted mb-6">
                    Thank you for registering with Chandan Business Management. 
                </p>

                <!-- Registration Details Card -->
                <div class="card border-0 shadow-lg mb-6">
                    <div class="card-header bg-primary bg-opacity-10 border-0 py-3">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-id-card me-2"></i>Registration Details
                        </h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="icon-md bg-primary bg-opacity-10 text-primary rounded-circle me-3">
                                        <i class="fas fa-hashtag"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">Reference Number</small>
                                        <h6 class="fw-bold text-primary mb-0">{{ $registration->reference_number }}</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="icon-md bg-primary bg-opacity-10 text-primary rounded-circle me-3">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">Student Name</small>
                                        <h6 class="fw-bold mb-0">{{ $registration->student_name }}</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="icon-md bg-primary bg-opacity-10 text-primary rounded-circle me-3">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">Course</small>
                                        <h6 class="fw-bold mb-0">{{ ucfirst($registration->course) }}</h6>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                    <div class="icon-md bg-primary bg-opacity-10 text-primary rounded-circle me-3">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div>
                                        <small class="text-muted d-block mb-1">Branch</small>
                                        <h6 class="fw-bold mb-0">{{ ucfirst($registration->branch) }}</h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Important Note -->
                        <div class="alert alert-info border-0 mt-4">
                            <div class="d-flex">
                                <div class="me-3">
                                    <i class="fas fa-info-circle fa-lg text-info"></i>
                                </div>
                                <div>
                                    <h6 class="alert-heading mb-2">Important</h6>
                                    <p class="mb-0 small">Please keep your reference number safe. You'll need it for future communication with our support team.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="d-grid gap-3 d-md-flex justify-content-center mb-8">
                    <a href="{{ route('home') }}" class="btn btn-primary px-5 py-3">
                        <i class="fas fa-home me-2"></i> Back to Home
                    </a>
                    <!-- <a href="mailto:{{ $registration->email }}" class="btn btn-outline-primary px-5 py-3">
                        <i class="fas fa-envelope me-2"></i> Check Email
                    </a> -->
                    <!-- Uncomment if you want PDF download
                    <a href="#" class="btn btn-outline-secondary px-5 py-3">
                        <i class="fas fa-download me-2"></i> Download Details
                    </a>
                    -->
                </div>

                <!-- Next Steps -->
                <div class="border-top pt-6 mt-6">
                    <h3 class="h4 mb-5">What happens next?</h3>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="card border-0 h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-phone fa-lg"></i>
                                    </div>
                                    <h5 class="h6 mb-2">Phone Call</h5>
                                    <p class="text-muted small mb-0">Our team will contact you within 24 hours to confirm details</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-envelope fa-lg"></i>
                                    </div>
                                    <h5 class="h6 mb-2">Email Confirmation</h5>
                                    <p class="text-muted small mb-0">Check your email for detailed instructions and welcome package</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 h-100">
                                <div class="card-body text-center p-4">
                                    <div class="icon-lg bg-primary bg-opacity-10 text-primary rounded-circle mb-3 mx-auto">
                                        <i class="fas fa-calendar-check fa-lg"></i>
                                    </div>
                                    <h5 class="h6 mb-2">Schedule Session</h5>
                                    <p class="text-muted small mb-0">We'll help you schedule your first class or orientation session</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Info -->
                <div class="bg-light rounded-3 p-4 mt-6">
                    <h6 class="mb-3">Need immediate assistance?</h6>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-phone text-primary me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Call us at</small>
                                    <span class="fw-bold">+91 12345 67890</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-3">
                                <i class="fas fa-envelope text-primary me-3"></i>
                                <div>
                                    <small class="text-muted d-block">Email us at</small>
                                    <span class="fw-bold">support@cjclasses.com</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<style>
/* Custom Styles for Success Page */
.icon-xl {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-xxl {
    width: 100px;
    height: 100px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-lg {
    width: 60px;
    height: 60px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.icon-md {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Animation for success icon */
@keyframes pulse {
    0% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(var(--bs-success-rgb), 0.7);
    }
    70% {
        transform: scale(1.05);
        box-shadow: 0 0 0 10px rgba(var(--bs-success-rgb), 0);
    }
    100% {
        transform: scale(1);
        box-shadow: 0 0 0 0 rgba(var(--bs-success-rgb), 0);
    }
}

.icon-xxl {
    animation: pulse 2s infinite;
}

/* Smooth hover effects */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1) !important;
}

.btn {
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), 0.3);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .display-5 {
        font-size: 2.5rem;
    }
    
    .btn {
        width: 100%;
    }
}
</style>
@endsection