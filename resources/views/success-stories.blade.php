<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Success Stories | DigiCoders Technologies Kanpur</title>
    <meta name="description"
        content="Watch real student success stories, placement journeys, and training experiences at DigiCoders Technologies Kanpur.">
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
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    @include('layouts.header')

    <section class="py-5 bg-light border-bottom">
        <div class="container text-center">
            <span class="badge bg-orange-subtle text-orange px-3 py-2 rounded-pill mb-2 font-semibold">Student Voices</span>
            <h1 class="fw-bold mb-3" style="font-family: 'Montserrat', sans-serif;">All Student Success Stories</h1>
            <p class="text-secondary mx-auto mb-4" style="max-width: 680px;">
                Explore inspiring journeys of our students who trained on live projects at DigiCoders and built successful careers in top IT companies.
            </p>
            <div class="mx-auto" style="max-width: 480px;">
                <div class="input-group shadow-sm rounded-pill overflow-hidden bg-white border">
                    <span class="input-group-text bg-white border-0 ps-3"><i class="bi bi-search text-secondary"></i></span>
                    <input type="text" id="storySearchInput" class="form-control border-0 shadow-none" placeholder="Search success stories...">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div id="all-success-stories-grid" class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
                <div class="col"><div class="rounded-4 bg-light" style="height: 260px;"></div></div>
                <div class="col"><div class="rounded-4 bg-light" style="height: 260px;"></div></div>
                <div class="col"><div class="rounded-4 bg-light" style="height: 260px;"></div></div>
            </div>
        </div>
    </section>

    <!-- Success Story Video Modal -->
    <div class="modal fade" id="successStoryModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content bg-dark border-0 rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <h6 class="modal-title text-white" id="successStoryModalTitle">Success Story</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden">
                        <iframe id="successStoryIframe" src="" title="Success Story Video" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('layouts.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let allStories = [];

        function renderStories(stories) {
            const grid = document.getElementById('all-success-stories-grid');
            if (!stories.length) {
                grid.innerHTML = '<div class="col-12 text-center py-5 text-secondary">No success stories found.</div>';
                return;
            }
            grid.innerHTML = stories.map(item => {
                const title = item.title || 'DigiCoders Student Success Story';
                const thumb = item.thumbnail_maxres_url || item.thumbnail_url;
                return `
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden" style="cursor:pointer;" onclick="openSuccessStoryModal('${item.embed_url}', '${title.replace(/'/g, "\\'")}')">
                        <div class="position-relative ratio ratio-16x9 bg-dark">
                            <img src="${thumb}" alt="${title}" loading="lazy" class="w-100 h-100 object-fit-cover" onerror="this.src='${item.thumbnail_url}'">
                            <div class="position-absolute top-50 start-50 translate-middle d-flex align-items-center justify-content-center rounded-circle bg-danger text-white shadow" style="width: 56px; height: 56px;">
                                <i class="bi bi-play-fill fs-3 ms-1"></i>
                            </div>
                        </div>
                    </div>
                </div>`;
            }).join('');
        }

        function openSuccessStoryModal(embedUrl, title) {
            document.getElementById('successStoryModalTitle').textContent = title || 'Success Story';
            document.getElementById('successStoryIframe').src = embedUrl + '?autoplay=1';
            new bootstrap.Modal(document.getElementById('successStoryModal')).show();
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetch('https://thedigicoders.com/api/success-stories')
                .then(res => res.json())
                .then(json => {
                    allStories = (json.status && Array.isArray(json.data)) ? json.data : [];
                    renderStories(allStories);
                })
                .catch(() => {
                    document.getElementById('all-success-stories-grid').innerHTML =
                        '<div class="col-12 text-center py-5 text-danger">Unable to load success stories right now.</div>';
                });

            document.getElementById('storySearchInput').addEventListener('input', (e) => {
                const q = e.target.value.toLowerCase().trim();
                const filtered = allStories.filter(s =>
                    (s.title || '').toLowerCase().includes(q) ||
                    (s.description || '').toLowerCase().includes(q)
                );
                renderStories(filtered);
            });

            document.getElementById('successStoryModal').addEventListener('hidden.bs.modal', () => {
                document.getElementById('successStoryIframe').src = '';
            });
        });
    </script>
</body>

</html>
