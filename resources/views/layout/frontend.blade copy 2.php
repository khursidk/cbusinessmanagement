<!DOCTYPE html>
<html lang="en">

 <head>
	<title>Chandan Business Management  </title>

	<!-- Meta Tags -->
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<meta name="author" content="Chandan Business Management">
	<meta name="description" content="Chandan Business Management ">

	<!-- Dark mode -->
	<script>
		const storedTheme = localStorage.getItem('theme')
 
		const getPreferredTheme = () => {
			if (storedTheme) {
				return storedTheme
			}
			return window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'light'
		}

		const setTheme = function (theme) {
			if (theme === 'auto' && window.matchMedia('(prefers-color-scheme: dark)').matches) {
				document.documentElement.setAttribute('data-bs-theme', 'dark')
			} else {
				document.documentElement.setAttribute('data-bs-theme', theme)
			}
		}

		setTheme(getPreferredTheme())

		window.addEventListener('DOMContentLoaded', () => {
		    var el = document.querySelector('.theme-icon-active');
			if(el != 'undefined' && el != null) {
				const showActiveTheme = theme => {
				const activeThemeIcon = document.querySelector('.theme-icon-active use')
				const btnToActive = document.querySelector(`[data-bs-theme-value="${theme}"]`)
				const svgOfActiveBtn = btnToActive.querySelector('.mode-switch use').getAttribute('href')

				document.querySelectorAll('[data-bs-theme-value]').forEach(element => {
					element.classList.remove('active')
				})

				btnToActive.classList.add('active')
				activeThemeIcon.setAttribute('href', svgOfActiveBtn)
			}

			window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
				if (storedTheme !== 'light' || storedTheme !== 'dark') {
					setTheme(getPreferredTheme())
				}
			})

			showActiveTheme(getPreferredTheme())

			document.querySelectorAll('[data-bs-theme-value]')
				.forEach(toggle => {
					toggle.addEventListener('click', () => {
						const theme = toggle.getAttribute('data-bs-theme-value')
						localStorage.setItem('theme', theme)
						setTheme(theme)
						showActiveTheme(theme)
					})
				})

			}
		})
		
	</script>

	<!-- Favicon -->
	<link rel="shortcut icon" href="../assets/images/favicon.ico">

	<!-- Google Font -->
	<link rel="preconnect" href="https://fonts.googleapis.com/">
	<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;700&amp;family=Roboto:wght@400;500;700&amp;display=swap">

	<!-- Plugins CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/vendor/font-awesome/css/all.min.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/bootstrap-icons/bootstrap-icons.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/tiny-slider/tiny-slider.css">
	<link rel="stylesheet" type="text/css" href="../assets/vendor/glightbox/css/glightbox.css">

	<!-- Theme CSS -->
	<link rel="stylesheet" type="text/css" href="../assets/css/style.css">

</head>

<body>

