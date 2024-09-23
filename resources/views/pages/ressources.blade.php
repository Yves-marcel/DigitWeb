@extends('layouts.master')

@section('title', 'Ressources graphiques')

@section('content')


<!-- breadcrumb-area-start -->
<section class="breadcrumb-area breadcrumb-overlay pb-115 pt-195 p-relative jarallax"
    data-background="{{ asset('images/banner.jpg') }}">
    <div class="container">
        <div class="row">
            <div class="col-xxl-12">
                <div class="breadcrumb__content breadcrumb__content-2 text-center p-relative z-index-1">
                    <h3 class="breadcrumb__title fs-1 text-dark">@lang('property.re_gr')</h3>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb-area-end -->

<!-- about-area-start -->
<section class="about-area about-inner-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="about-inner-wrap ressources p-2">
                    <div class="container py-5">
                        <div class="row">
                            <div class="col-md-4">
                                <h4 class="fw-bold">@lang('property.re_lo')</h4>
                                <p>@lang('property.re_ld') <strong>P</strong>. @lang('property.re_lt')</p>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/logo.svg') }}" width="300"
                                            alt="Logo Paymetrust">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/logo.svg</code></pre>
                                    </div>
                                </div>
                                <div class="card mt-2">
                                    <div class="card-body bg-black">
                                        <img src="{{ asset('ressources/logo-white.svg') }}" width="300"
                                            alt="Logo Paymetrust Blanc">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/logo-white.svg</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-5">
                            <div class="col-md-4">
                                <h4 class="fw-bold">@lang('property.re_ic')</h4>
                                <p>@lang('property.re_eta')</p>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/icon.svg') }}" width="100"
                                            alt="Icon Paymetrust">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/icon.svg</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row pt-5">
                            <div class="col-md-4">
                                <h4 class="fw-bold">@lang('property.re_pay')</h4>
                                <p>@lang('property.re_secu')</p>
                            </div>
                            <div class="col-md-8">
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/secured_by_paymetrust.svg') }}"
                                            width="300" alt="Paiement sécurisé par Paymetrust 1" class="mb-3">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/secured_by_paymetrust.svg</code></pre>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/secured_by_paymetrust_style_1.svg') }}"
                                            width="300" alt="Paiement sécurisé par Paymetrust 2" class="mb-3">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/secured_by_paymetrust_style_1.svg</code></pre>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/secured_by_paymetrust_style_2.svg') }}"
                                            width="300" alt="Paiement sécurisé par Paymetrust 3" class="mb-3">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/secured_by_paymetrust_style_2.svg</code></pre>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
                                        <img src="{{ asset('ressources/secured_by_paymetrust_style_3.svg') }}"
                                            width="300" alt="Paiement sécurisé par Paymetrust 4" class="mb-3">
                                        <pre><code class="html hljs language-xml">https://paymetrust.net/ressources/secured_by_paymetrust_style_3.svg</code></pre>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- about-area-end -->

@endsection

@push('scripts')
@endpush
