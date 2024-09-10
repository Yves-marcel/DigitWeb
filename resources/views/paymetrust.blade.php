@extends('layouts.master')

@section('title', 'La meilleur solution pour encaisser et emettre des paiements en ligne')

@section('content')
<div class="banner-area banner-4-spaces pt-110">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="banner-4">
                    <div class="banner-4-content text-center">
                        <h4 class="banner-4-title text-center fs-1 cd-headline clip is-full-width my-5 line-custom">
                            @lang('property.boost') <br>@lang('property.solu') <br>@lang('property.p_ligne')
                        </h4>
                        <p class="pt-5 fs-6">
                                @lang('property.tans_enc')
                        </p>
                        <div>
                            <a href="{{route('contact')}}">
                                <button  type="button" class="light-blue-btn mr-20">@lang('property.contact')</button>
                                </a>
                        </div>
                    </div>
                </div>
                <br>
                <div class="barnda-area">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="brand-content mb-50">
                                    <h4 class="brand-title ps-0 fw-semibold">@lang('property.confi')</h4>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="barnd-5 tpbrand-active-5">
                                    @foreach (\App\Tools\Website::partners() as $partner)
                                    <a class="brand-5-item pe-5" href="{{ $partner['website'] }}" target="_blank">
                                        <img width="130" src="{{ str_contains($partner['logo'], 'http') ? $partner['logo'] : asset('/storage/'. $partner['logo']) }}" alt="{{ $partner['name'] }}">
                                    </a>
                                    @endforeach 
                            
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-end">
                <img class="rounded" src="{{ asset('images/hero.jpg') }}" alt="">
            </div>
        </div>
    </div>
</div>
<!-- seo-area-start -->
<section class="seo-area pt-105">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="tpsection-wrapper text-center mb-75">
                    <h2 class="tpsection-title-two">
                        @lang('property.n') <span>@lang('property.sl')
                            <svg width="226" height="22" viewBox="0 0 226 22" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M3.3413 13.4215C3.3413 13.4215 142.59 -4.26273 220.652 8.52508"
                                    stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                                <path d="M3.58362 10.4844C3.58362 10.4844 145.418 -0.616762 223.192 15.632"
                                    stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h2>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-sm-6">
                <div class="tpseo p-relative mb-40">
                    <div class="tpseo-bg"></div>
                    <div class="tpseo-content">
                        <h4 class="tpseo-title mb-15">@lang('property.payement_marchand')</h4>
                        <p>@lang('property.admi')
                        </p>
                        <div class="tpseo-info">
                            <div class="tpseo-details">
                                <a href="{{ route('products.payment') }}">@lang('property.en_savoir_plus') <i class="fa-light fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tpseo-thumb pb-40">
                        <img src="{{ asset('images/products/payment.svg') }}" width="150" alt="Payment">
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-sm-6">
                <div class="tpseo p-relative mb-40">
                    <div class="tpseo-bg tpseo-bg2"></div>
                    <div class="tpseo-content">
                        <h4 class="tpseo-title mb-15">@lang('property.p_masse')</h4>
                        <p>@lang('property.eff_trans')
                        </p>
                        <div class="tpseo-info">
                            <div class="tpseo-details">
                                <a href="{{ route('products.transfers') }}">@lang('property.en_savoir_plus') <i class="fa-light fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tpseo-thumb pb-40">
                        <img src="{{ asset('images/products/payout.svg') }}" width="150" alt="Payout">
                    </div>
                </div>
            </div>
            {{-- <div class="col-lg-4 col-sm-6">
                <div class="tpseo p-relative mb-40">
                    <div class="tpseo-bg tpseo-bg3"></div>
                    <div class="tpseo-content">
                        <h4 class="tpseo-title mb-15">@lang('property.api')</h4>
                        <p>@lang('property.notre_api').</p>
                        <div class="tpseo-info">
                            <div class="tpseo-details">
                                <a target="_blank" href="https://documenter.getpostman.com/view/16390052/Tzedg4ca">@lang('property.en_savoir_plus') <i class="fa-light fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="tpseo-thumb pb-40">
                        <img src="{{ asset('images/products/api.svg') }}" width="150" alt="API Direct">
                    </div>
                </div>
            </div> --}}
        </div>
    </div>
