@extends('frontend.master')
@section('title', 'Offers & What\'s On')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">What's On</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">Offers &amp; <span style="color:var(--yellow);">Deals</span></h1>
            <p class="mb-0" style="color:#d8cfc0;">Tasty reasons to drop by — updated as new offers land.</p>
        </div>
    </section>

    <div class="container py-5">
        @if ($offers->count())
            <div class="row g-4">
                @foreach ($offers as $offer)
                    <div class="col-md-6 col-lg-4">
                        <div class="location-card h-100 d-flex flex-column">
                            @if ($offer->image)
                                <img src="{{ \App\Support\ResponsiveImage::url($offer->image, 768) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($offer->image, [480, 768, 1000]) }}" sizes="(max-width:767px) 100vw, (max-width:991px) 50vw, 400px" alt="{{ $offer->title }}" loading="lazy" decoding="async">
                            @endif
                            <div class="p-4 d-flex flex-column flex-grow-1">
                                <span class="badge-fnb align-self-start mb-2">Limited-time</span>
                                <h2 class="h5 fw-bold mb-2">{{ $offer->title }}</h2>
                                <p class="text-muted mb-3" style="line-height:1.65;">{{ $offer->description }}</p>
                                @if ($offer->valid_note)
                                    <p class="small mb-0 mt-auto"><i class="bi bi-calendar3 me-1"></i>{{ $offer->valid_note }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted text-center py-4">New offers coming soon — join the FNB Club in the footer to hear about them first.</p>
        @endif

        @if ($testimonials->count())
            <div class="text-center mt-5 mb-4">
                <span class="kicker">Hot Takes</span>
                <h2 class="section-title">People are talking</h2>
            </div>
            <div class="row g-4">
                @foreach ($testimonials as $t)
                    <div class="col-md-6 col-lg-4">
                        <div class="quote-card h-100">
                            <div class="stars-fnb mb-2">
                                @for ($i = 1; $i <= 5; $i++)<i class="bi {{ $i <= $t->rating ? 'bi-star-fill' : 'bi-star' }}"></i>@endfor
                            </div>
                            <p class="mb-3" style="line-height:1.65;">{{ $t->quote }}</p>
                            <p class="mb-0 small fw-bold">{{ $t->name }}@if ($t->location_name) <span class="text-muted fw-normal">— {{ $t->location_name }}</span>@endif</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        <div class="text-center mt-5 p-4" style="background:#fff; border:2px solid var(--ink); border-radius:16px; box-shadow:5px 5px 0 var(--ink);">
            <h3 class="display-font h4 mb-2">Never miss a deal</h3>
            <p class="text-muted mb-3">Join the FNB Club for exclusive offers and new menu drops.</p>
            <form class="fnb-form d-flex justify-content-center gap-2 flex-wrap" method="POST" action="{{ route('frontend.newsletter.store') }}">
                @csrf
                <input type="email" name="email" required class="form-control form-control-fnb" style="max-width:340px;" placeholder="Your email address" aria-label="Email address">
                <button type="submit" class="btn-fnb">Sign Up</button>
            </form>
        </div>
    </div>
@endsection
