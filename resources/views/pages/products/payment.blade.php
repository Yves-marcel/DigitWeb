@extends('layouts.master')

@section('title', 'Collectez vos paiements en ligne en toute simplicité.')

@section('content')

<!-- banner-area-start -->
<section class="banner-area banner-brand fix">
    <div class="banner-5 p-relative">
        <div class="container pt-50">
            <div class="row justify-content-center align-items-center">
                <div class="col-xl-7 col-lg-6 order-2 order-lg-1">
                    <div class="banner-5-content p-relative">
                        <h4 class="banner-4-title">@lang('property.col_pay')</h4>
                        <p>@lang('property.boost_simp')</p>
                        <div>
                            <a href="{{route('contact')}}">
                                <button  type="button" class="light-blue-btn mr-20">@lang('property.contact')</button>
                                </a>                                
                        </div>
                    </div>
                </div>
                <div class="col-xl-5 col-lg-6 order-1 order-lg-2">
                    <img src="{{ asset('images/collecte.jpg') }}" class="rounded" alt="Collectez vos paiements en ligne en toute simplicité.">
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
                        <h5 class="title text-white">@lang('property.contr')</h5>
                        <p class="text-white">@lang('property.simpl_contr')</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="services-item-4 text-center">
                    <div class="services-content-4">
                        <h5 class="title text-white">@lang('property.intgr')</h5>
                        <p class="text-white">@lang('property.int_moy')</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="services-item-4 text-center">
                    <div class="services-content-4">
                        <h5 class="title text-white">@lang('property.moy_po') </h5>
                        <p class="text-white">@lang('property.meil_ac') <br> @lang('property.ex_cli')</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container-fluid bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center text-white">
                <h2 class="fs-1 fw-bold text-dark">@lang('property.pkoi_solu')</h2>
                <p class="py-3 text-secondary">@lang('property.pay_encaisser')</p>
            </div>
        </div>
        <div class="row py-4">
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/fast.png') }}" width="120" alt="Intégration rapide.">
                    <h6 class="mb-0 fw-bold text-secondary pt-3">@lang('property.int_ra') <span class="text-secondary fw-normal">
                        @lang('property.int_low')</span></h6>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/transparent.png') }}" width="120"
                        alt="Tarification simple et transparente">
                    <h6 class="mb-0 fw-bold text-secondary pt-3">@lang('property.tari_sim_tr') <span
                            class="text-secondary fw-normal">@lang('property.frai_inte')</span></h6>
                </a>
            </div>
            <div class="col text-center">
                <a href="#" class="py-2 text-decoration-none">
                    <img src="{{ asset('images/icons/conformite.png') }}" width="120" alt="Conformité parfaite.">
                    <h6 class="mb-0 fw-bold text-secondary pt-3">@lang('property.con_par')<span
                            class="text-secondary fw-normal"> @lang('property.solu_psd')</span></h6>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid bg-white py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 text-center">
                <h2 class="fs-1 fw-bold">@lang('property.ch_meth')</h2>
                <p class="py-3">@lang('property.pmt_dev')</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="card shadow-none rounded">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1 me-3">
                                <a href="#" class="nav-link text-primary fw-medium">@lang('property.ovr_fr')</a>
                                <h4 class="fw-bold fs-3 mt-2">@lang('property.carte_cre')</h4>
                                <p>@lang('property.pay_visa')</p>
                            </div>
                            <div class="flex-shrink-0">
                                <img src="{{ asset('images/credit_card.png') }}" width="70"
                                    alt="Carte de débit et de crédit">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-none rounded">
                    <div class="card-body">
                        <div class="d-flex">
                            <div class="flex-grow-1 me-3">
                                <a href="#" class="nav-link text-primary fw-medium">@lang('property.moy_pay_lo')</a>
                                <h4 class="fw-bold fs-3 mt-2">@lang('property.momo')y</h4>
                                <p>@lang('property.uti_pay')</p>
                            </div>
                            <div class="flex-shrink-0">
                                <img src="{{ asset('images/mobile_money.png') }}" width="70" alt="Mobile Money">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="process__area pt-50">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="tpsection__wrapper text-center mb-70">
                    <h3 class="tpsection__title">@lang('property.cmt_uti')</h3>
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
                        <div class="tpprocess__wrapper">
                            <span class="tpprocess__count mb-25">1</span>
                            <h4 class="tpprocess__title">@lang('property.cvma')</h4>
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
                            <h4 class="tpprocess__title">@lang('property.eff_vtr_conf')</h4>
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
                        <div class="tpprocess__wrapper tpprocess__three">
                            <span class="tpprocess__count mb-25">3</span>
                            <h4 class="tpprocess__title">@lang('property.int_solu')</h4>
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
                        <div class="tpprocess__wrapper tpprocess__four">
                            <span class="tpprocess__count mb-25">4</span>
                            <h4 class="tpprocess__title">@lang('property.cm_col_pay')</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="award-area tp-large-box award-bg pt-50 p-relative fix"
    data-background="{{ asset('img/banner/award-bg-2.png') }}">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="tpsection-wrapper text-center pb-60">
                    <h2 class="tpsection-title-two fs-4 pt-30">
                        @lang('property.part_prin')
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


