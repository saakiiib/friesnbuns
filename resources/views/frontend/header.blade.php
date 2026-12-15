@php $company = App\Models\CompanyDetails::first(); @endphp
<nav class="site-nav">
    <a href="{{ route('frontend.home') }}" class="logo logo-img" @spa aria-label="{{ $company?->company_name ?: 'FriesNBuns' }} — home">
        <img src="{{ !empty($company?->company_logo) ? asset('uploads/company/' . $company->company_logo) : asset('resources/frontend/img/logo-white.png') }}" width="752" height="594" alt="{{ $company?->company_name ?: 'FriesNBuns' }}">
    </a>
    <button type="button" class="nav-toggle" aria-label="Toggle menu" aria-expanded="false" aria-controls="primary-nav"><i class="bi bi-list"></i></button>
    <ul class="nav-links" id="primary-nav">
        <li><a href="{{ route('frontend.home') }}" @spa
                class="{{ request()->routeIs('frontend.home') ? 'active' : '' }}">Home</a></li>
        <li><a href="{{ route('frontend.about') }}" @spa
                class="{{ request()->routeIs('frontend.about') ? 'active' : '' }}">About</a></li>
        <li><a href="{{ route('frontend.menu') }}" @spa
                class="{{ request()->routeIs('frontend.menu', 'frontend.menu.show') ? 'active' : '' }}">Menu</a></li>
        <li><a href="{{ route('frontend.locations') }}" @spa
                class="{{ request()->routeIs('frontend.locations', 'frontend.location.show') ? 'active' : '' }}">Locations</a></li>
        <li><a href="{{ route('frontend.offers') }}" @spa
                class="{{ request()->routeIs('frontend.offers') ? 'active' : '' }}">Offers</a></li>
        <li><a href="{{ route('frontend.contact') }}" @spa
                class="{{ request()->routeIs('frontend.contact') ? 'active' : '' }}">Contact</a></li>
        <li><a href="{{ route('frontend.locations') }}" @spa class="nav-cta">Find Us</a></li>
        @if (!empty($company?->facebook) || !empty($company?->instagram) || !empty($company?->twitter) || !empty($company?->tiktok) || !empty($company?->youtube))
            <li class="nav-socials">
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
            </li>
        @endif
    </ul>
</nav>
