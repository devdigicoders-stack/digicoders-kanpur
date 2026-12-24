<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-SREDRT6P53"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-SREDRT6P53');
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <!-- SEO Meta Tags -->
    <title>Technical Training Blogs, Coding Tutorials & Project Guides | DigiCoders Kanpur</title>
    <meta name="title" content="Technical Training Blogs, Coding Tutorials & Project Guides | DigiCoders Kanpur">
    <meta name="description"
        content="Explore expert technical training tutorials, coding guidelines, Summer/Winter industrial internship project logs, and programming tips written by trainers at DigiCoders Technologies Kanpur.">
    <meta name="keywords"
        content="technical training blog, coding tutorials kanpur, programming guides, software training kanpur, summer training, industrial training internship, web development blogs, digicoders blog">
    <meta name="robots" content="index, follow">
    <meta name="author" content="DigiCoders Technologies Pvt. Ltd.">
    <meta name="publisher" content="DigiCoders Technologies Pvt. Ltd.">
    <meta name="theme-color" content="#006DAB">
    <meta http-equiv="content-language" content="en-IN">

    <!-- Geo Tags (Local SEO) -->
    <meta name="geo.region" content="IN-UP">
    <meta name="geo.placename" content="Kanpur">
    <meta name="geo.position" content="26.4499;80.3319">
    <meta name="ICBM" content="26.4499,80.3319">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Technical Training Blogs, Coding Tutorials & Project Guides | DigiCoders Kanpur">
    <meta property="og:description"
        content="Explore expert technical training tutorials, coding guidelines, Summer/Winter industrial internship project logs, and programming tips written by trainers at DigiCoders Technologies Kanpur.">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="DigiCoders Technologies">
    <meta property="og:image" content="{{ asset('favicon.png') }}">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title"
        content="Technical Training Blogs, Coding Tutorials & Project Guides | DigiCoders Kanpur">
    <meta name="twitter:description"
        content="Explore expert technical training tutorials, coding guidelines, Summer/Winter industrial internship project logs, and programming tips written by trainers at DigiCoders Technologies Kanpur.">
    <meta name="twitter:image" content="{{ asset('favicon.png') }}">

    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Montserrat:wght@500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS Library CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" />

    <!-- Style System -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* Scoped Premium Blog Styles */
        :root {
            --blue: #006DAB;
            --orange: #E76028;
            --green: #00964C;
        }

        .blog-hero-section {
            padding: 20px 0 10px 0;
            background: linear-gradient(180deg, rgba(0, 109, 171, 0.04) 0%, rgba(255, 255, 255, 0) 100%);
            position: relative;
            z-index: 1;
        }

        .blog-card-grid {
            transition: all 0.3s ease;
        }

        .blog-premium-card-item {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 109, 171, 0.08);
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            backdrop-filter: blur(10px);
        }

        .blog-premium-card-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0, 109, 171, 0.08);
            border-color: rgba(0, 109, 171, 0.15);
        }

        .blog-img-box {
            position: relative;
            overflow: hidden;
            aspect-ratio: 16 / 9;
        }

        .blog-img-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .blog-premium-card-item:hover .blog-img-box img {
            transform: scale(1.06);
        }

        .blog-badge-tag {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            background: transparent;
            border: 1px solid;
            display: inline-block;
        }

        .tag-default {
            border-color: var(--blue);
            color: var(--blue);
        }

        .tag-orange {
            border-color: var(--orange);
            color: var(--orange);
        }

        .tag-green {
            border-color: var(--green);
            color: var(--green);
        }

        .blog-content-box {
            padding: 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .blog-meta-date {
            font-size: 0.8rem;
            color: #6c757d;
            margin-bottom: 12px;
        }

        .blog-item-title {
            font-size: 1.2rem;
            font-weight: 700;
            line-height: 1.4;
            margin-bottom: 12px;
            color: #212529;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 3.36rem;
            transition: color 0.2s ease;
        }

        .blog-item-title a {
            text-decoration: none;
            color: inherit;
        }

        .blog-item-title a:hover {
            color: var(--blue);
        }

        .blog-item-desc {
            font-size: 0.9rem;
            color: #6c757d;
            line-height: 1.6;
            margin-bottom: 20px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 4.32rem;
        }

        .blog-item-footer {
            margin-top: auto;
            padding-top: 15px;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .blog-read-btn {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--blue);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: gap 0.2s ease;
        }

        .blog-read-btn:hover {
            gap: 10px;
            color: var(--orange);
        }

        /* Filter Toolbar Styles */
        .filter-toolbar-wrap {
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(0, 109, 171, 0.08);
            border-radius: 20px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            margin-bottom: 40px;
        }

        .blog-search-control {
            border: 1px solid rgba(0, 109, 171, 0.15);
            border-radius: 12px;
            padding: 12px 18px 12px 42px;
            font-size: 0.95rem;
            box-shadow: none;
            transition: all 0.3s ease;
            background: #fff;
        }

        .blog-search-control:focus {
            border-color: var(--blue);
            box-shadow: 0 0 0 3px rgba(0, 109, 171, 0.1);
        }

        .search-icon-wrap {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
            pointer-events: none;
        }

        .blog-category-pill {
            border: 1px solid rgba(0, 109, 171, 0.15);
            background: #fff;
            color: #495057;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
        }

        .blog-category-pill:hover {
            background: rgba(0, 109, 171, 0.04);
            border-color: var(--blue);
            color: var(--blue);
        }

        .blog-category-pill.active {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 109, 171, 0.2);
        }

        /* Paginate Styles */
        .blog-pagination-container {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 50px;
        }

        .blog-paginate-btn {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            border: 1px solid rgba(0, 109, 171, 0.15);
            background: #fff;
            color: #495057;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .blog-paginate-btn:hover:not(.disabled) {
            border-color: var(--blue);
            color: var(--blue);
            background: rgba(0, 109, 171, 0.04);
        }

        .blog-paginate-btn.active {
            background: var(--blue);
            color: #fff;
            border-color: var(--blue);
            box-shadow: 0 4px 12px rgba(0, 109, 171, 0.2);
        }

        .blog-paginate-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Skeleton Animation */
        .blog-skeleton-card {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 0, 0, 0.05);
            border-radius: 16px;
            height: 380px;
            position: relative;
            overflow: hidden;
        }

        .blog-skeleton-card::after {
            content: "";
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.5), transparent);
            transform: translateX(-100%);
            animation: skeletonLoading 1.5s infinite;
        }

        @keyframes skeletonLoading {
            100% {
                transform: translateX(100%);
            }
        }
    </style>
