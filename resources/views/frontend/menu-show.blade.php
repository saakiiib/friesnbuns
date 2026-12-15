@extends('frontend.master')
@section('title', $menuItem->name)

@section('content')
    <div class="container py-5">
        <a href="{{ route('frontend.menu') }}" @spa class="text-decoration-none fw-bold" style="color:var(--ink);"><i class="bi bi-arrow-left me-1"></i> Back to menu</a>

        <div class="row g-4 mt-3 align-items-start">
            <div class="col-lg-6">
                <img src="{{ \App\Support\ResponsiveImage::url($menuItem->image ?: asset('placeholder.webp'), 1200) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($menuItem->image, [768, 1200, 1600]) }}" sizes="(max-width:991px) 100vw, 620px" decoding="async" alt="{{ $menuItem->name }}" class="img-fluid"
                    style="border:3px solid var(--ink); border-radius:20px; box-shadow:7px 7px 0 var(--ink); width:100%; height:440px; object-fit:cover;">
            </div>
            <div class="col-lg-6">
                @if ($menuItem->badge)<span class="badge-fnb mb-2">{{ $menuItem->badge }}</span>@endif
                @if ($menuItem->category)<p class="text-uppercase fw-bold text-muted small mb-1" style="letter-spacing:.08em;">{{ $menuItem->category->name }}</p>@endif
                <h1 class="display-font mb-3" style="font-size:clamp(34px,5vw,56px); line-height:1;">{{ $menuItem->name }}</h1>
                <p class="fs-5 text-muted" style="line-height:1.7;">{{ $menuItem->description }}</p>
                @if ($menuItem->price)
                    <p class="mb-4"><span class="food-price" style="font-size:28px;">£{{ number_format($menuItem->price, 2) }}</span></p>
                @endif
                @if ($menuItem->allergens)
                    <p class="small mb-4"><strong>Allergens:</strong> <span class="text-muted">{{ $menuItem->allergens }}. Please tell our team about any allergies before ordering.</span></p>
                @endif
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('frontend.locations') }}" class="btn-fnb" @spa>Find It Near You</a>
                    <a href="{{ route('frontend.offers') }}" class="btn-fnb btn-fnb-dark" @spa>See Offers</a>
                </div>
            </div>
        </div>

        @if ($related->count())
            <h2 class="section-title mt-5 mb-4" style="font-size:34px;">You might also like</h2>
            <div class="row g-4">
                @foreach ($related as $item)
                    <div class="col-6 col-lg-4">
                        <div class="food-card">
                            <a href="{{ route('frontend.menu.show', $item) }}" @spa>
                                <img class="card-img" src="{{ \App\Support\ResponsiveImage::url($item->image ?: asset('placeholder.webp'), 768) }}" srcset="{{ \App\Support\ResponsiveImage::srcset($item->image, [480, 768, 1000]) }}" sizes="(max-width:575px) 50vw, (max-width:991px) 33vw, 400px" alt="{{ $item->name }}" loading="lazy" decoding="async">
                            </a>
                            <div class="card-body-fnb">
                                <h3 class="h6 fw-bold mb-2">{{ $item->name }}</h3>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    @if ($item->price)<span class="food-price">£{{ number_format($item->price, 2) }}</span>@endif
                                    <a href="{{ route('frontend.menu.show', $item) }}" @spa class="text-decoration-none fw-bold" style="color:var(--ink);">Details <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
