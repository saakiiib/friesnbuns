@extends('frontend.master')
@section('title', 'Locations')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">Dine In · Collect · Hang Out</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">Our <span style="color:var(--yellow);">Locations</span></h1>
            <p class="mb-0" style="color:#d8cfc0;">{{ $locations->count() }} kitchens smashing burgers fresh every day.</p>
        </div>
    </section>

    <div class="container py-5">
        @if ($locations->count())
            <div class="row g-4">
                @foreach ($locations as $location)
                    <div class="col-md-6 col-lg-4">
                        <div class="location-card">
                            <img src="{{ \App\Support\ResponsiveImage::url($location->image ?: asset('placeholder.webp'), 768) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($location->image, [480, 768, 1000]) }}" sizes="(max-width:767px) 100vw, (max-width:991px) 50vw, 400px" alt="{{ $location->name }}" loading="lazy" decoding="async">
                            <div class="p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h2 class="h4 display-font mb-1">{{ $location->name }}</h2>
                                    @if ($location->is_halal)<span class="halal-badge mt-1">Halal</span>@endif
                                </div>
                                <p class="text-muted small mb-2">
                                    <i class="bi bi-geo-alt me-1"></i>
                                    {{ $location->address }}@if ($location->city), {{ $location->city }} @endif @if ($location->postcode){{ $location->postcode }} @endif
                                </p>
                                @if ($location->phone)
                                    <p class="small mb-3"><i class="bi bi-telephone me-1"></i> {{ $location->phone }}</p>
                                @endif
                                <div class="d-flex gap-2 flex-wrap">
                                    @if ($location->map_url)
                                        <a class="btn btn-sm btn-dark rounded-pill px-3" href="{{ $location->map_url }}" target="_blank" rel="noopener">Find Us</a>
                                    @endif
                                    <a class="btn btn-sm btn-outline-dark rounded-pill px-3" href="{{ route('frontend.location.show', $location) }}" @spa>Read more →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-4">New locations coming soon.</p>
        @endif

        <div class="text-center mt-5 p-4" style="background:#fff; border:2px solid var(--ink); border-radius:16px; box-shadow:5px 5px 0 var(--ink);">
            <h3 class="display-font h4 mb-2">Want an FNB in your town?</h3>
            <p class="text-muted mb-3">We're growing fast and always scouting new sites.</p>
            <a href="{{ route('frontend.franchising') }}" class="btn-fnb" @spa>Become a Franchise Partner</a>
        </div>
    </div>
@endsection
