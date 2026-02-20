@extends('layout.frontend')

@section('title', 'Chandan Business Management - Our Courses')

@section('content')

<!-- =======================
Page Banner START -->
 
<!-- =======================
Page Banner END -->

<!-- =======================
Page content START -->
<section>
	<div class="container">
		<!-- Title -->
		<div class="row mb-4">
			<div class="col-lg-8 mx-auto text-center">
				<h2 class="fs-1">Most Popular Courses</h2>
				<p class="mb-0">Unlock your potential</p>
			</div>
		</div>

	 
	 <section class="pt-1">
    <div class="container">
       
        <!-- Course Categories Tabs - UPDATED STYLE -->
        <div class="row mb-5">
            <div class="col-12">
                <ul class="nav nav-pills nav-pill-soft justify-content-center mb-4" id="courseTabs" role="tablist">
                    <li class="nav-item me-2 me-lg-4" role="presentation">
                        <button class="nav-link mb-2 mb-xl-0 active" id="all-courses-tab" data-bs-toggle="tab" data-bs-target="#allCourses" type="button" role="tab" aria-controls="allCourses" aria-selected="true">
                            All Courses
                        </button>
                    </li>
                    <li class="nav-item me-2 me-lg-4" role="presentation">
                        <button class="nav-link mb-2 mb-xl-0" id="computer-courses-tab" data-bs-toggle="tab" data-bs-target="#computerCourses" type="button" role="tab" aria-controls="computerCourses" aria-selected="false">
                            Computer Courses
                        </button>
                    </li>
                    <li class="nav-item me-2 me-lg-4" role="presentation">
                        <button class="nav-link mb-2 mb-xl-0" id="language-courses-tab" data-bs-toggle="tab" data-bs-target="#languageCourses" type="button" role="tab" aria-controls="languageCourses" aria-selected="false">
                            Language Courses
                        </button>
                    </li>
                    <li class="nav-item me-2 me-lg-4" role="presentation">
                        <button class="nav-link mb-2 mb-xl-0" id="accounting-courses-tab" data-bs-toggle="tab" data-bs-target="#accountingCourses" type="button" role="tab" aria-controls="accountingCourses" aria-selected="false">
                            Accounting Courses
                        </button>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Course list START -->
        <div class="tab-content">
            <!-- All Courses Tab -->
            <div class="tab-pane fade show active" id="allCourses" role="tabpanel" aria-labelledby="all-courses-tab">
                <div class="row g-4 justify-content-center">
                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'pgdca',
                            'title' => 'PGDCA (Post Graduate Diploma in Computer Application)',
                            'description' => 'A comprehensive computer application course covering MS Office, web technologies and programming  skills for diverse IT careers.',
                            'duration' => '6 Months',
                            'fees' => '₹4,000',
                            'category' => 'computer',
                            'image' => 'assets/images/courses/pgdca.jpg',
                            'highlights' => ['Industry-Relevant Curriculum', 'Practical Lab Sessions', 'Placement Assistance', 'Government Certificate']
                        ]
                    ])

                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'tally',
                            'title' => 'Tally ERP 9 with GST',
                            'description' => 'Complete accounting course covering Tally ERP 9, GST filing, inventory management, taxation, and financial accounting.',
                            'duration' => '3 Months',
                            'fees' => '₹2,500',
                            'category' => 'accounting',
                            'image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'highlights' => ['Live GST Training', 'Real Business Projects', '100% Practical', 'Job-Oriented']
                        ]
                    ])

                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'steno',
                            'title' => 'Stenography (English & Hindi)',
                            'description' => 'Professional shorthand writing course for court reporters, secretaries, and administrative professionals with speed development.',
                            'duration' => '6 Months',
                            'fees' => '₹5,000',
                            'category' => 'professional',
                            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'highlights' => ['English & Hindi Both', 'Government Recognized', 'Exam Preparation', 'Career Guidance']
                        ]
                    ])

                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'spoken-english',
                            'title' => 'Spoken English & Communication Skills',
                            'description' => 'Improve your English speaking, listening, writing skills.',
                            'duration' => '3 Months',
                            'fees' => '₹4,500',
                            'category' => 'language',
                            'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'highlights' => ['Personality Development', 'Group Discussions', 'Interview Preparation', 'International Accent']
                        ]
                    ])

                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'web-development',
                            'title' => 'Web Development & Designing',
                            'description' => 'Full-stack web development course covering HTML5, CSS3, JavaScript, PHP, MySQL, and modern frameworks for complete web solutions.',
                            'duration' => '6 Months',
                            'fees' => '₹6,000',
                            'category' => 'computer',
                            'image' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'highlights' => ['Live Projects', 'Portfolio Building', 'Industry Experts', 'Freelance Training']
                        ]
                    ])

                    <!-- Additional Courses -->
                    
                </div>
            </div>

            <!-- Computer Courses Tab -->
            <div class="tab-pane fade" id="computerCourses" role="tabpanel" aria-labelledby="computer-courses-tab">
                <div class="row g-4 justify-content-center">
                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'pgdca',
                            'title' => 'PGDCA (Post Graduate Diploma in Computer Application)',
                            'description' => 'Comprehensive computer application course.',
                            'duration' => '6 Months',
                            'fees' => '₹4,000',
                            'category' => 'computer',
                            'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                               'highlights' => ['Industry-Relevant Curriculum', 'Practical Lab Sessions', 'Placement Assistance', 'Government Certificate']

                        ]
                    ])

                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'web-development',
                            'title' => 'Web Development & Designing',
                            'description' => 'Full-stack web development course covering HTML5, CSS3, JavaScript, PHP, MySQL, and modern frameworks.',
                            'duration' => '6 Months',
                            'fees' => '₹6,000',
                            'category' => 'computer',
                            'image' => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                              'highlights' => ['Live Projects', 'Portfolio Building', 'Industry Experts', 'Freelance Training']

                        ]
                    ])

                   
                </div>
            </div>

            <!-- Language Courses Tab -->
            <div class="tab-pane fade" id="languageCourses" role="tabpanel" aria-labelledby="language-courses-tab">
                <div class="row g-4 justify-content-center">
                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'spoken-english',
                            'title' => 'Spoken English & Communication Skills',
                            'description' => 'Improve your English speaking, listening, writing, and presentation skills with focus on fluency and confidence building.',
                            'duration' => '3 Months',
                            'fees' => '₹4,500',
                            'category' => 'language',
                            'image' => 'https://images.unsplash.com/photo-1546410531-bb4caa6b424d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                                        'highlights' => ['Personality Development', 'Group Discussions', 'Interview Preparation', 'International Accent']

                        ]
                    ])
                </div>
            </div>

            <!-- Accounting Courses Tab -->
            <div class="tab-pane fade" id="accountingCourses" role="tabpanel" aria-labelledby="accounting-courses-tab">
                <div class="row g-4 justify-content-center">
                    @include('frontend.course-card', [
                        'course' => [
                            'id' => 'tally',
                            'title' => 'Tally ERP 9 with GST',
                            'description' => 'Complete accounting course covering Tally ERP 9, GST filing, inventory management, taxation, and financial accounting.',
                            'duration' => '3 Months',
                            'fees' => '₹2,500',
                            'category' => 'accounting',
                            'image' => 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                                        'highlights' => ['Live GST Training', 'Real Business Projects', '100% Practical', 'Job-Oriented']

                        ]
                    ])
                </div>
            </div>
        </div>
        <!-- Course list END -->

        <!-- Course Features Section -->
      
    </div>