</section>
<!-- seo-area-end -->


<!-- funfact-area-start -->
<section class="funfact-area pt-50 pb-70 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tpsection-wrapper text-center mb-60">
                    <h2 class="tpsection-title-two"> @lang('property.chif')</h2>
                    <p class="text-center">@lang('property.uniq') </p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-4">
                <div class="funfact d-flex align-items-start justify-content-center mb-30">
                    <div class="funfact-content">
                        <h4 class="funfact-count">
                           +<span data-purecounter-duration="1" data-purecounter-end="5" class="purecounter"></span>
                            M
                        </h4>
                        <p><span>@lang('property.enc') </span></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <div class="funfact d-flex align-items-start justify-content-center mb-30">
                    <div class="funfact-content">
                        <h4 class="funfact-count">
                            +<span data-purecounter-duration="1" data-purecounter-end="11" class="purecounter"></span>
                        </h4>
                        <p><span> @lang('property.regl')</span></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <div class="funfact d-flex align-items-start justify-content-center mb-30">
                    <div class="funfact-content">
                        <h4 class="funfact-count">
                            +<span data-purecounter-duration="1" data-purecounter-end="65" class="purecounter"></span>
                        </h4>
                        <p><span> @lang('property.npay') </span></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-md-4">
                <div class="funfact d-flex align-items-start justify-content-center mb-30">
                    <div class="funfact-content">
                        <h4 class="funfact-count">
                            <span data-purecounter-duration="1" data-purecounter-end="95" class="purecounter"></span>%
                        </h4>
                        <p><span> @lang('property.ts') </span></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- funfact-area-end -->

