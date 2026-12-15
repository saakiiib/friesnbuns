@extends('frontend.master')
@section('title', $location->name)

@section('content')
    <div class="container py-5">
        <a href="{{ route('frontend.locations') }}" @spa class="text-decoration-none fw-bold" style="color:var(--ink);"><i class="bi bi-arrow-left me-1"></i> All locations</a>

        <div class="row g-4 mt-3">
            <div class="col-lg-7">
                <img src="{{ \App\Support\ResponsiveImage::url($location->image ?: asset('placeholder.webp'), 1200) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($location->image, [768, 1200, 1600]) }}" sizes="(max-width:991px) 100vw, 620px" decoding="async" alt="{{ $location->name }}" class="img-fluid mb-4"
                    style="border:3px solid var(--ink); border-radius:20px; box-shadow:7px 7px 0 var(--ink); width:100%; height:400px; object-fit:cover;">

                <h1 class="display-font mb-2 d-flex align-items-center gap-3 flex-wrap" style="font-size:clamp(34px,5vw,54px);">
                    {{ $location->name }}
                    @if ($location->is_halal)<span class="halal-badge" style="font-family:'Archivo',sans-serif;">Halal</span>@endif
                </h1>
                @if ($location->description)
                    <p class="text-muted fs-5" style="line-height:1.7;">{{ $location->description }}</p>
                @endif

                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="quote-card" style="box-shadow:4px 4px 0 var(--ink);">
                            <h2 class="h6 fw-bold text-uppercase mb-2"><i class="bi bi-geo-alt me-1"></i> Address</h2>
                            <p class="mb-0 text-muted">
                                {{ $location->address }}<br>
                                @if ($location->city){{ $location->city }}<br>@endif
                                @if ($location->postcode){{ $location->postcode }}@endif
                            </p>
                            @if ($location->map_url)
                                <a class="btn btn-sm btn-dark rounded-pill px-3 mt-3" href="{{ $location->map_url }}" target="_blank" rel="noopener">Get Directions</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="quote-card" style="box-shadow:4px 4px 0 var(--ink);">
                            <h2 class="h6 fw-bold text-uppercase mb-2"><i class="bi bi-telephone me-1"></i> Contact</h2>
                            @if ($location->phone)<p class="mb-1 text-muted">{{ $location->phone }}</p>@endif
                            @if ($location->email)<p class="mb-0 text-muted">{{ $location->email }}</p>@endif
                            @if ($location->opening_hours)
                                <h2 class="h6 fw-bold text-uppercase mb-2 mt-3"><i class="bi bi-clock me-1"></i> Opening Hours</h2>
                                <p class="mb-0 text-muted" style="white-space:pre-line;">{{ $location->opening_hours }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('frontend.menu') }}" class="btn-fnb" @spa>See the Menu</a>
                    <a href="{{ route('frontend.offers') }}" class="btn-fnb btn-fnb-dark" @spa>See Offers</a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="quote-card" style="box-shadow:5px 5px 0 var(--ink); padding:0; overflow:hidden;">
                    <iframe title="Map of {{ $location->name }}" src="https://maps.google.com/maps?q={{ urlencode(($location->address ?? '') . ' ' . ($location->city ?? '') . ' ' . ($location->postcode ?? '')) }}&output=embed"
                        style="width:100%; height:420px; border:0;" loading="lazy" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        @if ($otherLocations->count())
            <h2 class="section-title mt-5 mb-4" style="font-size:34px;">Other locations</h2>
            <div class="row g-4">
                @foreach ($otherLocations as $other)
                    <div class="col-md-6 col-lg-4">
                        <div class="location-card">
                            <img src="{{ \App\Support\ResponsiveImage::url($other->image ?: asset('placeholder.webp'), 768) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($other->image, [480, 768, 1000]) }}" sizes="(max-width:767px) 100vw, (max-width:991px) 50vw, 400px" alt="{{ $other->name }}" loading="lazy" decoding="async">
                            <div class="p-3">
                                <h3 class="h5 fw-bold mb-1">{{ $other->name }}</h3>
                                <p class="text-muted small mb-3"><i class="bi bi-geo-alt me-1"></i>{{ $other->address }}</p>
                                <a class="btn btn-sm btn-outline-dark rounded-pill px-3" href="{{ route('frontend.location.show', $other) }}" @spa>Read more →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