</section>
<style>
/* Optional custom styles for better button appearance */
.nav-pill-soft .nav-link {
    padding: 0.625rem 1.5rem;
    font-weight: 500;
    border: 1px solid transparent;
    border-radius: 50px;
    transition: all 0.3s ease;
    background: rgba(var(--bs-primary-rgb), 0.1);
    color: var(--bs-primary);
}

.nav-pill-soft .nav-link:hover {
    background: rgba(var(--bs-primary-rgb), 0.15);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

.nav-pill-soft .nav-link.active {
    background: var(--bs-primary);
    color: white;
    border-color: var(--bs-primary);
    box-shadow: 0 4px 12px rgba(var(--bs-primary-rgb), 0.3);
}

.nav-pill-soft .nav-link.active:hover {
    background: var(--bs-primary);
    transform: none;
    box-shadow: 0 4px 12px rgba(var(--bs-primary-rgb), 0.3);
}
</style>

		<!-- Tabs content END -->
	</div>
</section>
<!-- =======================
Page content END -->

		<!-- Tabs content END -->
	</div>
</section>
<!-- =======================
Popular course END -->
<section class="container">
	<div class="row mb-4">
			<div class="col-lg-8 mx-auto text-center">
				<h2 class="fs-1">Why Choose Us</h2>
								<p class="mb-0">Chandan Business Management is committed to providing quality education with practical training, expert guidance, and affordable fees to help students build a successful career.
</p>
			</div>
		</div>

<section class="position-relative">
 
	<!-- Svg image decoration -->
	<div class="position-absolute bottom-0 end-0">
		<img src="assets/images/element/30.svg" class="h-300px" alt="">
	</div>

	<div class="container">
		<div class="row g-4">

			<!-- Title -->
			 

			<!-- Feature item -->
			<div class="col-sm-6 col-lg-4">
				<div class="card card-body bg-light p-4 h-100">
					<!-- Svg image decoration -->
					<figure>
						<svg class="fill-primary" width="63.28px" height="47.41px" viewBox="0 0 63.28 47.41" style="enable-background:new 0 0 63.28 47.41;">
							<path d="M61.99,43.13c-0.11,0-0.22-0.02-0.32-0.05l-13.04-4.35c-0.42-0.14-0.7-0.53-0.7-0.97V24.41c0-0.44,0.28-0.83,0.7-0.97 l13.04-4.35c0.31-0.11,0.66-0.05,0.93,0.14c0.27,0.19,0.43,0.5,0.43,0.83V42.1c0,0.33-0.16,0.64-0.43,0.83 C62.41,43.06,62.2,43.13,61.99,43.13z M49.97,37.01l10.99,3.66V21.49l-10.99,3.66V37.01z"/>
							<path d="M41.25,37.73H2.4c-0.57,0-1.03-0.46-1.03-1.03v-5.28c0-0.57,0.46-1.03,1.03-1.03h38.85c2.02,0,3.67,1.65,3.67,3.67 S43.27,37.73,41.25,37.73z M3.43,35.68h37.82c0.89,0,1.62-0.72,1.62-1.62c0-0.89-0.72-1.62-1.62-1.62H3.43V35.68z"/>
							<path d="M57.02,33.7c-0.57,0-1.03-0.46-1.03-1.03V21.72c0-0.57,0.46-1.03,1.03-1.03c0.57,0,1.03,0.46,1.03,1.03v10.95 C58.05,33.24,57.59,33.7,57.02,33.7z"/>
							<path d="M15.11,24.9c-6.2,0-11.24-5.04-11.24-11.24S8.91,2.41,15.11,2.41s11.24,5.04,11.24,11.24S21.3,24.9,15.11,24.9z  M15.11,4.47c-5.07,0-9.19,4.12-9.19,9.19c0,5.07,4.12,9.19,9.19,9.19s9.19-4.12,9.19-9.19C24.29,8.59,20.17,4.47,15.11,4.47z"/>
							<path d="M15.11,18.8c-2.84,0-5.14-2.31-5.14-5.14c0-2.84,2.31-5.14,5.14-5.14c2.84,0,5.14,2.31,5.14,5.14 C20.25,16.49,17.94,18.8,15.11,18.8z M15.11,10.57c-1.7,0-3.09,1.39-3.09,3.09c0,1.7,1.39,3.09,3.09,3.09 c1.7,0,3.09-1.39,3.09-3.09C18.19,11.95,16.81,10.57,15.11,10.57z"/>
							<path d="M35.54,18.8c-2.84,0-5.14-2.31-5.14-5.14c0-2.84,2.31-5.14,5.14-5.14c2.84,0,5.14,2.31,5.14,5.14 C40.68,16.49,38.37,18.8,35.54,18.8z M35.54,10.57c-1.7,0-3.09,1.39-3.09,3.09c0,1.7,1.39,3.09,3.09,3.09 c1.7,0,3.09-1.39,3.09-3.09C38.62,11.95,37.24,10.57,35.54,10.57z"/>
							<path d="M35.54,24.9c-6.2,0-11.24-5.04-11.24-11.24S29.34,2.41,35.54,2.41s11.24,5.04,11.24,11.24S41.73,24.9,35.54,24.9z  M35.54,4.47c-5.07,0-9.19,4.12-9.19,9.19c0,5.07,4.12,9.19,9.19,9.19s9.19-4.12,9.19-9.19C44.72,8.59,40.6,4.47,35.54,4.47z"/>
							<path d="M47.15,44.93H4.2c-1.56,0-2.83-1.27-2.83-2.83V20.06c0-1.56,1.27-2.83,2.83-2.83H6c0.57,0,1.03,0.46,1.03,1.03 c0,0.57-0.46,1.03-1.03,1.03H4.2c-0.43,0-0.77,0.35-0.77,0.77V42.1c0,0.43,0.35,0.77,0.77,0.77h42.95c0.43,0,0.77-0.35,0.77-0.77 V20.06c0-0.43-0.35-0.77-0.77-0.77h-2.51c-0.57,0-1.03-0.46-1.03-1.03c0-0.57,0.46-1.03,1.03-1.03h2.51c1.56,0,2.83,1.27,2.83,2.83 V42.1C49.97,43.66,48.71,44.93,47.15,44.93z"/>
						</svg>
					</figure>
					<h5>Watch How We Transform Careers</h5>
					<p class="mb-0">See how practical training turns students into confident professionals.
</p>
				</div>
			</div>

			<!-- Feature item -->
			<div class="col-sm-6 col-lg-4">
				<div class="card card-body bg-light p-4 h-100">
					<!-- Svg icon -->
					<figure>
						<svg class="fill-orange" width="54.22px" height="58.19px" viewBox="0 0 54.22 58.19" style="enable-background:new 0 0 54.22 58.19;">
							<path d="M27.11,9.75c-2.32,0-4.21-1.89-4.21-4.21c0-2.32,1.89-4.21,4.21-4.21c2.32,0,4.21,1.89,4.21,4.21 C31.32,7.86,29.43,9.75,27.11,9.75z M27.11,3.05c-1.37,0-2.49,1.12-2.49,2.49s1.12,2.49,2.49,2.49s2.49-1.12,2.49-2.49 S28.48,3.05,27.11,3.05z"/>
							<path d="M31.61,27.21H22.6c-0.48,0-0.86-0.39-0.86-0.86c0-0.48,0.39-0.86,0.86-0.86h9.01c0.48,0,0.86,0.39,0.86,0.86 C32.48,26.82,32.09,27.21,31.61,27.21z"/>
							<path d="M22.31,27.21c-1.51,0-1.68-0.03-1.75-0.05c-1.14-0.22-1.96-1.25-1.96-2.45v-8.63c0-2.79,2.09-5.14,4.87-5.46 c0.85-0.1,2.08-0.14,3.66-0.12c1.55-0.02,2.79,0.02,3.64,0.12c2.78,0.32,4.87,2.66,4.87,5.46v8.63c0,1.2-0.83,2.23-1.96,2.45 c-0.08,0.02-0.26,0.05-2.05,0.05c-0.48,0-0.86-0.39-0.86-0.86v-8.72c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v7.86 c0.44,0,0.81-0.01,0.91-0.02c0.28-0.05,0.52-0.38,0.52-0.75v-8.63c0-1.92-1.44-3.53-3.34-3.75c-0.78-0.09-1.94-0.13-3.44-0.11 c-1.52-0.02-2.68,0.02-3.46,0.11c-1.9,0.22-3.34,1.83-3.34,3.75v8.63c0,0.37,0.24,0.7,0.56,0.76c0.07,0.01,0.43,0.01,0.86,0.01 v-7.86c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v8.72c0,0.48-0.38,0.86-0.86,0.86C22.5,27.21,22.4,27.21,22.31,27.21 z"/>
							<path d="M13.31,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86s0.86,0.39,0.86,0.86v4.11 C14.17,56.37,13.79,56.75,13.31,56.75z"/>
							<path d="M9.51,43.26c-2.27,0-4.12-1.85-4.12-4.12s1.85-4.12,4.12-4.12c2.27,0,4.12,1.85,4.12,4.12S11.78,43.26,9.51,43.26z  M9.51,36.75c-1.32,0-2.39,1.07-2.39,2.39c0,1.32,1.07,2.39,2.39,2.39c1.32,0,2.39-1.07,2.39-2.39 C11.9,37.83,10.83,36.75,9.51,36.75z"/>
							<path d="M5.7,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v4.11 C6.57,56.37,6.18,56.75,5.7,56.75z"/>
							<path d="M30.91,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v4.11 C31.77,56.37,31.39,56.75,30.91,56.75z"/>
							<path d="M27.11,43.26c-2.27,0-4.12-1.85-4.12-4.12s1.85-4.12,4.12-4.12c2.27,0,4.12,1.85,4.12,4.12S29.38,43.26,27.11,43.26z  M27.11,36.75c-1.32,0-2.39,1.07-2.39,2.39c0,1.32,1.07,2.39,2.39,2.39s2.39-1.07,2.39-2.39C29.5,37.83,28.43,36.75,27.11,36.75z" />
							<path d="M23.31,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v4.11 C24.17,56.37,23.78,56.75,23.31,56.75z"/>
							<path d="M48.51,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v4.11 C49.38,56.37,48.99,56.75,48.51,56.75z"/>
							<path d="M44.71,43.26c-2.27,0-4.12-1.85-4.12-4.12s1.85-4.12,4.12-4.12s4.12,1.85,4.12,4.12S46.98,43.26,44.71,43.26z M44.71,36.75 c-1.32,0-2.39,1.07-2.39,2.39c0,1.32,1.07,2.39,2.39,2.39c1.32,0,2.39-1.07,2.39-2.39C47.1,37.83,46.03,36.75,44.71,36.75z"/>
							<path d="M40.91,56.75c-0.48,0-0.86-0.39-0.86-0.86v-4.11c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v4.11 C41.77,56.37,41.38,56.75,40.91,56.75z"/>
							<path d="M51.78,31.77H2.44C1.64,31.77,1,31.13,1,30.34v-3.42c0-0.79,0.64-1.44,1.44-1.44h49.35c0.79,0,1.44,0.64,1.44,1.44v3.42 C53.22,31.13,52.57,31.77,51.78,31.77z M2.72,30.05H51.5v-2.84H2.72V30.05z"/>
							<path d="M3.01,38.35c-0.48,0-0.86-0.39-0.86-0.86v-6.58c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v6.58 C3.87,37.97,3.48,38.35,3.01,38.35z"/>
							<path d="M51.21,38.35c-0.48,0-0.86-0.39-0.86-0.86v-6.58c0-0.48,0.39-0.86,0.86-0.86c0.48,0,0.86,0.39,0.86,0.86v6.58 C52.07,37.97,51.69,38.35,51.21,38.35z"/>
							<path d="M16.95,56.75H2.07c-0.48,0-0.86-0.39-0.86-0.86v-6.5c0-2.73,2.04-5.02,4.75-5.33c0.47-0.06,0.9,0.28,0.95,0.76 s-0.29,0.9-0.76,0.95c-1.84,0.21-3.23,1.77-3.23,3.62v5.63h13.16V49.4c0-1.85-1.39-3.41-3.23-3.62c-0.47-0.05-0.81-0.48-0.76-0.95 c0.05-0.47,0.49-0.81,0.95-0.76c2.71,0.31,4.75,2.6,4.75,5.33v6.5C17.81,56.37,17.42,56.75,16.95,56.75z"/>
							<path d="M34.55,56.75H19.67c-0.48,0-0.86-0.39-0.86-0.86v-6.5c0-2.73,2.04-5.02,4.75-5.33c0.47-0.06,0.9,0.28,0.95,0.76 c0.05,0.47-0.29,0.9-0.76,0.95c-1.84,0.21-3.23,1.77-3.23,3.62v5.63h13.16V49.4c0-1.85-1.39-3.41-3.23-3.62 c-0.47-0.05-0.81-0.48-0.76-0.95c0.05-0.47,0.49-0.81,0.95-0.76c2.71,0.31,4.75,2.6,4.75,5.33v6.5 C35.41,56.37,35.02,56.75,34.55,56.75z"/>
							<path d="M52.15,56.75H37.27c-0.48,0-0.86-0.39-0.86-0.86v-6.5c0-2.73,2.04-5.02,4.75-5.33c0.47-0.06,0.9,0.28,0.95,0.76 s-0.29,0.9-0.76,0.95c-1.84,0.21-3.23,1.77-3.23,3.62v5.63h13.15V49.4c0-1.85-1.39-3.41-3.23-3.62c-0.47-0.05-0.81-0.48-0.76-0.95 c0.05-0.47,0.49-0.81,0.95-0.76c2.71,0.31,4.75,2.6,4.75,5.33v6.5C53.01,56.37,52.63,56.75,52.15,56.75z"/>
						</svg>
					</figure>
					<h5>Experienced & Friendly Teachers</h5>
					<p class="mb-0">Learn from skilled instructors who explain concepts clearly and guide every student personally.
</p>
				</div>
			</div>

			<!-- Feature item -->
			<div class="col-sm-6 col-lg-4">
				<div class="card card-body bg-light p-4 h-100">
					<!-- Svg image decoration -->
					<figure>
						<svg class="fill-purple" width="54.22px" height="52.86px" viewBox="0 0 54.22 52.86" style="enable-background:new 0 0 54.22 52.86;">
							<path d="M32.48,50.83H15.21c-0.45,0-0.82-0.37-0.82-0.82v-2.73c0-1.21-0.91-2.24-2.11-2.39L9.9,44.58 c-2.02-0.26-3.54-1.99-3.54-4.03V34.8l-2.94,0.02c-0.59,0-1.11-0.3-1.41-0.81C1.72,33.5,1.72,32.9,2,32.39l2.63-4.63 c1.46-2.58,2.24-5.51,2.23-8.47c0-4.95,2.25-9.62,6.02-12.49c3.77-2.87,8.47-4.09,13.22-3.44c0.67,0.09,1.35,0.22,2,0.39 c0.44,0.11,0.7,0.56,0.59,1c-0.11,0.44-0.57,0.71-1,0.59c-0.59-0.15-1.2-0.27-1.81-0.36c-4.32-0.59-8.58,0.52-12,3.12 c-3.36,2.56-5.37,6.74-5.37,11.18c0,3.25-0.85,6.46-2.45,9.28L3.44,33.2l2.94-0.03C7.28,33.17,8,33.9,8,34.8v5.76 c0,1.21,0.91,2.24,2.11,2.39l2.38,0.31c2.02,0.26,3.54,1.99,3.54,4.03v1.9h15.62l-0.02-9.33c0-2.73,1.15-5.4,3.16-7.35 c0.66-0.64,1.27-1.33,1.81-2.07c0.27-0.37,0.78-0.45,1.15-0.18c0.37,0.27,0.45,0.79,0.18,1.15c-0.6,0.81-1.27,1.58-1.99,2.28 c-1.72,1.66-2.67,3.85-2.66,6.16l0.02,10.15c0,0.22-0.09,0.43-0.24,0.58C32.91,50.75,32.7,50.83,32.48,50.83z"/>
							<path d="M43.22,50.83H2.18c-0.45,0-0.82-0.37-0.82-0.82c0-0.45,0.37-0.82,0.82-0.82h41.04c0.45,0,0.82,0.37,0.82,0.82 C44.05,50.47,43.68,50.83,43.22,50.83z"/>
							<path d="M43.81,27.69H29.1c-0.45,0-0.82-0.37-0.82-0.82c0-0.45,0.37-0.82,0.82-0.82h14.72c0.45,0,0.82,0.37,0.82,0.82 C44.64,27.32,44.27,27.69,43.81,27.69z"/>
							<path d="M45.79,18.58H31.84c-0.45,0-0.82-0.37-0.82-0.82c0-0.45,0.37-0.82,0.82-0.82h13.95c0.45,0,0.82,0.37,0.82,0.82 C46.61,18.21,46.24,18.58,45.79,18.58z"/>
							<path d="M43.81,9.46H26.68c-0.45,0-0.82-0.37-0.82-0.82c0-0.45,0.37-0.82,0.82-0.82h17.13c0.45,0,0.82,0.37,0.82,0.82 C44.64,9.09,44.27,9.46,43.81,9.46z"/>
							<path d="M46.59,12.23c-1.98,0-3.6-1.61-3.6-3.6s1.61-3.6,3.6-3.6s3.6,1.61,3.6,3.6S48.57,12.23,46.59,12.23z M46.59,6.69 c-1.07,0-1.95,0.87-1.95,1.95c0,1.07,0.87,1.95,1.95,1.95c1.07,0,1.95-0.87,1.95-1.95C48.54,7.56,47.66,6.69,46.59,6.69z"/>
							<path d="M48.56,21.35c-1.98,0-3.6-1.61-3.6-3.6s1.61-3.6,3.6-3.6s3.6,1.61,3.6,3.6S50.55,21.35,48.56,21.35z M48.56,15.8 c-1.07,0-1.95,0.87-1.95,1.95c0,1.07,0.87,1.95,1.95,1.95c1.07,0,1.95-0.87,1.95-1.95C50.51,16.68,49.64,15.8,48.56,15.8z"/>
							<path d="M46.59,30.46c-1.98,0-3.6-1.61-3.6-3.6s1.61-3.6,3.6-3.6s3.6,1.61,3.6,3.6S48.57,30.46,46.59,30.46z M46.59,24.92 c-1.07,0-1.95,0.87-1.95,1.95s0.87,1.95,1.95,1.95c1.07,0,1.95-0.87,1.95-1.95S47.66,24.92,46.59,24.92z"/>
						</svg>
					</figure>
					<h5>Learn smarter. Grow faster.</h5>
					<p class="mb-0">Focused training designed to deliver quick, practical results.
</p>
				</div>
			</div>

			<!-- Feature item -->
			<div class="col-sm-6 col-lg-4">
				<div class="card card-body bg-light p-4 h-100">
						<!-- Svg image decoration -->
						<figure>
							<svg class="fill-warning" width="60.77px" height="52.15px" viewBox="0 0 60.77 52.15" style="enable-background:new 0 0 60.77 52.15;">
								<path d="M49.74,35.57c-3.93,0-7.13-3.2-7.13-7.13c0-3.93,3.2-7.13,7.13-7.13s7.13,3.2,7.13,7.13 C56.87,32.37,53.67,35.57,49.74,35.57z M49.74,23c-3,0-5.44,2.44-5.44,5.44c0,3,2.44,5.44,5.44,5.44c3,0,5.44-2.44,5.44-5.44 C55.19,25.44,52.74,23,49.74,23z"/>
								<path d="M49.74,38.55c-5.57,0-10.11-4.53-10.11-10.11c0-5.57,4.53-10.11,10.11-10.11c5.57,0,10.11,4.53,10.11,10.11 C59.85,34.01,55.32,38.55,49.74,38.55z M49.74,20.02c-4.64,0-8.42,3.78-8.42,8.42c0,4.64,3.78,8.42,8.42,8.42 c4.64,0,8.42-3.78,8.42-8.42C58.17,23.8,54.39,20.02,49.74,20.02z"/>
								<path d="M49.74,50.93c-1.52,0-2.76-1.24-2.76-2.76V37.51c0-0.25,0.11-0.49,0.31-0.65c0.2-0.16,0.46-0.22,0.7-0.17 c1.15,0.24,2.33,0.24,3.48,0c0.25-0.05,0.51,0.01,0.7,0.17c0.2,0.16,0.31,0.4,0.31,0.65v10.66C52.5,49.69,51.26,50.93,49.74,50.93z  M48.67,38.49v9.68c0,0.59,0.48,1.07,1.07,1.07c0.59,0,1.07-0.48,1.07-1.07v-9.68C50.1,38.57,49.39,38.57,48.67,38.49z"/>
								<path d="M55.2,21.79c-0.47,0-0.84-0.38-0.84-0.84V9.1c0-0.53-0.44-0.97-0.97-0.97h-1.13v11.15c0,0.47-0.38,0.84-0.84,0.84 s-0.84-0.38-0.84-0.84V7.29c0-0.47,0.38-0.84,0.84-0.84h1.97c1.46,0,2.65,1.19,2.65,2.66v11.85C56.04,21.42,55.66,21.79,55.2,21.79 z"/>
								<path d="M45.66,37.6H5.24c-1.46,0-2.65-1.19-2.65-2.65V9.1c0-1.46,1.19-2.66,2.65-2.66H7.2c0.47,0,0.84,0.38,0.84,0.84v25.35 c0,0.47-0.38,0.84-0.84,0.84s-0.84-0.38-0.84-0.84V8.13H5.24c-0.53,0-0.97,0.44-0.97,0.97v25.85c0,0.53,0.44,0.97,0.97,0.97h40.42 c0.47,0,0.84,0.38,0.84,0.84C46.5,37.23,46.13,37.6,45.66,37.6z"/>
								<path d="M29.31,33.47c-0.47,0-0.84-0.38-0.84-0.84V5.72c0-0.47,0.38-0.84,0.84-0.84c0.47,0,0.84,0.38,0.84,0.84v26.91 C30.15,33.1,29.78,33.47,29.31,33.47z"/>
								<path d="M31.4,37.6h-4.18c-1.13,0-2.05-0.92-2.05-2.05c0-1.15-0.93-2.08-2.08-2.08H7.2c-0.47,0-0.84-0.38-0.84-0.84V4.51 c0-0.47,0.38-0.84,0.84-0.84h12.2c2.67,0,5.35,0.27,7.97,0.8l1.93,0.39l1.93-0.39c2.62-0.53,5.3-0.8,7.97-0.8h12.21 c0.47,0,0.84,0.38,0.84,0.84v14.77c0,0.47-0.38,0.84-0.84,0.84s-0.84-0.38-0.84-0.84V5.35H39.21c-2.56,0-5.13,0.26-7.63,0.77 l-2.1,0.43c-0.11,0.02-0.22,0.02-0.33,0l-2.1-0.43c-2.51-0.51-5.08-0.77-7.64-0.77H8.05v26.44h15.04c2.07,0,3.76,1.69,3.76,3.76 c0,0.2,0.16,0.37,0.37,0.37h4.18c0.2,0,0.37-0.16,0.37-0.37c0-2.07,1.69-3.76,3.76-3.76h5.95c0.47,0,0.84,0.38,0.84,0.84 c0,0.47-0.38,0.84-0.84,0.84h-5.95c-1.15,0-2.08,0.93-2.08,2.08C33.45,36.68,32.53,37.6,31.4,37.6z"/>
								<path d="M23.35,10.56H12.01c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C24.19,10.18,23.82,10.56,23.35,10.56z"/>
								<path d="M23.35,15.25H12.01c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C24.19,14.87,23.82,15.25,23.35,15.25z"/>
								<path d="M23.35,19.93H12.01c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C24.19,19.56,23.82,19.93,23.35,19.93z"/>
								<path d="M23.35,24.62H12.01c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C24.19,24.24,23.82,24.62,23.35,24.62z"/>
								<path d="M46.61,10.56H35.27c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C47.45,10.18,47.08,10.56,46.61,10.56z"/>
								<path d="M46.61,15.25H35.27c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h11.34c0.47,0,0.84,0.38,0.84,0.84 C47.45,14.87,47.08,15.25,46.61,15.25z"/>
								<path d="M49.28,19.93H35.27c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h14.01c0.47,0,0.84,0.38,0.84,0.84 C50.13,19.56,49.75,19.93,49.28,19.93z"/>
								<path d="M41.74,24.62h-6.47c-0.47,0-0.84-0.38-0.84-0.84c0-0.47,0.38-0.84,0.84-0.84h6.47c0.47,0,0.84,0.38,0.84,0.84 C42.58,24.24,42.2,24.62,41.74,24.62z"/>
							</svg>
						</figure>
					<h5>Updated Courses & Technology</h5>
					<p class="mb-0">We teach the latest tools and techniques to match current industry requirements.
</p>
				</div>
			</div>

			<!-- Feature item -->
			<div class="col-sm-6 col-lg-4">
				<div class="card card-body bg-light p-4 h-100">
						<!-- Svg image decoration -->
						<figure>
							<svg class="fill-success" width="55.44px" height="52.15px" viewBox="0 0 55.44 52.15" style="enable-background:new 0 0 55.44 52.15;">
								<path d="M32.97,38.53c-0.78,0-1.57-0.25-2.25-0.75l-1.89-1.38c-0.74-0.54-1.73-0.54-2.47,0l-1.89,1.38c-1.37,0.99-3.13,0.99-4.5,0 c-1.37-0.99-1.91-2.67-1.39-4.28l0.72-2.23c0.28-0.87-0.02-1.81-0.76-2.35l-1.89-1.38c-1.37-0.99-1.91-2.67-1.39-4.28 c0.52-1.61,1.95-2.65,3.64-2.65h2.34c0.91,0,1.72-0.58,2-1.45l0.72-2.23c0.52-1.61,1.95-2.65,3.64-2.65c1.69,0,3.12,1.04,3.64,2.65 l0.72,2.23c0.28,0.87,1.08,1.45,2,1.45h2.34c1.69,0,3.12,1.04,3.64,2.65c0.52,1.61-0.02,3.29-1.39,4.28l-1.89,1.38 c-0.74,0.54-1.05,1.48-0.76,2.35l0.72,2.23c0.52,1.61-0.02,3.29-1.39,4.28C34.53,38.28,33.75,38.53,32.97,38.53z M27.59,34.28 c0.79,0,1.58,0.24,2.25,0.73l1.89,1.38c0.91,0.66,1.87,0.43,2.47,0c0.6-0.43,1.11-1.28,0.76-2.35l-0.72-2.23 c-0.51-1.58,0.04-3.3,1.39-4.28l1.89-1.38c0.91-0.66,0.99-1.65,0.76-2.35c-0.23-0.7-0.87-1.45-2-1.45h-2.34 c-1.66,0-3.13-1.06-3.64-2.65l-0.72-2.23c-0.35-1.07-1.26-1.45-2-1.45c-0.74,0-1.65,0.38-2,1.45l-0.72,2.23 c-0.51,1.58-1.98,2.65-3.64,2.65h-2.34c-1.13,0-1.77,0.75-2,1.45c-0.23,0.7-0.15,1.69,0.76,2.35l1.89,1.38 c1.35,0.98,1.91,2.7,1.39,4.28l-0.72,2.23c-0.35,1.07,0.17,1.92,0.76,2.35c0.6,0.43,1.56,0.66,2.47,0l1.89-1.38 C26.01,34.52,26.8,34.28,27.59,34.28z"/>
								<path d="M27.59,47.9c-11.84,0-21.48-9.64-21.48-21.48S15.74,4.94,27.59,4.94c11.84,0,21.48,9.64,21.48,21.48S39.43,47.9,27.59,47.9 z M27.59,6.66c-10.89,0-19.75,8.86-19.75,19.75c0,10.89,8.86,19.75,19.75,19.75c10.89,0,19.75-8.86,19.75-19.75 C47.34,15.52,38.48,6.66,27.59,6.66z"/>
								<path d="M52.46,27.28c-0.48,0-0.86-0.39-0.86-0.86c0-0.45-0.01-0.89-0.04-1.34c-0.03-0.48,0.34-0.88,0.82-0.91 c0.48-0.02,0.88,0.34,0.91,0.82c0.03,0.47,0.04,0.95,0.04,1.43C53.32,26.89,52.93,27.28,52.46,27.28z"/>
								<path d="M51.6,20.78c-0.38,0-0.73-0.25-0.83-0.64c-0.22-0.8-0.48-1.6-0.78-2.38c-0.17-0.45,0.05-0.95,0.49-1.12 c0.45-0.17,0.95,0.05,1.12,0.49c0.32,0.83,0.6,1.69,0.83,2.55c0.12,0.46-0.15,0.94-0.61,1.06C51.75,20.77,51.67,20.78,51.6,20.78z  M48.44,13.72c-0.28,0-0.56-0.14-0.72-0.39c-0.45-0.69-0.95-1.38-1.47-2.02c-0.3-0.37-0.24-0.92,0.13-1.22 c0.37-0.3,0.92-0.24,1.22,0.13c0.56,0.69,1.09,1.42,1.58,2.17c0.26,0.4,0.15,0.94-0.25,1.2C48.76,13.67,48.6,13.72,48.44,13.72z  M43.25,7.96c-0.19,0-0.38-0.06-0.54-0.19c-0.65-0.52-1.33-1.02-2.02-1.47c-0.4-0.26-0.51-0.8-0.25-1.2c0.26-0.4,0.8-0.51,1.2-0.25 c0.74,0.49,1.47,1.02,2.17,1.58c0.37,0.3,0.43,0.85,0.13,1.22C43.75,7.85,43.5,7.96,43.25,7.96z M36.55,4.08 c-0.1,0-0.21-0.02-0.31-0.06c-0.77-0.3-1.57-0.56-2.37-0.78c-0.46-0.12-0.73-0.6-0.61-1.06c0.12-0.46,0.6-0.73,1.06-0.61 c0.86,0.23,1.71,0.51,2.55,0.83c0.45,0.17,0.67,0.67,0.49,1.12C37.23,3.87,36.9,4.08,36.55,4.08z"/>
								<path d="M28.97,2.45c-0.49-0.03-0.94-0.04-1.38-0.04c-0.48,0-0.86-0.39-0.86-0.86c0-0.48,0.39-0.86,0.86-0.86 c0.48,0,0.96,0.01,1.43,0.04c0.48,0.03,0.84,0.43,0.82,0.91C29.81,2.09,29.43,2.45,28.97,2.45z"/>
								<path d="M27.59,52.15c-14.19,0-25.73-11.54-25.73-25.73c0-14.19,11.54-25.73,25.73-25.73c0.48,0,0.86,0.39,0.86,0.86 c0,0.48-0.39,0.86-0.86,0.86c-13.24,0-24,10.77-24,24c0,13.24,10.77,24,24,24s24-10.77,24-24c0-0.48,0.39-0.86,0.86-0.86 c0.48,0,0.86,0.39,0.86,0.86C53.32,40.61,41.78,52.15,27.59,52.15z"/>
							</svg>
						</figure>
					<h5>Certified Courses</h5>
					<p class="mb-0">Our courses are certified, helping students gain recognized qualifications for jobs and higher education.</p>
				</div>
			</div>

		</div>
	</div>
</section>
</section>
<!-- =======================
Action box START -->
<section class="pt-0">
    <div class="container position-relative">
        <!-- SVG -->
        <figure class="position-absolute top-50 start-50 translate-middle ms-3">
            <svg>
                <path d="m496 22.999c0 10.493-8.506 18.999-18.999 18.999s-19-8.506-19-18.999 8.507-18.999 19-18.999 18.999 8.506 18.999 18.999z" fill="#fff" fill-rule="evenodd" opacity=".502"/>
                <path d="m775 102.5c0 5.799-4.701 10.5-10.5 10.5-5.798 0-10.499-4.701-10.499-10.5 0-5.798 4.701-10.499 10.499-10.499 5.799 0 10.5 4.701 10.5 10.499z" fill="#fff" fill-rule="evenodd" opacity=".102"/>
                <path d="m192 102c0 6.626-5.373 11.999-12 11.999s-11.999-5.373-11.999-11.999c0-6.628 5.372-12 11.999-12s12 5.372 12 12z" fill="#fff" fill-rule="evenodd" opacity=".2"/>
                <path d="m20.499 10.25c0 5.66-4.589 10.249-10.25 10.249-5.66 0-10.249-4.589-10.249-10.249-0-5.661 4.589-10.25 10.249-10.25 5.661-0 10.25 4.589 10.25 10.25z" fill="#fff" fill-rule="evenodd" opacity=".2"/>
            </svg>
        </figure>
        
        <div class="bg-success p-4 p-sm-5 rounded-3">
            <div class="row justify-content-center position-relative">
                <!-- Svg -->
                <figure class="fill-white opacity-1 position-absolute top-50 start-0 translate-middle-y">
                    <svg width="141px" height="141px">
                        <path	d="M140.520,70.258 C140.520,109.064 109.062,140.519 70.258,140.519 C31.454,140.519 -0.004,109.064 -0.004,70.258 C-0.004,31.455 31.454,-0.003 70.258,-0.003 C109.062,-0.003 140.520,31.455 140.520,70.258 Z"/>
                    </svg>
                </figure>
                <!-- Action box -->
                <div class="col-11 position-relative">
                    <div class="row align-items-center">
                        <!-- Title -->
                        <div class="col-lg-7">
                            <h3 class="text-white">Ready to Start Your Learning Journey?</h3>
                            <p class="text-white mb-3 mb-lg-0">Join thousands of successful students who transformed their careers with our professional courses.</p>
                        </div>
                        <!-- Button -->
                        <div class="col-lg-5 text-lg-end">
                            <a href="tel:+919861961511" class="btn btn-warning btn-lg shadow-sm">
                                <i class="fas fa-phone-alt me-2"></i>Call for Admission
                            </a>
                        </div>
                    </div>
                </div>
            </div> <!-- Row END -->
        </div>
    </div>
</section>
<!-- =======================
Action box END -->

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Course tab functionality
        const courseTabs = document.querySelectorAll('#courseTabs .nav-link');
        courseTabs.forEach(tab => {
            tab.addEventListener('click', function() {
                courseTabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Register button click tracking
        const registerButtons = document.querySelectorAll('.register-course-btn');
        registerButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const courseId = this.getAttribute('data-course-id');
                const courseTitle = this.getAttribute('data-course-title');
                
                // Track in console (replace with actual analytics)
                console.log(`Register clicked for course: ${courseTitle} (${courseId})`);
                
                // You can add Google Analytics or other tracking here
                if (typeof gtag !== 'undefined') {
                    gtag('event', 'course_registration_click', {
                        'event_category': 'engagement',
                        'event_label': courseTitle,
                        'course_id': courseId
                    });
                }
                
                // Store in localStorage for later reference
                localStorage.setItem('selected_course', courseId);
                
                // For mobile, initiate call immediately
                if (/Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
                    // Mobile device
                    window.location.href = 'tel:+919861961511';
                    e.preventDefault();
                } else {
                    // Desktop - show confirmation
                    const confirmCall = confirm(`Call for ${courseTitle} admission?\n\nWe'll connect you to our admission counselor.`);
                    if (!confirmCall) {
                        e.preventDefault();
                    }
                }
            });
        });

        // Course card hover effect
        const courseCards = document.querySelectorAll('.course-card');
        courseCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-10px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });
    });