{{-- <section class="process__area pt-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tpsection__wrapper text-center mb-70">
                    <h3 class="tpsection__title">@lang('property.pk')</h3>
                </div>
            </div>
        </div>
        <div class="pb-45">
            <div class="tpprocess-shape-four d-none d-md-block">
                <img src="img/shape/process-rocket.png" alt="">
            </div>
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <div class="tpprocess__item p-relative mb-40">
                        <div class="tpprocess__wrapper tpprocess__one">
                            <span class="tpprocess__count mb-25">1</span>
                            <h4 class="tpprocess__title fw-bold">
                                @lang('property.p_en_moin')
                            </h4>
                        </div>
                        <div class="tpprocess-shape-one d-none d-md-block">
                            <svg width="112" height="15" viewBox="0 0 112 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path class="line-dash-path" d="M1 8.56464C18.4695 1.84561 64.9267 -6.52437 111 13.7479"
                                    stroke="#A6A8B0" stroke-dasharray="4 5" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="tpprocess__item p-relative ml-30 mb-40">
                        <div class="tpprocess__wrapper tpprocess__two">
                            <span class="tpprocess__count mb-25">2</span>
                            <h4 class="tpprocess__title fw-bold">
                                @lang('property.Intg')
                            </h4>
                        </div>
                        <div class="tpprocess-shape-two d-none d-lg-block">
                            <svg width="112" height="15" viewBox="0 0 112 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path class="line-dash-path" d="M1 6.43536C18.4695 13.1544 64.9267 21.5244 111 1.25212"
                                    stroke="#A6A8B0" stroke-dasharray="4 5" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="tpprocess__item p-relative ml-30 mb-40">
                        <div class="tpprocess__wrapper tpprocess__three">
                            <span class="tpprocess__count mb-25">3</span>
                            <h4 class="tpprocess__title fw-bold">
                                @lang('property.rever_fond')
                            </h4>
                        </div>
                        <div class="tpprocess-shape-two d-none d-lg-block">
                            <svg width="112" height="15" viewBox="0 0 112 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path class="line-dash-path" d="M1 6.43536C18.4695 13.1544 64.9267 21.5244 111 1.25212"
                                    stroke="#A6A8B0" stroke-dasharray="4 5" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="tpprocess__item p-relative ml-55 mb-40">
                        <div class="tpprocess__wrapper tpprocess__four">
                            <span class="tpprocess__count mb-25">4</span>
                            <h4 class="tpprocess__title fw-bold">
                                @lang('property.moyen_mult')
                            </h4>
                        </div>
                        <div class="tpprocess-shape-three d-none d-md-block">
                            <svg width="112" height="15" viewBox="0 0 112 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path class="line-dash-path" d="M1 8.56464C18.4695 1.84561 64.9267 -6.52437 111 13.7479"
                                    stroke="#A6A8B0" stroke-dasharray="4 5" />
                            </svg>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <div class="tpprocess__item d-flex justify-content-end mb-40">
                        <div class="tpprocess__wrapper tpprocess__five">
                            <span class="tpprocess__count mb-25">5</span>
                            <h4 class="tpprocess__title fw-bold">
                                @lang('property.accep')
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}
<div class="pb-45">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center text-white">
                <br><br><h2 class="fs-1 fw-bold text-dark">@lang('property.pk')</h2>
            </div>
        </div>
        <div class="row py-4">
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/fast.png') }}" width="120" alt="Intégration rapide.">
                    <h4 class="tpprocess__title fw-bold">@lang('property.p_en_moin')</h4>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/transparent.png') }}" width="120"
                        alt="Tarification simple et transparente">
                    <h4 class="tpprocess__title fw-bold">@lang('property.Intg')</h4>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/conformite.png') }}" width="120" alt="Conformité parfaite.">
                    <h4 class="tpprocess__title fw-bold">@lang('property.rever_fond')</h4>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/conformite.png') }}" width="120" alt="Conformité parfaite.">
                    <h4 class="tpprocess__title fw-bold">@lang('property.moyen_mult')</h4>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/conformite.png') }}" width="120" alt="Conformité parfaite.">
                    <h4 class="tpprocess__title fw-bold">@lang('property.accep')</h4>
                </a>
            </div>
        </div>
    </div>
</div>


<section class="award-area tp-large-box award-bg pt-50 p-relative fix"
    data-background="{{ asset('img/banner/award-bg-2.png') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tpsection-wrapper text-center pb-60">
                    <h2 class="tpsection-title-two">
                        @lang('property.notre_guichet')
                    </h2>
                </div>
            </div>
        </div>
        <div class="award-brand pb-110">
            <div class="row gx-7 gx-md-2 row-cols-4 tp-row-cols-md-7  tp-row-cols-xl-7">
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".6s" data-wow-delay=".6s">
                        <div class="award-item award-item1 shadow-none">
                            <img src="{{ asset('images/operators/orange.png') }}" alt="Orange money">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".5s" data-wow-delay=".5s">
                        <div class="award-item award-item2 shadow-none">
                            <img src="{{ asset('images/operators/mtn.png') }}" alt="Mtn Money">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".4s" data-wow-delay=".4s">
                        <div class="award-item award-item3 shadow-none">
                            <img src="{{ asset('images/operators/moov.png') }}" alt="Moov money">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".4s" data-wow-delay=".4s">
                        <div class="award-item award-item4 shadow-none">
                            <img src="{{ asset('images/operators/wave.png') }}" alt="Wave">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".5s" data-wow-delay=".5s">
                        <div class="award-item award-item5 shadow-none">
                            <img src="{{ asset('images/operators/visa.png') }}" alt="visa">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".6s" data-wow-delay=".6s">
                        <div class="award-item award-item6 shadow-none">
                            <img src="{{ asset('images/operators/mastercard.png') }}" alt="mastercard">
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="award-anim wow bounceIn" data-wow-duration=".6s" data-wow-delay=".6s">
                        <div class="award-item award-item7 shadow-none">
                            <img src="{{ asset('images/operators/other.png') }}" alt="Autre">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="drive-area p-relative drive-section-bottom pt-105">
    <div class="container">
        <div class="tp-drive-shape p-relative">
            <div class="row drive-section-bottom justify-content-center mb-200">
                <div class="col-lg-12">
                    <div class="tpdrive-wrapper mt-10 ml-55 mr-95">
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
                                        <p class="m-0 ms-2">@lang('property.dev_en_compte')okok</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="tpdrive-thumb p-relative pt-40 ml-100">
                        <img src="{{ asset('images/map.jpg') }}" alt="Présence locale et internationale">
                    </div>
                </div>
            </div>
            <div class="drive-big-shape d-none d-lg-block">
                <svg width="1172" height="600" viewBox="0 0 1172 600" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                <div class="col-lg-6">
                    <div class="tpdrive-wrapper ml-100">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-15">@lang('property.ges_simpl')</h5>
                            <p>@lang('property.eff_rembb')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="tpdrive-thumb p-relative">
                        <img src="{{ asset('images/feature.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- <section class="bg-light">
    <div class="container-fluid py-5 pb-0">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <h3 class="mb-0 fw-bold">@lang('property.g_temps') <span class="text-secondary fw-normal">
                            @lang('property.inter_simpl')</span></h3>
                </div>
            </div>
            <div class="row py-5">
                <div class="col-md-6">
                    <h5>@lang('property.mdl')&amp; @lang('property.inte').</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center bg-light text-dark p-3 rounded">
                                <div class="flex-shrink-0">
                                    <a href="https://prestashop.com" target="_blank">
                                    <img src="{{ asset('images/mip/prestashop.png') }}" width="50"
                                        alt="Prestashop" class="img-mip">
                                </div>
                                <div class="flex-grow-1 ms-3 text-dark fw-bold">
                                    Prestashop </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center bg-light text-dark p-3 rounded">
                                <div class="flex-shrink-0">
                                    <a href="https://woocommerce.com" target="_blank">
                                    <img src="{{ asset('images/mip/woocommerce.png') }}" width="50"
                                        alt="Woocommerce" class="img-mip">
                                </div>
                                <div class="flex-grow-1 ms-3 text-dark fw-bold">
                                    Woocommerce </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Packages</h5>
                    <div class="row">
                        <div class="col-md-4 mb-5">
                            <div class="d-flex align-items-center bg-light text-dark p-3 rounded">
                                <div class="flex-shrink-0">
                                    <a href="https://nodejs.org" target="_blank">
                                    <img src="{{ asset('images/mip/nodejs.png') }}" width="50" alt="nodejs" class="img-mip">
                                </div>
                                <div class="flex-grow-1 ms-3 text-dark fw-bold">
                                    NodeJs </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-5">
                            <div class="d-flex align-items-center bg-light text-dark p-3 rounded">
                                <div class="flex-shrink-0">
                                    <a href="https://php.net" target="_blank">
                                    <img src="{{ asset('images/mip/php.png') }}" width="50" alt="Php" class="img-mip">
                                </div>
                                <div class="flex-grow-1 ms-3 text-dark fw-bold">
                                    Php </a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-5">
                            <div class="d-flex align-items-center bg-light text-dark p-3 rounded">
                                <div class="flex-shrink-0">
                                    <a href="https://rubyonrails.org" target="_blank">
                                    <img src="{{ asset('images/mip/ruby.png') }}" width="50" alt="ruby" class="img-mip">
                                </div>
                                <div class="flex-grow-1 ms-3 text-dark fw-bold">
                                    Ruby </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section> --}}

