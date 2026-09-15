<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/blogs', function () {
    return view('blog');
})->name('blog');

Route::get('/blog', function () {
    return redirect('/blogs', 301);
});

Route::get('/blogs/{slug}', function ($slug) {
    $blogs = Cache::remember('blogs_list', 3600, function () {
        $urls = [
            'http://localhost/thedigicoders-com/api/blogs?location=kanpur',
            'https://thedigicoders.com/api/blogs',
            'http://thedigicoders.com/api/blogs',
        ];
        foreach ($urls as $url) {
            try {
                $response = Http::withoutVerifying()->timeout(3)->get($url);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (Exception $e) {
                // Ignore and try next
            }
        }

        return [];
    });

    $blog = null;
    $activeBlogs = [];
    $kanpurBlogs = [];

    if (is_array($blogs)) {
        // Filter active blogs
        $activeBlogs = array_filter($blogs, function ($item) {
            return isset($item['status']) && ($item['status'] === 'true' || $item['status'] === true);
        });

        // Filter Kanpur active blogs
        $kanpurBlogs = array_filter($activeBlogs, function ($item) {
            $locationVal = strtolower($item['location'] ?? $item['city'] ?? $item['branch'] ?? '');

            return str_contains($locationVal, 'kanpur');
        });

        // Search exclusively in Kanpur blogs
        foreach ($kanpurBlogs as $item) {
            if (isset($item['url']) && $item['url'] === $slug) {
                $blog = $item;
                break;
            }
        }
    }

    if (! $blog) {
        abort(404);
    }

    // Determine category based on content & title keywords
    $searchString = strtolower(($blog['title'] ?? '').' '.($blog['content'] ?? ''));
    $category = 'trends';
    if (str_contains($searchString, 'mern') || str_contains($searchString, 'react') || str_contains($searchString, 'node') || str_contains($searchString, 'express') || str_contains($searchString, 'mongodb')) {
        $category = 'mern';
    } elseif (str_contains($searchString, 'php') || str_contains($searchString, 'laravel') || str_contains($searchString, 'codeigniter')) {
        $category = 'laravel';
    } elseif (str_contains($searchString, 'python') || str_contains($searchString, 'django') || str_contains($searchString, 'flask') || str_contains($searchString, 'machine learning') || str_contains($searchString, 'data science')) {
        $category = 'python';
    } elseif (str_contains($searchString, 'android') || str_contains($searchString, 'flutter') || str_contains($searchString, 'mobile app') || str_contains($searchString, 'kotlin') || str_contains($searchString, 'java')) {
        $category = 'android';
    }

    $badgeClass = match ($category) {
        'mern' => 'tag-green',
        'laravel' => 'tag-orange',
        'python' => 'tag-blue',
        'android' => 'tag-green',
        default => 'tag-orange',
    };

    $categoryLabel = match ($category) {
        'mern' => 'MERN Stack',
        'laravel' => 'PHP & Laravel',
        'python' => 'Python Dev',
        'android' => 'Android & Flutter',
        default => 'Tech Trends',
    };

    // Pre-format dates, author details, location, and SEO meta fields from API columns
    $cleanTitle = strip_tags($blog['title'] ?? '');
    $authorName = ! empty($blog['author_name']) ? trim($blog['author_name']) : 'DigiCoders Team';
    $authorDesignation = ! empty($blog['author_designation']) ? trim($blog['author_designation']) : 'Tech Expert';
    $location = ! empty($blog['location']) ? ucfirst(trim($blog['location'])) : '';
    $formattedTime = ! empty($blog['time']) ? date('h:i A', strtotime($blog['time'])) : '';

    $seoTitle = ! empty($blog['meta_title']) ? strip_tags($blog['meta_title']) : (! empty($blog['seo_title']) ? strip_tags($blog['seo_title']) : ($cleanTitle.' | DigiCoders Technologies Kanpur'));

    $cleanContent = strip_tags($blog['content'] ?? '');
    $seoDescription = ! empty($blog['meta_description']) ? strip_tags($blog['meta_description']) : (! empty($blog['seo_description']) ? strip_tags($blog['seo_description']) : mb_substr($cleanContent, 0, 160));
    $seoKeywords = ! empty($blog['keywords']) ? strip_tags($blog['keywords']) : (! empty($blog['seo_keyword']) ? strip_tags($blog['seo_keyword']) : 'web development trends, coding guides, programming tutorials, DigiCoders, summer training, industrial training, apprenticeship training, internship training, diploma cs it, btech cs it, bca, mca');
    $blogImage = $blog['img'] ?? 'https://thedigicoders.com/public/uploads/blog/default.png';
    $imgAlt = ! empty($blog['img_alt']) ? strip_tags($blog['img_alt']) : $cleanTitle;
    $canonicalUrl = ! empty($blog['canonical_url']) ? trim($blog['canonical_url']) : url()->current();

    $formattedDate = isset($blog['date']) ? date('F d, Y', strtotime($blog['date'])) : '';

    $datePublished = ! empty($blog['created_at']) ? date('Y-m-d', strtotime($blog['created_at'])) : (isset($blog['date']) ? date('Y-m-d', strtotime($blog['date'])) : date('Y-m-d'));
    $dateModified = ! empty($blog['updated_at']) ? date('Y-m-d', strtotime($blog['updated_at'])) : $datePublished;

    $tagArray = array_map('trim', explode(',', $seoKeywords));
    $tagArray = array_slice($tagArray, 0, 8);

    // Parse FAQs from API column or fallback to content regex
    $faqs = [];
    if (! empty($blog['faqs'])) {
        if (is_string($blog['faqs'])) {
            $decodedFaqs = json_decode($blog['faqs'], true);
            if (is_array($decodedFaqs)) {
                $faqs = $decodedFaqs;
            }
        } elseif (is_array($blog['faqs'])) {
            $faqs = $blog['faqs'];
        }
    }

    if (empty($faqs) && ! empty($blog['content'])) {
        preg_match_all('/<(h[2-4]|strong|p)[^>]*>([^<]+\?)\s*<\/\1>\s*<p[^>]*>(.*?)<\/p>/is', $blog['content'], $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $faqs[] = [
                'question' => trim(strip_tags($match[2])),
                'answer' => trim(strip_tags($match[3])),
            ];
        }
    }

    // Get recent blogs (exclusively Kanpur blogs, exclude current)
    $recentBlogs = array_filter($kanpurBlogs, function ($item) use ($blog) {
        return $item['id'] !== $blog['id'];
    });
    $recentBlogs = array_slice($recentBlogs, 0, 5);

    return view('blog-details', [
        'blog' => $blog,
        'recentBlogs' => $recentBlogs,
        'slug' => $slug,
        'category' => $category,
        'badgeClass' => $badgeClass,
        'categoryLabel' => $categoryLabel,
        'authorName' => $authorName,
        'authorDesignation' => $authorDesignation,
        'location' => $location,
        'formattedTime' => $formattedTime,
        'imgAlt' => $imgAlt,
        'canonicalUrl' => $canonicalUrl,
        'seoTitle' => $seoTitle,
        'seoDescription' => $seoDescription,
        'seoKeywords' => $seoKeywords,
        'blogImage' => $blogImage,
        'formattedDate' => $formattedDate,
        'datePublished' => $datePublished,
        'dateModified' => $dateModified,
        'tagArray' => $tagArray,
        'faqs' => $faqs,
    ]);
})->name('blog.details');

Route::get('/blog/{slug}', function ($slug) {
    return redirect('/blogs/'.$slug, 301);
});

Route::get('/sitemap.xml', function () {
    $blogs = Cache::remember('blogs_list', 3600, function () {
        $urls = [
            'http://localhost/thedigicoders-com/api/blogs?location=kanpur',
            'https://thedigicoders.com/api/blogs',
            'http://thedigicoders.com/api/blogs',
        ];
        foreach ($urls as $url) {
            try {
                $response = Http::withoutVerifying()->timeout(3)->get($url);
                if ($response->successful()) {
                    return $response->json();
                }
            } catch (Exception $e) {
                // Ignore and try next
            }
        }

        return [];
    });

    $kanpurBlogs = [];
    if (is_array($blogs)) {
        $kanpurBlogs = array_filter($blogs, function ($item) {
            $statusMatch = isset($item['status']) && ($item['status'] === 'true' || $item['status'] === true);
            $locationVal = strtolower($item['location'] ?? $item['city'] ?? $item['branch'] ?? '');

            return $statusMatch && str_contains($locationVal, 'kanpur');
        });
    }

    $host = request()->getHost();
    if (in_array($host, ['localhost', '127.0.0.1']) || str_contains($host, '192.168.')) {
        $baseUrl = 'https://digicoderskanpur.com';
    } else {
        $baseUrl = rtrim(request()->schemeAndHttpHost(), '/');
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>';
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';

    // Homepage
    $xml .= '<url>';
    $xml .= '<loc>'.$baseUrl.'/</loc>';
    $xml .= '<lastmod>'.date('Y-m-d').'</lastmod>';
    $xml .= '<changefreq>daily</changefreq>';
    $xml .= '<priority>1.0</priority>';
    $xml .= '</url>';

    // Blogs Main Page
    $xml .= '<url>';
    $xml .= '<loc>'.$baseUrl.'/blogs</loc>';
    $xml .= '<lastmod>'.date('Y-m-d').'</lastmod>';
    $xml .= '<changefreq>daily</changefreq>';
    $xml .= '<priority>0.8</priority>';
    $xml .= '</url>';

    // Dynamic Blogs
    foreach ($kanpurBlogs as $blog) {
        if (! empty($blog['url'])) {
            $lastmod = ! empty($blog['updated_at'])
                ? date('Y-m-d', strtotime($blog['updated_at']))
                : (! empty($blog['created_at'])
                    ? date('Y-m-d', strtotime($blog['created_at']))
                    : (isset($blog['date']) ? date('Y-m-d', strtotime($blog['date'])) : date('Y-m-d')));

            $xml .= '<url>';
            $xml .= '<loc>'.$baseUrl.'/blogs/'.htmlspecialchars($blog['url'], ENT_XML1, 'UTF-8').'</loc>';
            $xml .= '<lastmod>'.$lastmod.'</lastmod>';
            $xml .= '<changefreq>weekly</changefreq>';
            $xml .= '<priority>0.7</priority>';
            $xml .= '</url>';
        }
    }

    $xml .= '</urlset>';

    return response($xml, 200)->header('Content-Type', 'text/xml');
})->name('sitemap');