<!-- Header START -->
<!-- Header START -->
<header class="navbar-light navbar-sticky">
	<!-- Logo Nav START -->
	<nav class="navbar navbar-expand-lg py-2">
		<div class="container px-3 px-lg-4">
			<!-- Logo START -->
			<a class="navbar-brand me-0" href="index.html">
				<img class="light-mode-item navbar-brand-item" src="../assets/images/logo.jpg" alt="logo" height="45">
				<img class="dark-mode-item navbar-brand-item" src="../assets/images/logo-light.jpg" alt="logo" height="45">
			</a>
			<!-- Logo END -->

			<!-- Responsive navbar toggler -->
			<button class="navbar-toggler border-0 p-0 ms-3" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
				<span class="navbar-toggler-animation">
					<span></span>
					<span></span>
					<span></span>
				</span>
			</button>

			<!-- Main navbar START -->
			<div class="navbar-collapse collapse" id="navbarCollapse">
				<ul class="navbar-nav navbar-nav-scroll mx-auto">
					<!-- Nav item 1 Home -->
					<li class="nav-item mx-1">
						<a class="nav-link px-3 py-2 rounded-3 fw-medium" href="/" aria-haspopup="true" aria-expanded="false">
							<span class="nav-item-label">Home</span>
						</a>
					</li>
					
					<!-- Nav item 2 About -->
					<li class="nav-item mx-1">
						<a class="nav-link px-3 py-2 rounded-3 fw-medium" href="/about" aria-haspopup="true" aria-expanded="false">
							<span class="nav-item-label">About Us</span>
						</a>
					</li>
					<li class="nav-item mx-1">
						<a class="nav-link px-3 py-2 rounded-3 fw-medium" href="/courses" aria-haspopup="true" aria-expanded="false">
							<span class="nav-item-label">Courses</span>
						</a>
					</li>
					<!-- Nav item 3 Courses -->
					 
					
					<!-- Nav item 4 Gallery -->
					<li class="nav-item mx-1">
						<a class="nav-link px-3 py-2 rounded-3 fw-medium" href="/gallery" aria-haspopup="true" aria-expanded="false">
							<span class="nav-item-label">Gallery</span>
						</a>
					</li>
					
					<!-- Nav item 5 Contact -->
					<li class="nav-item mx-1">
						<a class="nav-link px-3 py-2 rounded-3 fw-medium" href="/contact" aria-haspopup="true" aria-expanded="false">
							<span class="nav-item-label">Contact Us</span>
						</a>
					</li>
				</ul>
			
			<!-- Main navbar END -->

			<!-- Right side items -->
			<div class="d-flex align-items-center ms-lg-3">
				<!-- Dark mode options START -->
				<div class="dropdown me-2 me-lg-3">
					<button class="btn btn-light btn-sm lh-1 p-2 border-0 rounded-circle" id="bd-theme"
					type="button"
					aria-expanded="false"
					data-bs-toggle="dropdown"
					data-bs-display="static">
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw theme-icon-active" viewBox="0 0 16 16">
							<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
							<use href="#"></use>
						</svg>
					</button>

					<ul class="dropdown-menu min-w-auto dropdown-menu-end" aria-labelledby="bd-theme">
						<li class="mb-1">
							<button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="light">
								<svg width="16" height="16" fill="currentColor" class="bi bi-brightness-high-fill fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M12 8a4 4 0 1 1-8 0 4 4 0 0 1 8 0zM8 0a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 0zm0 13a.5.5 0 0 1 .5.5v2a.5.5 0 0 1-1 0v-2A.5.5 0 0 1 8 13zm8-5a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2a.5.5 0 0 1 .5.5zM3 8a.5.5 0 0 1-.5.5h-2a.5.5 0 0 1 0-1h2A.5.5 0 0 1 3 8zm10.657-5.657a.5.5 0 0 1 0 .707l-1.414 1.415a.5.5 0 1 1-.707-.708l1.414-1.414a.5.5 0 0 1 .707 0zm-9.193 9.193a.5.5 0 0 1 0 .707L3.05 13.657a.5.5 0 0 1-.707-.707l1.414-1.414a.5.5 0 0 1 .707 0zm9.193 2.121a.5.5 0 0 1-.707 0l-1.414-1.414a.5.5 0 0 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .707zM4.464 4.465a.5.5 0 0 1-.707 0L2.343 3.05a.5.5 0 1 1 .707-.707l1.414 1.414a.5.5 0 0 1 0 .708z"/>
									<use href="#"></use>
								</svg>Light
							</button>
						</li>
						<li class="mb-1">
							<button type="button" class="dropdown-item d-flex align-items-center" data-bs-theme-value="dark">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-moon-stars-fill fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M6 .278a.768.768 0 0 1 .08.858 7.208 7.208 0 0 0-.878 3.46c0 4.021 3.278 7.277 7.318 7.277.527 0 1.04-.055 1.533-.16a.787.787 0 0 1 .81.316.733.733 0 0 1-.031.893A8.349 8.349 0 0 1 8.344 16C3.734 16 0 12.286 0 7.71 0 4.266 2.114 1.312 5.124.06A.752.752 0 0 1 6 .278z"/>
									<path d="M10.794 3.148a.217.217 0 0 1 .412 0l.387 1.162c.173.518.579.924 1.097 1.097l1.162.387a.217.217 0 0 1 0 .412l-1.162.387a1.734 1.734 0 0 0-1.097 1.097l-.387 1.162a.217.217 0 0 1-.412 0l-.387-1.162A1.734 1.734 0 0 0 9.31 6.593l-1.162-.387a.217.217 0 0 1 0-.412l1.162-.387a1.734 1.734 0 0 0 1.097-1.097l.387-1.162zM13.863.099a.145.145 0 0 1 .274 0l.258.774c.115.346.386.617.732.732l.774.258a.145.145 0 0 1 0 .274l-.774.258a1.156 1.156 0 0 0-.732.732l-.258.774a.145.145 0 0 1-.274 0l-.258-.774a1.156 1.156 0 0 0-.732-.732l-.774-.258a.145.145 0 0 1 0-.274l.774-.258c.346-.115.617-.386.732-.732L13.863.1z"/>
									<use href="#"></use>
								</svg>Dark
							</button>
						</li>
						<li>
							<button type="button" class="dropdown-item d-flex align-items-center active" data-bs-theme-value="auto">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-circle-half fa-fw mode-switch me-1" viewBox="0 0 16 16">
									<path d="M8 15A7 7 0 1 0 8 1v14zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16z"/>
									<use href="#"></use>
								</svg>Auto
							</button>
						</li>
					</ul>
				</div>
				<!-- Dark mode options END -->

				<!-- Signin button -->
				<div class="navbar-nav">
					<a href="/registerpage" class="text-decoration-none">
						<button class="btn btn-primary btn-sm px-4 py-2 rounded-pill fw-medium">
							Register Now
						</button>
					</a>
				</div>
			</div>
            </div>
		</div>
	</nav>
	<!-- Logo Nav END -->