<section class="drive-area p-relative drive-section-bottom pt-70">
    <div class="container">
        <div class="tp-drive-shape p-relative">
            {{-- <div class="row drive-section-bottom mb-200">
                <div class="col-lg-6">
                    <div class="tpdrive-thumb p-relative ml-100">
                        <img src="{{ asset('images/integration.png') }}" width="300"
                            alt="Présence locale et internationale">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="tpdrive-wrapper mt-10 ml-55 mr-95">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-20">@lang('property.posi_inte')</h5>
                            <p>@lang('property.inter_faci_bou')</p>
                        </div>
                    </div>
                </div>
            </div> --}}
            <div class="drive-big-shape d-none d-lg-block">
                {{-- <svg width="1172" height="600" viewBox="0 0 1172 600" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path class="line-dash-path"
                        d="M1 0V280.251C1 291.296 9.95431 300.251 21 300.251H1151C1162.05 300.251 1171 309.205 1171 320.251V600"
                        stroke="#BDC1C6" stroke-dasharray="5 5" />
                </svg> --}}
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
                <div class="col-lg-6">
                    <div class="tpdrive-wrapper ml-100">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-15">@lang('property.tjr_secu')</h5>
                            <p>@lang('property.real_reg')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="tpdrive-thumb p-relative text-center">
                        <img src="{{ asset('images/pci-dss.png') }}" width="300" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- drive-area-end -->

