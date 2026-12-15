@extends('frontend.master')
@section('title', 'Menu')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">No Shortcuts</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">The <span style="color:var(--yellow);">Menu</span></h1>
            <p class="mb-0" style="color:#d8cfc0;">Smashed to order. Fries twice-cooked. Shakes thick-spun.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="menu-filters d-flex flex-wrap gap-3">
                <a href="{{ route('frontend.menu') }}" @spa class="chip-fnb {{ !request('category') ? 'current' : '' }}">All</a>
                @foreach ($categories as $category)
                    <a href="{{ route('frontend.menu', ['category' => $category->slug]) }}" @spa
                        class="chip-fnb {{ request('category') === $category->slug ? 'current' : '' }}">{{ $category->name }}</a>
                @endforeach
            </div>
            <form method="GET" action="{{ route('frontend.menu') }}" class="menu-search d-flex gap-2">
                @if (request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-fnb" placeholder="Search the menu..." aria-label="Search menu">
                <button type="submit" class="btn-fnb btn-fnb-dark" style="white-space:nowrap;">Search</button>
            </form>
        </div>

        @if ($items->count())
            <div class="row g-4">
                @foreach ($items as $item)
                    <div class="col-6 col-lg-4 col-xl-3">
                        <div class="food-card">
                            <a href="{{ route('frontend.menu.show', $item) }}" @spa>
                                <img class="card-img" src="{{ \App\Support\ResponsiveImage::url($item->image ?: asset('placeholder.webp'), 768) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($item->image, [480, 768, 1000]) }}" sizes="(max-width:575px) 50vw, (max-width:991px) 33vw, 400px" alt="{{ $item->name }}" loading="lazy" decoding="async">
                            </a>
                            <div class="card-body-fnb">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h2 class="h6 fw-bold mb-0">{{ $item->name }}</h2>
                                    @if ($item->badge)<span class="badge-fnb">{{ $item->badge }}</span>@endif
                                </div>
                                @if ($item->category)
                                    <p class="small text-muted mb-1 text-uppercase fw-bold" style="letter-spacing:.06em; font-size:11px;">{{ $item->category->name }}</p>
                                @endif
                                <p class="text-muted small mb-3" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">{{ $item->description }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    @if ($item->price)<span class="food-price">£{{ number_format($item->price, 2) }}</span>@endif
                                    <a href="{{ route('frontend.menu.show', $item) }}" @spa class="text-decoration-none fw-bold" style="color:var(--ink);">Details <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-search" style="font-size:44px;"></i>
                <p class="text-muted mt-3 mb-0">Nothing on the menu matches that — try a different search.</p>
            </div>
        @endif

        <div class="text-center mt-5 p-4" style="background:#fff; border:2px solid var(--ink); border-radius:16px; box-shadow:5px 5px 0 var(--ink);">
            <h3 class="display-font h4 mb-2">Hungry now?</h3>
            <p class="text-muted mb-3">Find your nearest FriesNBuns and taste it fresh off the grill.</p>
            <a href="{{ route('frontend.locations') }}" class="btn-fnb" @spa>Find a Location</a>
        </div>
    </div>
@endsection
