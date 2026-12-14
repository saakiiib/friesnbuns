@php $company = App\Models\CompanyDetails::first(); @endphp
<nav class="site-nav">
    <a href="{{ route('frontend.home') }}" class="logo" @spa>Fries<span>NBuns</span></a>
    <button type="button" class="nav-toggle" aria-label="Toggle menu"><i class="bi bi-list"></i></button>
    <ul class="nav-links">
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
        @if (!empty($company?->instagram))
            <li><a href="{{ $company->instagram }}" target="_blank" rel="noopener" aria-label="Instagram"><i class="bi bi-instagram"></i></a></li>
        @endif
        @if (!empty($company?->tiktok))
            <li><a href="{{ $company->tiktok }}" target="_blank" rel="noopener" aria-label="TikTok"><i class="bi bi-tiktok"></i></a></li>
        @endif
    </ul>
</nav>
