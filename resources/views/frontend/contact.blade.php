@extends('frontend.master')
@section('title', 'Contact Us')

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <span class="kicker">Say Hello</span>
            <h1 class="display-font mb-2" style="font-size:clamp(42px,7vw,76px);">Get in <span style="color:var(--yellow);">touch</span></h1>
            <p class="mb-0" style="color:#d8cfc0;">Questions, feedback, catering or franchising — we read everything.</p>
        </div>
    </section>

    <section class="container py-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <h2 class="section-title mb-3">Our locations</h2>
                @if ($locations->count())
                    <div class="d-flex flex-column gap-3">
                        @foreach ($locations as $location)
                            <div class="p-3" style="background:#fff; border:2px solid var(--ink); border-radius:14px;">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <h3 class="h6 fw-bold mb-1">{{ $location->name }}</h3>
                                    @if ($location->is_halal)<span class="halal-badge">Halal</span>@endif
                                </div>
                                <p class="small text-muted mb-1">
                                    <i class="bi bi-geo-alt me-1"></i>{{ $location->address }}@if ($location->city), {{ $location->city }} @endif @if ($location->postcode){{ $location->postcode }} @endif
                                </p>
                                @if ($location->phone)<p class="small mb-1"><i class="bi bi-telephone me-1"></i> {{ $location->phone }}</p>@endif
                                @if ($location->email)<p class="small mb-2"><i class="bi bi-envelope me-1"></i> {{ $location->email }}</p>@endif
                                <a class="small fw-bold text-decoration-none" style="color:var(--ink);" href="{{ route('frontend.location.show', $location) }}" @spa>View location <i class="bi bi-arrow-right"></i></a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Our first locations are opening soon.</p>
                @endif
            </div>

            <div class="col-lg-7">
                <div class="p-4 p-lg-5 h-100" style="background:#fff; border:3px solid var(--ink); border-radius:22px; box-shadow:7px 7px 0 var(--ink);">
                    <h2 class="display-font mb-2" style="font-size:clamp(26px,3.5vw,38px);">Send us a message</h2>
                    <p class="text-muted mb-4">We usually reply within a couple of working days.</p>
                    <form class="fnb-form" method="POST" action="{{ route('frontend.contact.store') }}" novalidate>
                        @csrf
                        {{-- honeypot: hidden from humans, bots fill it --}}
                        <div style="position:absolute; left:-9999px; top:-9999px;" aria-hidden="true">
                            <label>Website <input type="text" name="url" tabindex="-1" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')"></label>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="c-name">Your name</label>
                                <input type="text" id="c-name" name="name" required class="form-control form-control-fnb" placeholder="Full name">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="c-email">Email address</label>
                                <input type="email" id="c-email" name="email" required class="form-control form-control-fnb" placeholder="you@example.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" for="c-subject">Subject</label>
                                <select id="c-subject" name="subject" class="form-select form-control-fnb">
                                    <option value="General enquiry">General enquiry</option>
                                    <option value="Feedback">Feedback</option>
                                    <option value="Catering">Catering</option>
                                    <option value="Franchising">Franchising</option>
                                    <option value="Careers">Careers</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-bold" for="c-message">Message</label>
                                <textarea id="c-message" name="message" required rows="5" class="form-control form-control-fnb" placeholder="How can we help?"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="c-math">Quick check: <span id="math-question">{{ $mathQuestion ?? '?' }}</span> = ?</label>
                                <input type="number" id="c-math" name="math_answer" required inputmode="numeric" autocomplete="off" class="form-control form-control-fnb @error('math_answer') is-invalid @enderror" placeholder="Your answer">
                                @error('math_answer')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <span class="doodle-caption pb-2">just to keep the spam bots out — thanks!</span>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn-fnb">Send Message</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
