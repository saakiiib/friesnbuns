@extends('frontend.master')
@section('title', 'Franchising')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">Grow With Us</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">Open your own<br><span style="color:var(--yellow);">FriesNBuns</span></h1>
            <p class="mb-0" style="color:#d8cfc0; max-width:620px; margin-inline:auto;">
                A proven smash-burger menu, a brand people queue for, and full support from day one.
            </p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            @foreach ([
                ['icon' => 'bi bi-fire', 'title' => 'Menu people queue for', 'text' => 'Smashed burgers, loaded fries and thick shakes — a focused menu built to sell fast, all day.'],
                ['icon' => 'bi bi-mortarboard', 'title' => 'Training & support', 'text' => 'We train your team on the grill, the menu and the FriesNBuns way — and keep supporting you after launch.'],
                ['icon' => 'bi bi-megaphone', 'title' => 'Brand & marketing', 'text' => 'Launch campaigns, social content and local marketing toolkits so your opening week makes some noise.'],
                ['icon' => 'bi bi-diagram-3', 'title' => 'Site & setup help', 'text' => 'Guidance on picking the right spot, fitting out your kitchen and setting up for a smooth opening.'],
            ] as $perk)
                <div class="col-md-6 col-lg-3">
                    <div class="p-4 h-100" style="background:#fff; border:2px solid var(--ink); border-radius:18px; box-shadow:5px 5px 0 var(--ink);">
                        <span class="d-inline-flex align-items-center justify-content-center mb-3" style="width:52px;height:52px;border-radius:50%;background:var(--yellow);border:2px solid var(--ink); font-size:22px;">
                            <i class="{{ $perk['icon'] }}"></i>
                        </span>
                        <h2 class="h5 fw-bold mb-2">{{ $perk['title'] }}</h2>
                        <p class="text-muted mb-0" style="line-height:1.65;">{{ $perk['text'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <section class="container pb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="p-4 p-lg-5" style="background:#fff; border:3px solid var(--ink); border-radius:22px; box-shadow:7px 7px 0 var(--ink);">
                    <h2 class="display-font mb-2 text-center" style="font-size:clamp(28px,4vw,42px);">Start the conversation</h2>
                    <p class="text-muted text-center mb-4">Tell us a little about you and where you'd like to open. We'll be in touch.</p>
                    <form class="fnb-form" method="POST" action="{{ route('frontend.contact.store') }}">
                        @csrf
                        <input type="hidden" name="subject" value="Franchising">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="f-name">Your name</label>
                                <input type="text" id="f-name" name="name" required class="form-control form-control-fnb" placeholder="Full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="f-email">Email address</label>
                                <input type="email" id="f-email" name="email" required class="form-control form-control-fnb" placeholder="you@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" for="f-message">Where would you like to open?</label>
                                <textarea id="f-message" name="message" required rows="4" class="form-control form-control-fnb" placeholder="Your town or city, experience, timeline — anything helpful..."></textarea>
                            </div>
                            <div class="col-12 text-center">
                                <button type="submit" class="btn-fnb">Send Enquiry</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