</header>
<style>
/* Modern Navbar Styles with Dark Mode Support */
.navbar {
    backdrop-filter: blur(10px);
    -webkit-backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.95) !important;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease;
}

/* Dark mode styles */
[data-bs-theme="dark"] .navbar {
    background: rgba(15, 23, 42, 0.95) !important;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.2);
}

[data-bs-theme="dark"] .navbar-light {
    background: rgba(15, 23, 42, 0.95) !important;
}

.navbar-transparent {
    background: transparent !important;
    box-shadow: none;
}

[data-bs-theme="dark"] .navbar-transparent {
    background: transparent !important;
}

.navbar-sticky.navbar-light:not(.navbar-transparent) {
    background: rgba(255, 255, 255, 0.98) !important;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.1);
}

[data-bs-theme="dark"] .navbar-sticky.navbar-light:not(.navbar-transparent) {
    background: rgba(15, 23, 42, 0.98) !important;
    box-shadow: 0 2px 20px rgba(0, 0, 0, 0.3);
}

/* Nav links */
.nav-link {
    position: relative;
    transition: all 0.3s ease;
    font-weight: 500;
    color: #333 !important;
}

[data-bs-theme="dark"] .nav-link {
    color: #e2e8f0 !important;
}

.nav-link:hover, .nav-link.active {
    color: var(--bs-primary) !important;
    background: rgba(var(--bs-primary-rgb), 0.1);
}

[data-bs-theme="dark"] .nav-link:hover, 
[data-bs-theme="dark"] .nav-link.active {
    color: var(--bs-primary) !important;
    background: rgba(var(--bs-primary-rgb), 0.15);
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 2px;
    background: var(--bs-primary);
    transition: width 0.3s ease;
}

.nav-link:hover::after, .nav-link.active::after {
    width: 70%;
}

/* Dropdown menu styling */
.dropdown-menu {
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
    border-radius: 10px;
    padding: 0.5rem;
    margin-top: 0.5rem;
    background: white;
}

[data-bs-theme="dark"] .dropdown-menu {
    background: #1e293b;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    border: 1px solid #334155;
}

.dropdown-item {
    padding: 0.75rem 1rem;
    border-radius: 6px;
    font-weight: 500;
    transition: all 0.2s ease;
    color: #334155;
}

[data-bs-theme="dark"] .dropdown-item {
    color: #cbd5e1;
}

.dropdown-item:hover {
    background: rgba(var(--bs-primary-rgb), 0.1);
    color: var(--bs-primary);
}

[data-bs-theme="dark"] .dropdown-item:hover {
    background: rgba(var(--bs-primary-rgb), 0.2);
}