<!-- project-area-start -->
<section class="case-area pb-80 pt-50 fix">
    <div class="container">
        <div class="row">
            <div class="col-lg-6 col-md-8">
                <div class="tpsection__wrapper mb-45">
                    <div class="tpbanner__sub-title mb-15">
                        <span>@lang('property.decou')</span>
                        <i>
                            <svg width="150" height="40" viewBox="0 0 150 40" fill="none"
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                <rect width="150" height="40" fill="url(#pattern3)" fill-opacity="0.1" />
                                <defs>
                                    <pattern id="pattern3" patternContentUnits="objectBoundingBox" width="1" height="1">
                                        <use xlink:href="#image0_859_3410"
                                            transform="translate(-0.0584971) scale(0.00611611 0.0203396)" />
                                    </pattern>
                                    <image id="image0_859_3410" width="180" height="50"
                                        xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALQAAAAyCAYAAAD1JPH3AAAAGXRFWHRTb2Z0d2FyZQBBZG9iZSBJbWFnZVJlYWR5ccllPAAAAyZpVFh0WE1MOmNvbS5hZG9iZS54bXAAAAAAADw/eHBhY2tldCBiZWdpbj0i77u/IiBpZD0iVzVNME1wQ2VoaUh6cmVTek5UY3prYzlkIj8+IDx4OnhtcG1ldGEgeG1sbnM6eD0iYWRvYmU6bnM6bWV0YS8iIHg6eG1wdGs9IkFkb2JlIFhNUCBDb3JlIDcuMS1jMDAwIDc5LmVkYTJiM2ZhYywgMjAyMS8xMS8xNy0xNzoyMzoxOSAgICAgICAgIj4gPHJkZjpSREYgeG1sbnM6cmRmPSJodHRwOi8vd3d3LnczLm9yZy8xOTk5LzAyLzIyLXJkZi1zeW50YXgtbnMjIj4gPHJkZjpEZXNjcmlwdGlvbiByZGY6YWJvdXQ9IiIgeG1sbnM6eG1wTU09Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC9tbS8iIHhtbG5zOnN0UmVmPSJodHRwOi8vbnMuYWRvYmUuY29tL3hhcC8xLjAvc1R5cGUvUmVzb3VyY2VSZWYjIiB4bWxuczp4bXA9Imh0dHA6Ly9ucy5hZG9iZS5jb20veGFwLzEuMC8iIHhtcE1NOkRvY3VtZW50SUQ9InhtcC5kaWQ6RUMyMzkwQTczMTM3MTFFRDg3NUZBOUZCRDk1MThFMTMiIHhtcE1NOkluc3RhbmNlSUQ9InhtcC5paWQ6RUMyMzkwQTYzMTM3MTFFRDg3NUZBOUZCRDk1MThFMTMiIHhtcDpDcmVhdG9yVG9vbD0iQWRvYmUgUGhvdG9zaG9wIDIzLjEgKFdpbmRvd3MpIj4gPHhtcE1NOkRlcml2ZWRGcm9tIHN0UmVmOmluc3RhbmNlSUQ9InhtcC5paWQ6MjFBQkIwMjIzMTA2MTFFREEzRkNBQzVFOTRFRTVERTgiIHN0UmVmOmRvY3VtZW50SUQ9InhtcC5kaWQ6MjFBQkIwMjMzMTA2MTFFREEzRkNBQzVFOTRFRTVERTgiLz4gPC9yZGY6RGVzY3JpcHRpb24+IDwvcmRmOlJERj4gPC94OnhtcG1ldGE+IDw/eHBhY2tldCBlbmQ9InIiPz5lgZ3iAAAB2ElEQVR42uzd7U3CUBiA0Wr4DxvQDWQE4gS6gSO6ibhB2aBMoCG5ja83pVRaSSnnJE2/MII+t7386sPz21dxQ1ZpKdNSpPUynItL/nNd6rSc2t6n/Sot+TYTsJhgrJsU6TqLt7zS779EE3ad1vuwvwuDg5kF3QQao92E47fq3ICrQ/RN8LsQPBMPOob7lEV8j5o7z6Yj+Cbwzyx+U5orB32MdCvcwcFv0/ZLx5SmubrHAVCZ0lwW9CrEu07rcsC8k/GmNPk8vg7hx2P13K/4fYP+6LhdcjvR5wMgrmP0h5bXxdecmjadu1N0ffFuOxc/zzKcP65fhwQt5nkOgGJu08NH/1cEDYIGQYOgETQIGgQNggZBI2gQNAgaBA2CRtAgaBA0CBoEjaBB0CBoEDQIGkGDoEHQIGgQNIIGQYOgQdAgaAQNE7aY+Ptre7JSn6ct9VWe2UfQvx4XFuPbZ+fz1/5HsGPEHh831mw359bhWH6OCQf9Xvw8v67OQmyLcg6GfJ4Yd769Dvviv+yuXQ0N+tXf8aKpUtUz/rJlvWw5Pmf5RfIQ7vJV0fO55wvtTSL+3R+mQasTd4BlyzRpdeWBEKeL+aC+yt1d0PczDSpH/PJbjfi+RvUtwADssXzgKiX3gwAAAABJRU5ErkJggg==" />
                                </defs>
                            </svg>
                        </i>
                    </div>
                    <h2 class="tpsection__title">@lang('property.etude_cas')</h2>
                </div>
            </div>
            <div class="col-lg-6 col-md-4">
                <div class="tpcase-arrow text-end">
                    <div class="tpcase-nav p-relative">
                        <button class="prev-slide prev-slide-case">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none"
                                    viewBox="0 0 8 14">
                                    <path fill-rule="evenodd"
                                        d="M7.707.293a1 1 0 0 1 0 1.414L2.414 7l5.293 5.293a1 1 0 0 1-1.414 1.414l-6-6a1 1 0 0 1 0-1.414l6-6a1 1 0 0 1 1.414 0z"
                                        fill="#9f9fa9"></path>
                                </svg>
                            </span>
                        </button>
                        <button class="next-slide next-slide-case">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="8" height="14" fill="none"
                                    viewBox="0 0 8 14">
                                    <path fill-rule="evenodd"
                                        d="M.293 13.707a1 1 0 0 1 0-1.414L5.586 7 .293 1.707A1 1 0 1 1 1.707.293l6 6a1 1 0 0 1 0 1.414l-6 6a1 1 0 0 1-1.414 0z"
                                        fill="#9f9fa9"></path>
                                </svg>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="row tpcase-active">
            @php
               $studycases = \App\Tools\Website::studycases();
            @endphp
            @if (!empty($studycases))
            @foreach ($studycases as $item)
            <div class="col-lg-6">
                <div class="tpcase">
                    <div class="tpcase-thumb w-img">
                        <img src="{{ str_contains($item->cover, 'http') ? $item->cover : asset('/storage/'. $item->cover) }}" alt="{{ $item->name }}">
                    </div>
                    <div class="tpcase-content">
                        <div class="tpcase-tag mb-15">
                            <span>{{ $item->product->name }}</span>
                            <span>{{ $item->sector->name }}</span>
                        </div>
                        <h3 class="tpcase-title"><a style="line-height: initial;" href="{{ route('studies-cases.read', ['slug' => $item->slug]) }}">{{ mb_strimwidth($item->name, 0, 40, '...') }}</a></h3>
                    </div>
                </div>
            </div>
            @endforeach
            @endif
        </div>
    </div>
