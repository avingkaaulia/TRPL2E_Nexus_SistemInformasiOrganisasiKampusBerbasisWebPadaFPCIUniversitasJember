@extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/writing.css') }}">

<!-- CAROUSEL -->
<div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
        @foreach($carousel as $key => $c)
            <button data-bs-target="#carouselExampleIndicators" data-bs-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></button>
        @endforeach
    </div>
    <div class="carousel-inner">
        @foreach($carousel as $key => $c)
        <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
            <img src="{{ $c->image_url }}" class="d-block w-100" alt="{{ $c->title }}">
            <div class="carousel-caption">
                <h1>{{ $c->title }}</h1>
                <p>{{ Str::limit(strip_tags($c->content), 100) }}</p>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="container py-5">

    <!-- Category Section - Sub Kategori Writings (DINAMIS) -->
    <div class="category-section">
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap">
            <h3 class="section-heading">Writings Category</h3>
        </div>
        <div class="category-grid">
            @foreach($subCategories as $cat)
            <a href="{{ route('writings.category', $cat->id_category) }}" class="text-decoration-none">
                <div class="category-item {{ isset($currentCategory) && $currentCategory->id_category == $cat->id_category ? 'active' : '' }}">
                    <span class="category-name">{{ $cat->category_name }}</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>

    <!-- Current Category Info -->
    @if(isset($currentCategory))
    <div class="alert alert-info mb-4 text-center">
        <i class="bi bi-folder"></i> Showing: <strong>{{ $currentCategory->category_name }}</strong>
        <a href="{{ route('writings') }}" class="ms-3">View all →</a>
    </div>
    @endif


    <!-- Hot Topics -->
    <div class="hot-topics">
        <h3 class="section-heading" style="font-size: 1.5rem;">Our Hot Topics Of Writings</h3>
        <div class="row mt-3">
            @forelse($hotTopics as $topic)
            <div class="col-md-4 col-sm-6 mb-3">
                <div class="hot-topic-item">
                    <i class="bi bi-fire me-2" style="color: #e74c3c;"></i>
                    <a href="{{ route('writings.show', $topic->id_post) }}">{{ Str::limit($topic->title, 50) }}</a>
                </div>
            </div>
            @empty
            <div class="col-12"><p class="text-muted text-center">No hot topics available.</p></div>
            @endforelse
        </div>
    </div>

    <!-- Writings Grid (8 POSTINGAN TERBARU) -->
    <div class="row writing-grid">
        @forelse($posts as $post)
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <a href="{{ route('writings.show', $post->id_post) }}" class="writing-card-link text-decoration-none">
                <div class="writing-card">
                    <div class="card-image">
                        <img src="{{ $post->image_url ?? 'https://picsum.photos/400/300?random=' . $post->id_post }}" alt="{{ $post->title }}">
                    </div>
                    <div class="separator"></div>
                    <div class="card-body">
                        <div class="category">{{ $post->category->category_name ?? 'Uncategorized' }}</div>
                        <h5 class="title">{{ Str::limit($post->title, 60) }}</h5>
                        <p class="excerpt">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                        <div class="meta">
                            <span class="date"><i class="bi bi-calendar me-1"></i>{{ \Carbon\Carbon::parse($post->date_published)->format('M d, Y') }}</span>
                            <span class="read-more">Read More →</span>
                        </div>
                    </div>
                </div>
            </a>
        </div>
        @empty
        <div class="col-12">
            <div class="empty-state text-center py-5">
                <i class="bi bi-journal-bookmark-fill" style="font-size: 48px; color: #ccc;"></i>
                <h4 class="mt-3">No writings found</h4>
                <a href="{{ route('writings') }}" class="btn btn-main">View All Writings</a>
            </div>
        </div>
        @endforelse
    </div>

    <!-- 🔥 LINK VIEW ALL (TAMBAHAN) -->
    @if($posts->count() > 0)
    <div class="text-center mt-4">
        <a href="{{ route('writings.all') }}" class="btn btn-main">
            View All Writings <i class="bi bi-arrow-right ms-2"></i>
        </a>
    </div>
    @endif

</div>

<!-- 🔥 CREATE YOUR OWN SECTION - HANYA UNTUK ANGGOTA YANG LOGIN -->
<div class="create-own-section mt-5 mb-5">
    <div class="container">
        <div class="create-own-wrapper">
            @auth
                @if(Auth::user()->id_role == 2 || Auth::user()->id_role == 1)
                    {{-- User adalah anggota atau admin --}}
                    <h3 class="create-own-title">Start Your Writing Journey</h3>
                    <p class="create-own-subtitle">Share your thoughts, stories, and ideas with our community</p>
                    <a href="{{ route('writings.submit') }}" class="btn-create-own">
                        Create Your Own Now! <i class="bi bi-arrow-right ms-2"></i>
                    </a>
                @else
                    {{-- User login tapi bukan anggota (role tidak dikenali) --}}
                    <h3 class="create-own-title">Start Your Writing Journey</h3>
                    <p class="create-own-subtitle">Only registered members can submit writings</p>
                    <div class="alert-custom alert-warning-custom">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Anda tidak memiliki akses untuk submit karya. Hanya anggota yang dapat submit karya.
                    </div>
                    <a href="{{ route('profile') }}" class="btn-create-own-secondary">
                        <i class="bi bi-person me-2"></i> Cek Profil Anda
                    </a>
                @endif
            @else
                {{-- User belum login --}}
                <h3 class="create-own-title">Start Your Writing Journey</h3>
                <p class="create-own-subtitle">Login to share your thoughts, stories, and ideas with our community</p>
                <div class="alert-custom alert-warning-custom">
                    <i class="bi bi-box-arrow-in-right me-2"></i>
                    Silakan login terlebih dahulu untuk dapat submit karya.
                </div>
                <div class="d-flex gap-3 justify-content-center mt-3">
                    <a href="{{ route('login') }}" class="btn-create-own">
                        <i class="bi bi-box-arrow-in-right me-2"></i> Login
                    </a>
                </div>
            @endauth
        </div>
    </div>
</div>

@endsection