</head>

<body>

    <!-- Premium Preloader -->
    <div id="premium-preloader">
        <div class="loader-content">
            <div class="loader-circle"></div>
            <img src="{{ asset('favicon.png') }}" alt="Loading" class="loader-icon">
        </div>
    </div>

    <!-- Aurora Shapes Background -->
    <div class="aurora-bg">
        <div class="aurora-sphere sphere-orange"></div>
        <div class="aurora-sphere sphere-blue"></div>
        <div class="aurora-sphere sphere-green"></div>
    </div>

    @include('layouts.header')

    <!-- HERO SECTION -->
    <section class="blog-hero-section">
        <div class="container text-center" data-aos="fade-up">
            <span class="badge bg-green-subtle text-green px-3 py-2 rounded-pill mb-2 font-semibold">Knowledge
                Hub</span>
            <h1 class="display-4 font-bold text-dark mb-3">Our Latest Tech Blogs</h1>
            <p class="text-secondary col-lg-7 mx-auto leading-relaxed">
                Stay updated with modern technologies, framework guidelines, coding tutorials, and professional
                developer tips compiled by our senior training experts.
            </p>
        </div>
    </section>

    <!-- BLOG WRAPPER -->
    <section class="pb-5">
        <div class="container">

            <!-- Filter Toolbar -->
            <div class="filter-toolbar-wrap" data-aos="fade-up">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-4">
                        <div class="position-relative">
                            <span class="search-icon-wrap"><i class="bi bi-search"></i></span>
                            <input type="text" id="blogSearchInput" class="form-control blog-search-control"
                                placeholder="Search blog articles...">
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="d-flex gap-2 overflow-x-auto pb-1" id="categoryTabs">
                            <span class="blog-category-pill active" data-category="all">All Articles</span>
                            <span class="blog-category-pill" data-category="mern">MERN Stack</span>
                            <span class="blog-category-pill" data-category="laravel">PHP & Laravel</span>
                            <span class="blog-category-pill" data-category="python">Python Dev</span>
                            <span class="blog-category-pill" data-category="android">Android & Flutter</span>
                            <span class="blog-category-pill" data-category="trends">Tech Trends</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading Skeletons -->
            <div id="blogGridSkeletons" class="row g-4 mb-5">
                <div class="col-md-6 col-lg-4">
                    <div class="blog-skeleton-card"></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="blog-skeleton-card"></div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="blog-skeleton-card"></div>
                </div>
            </div>

            <!-- No Blogs Alert -->
            <div id="noBlogsAlert" class="alert alert-info text-center py-4 d-none mb-5" role="alert">
                <i class="bi bi-info-circle fs-3 d-block mb-2"></i>
                No matching blog articles found. Please try a different search or filter.
            </div>

            <!-- Blog Grid -->
            <div id="blogGridContainer" class="row g-4 blog-card-grid d-none">
                <!-- Dynamic cards injected here -->
            </div>

            <!-- Pagination -->
            <div id="blogPagination" class="blog-pagination-container d-none">

            </div>

        </div>
    </section>

    @include('layouts.footer')

    <!-- Script assets -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Preloader fadeout
            const hidePreloader = () => {
                const preloader = document.getElementById('premium-preloader');
                if (preloader && !preloader.classList.contains('fade-out')) {
                    preloader.classList.add('fade-out');
                    setTimeout(() => {
                        preloader.style.display = 'none';
                        if (typeof AOS !== 'undefined' && typeof AOS.refresh === 'function') {
                            AOS.refresh();
                        }
                        window.dispatchEvent(new Event('scroll'));
                    }, 500);
                }
            };

            if (document.readyState === 'complete') {
                hidePreloader();
            } else {
                window.addEventListener('load', hidePreloader);
                // Fallback: hide preloader after 2.5 seconds anyway to ensure content displays
                setTimeout(hidePreloader, 2500);
            }

            // AOS Animation
            AOS.init({
                duration: 800,
                once: true
            });

            // Fallback: If AOS library is not loaded, force show all elements immediately so they aren't hidden
            if (typeof AOS === 'undefined') {
                document.querySelectorAll('[data-aos]').forEach(function (el) {
                    el.style.opacity = '1';
                    el.style.transform = 'none';
                    el.style.transition = 'none';
                });
            }

            // Back to Top button logic
            const backToTopBtn = document.getElementById('backToTopBtn');
            const scrollPercentText = document.getElementById('scrollPercentText');
            const progressCirclePath = document.querySelector('.premium-back-to-top path');

            if (backToTopBtn && progressCirclePath) {
                const pathLength = progressCirclePath.getTotalLength();
                progressCirclePath.style.strokeDasharray = pathLength + ' ' + pathLength;
                progressCirclePath.style.strokeDashoffset = pathLength;

                window.addEventListener('scroll', () => {
                    const scrollDistance = window.scrollY;
                    const documentHeight = document.documentElement.scrollHeight - window.innerHeight;
                    const scrollPercent = Math.round((scrollDistance / documentHeight) * 100);

                    if (scrollDistance > 300) {
                        backToTopBtn.classList.add('show');
                    } else {
                        backToTopBtn.classList.remove('show');
                    }

                    if (scrollPercentText) scrollPercentText.textContent = isNaN(scrollPercent) ? 0 : scrollPercent;

                    const draw = pathLength * (scrollDistance / documentHeight);
                    progressCirclePath.style.strokeDashoffset = pathLength - draw;
                });

                backToTopBtn.addEventListener('click', () => {
                    window.scrollTo({
                        top: 0,
                        behavior: 'smooth'
                    });
                });
            }

            // API Fetching & Logic variables
            let allBlogs = [];
            let filteredBlogs = [];
            let currentPage = 1;
            const itemsPerPage = 9;
            let activeCategory = 'all';
            let searchQuery = '';

            const skeletonContainer = document.getElementById('blogGridSkeletons');
            const gridContainer = document.getElementById('blogGridContainer');
            const paginationContainer = document.getElementById('blogPagination');
            const alertContainer = document.getElementById('noBlogsAlert');

            // Category assignment based on keywords in title/content
            const getBlogCategory = (title, content) => {
                const searchString = (title + ' ' + content).toLowerCase();
                if (searchString.includes('mern') || searchString.includes('react') || searchString.includes('node') || searchString.includes('express') || searchString.includes('mongodb')) {
                    return 'mern';
                }
                if (searchString.includes('php') || searchString.includes('laravel') || searchString.includes('codeigniter')) {
                    return 'laravel';
                }
                if (searchString.includes('python') || searchString.includes('django') || searchString.includes('flask') || searchString.includes('machine learning') || searchString.includes('data science')) {
                    return 'python';
                }
                if (searchString.includes('android') || searchString.includes('flutter') || searchString.includes('mobile app') || searchString.includes('kotlin') || searchString.includes('java')) {
                    return 'android';
                }
                return 'trends'; // Fallback to trends
            };

            const getBadgeClass = (category) => {
                switch (category) {
                    case 'mern': return 'tag-green';
                    case 'laravel': return 'tag-orange';
                    case 'python': return 'tag-default';
                    case 'android': return 'tag-green';
                    default: return 'tag-orange';
                }
            };

            const getCategoryLabel = (category) => {
                switch (category) {
                    case 'mern': return 'MERN Stack';
                    case 'laravel': return 'PHP & Laravel';
                    case 'python': return 'Python Dev';
                    case 'android': return 'Android & Flutter';
                    default: return 'Tech Trends';
                }
            };

            // Main API Fetch
            const fetchBlogs = async () => {
                const urls = [
                    'http://localhost/thedigicoders-com/api/blogs?location=kanpur',
                    'https://thedigicoders.com/api/blogs',
                    'http://thedigicoders.com/api/blogs'
                ];

                let data = null;
                for (const url of urls) {
                    try {
                        const res = await fetch(url);
                        if (res.ok) {
                            data = await res.json();
                            break;
                        }
                    } catch (e) {
                        console.warn('API error fetching from ' + url, e);
                    }
                }

                if (!data) {
                    // Fallback to offline / mock
                    skeletonContainer.classList.add('d-none');
                    alertContainer.classList.remove('d-none');
                    alertContainer.innerHTML = `<i class="bi bi-exclamation-triangle fs-3 d-block mb-2"></i> Error loading blogs. Please verify your connection and try again.`;
                    return;
                }

                // Filter active blogs for 'kanpur'
                allBlogs = data.filter(item => {
                    const statusMatch = item.status === 'true';
                    const locationVal = (item.location || item.city || item.branch || '').toLowerCase();
                    return statusMatch && locationVal.includes('kanpur');
                }).map(item => {
                    // Attach a client-side categorized key
                    return {
                        ...item,
                        computedCategory: getBlogCategory(item.title, item.content)
                    };
                });

                applyFilters();
            };

            // Filtering logic
            const applyFilters = () => {
                filteredBlogs = allBlogs.filter(blog => {
                    const cleanTitle = blog.title.replace(/<\/?[^>]+(>|$)/g, "").toLowerCase();
                    const cleanContent = blog.content.replace(/<\/?[^>]+(>|$)/g, "").toLowerCase();
                    const matchesSearch = cleanTitle.includes(searchQuery) || cleanContent.includes(searchQuery);

                    const matchesCategory = activeCategory === 'all' || blog.computedCategory === activeCategory;

                    return matchesSearch && matchesCategory;
                });

                currentPage = 1;
                renderGrid();
            };

            // Date Formatter
            const formatDate = (dateStr) => {
                try {
                    const date = new Date(dateStr);
                    return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
                } catch (e) {
                    return dateStr;
                }
            };

            // Render Blog Cards
            const renderGrid = () => {
                skeletonContainer.classList.add('d-none');
                gridContainer.innerHTML = '';

                if (filteredBlogs.length === 0) {
                    gridContainer.classList.add('d-none');
                    paginationContainer.classList.add('d-none');
                    alertContainer.classList.remove('d-none');
                    return;
                }

                alertContainer.classList.add('d-none');
                gridContainer.classList.remove('d-none');

                const startIndex = (currentPage - 1) * itemsPerPage;
                const endIndex = startIndex + itemsPerPage;
                const pageItems = filteredBlogs.slice(startIndex, endIndex);

                pageItems.forEach((item, index) => {
                    const cleanTitle = item.title.replace(/<\/?[^>]+(>|$)/g, "");
                    const cleanDesc = item.meta_description || item.content.replace(/<\/?[^>]+(>|$)/g, "").substring(0, 130) + '...';

                    const cardCol = document.createElement('div');
                    cardCol.className = 'col-md-6 col-lg-4';
                    cardCol.setAttribute('data-aos', 'fade-up');
                    cardCol.setAttribute('data-aos-delay', (index % 3) * 100);

                    const detailUrl = `{{ url('/blogs') }}/${item.url}`;

                    cardCol.innerHTML = `
                        <div class="blog-premium-card-item">
                            <div class="blog-img-box">
                                <img src="${item.img}" alt="${cleanTitle}" onerror="this.src='https://thedigicoders.com/public/uploads/blog/default.png';">
                            </div>
                            <div class="blog-content-box">
                                <div class="blog-meta-date d-flex align-items-center justify-content-between">
                                    <span><i class="bi bi-calendar3"></i> ${formatDate(item.date)}</span>
                                    <span class="blog-badge-tag ${getBadgeClass(item.computedCategory)}">${getCategoryLabel(item.computedCategory)}</span>
                                </div>
                                <h4 class="blog-item-title" title="${cleanTitle}">
                                    <a href="${detailUrl}">${cleanTitle}</a>
                                </h4>
                                <p class="blog-item-desc">${cleanDesc}</p>
                                <div class="blog-item-footer">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="small text-secondary"><i class="bi bi-person-fill text-blue"></i> DigiCoders</span>
                                        <span class="small text-secondary"><i class="bi bi-eye text-blue"></i> ${item.views_count ?? item.views ?? 0}</span>
                                    </div>
                                    <a href="${detailUrl}" class="blog-read-btn">
                                        Read Post <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    `;
                    gridContainer.appendChild(cardCol);
                });

                // Trigger AOS for the dynamically generated content
                AOS.refresh();

                renderPagination();
            };

            // Render Pagination Buttons
            const renderPagination = () => {
                paginationContainer.innerHTML = '';
                const totalPages = Math.ceil(filteredBlogs.length / itemsPerPage);

                if (totalPages <= 1) {
                    paginationContainer.classList.add('d-none');
                    return;
                }

                paginationContainer.classList.remove('d-none');

                // Prev Button
                const prevBtn = document.createElement('span');
                prevBtn.className = `blog-paginate-btn ${currentPage === 1 ? 'disabled' : ''}`;
                prevBtn.innerHTML = '<i class="bi bi-chevron-left"></i>';
                if (currentPage > 1) {
                    prevBtn.addEventListener('click', () => {
                        currentPage--;
                        renderGrid();
                        scrollToGridTop();
                    });
                }
                paginationContainer.appendChild(prevBtn);

                // Page Number Buttons
                for (let i = 1; i <= totalPages; i++) {
                    const pageBtn = document.createElement('span');
                    pageBtn.className = `blog-paginate-btn ${currentPage === i ? 'active' : ''}`;
                    pageBtn.textContent = i;
                    pageBtn.addEventListener('click', () => {
                        currentPage = i;
                        renderGrid();
                        scrollToGridTop();
                    });
                    paginationContainer.appendChild(pageBtn);
                }

                // Next Button
                const nextBtn = document.createElement('span');
                nextBtn.className = `blog-paginate-btn ${currentPage === totalPages ? 'disabled' : ''}`;
                nextBtn.innerHTML = '<i class="bi bi-chevron-right"></i>';
                if (currentPage < totalPages) {
                    nextBtn.addEventListener('click', () => {
                        currentPage++;
                        renderGrid();
                        scrollToGridTop();
                    });
                }
                paginationContainer.appendChild(nextBtn);
            };

            const scrollToGridTop = () => {
                const toolbar = document.querySelector('.filter-toolbar-wrap');
                if (toolbar) {
                    const navbar = document.querySelector('.sticky-navbar');
                    const navHeight = navbar ? navbar.offsetHeight : 90;
                    const targetPosition = toolbar.getBoundingClientRect().top + window.scrollY - navHeight - 15;
                    window.scrollTo({
                        top: Math.max(0, targetPosition),
                        behavior: 'smooth'
                    });
                }
            };

            // Category Tab Click Handler
            document.querySelectorAll('#categoryTabs .blog-category-pill').forEach(pill => {
                pill.addEventListener('click', (e) => {
                    document.querySelectorAll('#categoryTabs .blog-category-pill').forEach(p => p.classList.remove('active'));
                    e.target.classList.add('active');
                    activeCategory = e.target.getAttribute('data-category');
                    applyFilters();
                });
            });

            // Live Search Handler
            const searchInput = document.getElementById('blogSearchInput');
            if (searchInput) {
                searchInput.addEventListener('input', (e) => {
                    searchQuery = e.target.value.toLowerCase().trim();
                    applyFilters();
                });
            }

            // Start loading
            fetchBlogs();
        });
    </script>
</body>

</html>