</script>
@endsection

@push('styles')
<style>
    /* Course Card Styles */
    .course-card {
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        height: 100%;
    }
    
    .course-card:hover {
        box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
    }
    
    .course-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        z-index: 1;
    }
    
    .course-image {
        height: 200px;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    
    .course-card:hover .course-image {
        transform: scale(1.05);
    }
    
    .course-price {
        font-size: 1.5rem;
        font-weight: 700;
        color: #28a745;
    }
    
    .course-duration {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    .course-category {
        background: rgba(108, 117, 125, 0.1);
        color: #6c757d;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.85rem;
    }
    
    .highlight-item {
        display: flex;
        align-items: center;
        margin-bottom: 8px;
        font-size: 0.9rem;
    }
    
    .highlight-item i {
        color: #28a745;
        margin-right: 8px;
        font-size: 0.8rem;
    }
    
    /* Register Button Styles */
    .register-course-btn {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border: none;
        border-radius: 8px;
        padding: 12px 24px;
        font-weight: 600;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        white-space: nowrap;
        display: block;
        width: 100%;
    }
    
    .register-course-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        color: white;
    }
    
    /* Nav Pills Styles */
    .nav-pills-bg-soft .nav-link {
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
        margin: 0 5px;
        border-radius: 30px;
        padding: 8px 20px;
    }
    
    .nav-pills-bg-soft .nav-link.active {
        background: linear-gradient(135deg, #0d6efd, #0a58ca);
        color: white;
        box-shadow: 0 4px 15px rgba(13, 110, 253, 0.3);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .course-card {
            margin-bottom: 20px;
        }
        
        .register-course-btn {
            padding: 10px 20px;
            font-size: 0.9rem;
        }
    }
</style>
@endpush