@extends('layouts.master')

@section('title', "Envoyez de l'argent à vos clients")

@section('content')

    <!-- banner-area-start -->
    <section class="banner-area banner-brand fix">
        <div class="banner-5 p-relative">
            <div class="container pt-50">
                <div class="row justify-content-center align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <img src="{{ asset('images/masse-payout.jpg') }}" class="rounded"
                            alt="Envoyez de l'argent à vos clients">

                    </div>
                    <div class="col-xl-7 col-lg-6">
                        <div class="banner-5-content p-relative">
                            <h4 class="banner-4-title fs-1">@lang('property.envoy_clit')</h4>
                            <p>@lang('property.solu_fortous')</p>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- banner-area-end -->

    <section class="services-area py-4 bg-primary">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="services-item-4 text-center">
                        <div class="services-content-4">
                            <h5 class="title text-white">@lang('property.sl_conp')</h5>
                            <p class="text-white">@lang('property.sl_con_acssp')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="services-item-4 text-center">
                        <div class="services-content-4">
                            <h5 class="title text-white">@lang('property.integrap')</h5>
                            <p class="text-white">@lang('property.integr_acc_moyp')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="services-item-4 text-center">
                        <div class="services-content-4">
                            <h5 class="title text-white">@lang('property.moy_p')</h5>
                            <p class="text-white">@lang('property.meil_acp')</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container-fluid bg-light py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center text-dark">
                    <h2 class="fs-1 fw-bold text-dark">@lang('property.pk_pmt_effp')</h2>
                    <p class="py-3 text-secondary">@lang('property.pmt_moy_plust')</p>
                </div>
            </div>
            <div class="row py-4">
                <div class="col text-center">
                    <a href="#" class="py-2 text-decoration-none">
                        <img src="{{ asset('images/time.svg') }}" width="120" alt="Instantané">
                        <h6 class="mb-0 fw-bold text-dark pt-3">@lang('property.intt'). <span class="text-secondary fw-normal">
                                @lang('property.vos_rap_simp')</span></h6>
                    </a>
                </div>
                <div class="col text-center">
                    <a href="#" class="py-2 text-decoration-none">
                        <img src="{{ asset('images/fiable.svg') }}" width="120" alt="Fiable">
                        <h6 class="mb-0 fw-bold text-dark pt-3">@lang('property.fi') <span class="text-secondary fw-normal">
                                @lang('property.pay_min')</span></h6>
                    </a>
                </div>
                <div class="col text-center">
                    <a href="#" class="py-2 text-decoration-none">
                        <img src="{{ asset('images/find.svg') }}" width="120" alt="Tracabilité.">
                        <h6 class="mb-0 fw-bold text-dark pt-3">@lang('property.traca') <span class="text-secondary fw-normal">
                                @lang('property.vis_inter')</span></h6>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <section id="demarrez-maintenant" class="start-now">
        <article class="start-now__article">
            <p class="heading heading--fourth heading--m-0">
            <h2> @lang('property.plance') </h2>
            <div class="text-highlight text-highlight--background-blur">
                <h2 style="color: #fff">@lang('property.avsolu') ?</h2>
            </div>
            </p>
        </article>
        <div class="start-now__actions">
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="tpcta-wrapper text-center">
                        <a class="light-blue-btn mr-20" href="{{ route('contact') }}" data-tf-position="right"
                            data-tf-opacity="100" data-tf-iframe-props="title=Contactez notre équipe"
                            data-tf-transitive-search-params data-tf-medium="snippet">@lang('property.cne')</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="start-now__steps">
            <div class="step-card start-now__step">
                <div class="step-card__container">
                    <div class="step-card__background"> 01 </div>
                    <div>
                        <div class="heading">
                            <p class="start-now__step-title heading heading--second heading--mt-0">
                            <h4> @lang('property.ovrc')</h4>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-card start-now__step">
                <div class="step-card__container">
                    <div class="step-card__background"> 02 </div>
                    <div>
                        <div class="heading">
                            <p class="start-now__step-title heading heading--second heading--mt-0">
                            <h4> @lang('property.cplv')</h4>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-card start-now__step">
                <div class="step-card__container">
                    <div class="step-card__background"> 03 </div>
                    <div>
                        <div class="heading">
                            <p class="start-now__step-title heading heading--second heading--mt-0">
                            <h4> @lang('property.inapis')</h4>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-card start-now__step">
                <div class="step-card__container">
                    <div class="step-card__background"> 04 </div>
                    <div>
                        <div class="heading">
                            <p class="start-now__step-title heading heading--second heading--mt-0">
                            <h4> @lang('property.effpmas')</h4>
                            </p>
                        </div>
                    </div>
                </div>
            </div><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1433 771"
                class="start-now__vector start-now__vector--1">
                <path d="M3 3h561c11.046 0 20 8.954 20 20v725.5c0 11.046 8.954 20 20 20h826.5" fill="none"
                    stroke="currentColor" stroke-linecap="round" stroke-width="5" stroke-dasharray="2 8"></path>
            </svg><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 2290 990"
                class="start-now__vector start-now__vector--2">
                <path
                    d="M2280 983V221.5c0-17.673-14.35-32-32.04-32h0c-17.7 0-32.04 14.327-32.04 32v231c0 17.673-14.35 32-32.04 32h0c-17.7 0-32.05-14.327-32.05-32v-404c0-25.129-20.39-45.5-45.55-45.5h0H0"
                    fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="5"
                    stroke-dasharray="2 8"></path>
            </svg>
        </div>
    </section>

    @include('components.interconnected')

    @include('components.noschiffre')

    {{-- <div class="container-fluid">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="col-md-7  order-0">
                    <h4 class="fw-bold fs-3">@lang('property.mld')</h4>
                    <p>@lang('property.ns_offrons')
                    </p>
                </div>
                <div class="col-md-5 text-end">
                    <img src="{{ asset('images/contract.png') }}" width="400" class="mobile-image rounded"
                        alt="Un contrat unique pour accéder à tous les moyens de règlement et paiement">
                </div>
            </div>
        </div>
    </div> --}}

    <section class="drive-area p-relative drive-section-bottom pt-105">
        <div class="container">
            <div class="tp-drive-shape p-relative">
                <div class="row drive-section-bottom mb-200">
                    <div class="col-lg-5">
                        <div class="tpdrive-thumb p-relative ml-100">
                            <img src="{{ asset('images/feature.png') }}" alt="Gérez votre activité en toute simplicité">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="tpdrive-wrapper mt-10 ml-55 mr-95">
                            <div class="tpdrive-content">
                                <h5 class="tpdrive-title mb-20">@lang('property.gest_simpl')</h5>
                                <p>@lang('property.eff_remb')</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="drive-big-shape d-none d-lg-block">
                    <svg width="1172" height="600" viewBox="0 0 1172 600" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path class="line-dash-path"
                            d="M1 0V280.251C1 291.296 9.95431 300.251 21 300.251H1151C1162.05 300.251 1171 309.205 1171 320.251V600"
                            stroke="#BDC1C6" stroke-dasharray="5 5" />
                    </svg>
                    <div class="drive-shape">
                        <div class="drive-big-shape-one wow bounceIn" data-wow-delay=".5s" data-wow-duration=".3s">
                            <img src="{{ asset('img/shape/side-line-1.png') }}" alt="">
                        </div>
                        <div class="drive-big-shape-two wow bounceIn" data-wow-duration=".5s" data-wow-delay=".3s">
                            <img src="{{ asset('img/shape/side-line-2.png') }}" alt="">
                        </div>
                        <div class="drive-big-shape-three wow bounceIn" data-wow-duration=".5s" data-wow-delay=".3s">
                            <img src="{{ asset('img/shape/side-line-3.png') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="tpdrive-wrapper ml-100">
                            <div class="tpdrive-content">
                                <h5 class="tpdrive-title mb-15">@lang('property.trv_pt')</h5>
                                <p>@lang('property.ns_assr')</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tpdrive-thumb p-relative">
                            <img src="{{ asset('images/dashboard.png') }}" alt="dashboard">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="drive-area p-relative drive-section-bottom pt-50">
        <div class="container">
            <div class="tp-drive-shape p-relative">
                <div class="row drive-section-bottom justify-content-center mb-200">
                    <div class="tpdrive-content text-center">
                        <h5 class="tpdrive-title mb-20">@lang('property.solu_pay') <br>@lang('property.afr_mondiale') </h5>
                        <div class="row pb-40">
                            <div class="col-md-3">
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-circle-check-filled fs-2"></i>
                                    <p class="m-0 ms-2"> @lang('property.plus_p') </p>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-circle-check-filled fs-2"></i>
                                    <p class="m-0 ms-2">@lang('property.plus_moyen_p')</p>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="d-flex align-items-center">
                                    <i class="ti ti-circle-check-filled fs-2"></i>
                                    <p class="m-0 ms-2">@lang('property.dev_en_compte')</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-10">
                        <div class="tpdrive-thumb p-relative ml-100">
                            <img src="{{ asset('images/carte.png') }}" alt="Présence locale et internationale">
                        </div>
                    </div>
                </div>
                <div class="drive-big-shape d-none d-lg-block">
                    <svg width="1172" height="600" viewBox="0 0 1172 600" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path class="line-dash-path"
                            d="M1 0V280.251C1 291.296 9.95431 300.251 21 300.251H1151C1162.05 300.251 1171 309.205 1171 320.251V600"
                            stroke="#BDC1C6" stroke-dasharray="5 5" />
                    </svg>
                    <div class="drive-shape">
                        <div class="drive-big-shape-one wow bounceIn" data-wow-delay=".5s" data-wow-duration=".3s">
                            <img src="{{ asset('img/shape/side-line-1.png') }}" alt="">
                        </div>
                        <div class="drive-big-shape-two wow bounceIn" data-wow-duration=".5s" data-wow-delay=".3s">
                            <img src="{{ asset('img/shape/side-line-2.png') }}" alt="">
                        </div>
                        <div class="drive-big-shape-three wow bounceIn" data-wow-duration=".5s" data-wow-delay=".3s">
                            <img src="{{ asset('img/shape/side-line-3.png') }}" alt="">
                        </div>
                    </div>
                </div>
                {{-- <div class="row align-items-center">
                    <div class="col-lg-7">
                        <div class="tpdrive-wrapper ml-100">
                            <div class="tpdrive-content">
                                <h5 class="tpdrive-title mb-15">@lang('property.dp_ordit')</h5>
                                <p>
                                    @lang('property.ns_cyonstr')
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tpdrive-thumb p-relative">
                            <img src="{{ asset('images/responsive.jpg') }}" alt="responsive">
                        </div>
                    </div>
                </div> --}}
            </div>
        </div>
    </section>

@endsection

@push('scripts')
@endpush
