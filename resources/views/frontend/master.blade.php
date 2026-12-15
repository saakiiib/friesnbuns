<!DOCTYPE html>
<html lang="en">

@php
    $company = App\Models\CompanyDetails::firstOrCreate();
@endphp

<head>
    <meta charset="utf-8">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="language" content="English">

    <meta name="author" content="{{ $company->company_name ?? 'FriesNBuns' }}">

    <meta name="revisit-after" content="7 days">

    <link rel="alternate" hreflang="en-GB" href="{{ url()->current() }}">

    <link rel="canonical" href="{{ url()->current() }}">

    {!! SEOMeta::generate() !!}
    {!! OpenGraph::generate() !!}
    {!! Twitter::generate() !!}

    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@type": "FastFoodRestaurant",
            "name": "{{ $company->company_name ?? config('app.name') }}",
            "image": "{{ $company->company_logo ? asset('uploads/company/' . $company->company_logo) : asset('resources/frontend/img/logo-white.png') }}",
            "description": "{{ $company->meta_description ?? '' }}",
            "servesCuisine": ["Burgers", "Fries", "Chicken"],
            "priceRange": "£",
            "url": "{{ url('/') }}",
            "telephone": "{{ $company->phone1 ?? '' }}",
            "email": "{{ $company->email1 ?? '' }}",
            "address": {
                "@type": "PostalAddress",
                "streetAddress": "{{ $company->address1 ?? '' }}",
                "addressLocality": "{{ $company->city ?? '' }}",
                "postalCode": "{{ $company->postcode ?? '' }}",
                "addressCountry": "GB"
            }
        }
    </script>

    @yield('ld-json')

    @if (!empty($company->google_site_verification))
        <meta name="google-site-verification" content="{{ $company->google_site_verification }}">
    @endif

    @if (!empty($company->google_analytics))
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $company->google_analytics }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());
            gtag('config', '{{ $company->google_analytics }}');
        </script>
    @endif

    @if (!empty($company->google_tag_manager))
        <script>
            (function(w, d, s, l, i) {
                w[l] = w[l] || [];
                w[l].push({
                    'gtm.start': new Date().getTime(),
                    event: 'gtm.js'
                });
                var f = d.getElementsByTagName(s)[0],
                    j = d.createElement(s),
                    dl = l == 'dataLayer' ? '' : '&l=' + l;
                j.async = true;
                j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
                f.parentNode.insertBefore(j, f);
            })(window, document, 'script', 'dataLayer', '{{ $company->google_tag_manager }}');
        </script>
    @endif

    @if (!empty($company->facebook_pixel_id))
        <script>
            ! function(f, b, e, v, n, t, s) {
                if (f.fbq) return;
                n = f.fbq = function() {
                    n.callMethod ?
                        n.callMethod.apply(n, arguments) : n.queue.push(arguments)
                };
                if (!f._fbq) f._fbq = n;
                n.push = n;
                n.loaded = !0;
                n.version = '2.0';
                n.queue = [];
                t = b.createElement(e);
                t.async = !0;
                t.src = v;
                s = b.getElementsByTagName(e)[0];
                s.parentNode.insertBefore(t, s)
            }(window,
                document, 'script', 'https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', '{{ $company->facebook_pixel_id }}');
            fbq('track', 'PageView');
        </script>
    @endif

    @if (!empty($company->fav_icon))
        <link rel="icon" href="{{ asset('uploads/company/' . $company->fav_icon) }}" sizes="48x48">
    @else
        <link rel="icon" href="{{ asset('resources/frontend/img/favicon.png') }}" sizes="48x48">
    @endif

    <link rel="ard" href="{{ asset('.well-known/ard.json') }}">

    <link rel="preconnect" href="https://images.unsplash.com">

    {{-- Self-hosted critical fonts: preload highest-priority above-the-fold faces --}}
    <link rel="preload" href="{{ asset('resources/frontend/fonts/anton.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous" fetchpriority="high">
    <link rel="preload" href="{{ asset('resources/frontend/fonts/archivo.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous" fetchpriority="high">
    <link rel="preload" href="{{ asset('resources/frontend/fonts/permanentmarker.woff2') }}" as="font" type="font/woff2" crossorigin="anonymous" fetchpriority="high">

    <link rel="stylesheet" href="{{ asset('resources/frontend/css/bootstrap.frontend.min.css') }}?v={{ filemtime(public_path('resources/frontend/css/bootstrap.frontend.min.css')) }}">

    <link rel="stylesheet" href="{{ asset('resources/frontend/css/bootstrap-icons.frontend.min.css') }}?v={{ filemtime(public_path('resources/frontend/css/bootstrap-icons.frontend.min.css')) }}">

    {{-- Custom CSS inlined (no render-blocking request); file is read fresh on every request --}}
    <style>{!! file_get_contents(public_path('resources/frontend/css/style.css')) !!}</style>

    @yield('style')
    @yield('head')

</head>

<body>

    @include('frontend.header')

    <div id="flash-msg"></div>

    <main @spaContent>

        @yield('content')

    </main>

    @include('frontend.footer')

    <script src="{{ asset('resources/frontend/js/app.js') }}?v={{ filemtime(public_path('resources/frontend/js/app.js')) }}" defer></script>

    @spaEngine

    @yield('script')

</body>

</html>