</section>
<!-- project-area-end -->

{{--
<!-- testimonial-area-start -->
<section class="testimonial-area d-none">
    <div class="container">
        <div class="row">
            <div class="row">
                <div class="col-lg-12">
                    <div class="tpsection__wrapper text-center mb-70">
                        <h3 class="tpsection__title">Nos clients parlent de nous</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="tptestimonial-two-bg">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10 col-md-9">
                    <div class="tptestimonial-area-two p-relative">
                        <div class="tptestimonial-active-two">
                            @foreach (\App\Tools\Website::testimonials() as $item)
                            <div class="tptestimonial-two-item">
                                <div class="tptestimonial-two">
                                    <div class="tptestimonial-two-avatar">
                                        <img src="{{ $item->avatar }}" alt="{{ $item->name }}">
                                    </div>
                                    <div class="tptestimonial-two-content">
                                        <i>
                                            <svg width="32" height="20" viewBox="0 0 32 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M10.3376 2.213C9.04053 2.94247 8.04356 3.73741 7.34664 4.59782C6.63037 5.45823 6.13672 6.47762 5.8657 7.656C6.13672 7.58119 6.4271 7.51572 6.73684 7.45961C7.04658 7.40349 7.42408 7.37544 7.86933 7.37544C8.87598 7.37544 9.79552 7.51572 10.628 7.79629C11.441 8.07686 12.1476 8.479 12.7477 9.00273C13.3285 9.54516 13.7834 10.2092 14.1125 10.9948C14.4223 11.7803 14.5771 12.6782 14.5771 13.6882C14.5771 14.5673 14.4223 15.3903 14.1125 16.1572C13.7834 16.9241 13.3188 17.5881 12.7187 18.1492C12.0992 18.7291 11.3442 19.178 10.4537 19.496C9.54386 19.8326 8.51785 20.001 7.37568 20.001C6.38839 20.001 5.44949 19.8139 4.55898 19.4398C3.64912 19.0845 2.8651 18.5701 2.2069 17.8967C1.52934 17.2234 0.996977 16.4097 0.6098 15.4558C0.203268 14.5206 0 13.4731 0 12.3134C0 10.7984 0.212948 9.42358 0.63884 8.18908C1.06473 6.97329 1.65517 5.86973 2.41016 4.87839C3.1458 3.90575 4.02662 3.0547 5.05263 2.32522C6.07865 1.59575 7.19177 0.969145 8.39202 0.445419L10.3376 2.213ZM27.7604 2.213C26.4634 2.94247 25.4664 3.73741 24.7695 4.59782C24.0532 5.45823 23.5596 6.47762 23.2886 7.656C23.5596 7.58119 23.85 7.51572 24.1597 7.45961C24.4694 7.40349 24.8469 7.37544 25.2922 7.37544C26.2989 7.37544 27.2184 7.51572 28.0508 7.79629C28.8639 8.07686 29.5705 8.479 30.1706 9.00273C30.7514 9.54516 31.2063 10.2092 31.5354 10.9948C31.8451 11.7803 32 12.6782 32 13.6882C32 14.5673 31.8451 15.3903 31.5354 16.1572C31.2063 16.9241 30.7417 17.5881 30.1416 18.1492C29.5221 18.7291 28.7671 19.178 27.8766 19.496C26.9667 19.8326 25.9407 20.001 24.7985 20.001C23.8113 20.001 22.8724 19.8139 21.9819 19.4398C21.072 19.0845 20.288 18.5701 19.6298 17.8967C18.9522 17.2234 18.4198 16.4097 18.0327 15.4558C17.6261 14.5206 17.4229 13.4731 17.4229 12.3134C17.4229 10.7984 17.6358 9.42358 18.0617 8.18908C18.4876 6.97329 19.078 5.86973 19.833 4.87839C20.5687 3.90575 21.4495 3.0547 22.4755 2.32522C23.5015 1.59575 24.6146 0.969145 25.8149 0.445419L27.7604 2.213Z"
                                                    fill="#C0BBB5" />
                                            </svg>
                                        </i>
                                        <p>
                                            {{ $item->content }}
                                        </p>
                                        <div class="tptestimonial-two-avatar-info">
                                            <h5 class="title">{{ $item->name }}</h5>
                                            <span>{{ $item->position }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        <div class="tptestimonial-two-nav"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial-area-end -->
--}}

<!-- cta-area-start -->
<section class="cta-area pt-105 pb-105">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="tpsection-wrapper text-center mb-50">
                    {{-- <p>@lang('property.bs_inte')</p> --}}
                    <h2 class="tpsection-title-two">@lang('property.ct_ntr')<br>
                        <span class="big-shape2">
                            @lang('property.eq')
                            <svg width="305" height="31" viewBox="0 0 305 31" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.6805 18.9903C2.6805 18.9903 192.566 -5.15589 299.014 12.3064"
                                    stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                                <path d="M3.00818 14.9796C3.00818 14.9796 196.421 -0.186388 302.477 21.9968"
                                    stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                            </svg>
                        </span>
                    </h2>
                </div>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="tpcta-wrapper text-center">
                    <a class="light-blue-btn mr-20" href="{{route('contact')}}"
                    data-tf-position="right" data-tf-opacity="100"
                    data-tf-iframe-props="title=Contactez notre équipe" data-tf-transitive-search-params
                    data-tf-medium="snippet">@lang('property.cne')</a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- cta-area-end -->


@endsection

@push('scripts')
@endpush
