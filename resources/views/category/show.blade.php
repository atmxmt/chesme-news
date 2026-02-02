@extends('layouts.app')

@section( 'content')

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="CESME NEWS Logo" href="/">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav">
                    <li class="nav-item {{ request()->routeIs('news.index') ? 'active fw-bold text-primary' : '' }}">
                        <a class="nav-link" href="{{ route('news.index') }}">All News</a>
                    </li>

                    @foreach($categories as $cat)
                    <li class="nav-item">
                        <a class="nav-link {{ (isset($category) && $category->id == $cat->id) ? 'active fw-bold text-primary' : '' }}" href="/category/{{ $cat->slug }}">
                            {{ $cat->name }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
            <h1 class="display-5 fw-bold">
                {{ isset($category) ? 'category: ' . $category->name : 'All last news' }}
            </h1>
            <span class="badge bg-primary fs-6">
                Founded: {{ $news->total() }}
            </span>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            @foreach($news as $item)
            <div class="col">
                <div class="card h-100 shadow-sm border-0">
                    <img src="{{ asset($item->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $item->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($item->content, 90) }}</p>
                    </div>
                    <div class="card-footer bg-white border-top-0">
                        <small class="text-primary">{{ $item->category->name }}</small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="mt-5 d-flex justify-content-center">
            {{ $news->links() }}
        </div>

</div>
<div class="bg-secondary">
    <footer class="py-5 mt-5 border-top">
        <div class="text-center text-light">
            &copy; {{ date('Y') }} CESHME News. All rights reserved.
        </div>
        <div class="text-center text-light h5">
            Follow us on
            <a href="#" class="text-light mx-2"><i class="bi bi-facebook">FACEBOOK</i></a>
            <a href="#" class="text-light mx-2"><i class="bi bi-twitter"></i>TWITTER</a>
            <a href="#" class="text-light mx-2"><i class="bi bi-instagram"></i>INSTAGRAM</a>
            <a href="#" class="text-light mx-2"><i class="bi bi-linkedin"></i>LINKEDIN</a>
        </div>
        <div>
            <p class="text-center text-light mt-3">Contact us: info@ceshme-news.com</p>
        </div>
    </footer>
</div>