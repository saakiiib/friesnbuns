@php
    $company = App\Models\CompanyDetails::first();
    $footerLocations = App\Models\Location::active()->take(5)->get();
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="display-font" style="font-size:28px; color:#fff;">Fries<span style="color:var(--yellow);">NBuns</span></div>
                <p style="font-size:14px; line-height:1.7;" class="mt-2">
                    {{ $company?->footer_content ?: 'Smashed burgers, loaded fries and shakes, served fresh at locations across the UK. No fuss — just proper tasty burgers.' }}
                </p>
                @if (!empty($company?->instagram) || !empty($company?->tiktok))
                    <div class="d-flex gap-3 mt-3" style="font-size:20px;">
                        @if (!empty($company?->instagram))
                            <a href="{{ $company->instagram }}" target="_blank" rel="noopener" aria-label="Instagram" style="display:inline;"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if (!empty($company?->tiktok))
                            <a href="{{ $company->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok" style="display:inline;"><i class="bi bi-tiktok"></i></a>
                        @endif
                    </div>
                @endif
            </div>
            <div class="col-md-2">
                <h6>Explore</h6>
                <a href="{{ route('frontend.menu') }}" @spa>Menu</a>
                <a href="{{ route('frontend.offers') }}" @spa>Offers</a>
                <a href="{{ route('frontend.locations') }}" @spa>Locations</a>
                <a href="{{ route('frontend.about') }}" @spa>About Us</a>
            </div>
            <div class="col-md-2">
                <h6>Company</h6>
                <a href="{{ route('frontend.franchising') }}" @spa>Franchising</a>
                <a href="{{ route('frontend.contact') }}" @spa>Contact</a>
                <a href="{{ route('frontend.privacy') }}" @spa>Privacy Policy</a>
                <a href="{{ route('frontend.terms') }}" @spa>Terms</a>
            </div>
            <div class="col-md-4">
                <h6>FNB Club</h6>
                <p style="font-size:14px;">Sign up for exclusive offers, new menu drops and opening news.</p>
                <form class="fnb-form d-flex" method="POST" action="{{ route('frontend.newsletter.store') }}">
                    @csrf
                    <input type="email" name="email" required class="form-control newsletter-input" placeholder="Email address" aria-label="Email address">
                    <button type="submit" class="btn-fnb" style="border-radius:0 999px 999px 0; border-left:0; box-shadow:none;">Join</button>
                </form>
                @if (!empty($company?->phone1) || !empty($company?->email1))
                    <p style="font-size:14px;" class="mt-3 mb-0">
                        @if (!empty($company?->phone1))<i class="bi bi-telephone me-2"></i>{{ $company->phone1 }}<br>@endif
                        @if (!empty($company?->email1))<i class="bi bi-envelope me-2"></i>{{ $company->email1 }}@endif
                    </p>
                @endif
                @if ($footerLocations->count())
                    <p class="mt-3 mb-0" style="font-size:13px;">
                        @foreach ($footerLocations as $loc)
                            <a href="{{ route('frontend.location.show', $loc) }}" @spa style="display:inline;">{{ $loc->name }}</a>@if (!$loop->last) · @endif
                        @endforeach
                    </p>
                @endif
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} {{ $company?->copyright ?: 'FriesNBuns. All rights reserved.' }}</div>
    </div>
</footer>