<section class="funfact-area pt-50">
    <div class="container">
        <div class="tpfunfact p-relative">
            <div class="tpfunfact-bg theme-bg-2" data-background="{{ asset('img/shape/funfact-1.png') }}">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="tpsection__content feature-white-section text-center">
                            <div class="tpbanner__sub-title mb-15">
                                <span>Paymetrust</span>
                                <i>
                                    <svg width="150" height="36" viewBox="0 0 150 36" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink">
                                        <rect x="0.00012207" width="150" height="36" fill="url(#pattern5)"
                                            fill-opacity="0.1"></rect>
                                        <defs>
                                            <pattern id="pattern5" patternContentUnits="objectBoundingBox" width="1"
                                                height="1">
                                                <use xlink:href="#image0_853_2637"
                                                    transform="translate(-0.0507936) scale(0.00603175 0.0205405)"></use>
                                            </pattern>
                                            <image id="image0_853_2637" width="180" height="50"
                                                xlink:href="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAALQAAAAyCAYAAAD1JPH3AAAAAXNSR0IArs4c6QAAA8JJREFUeF7tnVFO41AMRa9TkIoEIqyA7GA6O2ALs9JZynR2UFZAEB9TCYhHfokhlSrkTqdpXd38pG2cxjk+eXnJjwWJlqcnrTFHfQE0CjSWuthacCuKWgU1FDUEtX33U/v4/atzFbSiaC1EBS2Gzxh+V+CxbANWAqzs8xuwuruS8pnLaRCQ00gDcFlnHRaVoNEK90VSoDFpXeBTyXechwluopv8MOE7PHaKlVRo39ZY3t1JuVC4HJ7ApEKbtJeXaLoZFiapAPcqWLi4hz/dIx1hEN1kd+FVsJR3tNfXsjxSVmd52IMIvSGu4BtMXsXilEfZo1a3n+Isywiv+O3TGk5pdq/K3kI//dFmBjwIxd2dfnAPn9IM60eb6/sI//qKFac0nyDDQvuoiwoPNr8F8GAjb3kI43J0AuN5fBEeKOL7XN6mN68ztOf+EBsS+mWtv6BYHL1qTOC/EfA3NeVh1hZ/m9NPe579QB/b7YcOrT3obkvCL5ivErx8R62z7QOgdqhRbW4rb7B8Gd5k2Vd7a3Uzlx9b84gQevmjGoljDAlMReDmSrYOxrERmkJPVSceJ0iAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHAQqdo07MMkiAQgdBMSwHgZxCj/pvO+aNPtx7st/ostT38f7surTnf3P3wxKYTOiNdmHjhvCj5u9+quMm8B+nv0Z7Co0kraGo5TRuReatx/xCGFo716VXo6A++xbPh3V0p3/fT+i1/izNHK1/nZSmjqW3nQlp7Xvt87k3dNyFtjUpxRz1BdBsXAQmvjUtVdR2UfCOsAvVIXbom34zl+/b9g61dfuHw3KXIAHv0GsNKU3wSvu1CG6L8FKaUZ59x97xnb10xVU827qzu/wwcEYGTQodFO8Uwmwa5FMgG/krQWNdVcuI7xdAf+vspz/DtslyH08x+460RUY7/lR3dwo9WbWPeyB/JrAsbCq0TzY+zfT/iIyc+xxvl33/AiWjt0Jf7u62AAAAAElFTkSuQmCC">
                                            </image>
                                        </defs>
                                    </svg>
                                </i>
                            </div>
                            <h2 class="tpsection-title tpsection-title-white mb-15">@lang('property.n_cry')</h2>
                        </div>
                    </div>
                </div>
                <div class="tpfunfact-shape d-none d-md-block">
                    <div class="tpfunfact-shape-one"><img src="{{ asset('img/shape/funfact-2.png') }}" alt=""></div>
                    <div class="tpfunfact-shape-two"><img src="{{ asset('img/shape/funfact-3.png') }}" alt=""></div>
                </div>
            </div>
            <div class="tpfunfact-box">
                <div class="row justify-content-center">
                    <div class="col-lg-5">
                        <div class="tpfunfact-wrapper text-center mb-50">
                            <span class="tpfunfact-title">@lang('property.trxio')</span>
                            <h5 class="tpfunfact-count mb-15">802 302</h5>
                            <div class="tpfunfact-tag">
                                <span><i><img src="{{ asset('img/shape/funfact-icon-1.png') }}" alt=""></i>@lang('property.ht_p')</span>
                                <span><i><img src="{{ asset('img/shape/funfact-icon-2.png') }}" alt=""></i>4
                                    @lang('property.devs')</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="tpfunfact-wrapper text-center mb-50">
                            <span class="tpfunfact-title">@lang('property.mt_rgl')</span>
                            <h5 class="tpfunfact-count mb-15">3,<span>@lang('property.mlds')</span></h5>
                            <div class="tpfunfact-tag">
                                <span><i><img src="{{ asset('img/shape/funfact-icon-3.png') }}" alt=""></i>@lang('property.taux_suc')</span>
                            </div>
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
            <div class="row drive-section-bottom mb-100">
                <div class="col-lg-4">
                    <div class="tpdrive-thumb p-relative ml-100">
                        <img src="{{ asset('images/modules.png') }}" alt="Intégrer facilement notre solution sur vos plateformes web ou mobile.">
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="tpdrive-wrapper mt-10 ml-55 mr-95">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-20">@lang('property.int_facil_ntr')</h5>
                            <p>@lang('property.colabo_com')</p>
                        </div>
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
                <div class="col-lg-8">
                    <div class="tpdrive-wrapper ml-100">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-15">@lang('property.select_mip')</h5>
                            <p>@lang('property.codage_api')
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="tpdrive-thumb p-relative">
                        <img src="{{ asset('images/pmt.png') }}" alt="pmt">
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
                <div class="col-lg-8">
                    <div class="tpdrive-wrapper mt-10 ml-55 mr-95">
                        <div class="tpdrive-content text-center">
                            <h5 class="tpdrive-title mb-20">@lang('property.expo_votre_acty')</h5>
                            <p>@lang('property.moy_encais')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-10">
                    <div class="tpdrive-thumb p-relative ml-100">
                        <img src="{{ asset('images/map.jpg') }}" alt="Exportez votre activité à l'échelle locale et internationale.">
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
                <div class="col-lg-8">
                    <div class="tpdrive-wrapper ml-100">
                        <div class="tpdrive-content">
                            <h5 class="tpdrive-title mb-15">@lang('property.gest_vtr_act')</h5>
                            <p>@lang('property.eff_remb')</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="tpdrive-thumb p-relative">
                        <img src="{{ asset('images/feature.png') }}" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
@endpush
