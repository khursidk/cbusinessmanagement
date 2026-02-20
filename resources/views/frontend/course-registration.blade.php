@extends('layout.frontend')

@section('title', 'Course Registration')

@section('content')
<section class="py-8 py-md-11 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8 text-center">
                <h1 class="display-4 fw-bold mb-4">
                    Register for Our Courses
                </h1>
                <p class="lead text-muted mb-6">
                    Start your learning journey with us. Fill out the form below and our team will contact you shortly.
                </p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-6 p-md-8">
                        <h3 class="mb-4">Course Registration Form</h3>
                        
                        <form action="{{ route('course-registration.store') }}" method="POST" class="row g-3">
                            @csrf

                            <!-- Name -->
                            <div class="col-lg-6">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="student_name" class="form-control @error('student_name') is-invalid @enderror" 
                                       placeholder="Enter your full name" value="{{ old('student_name') }}" required>
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div class="col-lg-6">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                       placeholder="Enter your email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div class="col-lg-6">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" name="mobile" class="form-control @error('mobile') is-invalid @enderror" 
                                       placeholder="Enter your phone number" value="{{ old('mobile') }}" required>
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Age/Class -->
                            <div class="col-lg-6">
                                <label class="form-label">Age / Class Grade *</label>
                                <input type="text" name="age_class" class="form-control @error('age_class') is-invalid @enderror" 
                                       placeholder="e.g., 16 or 10th Grade" value="{{ old('age_class') }}" required>
                                @error('age_class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Course Selection -->
                            <div class="col-12">
                                <label class="form-label">Select Course *</label>
                                <select name="course" class="form-select @error('course') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choose a course</option>
                                    @foreach(App\Models\CourseRegistration::getCourseOptions() as $value => $label)
                                        <option value="{{ $value }}" {{ old('course') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Branch Selection -->
                            <div class="col-12">
                                <label class="form-label">Select Branch *</label>
                                <select name="branch" class="form-select @error('branch') is-invalid @enderror" required>
                                    <option value="" disabled selected>Choose a branch</option>
                                    @foreach(App\Models\CourseRegistration::getBranchOptions() as $value => $label)
                                        <option value="{{ $value }}" {{ old('branch') == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Additional Information -->
                            <div class="col-12">
                                <label class="form-label">Additional Information</label>
                                <textarea name="additional_info" class="form-control @error('additional_info') is-invalid @enderror" 
                                          rows="3" placeholder="Any specific learning goals or requirements...">{{ old('additional_info') }}</textarea>
                                @error('additional_info')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Submit Button -->
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    Register Now
                                </button>
                            </div>

                            <div class="col-12 mt-3 text-center">
                                <p class="text-muted small">
                                    By registering, you agree to our <a href="#">Terms & Conditions</a> and <a href="#">Privacy Policy</a>.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses Info Section -->
<section class="py-8 py-md-11">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center mb-6">
                <h2 class="mb-3">Available Courses</h2>
                <p class="text-muted">Choose from our wide range of courses</p>
            </div>
        </div>
        <div class="row">
            @php
                            $courses = [
                ['icon' => 'fas fa-desktop', 'title' => 'PGDCA', 'desc' => 'Professional diploma in computer applications'],
                ['icon' => 'fas fa-calculator', 'title' => 'Tally', 'desc' => 'Accounting and financial management software'],
                ['icon' => 'fas fa-keyboard', 'title' => 'Steno', 'desc' => 'Shorthand and typing skills training'],
                ['icon' => 'fas fa-comments', 'title' => 'Spoken English', 'desc' => 'Improve communication and fluency'],
                ['icon' => 'fas fa-code', 'title' => 'Web Development / Web Designing', 'desc' => 'Build modern websites and applications'],
            ];

            @endphp
            @foreach($courses as $course)
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center p-4">
                            <div class="icon-xl bg-primary rounded-circle text-white mb-3">
                                <i class="{{ $course['icon'] }}"></i>
                            </div>
                            <h4>{{ $course['title'] }}</h4>
                            <p class="text-muted">{{ $course['desc'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
.icon-xl {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}
</style>
@endsection