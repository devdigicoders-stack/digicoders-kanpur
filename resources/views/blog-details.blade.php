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
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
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

    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:image" content="{{ $blogImage }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    <meta property="og:site_name" content="DigiCoders Technologies Kanpur">
    <meta property="article:published_time" content="{{ $datePublished }}">
    <meta property="article:modified_time" content="{{ $dateModified }}">
    <meta property="article:author" content="{{ $authorName }}">
    <meta property="article:section" content="{{ $categoryLabel }}">
    @foreach($tagArray as $tag)
        <meta property="article:tag" content="{{ $tag }}">
    @endforeach

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $blogImage }}">

    <!-- JSON-LD Schemas -->
    <!-- BlogPosting Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "BlogPosting",
      "headline": "{{ strip_tags($blog['title'] ?? '') }}",
      "description": "{{ $seoDescription }}",
      "image": "{{ $blogImage }}",
      "author": {
        "@@type": "Organization",
        "name": "DigiCoders Technologies Pvt. Ltd."
      },
      "publisher": {
        "@@type": "Organization",
        "name": "DigiCoders Technologies Pvt. Ltd.",
        "logo": {
          "@@type": "ImageObject",
          "url": "https://thedigicoders.com/logo.png"
        }
      },
      "datePublished": "{{ $datePublished }}",
      "dateModified": "{{ $dateModified }}",
      "mainEntityOfPage": "{{ url()->current() }}"
    }
    </script>

    <!-- Breadcrumb Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "{{ url('/') }}"
        },
        {
          "@@type": "ListItem",
          "position": 2,
          "name": "Blog",
          "item": "{{ url('/blog') }}"
        },
        {
          "@@type": "ListItem",
          "position": 3,
          "name": "{{ strip_tags($blog['title'] ?? '') }}",
          "item": "{{ url()->current() }}"
        }
      ]
    }
    </script>

    <!-- Organization Schema -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "DigiCoders Technologies Pvt. Ltd.",
      "url": "https://thedigicoders.com",
      "logo": "https://thedigicoders.com/logo.png",
      "sameAs": [
        "https://www.facebook.com/digicoders",
        "https://www.instagram.com/digicoders",
        "https://www.linkedin.com/company/digicoders-technologies",
        "https://www.youtube.com/c/digicoders"
      ]
    }
    </script>

    <!-- FAQ Schema -->
    @if(count($faqs) > 0)
        <script type="application/ld+json">
                {
                  "@@context": "https://schema.org",
                  "@@type": "FAQPage",
                  "mainEntity": [
                    @foreach($faqs as $index => $faq)
                        {
                          "@@type": "Question",
                          "name": "{{ $faq['question'] }}",
                          "acceptedAnswer": {
                            "@@type": "Answer",
                            "text": "{{ $faq['answer'] }}"
                          }
                        }{{ $index < count($faqs) - 1 ? ',' : '' }}
                    @endforeach
                  ]
                }
                </script>
    @endif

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
        /* Scoped Premium Blog Details Styles */
        :root {
            --blue: #006DAB;
            --orange: #E76028;
            --green: #00964C;
        }

        .blog-details-wrapper {
            padding: 25px 0 60px 0;
        }

        /* Custom Breadcrumb Styling */
        .custom-breadcrumb {
            font-size: 0.88rem;
            align-items: center;
        }

        .custom-breadcrumb .breadcrumb-item + .breadcrumb-item::before {
            content: "›";
            color: var(--blue, #006DAB);
            font-weight: 700;
            font-size: 1.1rem;
            line-height: 1;
            padding: 0 6px;
        }

        .custom-breadcrumb a {
            color: #4b5563;
            transition: color 0.2s ease;
        }

        .custom-breadcrumb a:hover {
            color: var(--blue, #006DAB);
        }

        .custom-breadcrumb .breadcrumb-item.active {
            color: #1f2937;
        }

        .blog-article-wrap {
            background: rgba(255, 255, 255, 0.7);
            border: 1px solid rgba(0, 109, 171, 0.08);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.02);
            backdrop-filter: blur(10px);
        }

        .blog-article-header {
            margin-bottom: 25px;
        }

        .blog-article-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: center;
            font-size: 0.85rem;
            color: #6c757d;
            margin-bottom: 15px;
        }

        .blog-article-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .blog-article-title {
            font-size: 2.2rem;
            font-weight: 800;
            line-height: 1.3;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .blog-detail-tag {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .tag-blue {
            background: rgba(0, 109, 171, 0.1);
            color: var(--blue);
        }

        .tag-orange {
            background: rgba(231, 96, 40, 0.1);
            color: var(--orange);
        }

        .tag-green {
            background: rgba(0, 150, 76, 0.1);
            color: var(--green);
        }

        .blog-featured-img-wrap {
            width: 100%;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin-bottom: 35px;
            aspect-ratio: 16 / 9;
        }

        .blog-featured-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Typography & Custom Body Styles */
        .blog-article-content {
            font-size: 1.05rem;
            line-height: 1.8;
            color: #4b5563;
            text-align: justify;
        }

        .blog-article-content p {
            margin-bottom: 20px;
        }

        .blog-article-content h2,
        .blog-article-content h3 {
            color: #1f2937;
            font-weight: 700;
            margin-top: 35px;
            margin-bottom: 15px;
        }

        .blog-article-content h2 {
            font-size: 1.6rem;
        }

        .blog-article-content h3 {
            font-size: 1.3rem;
        }

        .blog-article-content ul,
        .blog-article-content ol {
            margin-bottom: 20px;
            padding-left: 20px;
        }

        .blog-article-content li {
            margin-bottom: 8px;
        }

        .blog-article-content blockquote {
            border-left: 4px solid var(--blue);
            background: rgba(0, 109, 171, 0.03);
            padding: 15px 20px;
            border-radius: 0 12px 12px 0;
            font-style: italic;
            margin: 25px 0;
            color: #374151;
        }

        .blog-article-content img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            margin: 25px 0;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.03);
        }

        .blog-article-content table {
            width: 100%;
            margin-bottom: 25px;
            border-collapse: collapse;
        }

        .blog-article-content th,
        .blog-article-content td {
            border: 1px solid #e5e7eb;
            padding: 12px;
            font-size: 0.95rem;
        }

        .blog-article-content th {
            background-color: #f9fafb;
            font-weight: 600;
        }

        /* Sidebar Widgets */
        .sidebar-widget {
            background: rgba(255, 255, 255, 0.65);
            border: 1px solid rgba(0, 109, 171, 0.08);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            margin-bottom: 25px;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .sidebar-widget:hover {
            border-color: rgba(0, 109, 171, 0.15);
            box-shadow: 0 12px 35px rgba(0, 109, 171, 0.05);
        }

        /* Table of Contents Styling */
        .toc-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
            border-left: 2px solid rgba(0, 109, 171, 0.1);
            padding-left: 14px;
            margin-left: 4px;
            max-height: 300px;
            overflow-y: auto;
            padding-right: 6px;
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar for TOC */
        .toc-list::-webkit-scrollbar {
            width: 4px;
        }

        .toc-list::-webkit-scrollbar-track {
            background: rgba(0, 109, 171, 0.05);
            border-radius: 4px;
        }

        .toc-list::-webkit-scrollbar-thumb {
            background: rgba(0, 109, 171, 0.25);
            border-radius: 4px;
        }

        .toc-list::-webkit-scrollbar-thumb:hover {
            background: var(--blue, #006DAB);
        }

        .toc-item {
            font-size: 0.9rem;
            color: #4b5563;
            text-decoration: none;
            transition: all 0.2s ease;
            line-height: 1.4;
            display: flex;
            align-items: flex-start;
            gap: 8px;
            cursor: pointer;
            position: relative;
        }

        .toc-item::before {
            content: "";
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background-color: var(--blue, #006DAB);
            flex-shrink: 0;
            margin-top: 6px;
            transition: all 0.2s ease;
        }

        .toc-item:hover,
        .toc-item.active {
            color: var(--blue, #006DAB);
            font-weight: 600;
            transform: translateX(2px);
        }

        .toc-item:hover::before,
        .toc-item.active::before {
            background-color: var(--orange, #E76028);
            transform: scale(1.4);
            box-shadow: 0 0 6px rgba(231, 96, 40, 0.4);
        }

        .toc-item.toc-h3 {
            margin-left: 12px;
            font-size: 0.85rem;
            opacity: 0.85;
        }

        .toc-item.toc-h3::before {
            width: 5px;
            height: 5px;
            background-color: transparent;
            border: 1.5px solid var(--blue, #006DAB);
        }

        .toc-item.toc-h3:hover,
        .toc-item.toc-h3.active {
            margin-left: 14px;
            opacity: 1;
        }

        .widget-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 8px;
        }

        .widget-title::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--blue);
            border-radius: 2px;
        }

        /* Recent Posts - Modern Hover Cards */
        .recent-post-item {
            display: flex;
            gap: 14px;
            align-items: center;
            padding: 10px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(0, 109, 171, 0.04);
            margin-bottom: 12px;
            transition: all 0.3s ease;
        }

        .recent-post-item:hover {
            background: rgba(255, 255, 255, 0.95);
            border-color: rgba(0, 109, 171, 0.15);
            box-shadow: 0 8px 24px rgba(0, 109, 171, 0.06);
            transform: translateY(-2px);
        }

        .recent-post-item:last-child {
            margin-bottom: 0;
        }

        .recent-post-thumb {
            width: 85px;
            aspect-ratio: 16 / 9;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .recent-post-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .recent-post-info {
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .recent-post-title-link {
            font-size: 0.88rem;
            font-weight: 600;
            color: #1f2937;
            text-decoration: none;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.2s ease;
        }

        .recent-post-title-link:hover {
            color: var(--blue, #006DAB);
        }

        .recent-post-date {
            font-size: 0.72rem;
            color: #6b7280;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .sidebar-cta-card {
            background: linear-gradient(135deg, #0a1424 0%, #050a12 100%);
            border: 1px solid rgba(0, 109, 171, 0.2);
            border-radius: 20px;
            padding: 35px 24px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            z-index: 1;
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
        }

        .sidebar-cta-card:hover {
            border-color: rgba(0, 109, 171, 0.35);
            box-shadow: 0 20px 45px rgba(0, 109, 171, 0.15);
        }

        .sidebar-cta-card::before {
            content: "";
            position: absolute;
            top: -60px;
            right: -60px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(0, 109, 171, 0.35) 0%, transparent 70%);
            z-index: -1;
            pointer-events: none;
        }

        .sidebar-cta-card::after {
            content: "";
            position: absolute;
            bottom: -60px;
            left: -60px;
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(231, 96, 40, 0.2) 0%, transparent 70%);
            z-index: -1;
            pointer-events: none;
        }

        .sidebar-cta-title {
            font-family: 'Montserrat', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .sidebar-cta-desc {
            font-size: 0.88rem;
            opacity: 0.9;
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .sidebar-cta-btn {
            background: var(--orange);
            color: #ffffff;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 12px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(231, 96, 40, 0.35);
        }

        .sidebar-cta-btn:hover {
            background: #d84e18;
            color: #fff;
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 6px 20px rgba(231, 96, 40, 0.5);
        }

        .cta-phone-link {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 700;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.12);
            padding: 10px 18px;
            border-radius: 12px;
            width: 100%;
            max-width: 250px;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .cta-phone-link:hover {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0, 109, 171, 0.15);
        }

        /* Detail Skeleton Loading states */
        .skeleton-block {
            background: #e9ecef;
            border-radius: 4px;
            margin-bottom: 15px;
            position: relative;
            overflow: hidden;
        }

        .skeleton-block::after {
            content: "";
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transform: translateX(-100%);
            animation: skeletonLoading 1.5s infinite;
        }

        .skeleton-h {
            height: 40px;
            width: 85%;
        }

        .skeleton-m {
            height: 20px;
            width: 40%;
        }

        .skeleton-img {
            height: 350px;
            width: 100%;
            border-radius: 16px;
            margin: 30px 0;
        }

        .skeleton-p {
            height: 16px;
            width: 100%;
        }

        .accordion-button:not(.collapsed) {
            background-color: rgba(0, 109, 171, 0.04) !important;
            color: var(--blue) !important;
            box-shadow: none !important;
        }

        .accordion-button:focus {
            box-shadow: none !important;
            border-color: rgba(0, 109, 171, 0.1) !important;
        }

        .accordion-button {
            transition: all 0.3s ease !important;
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

    <!-- MAIN BODY -->
    <section class="blog-details-wrapper">
        <div class="container">
            <!-- Breadcrumb Navigation -->
            <nav aria-label="breadcrumb" class="mb-4" data-aos="fade-down">
                <ol class="breadcrumb custom-breadcrumb mb-0 py-2 px-3 rounded-4 shadow-sm"
                    style="background: rgba(255, 255, 255, 0.75); backdrop-filter: blur(10px); border: 1px solid rgba(0, 109, 171, 0.1);">
                    <li class="breadcrumb-item">
                        <a href="{{ url('/') }}" class="text-decoration-none d-inline-flex align-items-center gap-1">
                            <i class="bi bi-house-door-fill text-blue"></i> Home
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ url('/blog') }}" class="text-decoration-none fw-medium">
                            Blog
                        </a>
                    </li>
                    <li class="breadcrumb-item active text-truncate fw-semibold" aria-current="page" style="max-width: 500px;">
                        {!! strip_tags($blog['title'] ?? '') !!}
                    </li>
                </ol>
            </nav>

            <div class="row g-4">

                <!-- Blog Detail Left Area -->
                <div class="col-lg-8" data-aos="fade-right">

                    <!-- Main Dynamic Article -->
                    <article id="blogMainArticle" class="blog-article-wrap">
                        <div class="blog-article-header">
                            <div class="blog-article-meta d-flex align-items-center justify-content-between flex-wrap flex-md-nowrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2 flex-wrap flex-sm-nowrap">
                                    <span class="blog-detail-tag {{ $badgeClass }} me-1">{{ $categoryLabel }}</span>
                                    <span class="text-nowrap"><i class="bi bi-person-circle text-blue"></i> By {{ $authorName }}</span>
                                    <span class="text-nowrap"><i class="bi bi-calendar3 text-blue"></i> {{ $formattedDate }}</span>
                                    <span class="text-nowrap"><i class="bi bi-eye text-blue"></i> <span id="blogViewsCount">{{ $blog['views_count'] ?? $blog['views'] ?? 0 }}</span> Views</span>
                                </div>
                                <div class="d-flex align-items-center gap-1 ms-auto text-nowrap">
                                    <span class="small text-secondary fw-semibold me-1" style="font-size: 0.8rem;">Share:</span>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                        target="_blank" title="Share on Facebook" class="btn btn-sm btn-outline-primary rounded-circle"
                                        style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem;"><i
                                            class="bi bi-facebook"></i></a>
                                    <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode(strip_tags($blog['title'] ?? '')) }}"
                                        target="_blank" title="Share on X" class="btn btn-sm btn-outline-dark rounded-circle"
                                        style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem;"><i
                                            class="bi bi-twitter-x"></i></a>
                                    <a href="https://api.whatsapp.com/send?text={{ urlencode(strip_tags($blog['title'] ?? '') . ' - ' . url()->current()) }}"
                                        target="_blank" title="Share on WhatsApp" class="btn btn-sm btn-outline-success rounded-circle"
                                        style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem;"><i
                                            class="bi bi-whatsapp"></i></a>
                                    <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(url()->current()) }}&title={{ urlencode(strip_tags($blog['title'] ?? '')) }}"
                                        target="_blank" title="Share on LinkedIn" class="btn btn-sm btn-outline-primary rounded-circle"
                                        style="width: 28px; height: 28px; padding: 0; display: inline-flex; align-items: center; justify-content: center; font-size: 0.78rem;"><i
                                            class="bi bi-linkedin"></i></a>
                                </div>
                            </div>
                            <h1 class="blog-article-title">{!! strip_tags($blog['title'] ?? '') !!}</h1>
                        </div>

                        <div class="blog-featured-img-wrap">
                            <img src="{{ $blog['img'] ?? '' }}" alt="{{ $imgAlt }}"
                                onerror="this.src='https://thedigicoders.com/public/uploads/blog/default.png';">
                        </div>

                        <div class="blog-article-content">
                            {!! $blog['content'] ?? '' !!}
                        </div>

                        @if(count($faqs) > 0)
                            <div class="mt-5 pt-4 border-top">
                                <h3 class="fw-bold text-dark mb-4 position-relative pb-2"
                                    style="font-size: 1.5rem; font-family: 'Montserrat', sans-serif;">
                                    Frequently Asked Questions (FAQs)
                                    <span class="d-block"
                                        style="width: 50px; height: 3px; background: var(--blue); margin-top: 8px; border-radius: 2px;"></span>
                                </h3>

                                <div class="accordion accordion-flush" id="blogFaqAccordion">
                                    @foreach($faqs as $index => $faq)
                                        <div class="accordion-item border-0 mb-3 rounded-3 overflow-hidden shadow-sm"
                                            style="background: rgba(255, 255, 255, 0.5); border: 1px solid rgba(0, 109, 171, 0.08) !important;">
                                            <h2 class="accordion-header" id="faq-heading-{{ $index }}">
                                                <button
                                                    class="accordion-button collapsed fw-semibold text-dark bg-transparent py-3 px-4 shadow-none"
                                                    type="button" data-bs-toggle="collapse"
                                                    data-bs-target="#faq-collapse-{{ $index }}" aria-expanded="false"
                                                    aria-controls="faq-collapse-{{ $index }}"
                                                    style="font-size: 1rem; color: #1f2937;">
                                                    <i class="bi bi-question-circle-fill me-2 text-blue"></i>
                                                    {{ $faq['question'] }}
                                                </button>
                                            </h2>
                                            <div id="faq-collapse-{{ $index }}" class="accordion-collapse collapse"
                                                aria-labelledby="faq-heading-{{ $index }}" data-bs-parent="#blogFaqAccordion">
                                                <div class="accordion-body py-3 px-4 text-secondary leading-relaxed"
                                                    style="background: rgba(0, 109, 171, 0.02); font-size: 0.95rem;">
                                                    {{ $faq['answer'] }}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div
                            class="mt-5 pt-4 border-top d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <a href="{{ url('/blog') }}" class="btn btn-sm btn-premium"><i class="bi bi-arrow-left"></i>
                                Back to All Blogs</a>

                            <div class="d-flex align-items-center gap-2">
                                <span class="small text-secondary font-bold me-2">Share:</span>
                                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                    target="_blank" class="btn btn-sm btn-outline-primary rounded-circle"
                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i
                                        class="bi bi-facebook"></i></a>
                                <a href="https://twitter.com/intent/tweet?url={{ urlencode(url()->current()) }}&text={{ urlencode(strip_tags($blog['title'] ?? '')) }}"
                                    target="_blank" class="btn btn-sm btn-outline-info rounded-circle"
                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i
                                        class="bi bi-twitter-x"></i></a>
                                <a href="https://api.whatsapp.com/send?text={{ urlencode(strip_tags($blog['title'] ?? '') . ' - ' . url()->current()) }}"
                                    target="_blank" class="btn btn-sm btn-outline-success rounded-circle"
                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center;"><i
                                        class="bi bi-whatsapp"></i></a>
                            </div>
                        </div>
                    </article>

                </div>

                <!-- Sidebar Area -->
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="sticky-top" style="top: 100px; z-index: 10;">

                        <!-- Table of Contents widget -->
                        <div class="sidebar-widget d-none" id="tocWidget">
                            <h5 class="widget-title">Table of Contents</h5>
                            <div class="toc-list" id="tocList">
                                <!-- Dynamically filled via JS -->
                            </div>
                        </div>

                        <!-- Recent Posts widget -->
                        <div class="sidebar-widget">
                            <h5 class="widget-title">Recent Articles</h5>

                            <!-- Content List -->
                            <div id="sidebarRecentContainer">
                                @if(count($recentBlogs) > 0)
                                    @foreach($recentBlogs as $item)
                                        @php
                                            $itemTitle = strip_tags($item['title'] ?? '');
                                            $itemUrl = url('/blogs') . '/' . ($item['url'] ?? '');
                                            $itemDate = isset($item['date']) ? date('M d, Y', strtotime($item['date'])) : '';
                                        @endphp
                                        <div class="recent-post-item">
                                            <div class="recent-post-thumb">
                                                <img src="{{ $item['img'] ?? '' }}" alt="{{ $itemTitle }}"
                                                    onerror="this.src='https://thedigicoders.com/public/uploads/blog/default.png';">
                                            </div>
                                            <div class="recent-post-info">
                                                <a href="{{ $itemUrl }}" class="recent-post-title-link">{{ $itemTitle }}</a>
                                                <span class="recent-post-date"><i class="bi bi-calendar3"></i>
                                                    {{ $itemDate }}</span>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-secondary small mb-0">No other articles available.</p>
                                @endif
                            </div>
                        </div>

                        <!-- Training CTA widget -->
                        <div class="sidebar-cta-card text-center">
                            <h4 class="sidebar-cta-title">Upgrade Your Skills With Industry Mentors</h4>
                            <p class="sidebar-cta-desc mb-3">Join Kanpur's leading Technical coding programs. Earn
                                ISO-certified credentials with 100% placement assurance working on client-live
                                production servers.</p>

                            <!-- Phone Numbers -->
                            <div class="d-flex flex-column gap-2 align-items-center mb-3">
                                <a href="tel:+919198483820" class="cta-phone-link"><i
                                        class="bi bi-telephone-fill text-orange"></i> +91 91984 83820</a>
                                <a href="tel:+918081329320" class="cta-phone-link"><i
                                        class="bi bi-telephone-fill text-orange"></i> +91 80813 29320</a>
                                <a href="https://wa.me/916394296293" target="_blank" class="cta-phone-link"><i
                                        class="bi bi-whatsapp text-success"></i> +91 63942 96293</a>
                            </div>

                            <a href="https://thedigicoders.com/registration" target="_blank"
                                class="sidebar-cta-btn w-100 justify-content-center" style="max-width: 250px;">
                                Apply Now & Enroll <i class="bi bi-arrow-up-right-circle"></i>
                            </a>
                        </div>

                    </div>
                </div>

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

            // Table of Contents (TOC) dynamic generator
            const blogContent = document.querySelector('.blog-article-content');
            const tocWidget = document.getElementById('tocWidget');
            const tocList = document.getElementById('tocList');

            if (blogContent && tocWidget && tocList) {
                const headings = blogContent.querySelectorAll('h2, h3');

                if (headings.length > 0) {
                    tocWidget.classList.remove('d-none');

                    headings.forEach((heading, index) => {
                        // Generate unique clean id if not present
                        if (!heading.id) {
                            const cleanText = heading.textContent
                                .toLowerCase()
                                .trim()
                                .replace(/[^\w\s-]/g, '')
                                .replace(/\s+/g, '-')
                                .replace(/-+/g, '-');
                            heading.id = `heading-${cleanText || index}`;
                        }

                        // Create item link
                        const link = document.createElement('a');
                        link.href = `#${heading.id}`;
                        link.className = `toc-item ${heading.tagName.toLowerCase() === 'h3' ? 'toc-h3' : 'toc-h2'}`;
                        link.textContent = heading.textContent;

                        // Handle smooth scroll offset click
                        link.addEventListener('click', (e) => {
                            e.preventDefault();
                            const target = document.getElementById(heading.id);
                            if (target) {
                                const navbar = document.querySelector('.sticky-navbar');
                                const navHeight = navbar ? navbar.offsetHeight : 80;
                                const targetPosition = target.getBoundingClientRect().top + window.scrollY - navHeight - 15;

                                window.scrollTo({
                                    top: targetPosition,
                                    behavior: 'smooth'
                                });

                                history.pushState(null, null, `#${heading.id}`);
                            }
                        });

                        tocList.appendChild(link);
                    });

                    // Highlight active TOC item based on scroll offsets
                    const tocItems = tocList.querySelectorAll('.toc-item');
                    const navbar = document.querySelector('.sticky-navbar');
                    const navHeight = navbar ? navbar.offsetHeight : 80;

                    window.addEventListener('scroll', () => {
                        let activeId = '';
                        headings.forEach(heading => {
                            const top = heading.getBoundingClientRect().top;
                            if (top - navHeight - 30 <= 0) {
                                activeId = heading.id;
                            }
                        });

                        tocItems.forEach(item => {
                            const isCurrent = item.getAttribute('href') === `#${activeId}`;
                            if (isCurrent) {
                                if (!item.classList.contains('active')) {
                                    item.classList.add('active');
                                    // Scroll only the TOC sidebar box internally, without moving/jumping the main browser page window
                                    const containerRect = tocList.getBoundingClientRect();
                                    const itemRect = item.getBoundingClientRect();
                                    const relativeTop = itemRect.top - containerRect.top + tocList.scrollTop;
                                    const targetScrollTop = relativeTop - (tocList.clientHeight / 2) + (item.clientHeight / 2);
                                    tocList.scrollTo({
                                        top: Math.max(0, targetScrollTop),
                                        behavior: 'smooth'
                                    });
                                }
                            } else {
                                item.classList.remove('active');
                            }
                        });
                    });
                }
            }


            // Track Blog View Count
            const blogId = {{ (int) ($blog['id'] ?? 0) }};
            if (blogId > 0) {
                fetch('https://thedigicoders.com/api/blogs/track-view', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ blog_id: blogId })
                })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status && typeof data.views_count !== 'undefined') {
                            const viewsEl = document.getElementById('blogViewsCount');
                            if (viewsEl) {
                                viewsEl.textContent = data.views_count;
                            }
                        }
                    })
                    .catch(err => console.warn('View tracking error:', err));
            }
        });
    </script>
</body>

</html>