/* Toggler animation enhancement */
.navbar-toggler-animation span {
    background: var(--bs-primary);
    height: 2px;
    border-radius: 2px;
    transition: all 0.3s ease;
}

[data-bs-theme="dark"] .navbar-toggler-animation span {
    background: #cbd5e1;
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-animation span:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-animation span:nth-child(2) {
    opacity: 0;
}

.navbar-toggler[aria-expanded="true"] .navbar-toggler-animation span:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
}

/* Dark mode button styling */
.btn-light {
    background: #f8f9fa;
    border-color: #dee2e6;
}

[data-bs-theme="dark"] .btn-light {
    background: #334155;
    border-color: #475569;
    color: #e2e8f0;
}

[data-bs-theme="dark"] .btn-light:hover {
    background: #475569;
    color: #ffffff;
}

/* Register button enhancement */
.btn-primary {
    background: linear-gradient(135deg, var(--bs-primary), #4a6cf7);
    border: none;
    box-shadow: 0 4px 15px rgba(var(--bs-primary-rgb), 0.3);
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(var(--bs-primary-rgb), 0.4);
}

[data-bs-theme="dark"] .btn-primary {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

/* Mobile responsive adjustments */
@media (max-width: 991.98px) {
    .navbar-collapse {
        background: rgba(255, 255, 255, 0.98);
        padding: 1rem;
        border-radius: 10px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        margin-top: 1rem;
    }
    
    [data-bs-theme="dark"] .navbar-collapse {
        background: rgba(15, 23, 42, 0.98);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
    }
    
    .nav-item {
        margin: 0.25rem 0;
    }
    
    .nav-link {
        padding: 0.75rem 1rem !important;
        border-radius: 8px;
    }
    
    .dropdown-menu {
        box-shadow: none;
        border-left: 2px solid var(--bs-primary);
        margin-left: 1rem;
        background: transparent;
    }
    
    [data-bs-theme="dark"] .dropdown-menu {
        background: rgba(15, 23, 42, 0.9);
    }
}
</style>
<!-- Header END -->
 <!-- **************** MAIN CONTENT START **************** -->
<main  >
 
  @yield('content')

</main>
<!-- **************** MAIN CONTENT END **************** -->

<!-- =======================
Footer START -->
<footer class="pt-5">
	<div class="container">
		<!-- Row START -->
		<div class="row g-4">

			<!-- Widget 1 START -->
			<div class="col-lg-3">
				<!-- logo -->
				<a class="me-0" href="index.html">
					<img class="light-mode-item h-40px" src="../assets/images/logo.jpg" alt="logo">
					<img class="dark-mode-item h-40px" src="../assets/images/logo-light.jpg" alt="logo">
				</a>
				<p class="my-3">Chandan Business Management education theme, built specifically for the education centers which is dedicated to teaching and involve learners.</p>
				<!-- Social media icon -->
				<ul class="list-inline mb-0 mt-3">
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-facebook" href="#"><i class="fab fa-fw fa-facebook-f"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-instagram" href="#"><i class="fab fa-fw fa-instagram"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-twitter" href="#"><i class="fab fa-fw fa-twitter"></i></a> </li>
					<li class="list-inline-item"> <a class="btn btn-white btn-sm shadow px-2 text-linkedin" href="#"><i class="fab fa-fw fa-linkedin-in"></i></a> </li>
				</ul>
			</div>
			<!-- Widget 1 END -->

			<!-- Widget 2 START -->
			<div class="col-lg-6">
				<div class="row g-4">
					<!-- Link block -->
					<div class="col-6 col-md-6">
						<h5 class="mb-2 mb-md-4">Company</h5>
						<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="/about">About us</a></li>
							<li class="nav-item"><a class="nav-link" href="/contact">Contact us</a></li>
							<li class="nav-item"><a class="nav-link" href="/gallery">Gallery</a></li>
							<li class="nav-item"><a class="nav-link" href="/courses">Courses</a></li>
							 
						</ul>
					</div>
				 

					<!-- Link block -->
					<div class="col-6 col-md-6">
						<h5 class="mb-2 mb-md-4">Quick Link</h5>
						<ul class="nav flex-column">
							<li class="nav-item"><a class="nav-link" href="/registerpage">Register Now</a></li>
							<li class="nav-item"><a class="nav-link" href="#">How to guide</a></li>
							<li class="nav-item"><a class="nav-link" href="#">Terms &amp; Conditions</a></li>
						</ul>
					</div>
				</div>
			</div>
			<!-- Widget 2 END -->

			<!-- Widget 3 START -->
			<div class="col-lg-3">
				<h5 class="mb-2 mb-md-4">Contact</h5>
				<!-- Time -->
				<p class="mb-2">
					Toll free:<span class="h6 fw-light ms-2">+91 9861961511</span>
					<span class="d-block small">(9:AM to 8:PM IST)</span>
				</p>

				<p class="mb-0">Email:<span class="h6 fw-light ms-2">example@gmail.com</span></p>
				<p class="mb-0">Address 1:<span class="h6 fw-light ms-2">L3/145, Acharya Vihar</span></p>
				<p class="mb-0">Address 2:<span class="h6 fw-light ms-2">#374, Vani vihar </span></p>
 
			</div> 
			<!-- Widget 3 END -->
		</div><!-- Row END -->

		<!-- Divider -->
		<hr class="mt-4 mb-0">
{{-- WhatsApp Floating Button with Animation --}}
<div class="whatsapp-wrapper">
    <a href="https://wa.me/919861961511?text=Hello%20CJ%20Classes,%20I%20have%20a%20question%20about%20your%20courses." 
       class="whatsapp-float-btn" 
       target="_blank" 
       rel="noopener noreferrer"
       data-whatsapp-number="+919861961511"
       data-default-message="Hello Chandan Business Management, I have a question about your courses."
       onclick="trackWhatsAppClick()">
        <i class="fab fa-whatsapp"></i>
        <span class="notification-badge" id="whatsappNotification">1</span>
        <span class="tooltip-text">Message us on WhatsApp</span>
    </a>
    
    {{-- Optional: WhatsApp Modal for multiple options --}}
    <div class="whatsapp-options d-none" id="whatsappOptions">
        <div class="whatsapp-option">
            <a href="https://wa.me/919861961511?text=Hello,%20I%20want%20information%20about%20courses" target="_blank">
                <i class="fas fa-graduation-cap"></i>
                <span>Course Inquiry</span>
            </a>
        </div>
        <div class="whatsapp-option">
            <a href="https://wa.me/919861961511?text=Hello,%20I%20want%20to%20admission%20in%20CJ%20Classes" target="_blank">
                <i class="fas fa-user-plus"></i>
                <span>Admission</span>
            </a>
        </div>
        <div class="whatsapp-option">
            <a href="https://wa.me/919861961511?text=Hello,%20I%20need%20support" target="_blank">
                <i class="fas fa-headset"></i>
                <span>Support</span>
            </a>
        </div>
    </div>
</div>

<style>
    .whatsapp-wrapper {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 9999;
    }
    
    .whatsapp-float-btn {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 65px;
        height: 65px;
        background: linear-gradient(135deg, #25D366, #128C7E);
        border-radius: 50%;
        box-shadow: 0 5px 25px rgba(37, 211, 102, 0.4);
        transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        text-decoration: none;
        position: relative;
        animation: pulse 2s infinite;
    }
    
    .whatsapp-float-btn:hover {
        transform: scale(1.15) rotate(5deg);
        box-shadow: 0 8px 35px rgba(37, 211, 102, 0.6);
        background: linear-gradient(135deg, #128C7E, #075E54);
    }
    
    .whatsapp-float-btn i {
        font-size: 34px;
        color: white;
        transition: transform 0.3s ease;
    }
    
    .whatsapp-float-btn:hover i {
        transform: scale(1.2);
    }
    
    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        background: #FF3B30;
        color: white;
        font-size: 12px;
        font-weight: bold;
        width: 22px;
        height: 22px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: bounce 1s infinite alternate;
    }
    
    .tooltip-text {
        position: absolute;
        right: 75px;
        background: rgba(0, 0, 0, 0.8);
        color: white;
        padding: 8px 15px;
        border-radius: 4px;
        font-size: 13px;
        white-space: nowrap;
        opacity: 0;
        transform: translateX(10px);
        transition: all 0.3s ease;
        pointer-events: none;
    }
    
    .whatsapp-float-btn:hover .tooltip-text {
        opacity: 1;
        transform: translateX(0);
    }
    
    .whatsapp-options {
        position: absolute;
        bottom: 75px;
        right: 0;
        background: white;
        border-radius: 10px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.15);
        padding: 10px;
        min-width: 180px;
    }
    
    .whatsapp-option {
        margin: 5px 0;
    }
    
    .whatsapp-option a {
        display: flex;
        align-items: center;
        padding: 8px 12px;
        border-radius: 5px;
        text-decoration: none;
        color: #333;
        transition: background 0.3s ease;
    }
    
    .whatsapp-option a:hover {
        background: #f5f5f5;
    }
    
    .whatsapp-option i {
        margin-right: 10px;
        color: #25D366;
        font-size: 16px;
    }
    
    /* Animations */
    @keyframes pulse {
        0% {
            box-shadow: 0 0 0 0 rgba(37, 211, 102, 0.7);
        }
        70% {
            box-shadow: 0 0 0 10px rgba(37, 211, 102, 0);
        }
        100% {
            box-shadow: 0 0 0 0 rgba(37, 211, 102, 0);
        }
    }
    
    @keyframes bounce {
        from {
            transform: translateY(0);
        }
        to {
            transform: translateY(-5px);
        }
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .whatsapp-wrapper {
            bottom: 15px;
            right: 15px;
        }
        
        .whatsapp-float-btn {
            width: 60px;
            height: 60px;
        }
        
        .whatsapp-float-btn i {
            font-size: 30px;
        }
        
        .tooltip-text {
            display: none;
        }
        
        .notification-badge {
            width: 20px;
            height: 20px;
            font-size: 11px;
        }
    }
    
    @media (max-width: 480px) {
        .whatsapp-wrapper {
            bottom: 10px;
            right: 10px;
        }
        
        .whatsapp-float-btn {
            width: 55px;
            height: 55px;
        }
        
        .whatsapp-float-btn i {
            font-size: 26px;
        }
    }
</style>

<script>
    function trackWhatsAppClick() {
        // Track WhatsApp click (you can use Google Analytics or custom tracking)
        console.log('WhatsApp clicked - Opening chat');
        
        // Remove notification badge after click
        const badge = document.getElementById('whatsappNotification');
        if (badge) {
            badge.style.display = 'none';
        }
        
        // Optional: Store in localStorage that user clicked
        localStorage.setItem('whatsapp_clicked', 'true');
        
        // Optional: Send to Google Analytics
        if (typeof gtag !== 'undefined') {
            gtag('event', 'whatsapp_click', {
                'event_category': 'engagement',
                'event_label': 'WhatsApp Button Click'
            });
        }
    }
    
    // Hide notification after 5 seconds (optional)
    setTimeout(() => {
        const badge = document.getElementById('whatsappNotification');
        if (badge) {
            badge.style.opacity = '0.5';
        }
    }, 5000);
</script>
		<!-- Bottom footer -->
		<div class="py-3">
			<div class="container px-0">
				<div class="d-lg-flex justify-content-between align-items-center py-3 text-center text-md-left">
					<!-- copyright text -->
					<div class="text-body text-primary-hover"> Copyrights © {{ date('Y') }} Chandan Business Management. Build by <a href="https://www.lealavatechnologies.com/" target="_blank" class="text-body">Lealava Technologies</a></div>
					<!-- copyright links-->
					<div class="justify-content-center mt-3 mt-lg-0">
						<ul class="nav list-inline justify-content-center mb-0">
							<li class="list-inline-item">
								<!-- Language selector -->
								 
							</li>
						 					</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
</footer>
<!-- =======================
Footer END -->

<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short position-absolute top-50 start-50 translate-middle"></i></div>

<!-- Bootstrap JS -->
<script src="../assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

<!-- Vendors -->
<script src="../assets/vendor/tiny-slider/tiny-slider.js"></script>
<script src="../assets/vendor/glightbox/js/glightbox.js"></script>
<script src="../assets/vendor/purecounterjs/dist/purecounter_vanilla.js"></script>

<!-- Template Functions -->
<script src="../assets/js/functions.js"></script>

</body>

 </html>
