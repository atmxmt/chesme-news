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
                <ul class="navbar-nav {{ request()->routeIs('news.index') ? 'active fw-bold text-primary' : '' }}">
                    <li class="nav-item">
                        <a class="nav-link" href="/news">All News</a>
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
    <header class="py-5 bg-white mb-5 shadow-sm">
        <div class="container text-center">
            <h1 class="display-4 fw-bold"><span class="text-secondary">CESHME News</span> Portal</h1>
            <p class="lead text-muted">Stay updated with the latest events</p>
        </div>
    </header>
    <div class="container">
        <div class="row">
            @foreach($news as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 news-card shadow-sm ">
                    <img src={{ asset($item->image) }} class="card-img-top" alt="news">
                    <div class="card-body">
                        <span class="badge bg-primary mb-2">{{ $item->category->name }}</span>
                        <h5 class="card-title fw-bold">{{ $item->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($item->content, 100) }}</p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <small class="text-muted text-uppercase fw-bold">{{ $item->author->name }}</small>
                        <a href="#" class="btn btn-sm btn-outline-dark float-end">Read More</a>
                    </div>
                </div>
            </div>
            @endforeach
            <div class="d-flex justify-content-center mt-4">
                {{ $news->links() }}
            </div>
        </div>
    </div>
    @if(isset($category))
    <h2 class="mb-4">News and category: {{ $category->name }}</h2>
    @endif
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
</body>