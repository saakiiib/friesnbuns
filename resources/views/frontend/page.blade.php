@extends('frontend.master')
@section('title', $title)

@section('content')
    <section class="hero-fnb">
        <div class="container py-5 text-center">
            <h1 class="display-font mb-0" style="font-size:clamp(38px,6vw,64px);">{{ $title }}</h1>
        </div>
    </section>

    <section class="container py-5">
        <div class="mx-auto p-4 p-lg-5" style="max-width:820px; background:#fff; border:2px solid var(--ink); border-radius:18px; box-shadow:5px 5px 0 var(--ink); line-height:1.8;">
            @if (!empty($body))
                {!! $body !!}
            @else
                <p class="mb-0 text-muted">This page is being updated. Please check back shortly — or contact us at {{ \App\Models\CompanyDetails::first()?->email1 ?? 'hello@friesnbuns.co.uk' }} if you need anything in the meantime.</p>
            @endif
        </div>
    </section>
@endsection
