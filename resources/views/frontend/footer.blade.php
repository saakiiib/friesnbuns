@php
    $company = App\Models\CompanyDetails::first();
    $footerLocations = App\Models\Location::active()->take(5)->get();
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <a href="{{ route('frontend.home') }}" @spa class="footer-logo-link" aria-label="{{ $company?->company_name ?: 'FriesNBuns' }} — home">
                    <img class="footer-logo-img" src="{{ !empty($company?->footer_logo) ? asset('uploads/company/' . $company->footer_logo) : (!empty($company?->company_logo) ? asset('uploads/company/' . $company->company_logo) : asset('resources/frontend/img/logo-white.png')) }}" width="752" height="594" alt="{{ $company?->company_name ?: 'FriesNBuns' }}" loading="lazy">
                </a>
                <p style="font-size:14px; line-height:1.7;" class="mt-2">
                    {{ $company?->footer_content ?: 'Smashed burgers, loaded fries and shakes, served fresh at locations across the UK. No fuss — just proper tasty burgers.' }}
                </p>
                @if (!empty($company?->facebook) || !empty($company?->instagram) || !empty($company?->twitter) || !empty($company?->tiktok) || !empty($company?->youtube) || !empty($company?->linkedin))
                    <div class="footer-social d-flex flex-wrap gap-3 mt-4">
                        @if (!empty($company?->facebook))
                            <a href="{{ $company->facebook }}" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                        @endif
                        @if (!empty($company?->instagram))
                            <a href="{{ $company->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                        @endif
                        @if (!empty($company?->twitter))
                            <a href="{{ $company->twitter }}" target="_blank" rel="noopener" aria-label="X (Twitter)"><i class="bi bi-twitter-x"></i></a>
                        @endif
                        @if (!empty($company?->tiktok))
                            <a href="{{ $company->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a>
                        @endif
                        @if (!empty($company?->youtube))
                            <a href="{{ $company->youtube }}" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
                        @endif
                        @if (!empty($company?->linkedin))
                            <a href="{{ $company->linkedin }}" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="bi bi-linkedin"></i></a>
                        @endif
                    </div>
                @endif
            </div>
            <div class="col-md-2">
                <h2>Explore</h2>
                <a href="{{ route('frontend.menu') }}" @spa>Menu</a>
                <a href="{{ route('frontend.offers') }}" @spa>Offers</a>
                <a href="{{ route('frontend.locations') }}" @spa>Locations</a>
                <a href="{{ route('frontend.about') }}" @spa>About Us</a>
            </div>
            <div class="col-md-2">
                <h2>Company</h2>
                <a href="{{ route('frontend.franchising') }}" @spa>Franchising</a>
                <a href="{{ route('frontend.contact') }}" @spa>Contact</a>
                <a href="{{ route('frontend.privacy') }}" @spa>Privacy Policy</a>
                <a href="{{ route('frontend.terms') }}" @spa>Terms</a>
            </div>
            <div class="col-md-4">
                <h2>FNB Club</h2>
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
        <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} {{ $company?->copyright ?: 'FriesNBuns. All rights reserved.' }}</span>
            <a href="https://mentosoftware.co.uk/" target="_blank" rel="noopener" class="footer-credit">Crafted with care by <strong>Mento Software</strong></a>
            <span class="footer-tag">slow smashed. served fast.</span>
        </div>
    </div>
</footer>
