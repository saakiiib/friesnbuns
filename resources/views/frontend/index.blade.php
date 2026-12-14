@extends('frontend.master')
@section('title', 'Home')

@section('content')
    {{-- HERO --}}
    <section class="hero-fnb">
        <div class="container py-5">
            <div class="row align-items-center g-4 py-lg-3">
                <div class="col-lg-7">
                    <span class="kicker">Smashed · Stacked · Saucy</span>
                    <h1 class="hero-title mb-3">
                        Burgers worth<br>
                        <span class="hl-yellow">slowing</span> <span class="hl-red">down</span><br>
                        for.
                    </h1>
                    <p class="fs-5 mb-4" style="color:#d8cfc0; max-width:560px;">
                        Crispy-edged smashed patties, twice-cooked fries and shakes thick enough to stand a straw in.
                        Growing fast — but still smashing every single burger to order.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="{{ route('frontend.menu') }}" class="btn-fnb" @spa>See the Menu</a>
                        <a href="{{ route('frontend.locations') }}" class="btn-fnb btn-fnb-red" @spa>Find a Location</a>
                    </div>
                    <p class="mt-4 mb-0 small" style="color:#a99b85;"><i class="bi bi-geo-alt me-1"></i> Now serving at {{ App\Models\Location::active()->count() }} locations &amp; counting</p>
                </div>
                <div class="col-lg-5 position-relative">
                    <span class="doodle-note hero-note">100% smashed to order, promise!</span>
                    <img class="hero-img" src="https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1100&q=80" alt="FriesNBuns smashed burger">
                </div>
            </div>
        </div>
    </section>

    <div class="marquee" aria-hidden="true">
        <span class="marquee-track">
            Smashed Burgers &nbsp;★&nbsp; Loaded Fries &nbsp;★&nbsp; Hot Honey Chicken &nbsp;★&nbsp; Thick Shakes &nbsp;★&nbsp; Twice-Cooked Fries &nbsp;★&nbsp; Vegan Options &nbsp;★&nbsp;
            Smashed Burgers &nbsp;★&nbsp; Loaded Fries &nbsp;★&nbsp; Hot Honey Chicken &nbsp;★&nbsp; Thick Shakes &nbsp;★&nbsp; Twice-Cooked Fries &nbsp;★&nbsp; Vegan Options &nbsp;★&nbsp;
        </span>
    </div>

    {{-- FEATURED --}}
    <section class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="kicker">The Line-Up</span>
                <h2 class="section-title mb-0">Viral <span class="squiggle">smash burgers</span></h2>
            </div>
            <a href="{{ route('frontend.menu') }}" class="btn-fnb btn-fnb-dark" @spa>Full Menu</a>
        </div>

        @if ($featuredItems->count())
            <div class="row g-4">
                @foreach ($featuredItems as $item)
                    <div class="col-6 col-lg-3">
                        <div class="food-card">
                            <a href="{{ route('frontend.menu.show', $item) }}" @spa>
                                <img class="card-img" src="{{ $item->image ?: asset('placeholder.webp') }}" alt="{{ $item->name }}" loading="lazy">
                            </a>
                            <div class="card-body-fnb">
                                @if ($item->badge)
                                    <span class="badge-fnb mb-2 align-self-start">{{ $item->badge }}</span>
                                @endif
                                <h3 class="h6 fw-bold mb-1">{{ $item->name }}</h3>
                                <p class="text-muted small mb-3" style="display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;">{{ $item->description }}</p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    @if ($item->price)
                                        <span class="food-price">£{{ number_format($item->price, 2) }}</span>
                                    @endif
                                    <a href="{{ route('frontend.menu.show', $item) }}" @spa class="text-decoration-none fw-bold" style="color:var(--ink);">Details <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted">Menu favourites coming soon — check back shortly.</p>
        @endif
    </section>

    {{-- CATEGORIES --}}
    @if ($categories->count())
        <section class="container pb-5">
            <h2 class="section-title mb-4"><span class="squiggle">What are you craving?</span></h2>
            <div class="d-flex flex-wrap gap-2">
                @foreach ($categories as $category)
                    <a class="chip-fnb" href="{{ route('frontend.menu', ['category' => $category->slug]) }}" @spa>{{ $category->name }} <span class="opacity-75">({{ $category->menu_items_count }})</span></a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- STORY --}}
    <section class="doodle-dark" style="background-color:var(--ink); color:#fff;">
        <div class="container py-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1100&q=80" alt="Inside a FriesNBuns restaurant" class="img-fluid" style="border:3px solid var(--yellow); border-radius:20px; transform:rotate(-1.5deg);">
                </div>
                <div class="col-lg-6">
                    <span class="kicker">Our Story</span>
                    <h2 class="display-font mb-3" style="font-size:clamp(32px,5vw,54px); line-height:1;">Sloooooow smashed,<br><span class="squiggle-light" style="color:var(--yellow);">served fast.</span></h2>
                    <p style="color:#d8cfc0; line-height:1.8;">
                        We may be growing, but we've been smashing burgers slow since day one. The result?
                        Perfectly caramelised patties dripping with our signature sauces, fries cooked twice
                        the proper way, and shakes we still spin one at a time.
                    </p>
                    <a href="{{ route('frontend.about') }}" class="btn-fnb mt-2" @spa>More About Us</a>
                </div>
            </div>
        </div>
    </section>

    {{-- LOCATIONS PREVIEW --}}
    <section class="container py-5">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
            <div>
                <span class="kicker">Dine In · Collect</span>
                <h2 class="section-title mb-0">Find your nearest FNB</h2>
            </div>
            <a href="{{ route('frontend.locations') }}" class="btn-fnb btn-fnb-dark" @spa>All Locations</a>
        </div>

        @if ($locations->count())
            <div class="row g-4">
                @foreach ($locations as $location)
                    <div class="col-md-6 col-lg-3">
                        <div class="location-card">
                            <img src="{{ $location->image ?: asset('placeholder.webp') }}" alt="{{ $location->name }}" loading="lazy">
                            <div class="p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h3 class="h5 fw-bold mb-1">{{ $location->name }}</h3>
                                    @if ($location->is_halal)<span class="halal-badge">Halal</span>@endif
                                </div>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i>{{ $location->address }}{{ $location->postcode ? ', ' . $location->postcode : '' }}</p>
                                <div class="d-flex gap-2 flex-wrap">
                                    @if ($location->map_url)
                                        <a class="btn btn-sm btn-dark rounded-pill" href="{{ $location->map_url }}" target="_blank" rel="noopener">Find Us</a>
                                    @endif
                                    <a class="btn btn-sm btn-outline-dark rounded-pill" href="{{ route('frontend.location.show', $location) }}" @spa>Read more →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- OFFERS STRIP --}}
    @if ($offers->count())
        <section class="container pb-5">
            <div class="offer-strip p-4 p-lg-5">
                <div class="row align-items-center g-4">
                    <div class="col-lg-8">
                        <h2 class="display-font mb-2" style="font-size:clamp(28px,4vw,44px);">{{ $offers->first()->title }}</h2>
                        <p class="mb-0" style="opacity:.92;">{{ $offers->first()->description }}</p>
                        @if ($offers->first()->valid_note)
                            <p class="small mb-0 mt-2" style="opacity:.8;">{{ $offers->first()->valid_note }}</p>
                        @endif
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <a href="{{ route('frontend.offers') }}" class="btn-fnb" @spa>See All Offers</a>
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- TESTIMONIALS --}}
    @if ($testimonials->count())
        <section class="container pb-5">
            <div class="text-center mb-4">
                <span class="kicker">Hot Takes</span>
                <h2 class="section-title">People are talking</h2>
            </div>
            <div class="row g-4">
                @foreach ($testimonials as $t)
                    <div class="col-md-6 col-lg-3">
                        <div class="quote-card">
                            <div class="stars-fnb mb-2">
                                @for ($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $t->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                            </div>
                            <p class="mb-3" style="line-height:1.65;">{{ $t->quote }}</p>
                            <p class="mb-0 small fw-bold">{{ $t->name }}@if ($t->location_name) <span class="text-muted fw-normal">— {{ $t->location_name }}</span>@endif</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    {{-- CLUB CTA --}}
    <section class="container pb-5">
        <div class="text-center p-4 p-lg-5" style="background:#fff; border:3px solid var(--ink); border-radius:22px; box-shadow:7px 7px 0 var(--ink);">
            <h2 class="display-font mb-2" style="font-size:clamp(28px,4vw,46px);">Join the FNB Club</h2>
            <p class="text-muted mb-4">Exclusive offers, new menu drops and first dibs on new locations. No spam — just tasty.</p>
            <form class="fnb-form d-flex justify-content-center gap-2 flex-wrap" method="POST" action="{{ route('frontend.newsletter.store') }}">
                @csrf
                <input type="email" name="email" required class="form-control form-control-fnb" style="max-width:340px;" placeholder="Your email address" aria-label="Email address">
                <button type="submit" class="btn-fnb">Sign Up</button>
            </form>
        </div>
    </section>
@endsection
