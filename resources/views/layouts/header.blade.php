<!-- TOP BAR -->
<div class="top-bar">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2 py-1">
        <div class="d-flex align-items-center gap-3 flex-wrap text-dark small font-semibold">
            <span class="d-flex align-items-center gap-1 text-dark">
                <i class="bi bi-geo-alt-fill text-blue"></i> Yashoda Nagar, Kanpur, Uttar Pradesh
            </span>
            <span class="d-flex align-items-center gap-1 text-dark">
                <i class="bi bi-telephone-fill text-blue"></i> <a href="tel:+916394296293" class="text-dark">+91 63942 96293</a>
            </span>
            <span class="d-flex align-items-center gap-1 text-dark">
                <i class="bi bi-envelope-fill text-blue"></i> <a href="mailto:digicoderstech@gmail.com" class="text-dark">digicoderstech@gmail.com</a>
            </span>
        </div>
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <a href="https://thedigicoders.com/registration" target="_blank" rel="noopener noreferrer" class="badge-admissions d-inline-flex align-items-center gap-1 text-decoration-none">
                <i class="bi bi-rocket-takeoff-fill"></i> Admissions Open for Winter Training 2027 – Enroll Now!
            </a>
            <div class="social-icons">
                <a href="https://www.whatsapp.com/channel/0029VaDTIxW5EjxzOyubYT3l" target="_blank" class="social-icon-box whatsapp" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                <a href="https://www.instagram.com/digicoderstech" target="_blank" class="social-icon-box" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://www.facebook.com/DigiCodersTech/" target="_blank" class="social-icon-box" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.youtube.com/@digicoders" target="_blank" class="social-icon-box" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                <a href="https://www.linkedin.com/company/digicoders/" target="_blank" class="social-icon-box" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
            </div>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg sticky-top sticky-navbar">
    <div class="container">
        <div class="navbar-container-glass">
            <a class="navbar-brand d-flex align-items-center" href="{{ url('/') }}" aria-label="DigiCoders Home">
                <img src="{{ asset('logo-light.png') }}" alt="DigiCoders Technologies Logo" height="52" class="d-inline-block align-top">
            </a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-1 align-items-center">
                    <li class="nav-item"><a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                    <li class="nav-item dropdown hover-dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center gap-1" href="javascript:void(0)" data-bs-toggle="dropdown">
                            Training <i class="bi bi-chevron-down small"></i>
                        </a>
                        <ul class="dropdown-menu border-0 shadow-sm rounded-3">
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/vocationaltraining" target="_blank" rel="noopener noreferrer">Vocational Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/summertraining" target="_blank" rel="noopener noreferrer">Summer Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/wintertraining" target="_blank" rel="noopener noreferrer">Winter Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/industrialtraining" target="_blank" rel="noopener noreferrer">Industrial Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/apprenticeshiptraining" target="_blank" rel="noopener noreferrer">Apprenticeship Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/internshiptraining" target="_blank" rel="noopener noreferrer">Internship Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/projecttraining" target="_blank" rel="noopener noreferrer">Project Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/syllabustraining" target="_blank" rel="noopener noreferrer">Syllabus Training</a></li>
                            <li><a class="dropdown-item" href="https://thedigicoders.com/home/facultytraining" target="_blank" rel="noopener noreferrer">Faculty Training</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="https://thedigicoders.com/placement" target="_blank">Placements</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://thedigicoders.com/gallery" target="_blank">Gallery</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://thedigicoders.com/contact" target="_blank">Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="https://thedigicoders.com/registration" target="_blank">Registration</a></li>
                    <li class="nav-item"><a class="nav-link {{ Request::is('blog') || Request::is('blog/*') || Request::is('blogs') || Request::is('blogs/*') ? 'active' : '' }}" href="{{ url('/blogs') }}">Blogs</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <a href="https://thedigicoders.com/verify-certificate" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary rounded-[6px] px-3 py-2 fw-semibold">
                        Verify Certificate <i class="bi bi-patch-check-fill ms-1"></i>
                    </a>
                    <a href="https://thedigicoders.com/registration" target="_blank" class="btn btn-enquiry">
                        Enroll Now <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
