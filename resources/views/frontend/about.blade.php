@extends('frontend.master')
@section('title', 'About Us')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">Our Story</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">Slow smashed,<br><span style="color:var(--yellow);">served fast.</span></h1>
            <p class="mb-0" style="color:#d8cfc0; max-width:640px; margin-inline:auto;">
                FriesNBuns started with one grill, one belief — a burger should never be rushed.
            </p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row align-items-center g-4">
            <div class="col-lg-6">
                <div class="photo-tape">
                    <video class="story-video story-video-ink" autoplay muted loop playsinline preload="auto" poster="https://images.unsplash.com/photo-1552566626-52f8b828add9?auto=format&fit=crop&w=1100&q=80" aria-label="Burgers sizzling on the grill at FriesNBuns">
                        <source src="https://videos.pexels.com/video-files/8522934/8522934-hd_1920_1080_30fps.mp4" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                    <span class="doodle-caption" style="position:absolute; left:16px; bottom:12px; background:var(--ink); padding:2px 14px; border-radius:255px 15px 225px 15px / 15px 225px 15px 255px;">on the grill, all day</span>
                </div>
            </div>
            <div class="col-lg-6">
                <span class="kicker">Since Day One</span>
                <h2 class="section-title mb-3">Built around the grill, not the hype.</h2>
                <p style="line-height:1.8;" class="text-muted">
                    Every patty is smashed to order so the edges go crispy and caramelised while the centre stays juicy.
                    Our fries are hand-cut and twice-cooked the proper way, and every shake is still spun one at a time.
                </p>
                <p style="line-height:1.8;" class="text-muted">
                    As we've grown, that hasn't changed. Same grill-first thinking in every kitchen — whether you're
                    grabbing a quick smash burger at the counter or settling into a booth for a long catch-up.
                </p>
                <img class="story-logo-sign" src="{{ asset('resources/frontend/img/logo-black.png') }}" alt="FriesNBuns" width="739" height="583" loading="lazy">
                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="{{ route('frontend.menu') }}" class="btn-fnb" @spa>See the Menu</a>
                    <a href="{{ route('frontend.locations') }}" class="btn-fnb btn-fnb-dark" @spa>Find a Location</a>
                </div>
            </div>
        </div>
    </section>

    @if (!empty($stats))
        <section class="doodle-dark" style="background-color:var(--ink); color:#fff;">
            <div class="container py-5">
                <div class="row g-4 text-center">
                    @foreach ($stats as $stat)
                        <div class="col-6 col-lg-3">
                            <p class="display-font mb-1" style="font-size:clamp(34px,5vw,52px); color:var(--yellow);">{{ $stat['value'] }}</p>
                            <p class="mb-0 small" style="color:#d8cfc0;">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($values))
        <section class="container py-5">
            <div class="text-center mb-4">
                <span class="kicker">How We Do It</span>
                <h2 class="section-title">No shortcuts, ever</h2>
            </div>
            <div class="row g-4">
                @foreach ($values as $value)
                    <div class="col-md-6 col-lg-3">
                        <div class="p-4 h-100" style="background:#fff; border:2px solid var(--ink); border-radius:18px; box-shadow:5px 5px 0 var(--ink);">
                            <span class="d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;border-radius:50%;background:var(--yellow);border:2px solid var(--ink); font-size:22px;">
                                <i class="{{ $value['icon'] }}"></i>
                            </span>
                            <h3 class="h5 fw-bold mb-2">{{ $value['title'] }}</h3>
                            <p class="text-muted mb-0" style="line-height:1.65;">{{ $value['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="container pb-5">
        <div class="text-center p-4 p-lg-5" style="background:#fff; border:3px solid var(--ink); border-radius:22px; box-shadow:7px 7px 0 var(--ink);">
            <h2 class="display-font mb-2" style="font-size:clamp(28px,4vw,46px);">Come hungry, leave happy</h2>
            <p class="text-muted mb-4">Drop by your nearest FriesNBuns — dine in, collect, or just hang out.</p>
            <a href="{{ route('frontend.locations') }}" class="btn-fnb" @spa>Find Your Nearest</a>
        </div>
    </section>
@endsection
