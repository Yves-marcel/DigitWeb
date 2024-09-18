@extends('layouts.master')

@section('title', 'A propos')

@section('content')


<!-- breadcrumb-about-area-start -->
<div class="breadcrumb-about-area scene p-relative breadcrumb-bg">

    <!-- about-area-start -->
    <section class="about-area pb-75 p-relative pt-195">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="about-inner-thumb">
                        <div class="about-inner-shape-1">
                            <img src="{{ asset('images/affiche-page-apropos.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-inner-content">
                        <h4 class="about-inner-title">@lang('property.ab_fa')</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->
</div>
<!-- breadcrumb-about-area-end -->

<!-- brand-area-start -->
<br>
<br>
<br>
<section class="brand-area pb-50">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-2 offset-lg-5 col-md-4">
                <div class="brand-wrapper ">
                    {{-- <div class="brand-inner-content">
                        {{-- <h4 class="brand-inner-title"> <br></h4> --}}
                        {{-- <a href="#our-misson">
                            <i>
                                <svg width="20" height="30" viewBox="0 0 20 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <rect x="0.75" y="0.75" width="18.5" height="28.5" rx="9.25" stroke="white"
                                        stroke-width="1.5" />
                                    <rect x="7.75" y="6.75" width="4.5" height="4.5" rx="2.25" stroke="white"
                                        stroke-width="1.5" />
                                </svg>
                            </i>
                        </a> 
                    </div> --}}
                </div>
            </div>
            <div class="col-lg-5 col-md-8">
                <div class="brand-inner-wrapper tpbrand-inner-active">
                    @foreach (\App\Tools\Website::partners() as $partner)
                    <div class="tpbrand-inner-item me-5">
                        <img src="{{ asset($partner['logo']) }}" alt="{{ $partner['name'] }}">
                    </div>
                    @endforeach
                </div>
            </div>
            <br>
            <br>
            <br>
            <br>
            <br>
            <br>
        </div>
    </div>
</section>
<!-- brand-area-end -->


<section class="pb-110">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-body m-4">
                        <p class="fw-semibold fs-5 line-custom text-dark">@lang('property.ab_pmt')
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="d-flex align-items-center text-center justify-content-center mt-30">
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/ci.svg') }}" class="rounded-circle" alt="Côte d'Ivoire">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/ml.svg') }}" alt="Mali" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/sn.svg') }}" alt="Sénégal" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/tg.svg') }}" alt="Togo" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/bf.svg') }}" alt="Burkina Faso" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/bj.svg') }}" alt="Bénin" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/gn.svg') }}" alt="Guinée" class="rounded-circle">
                    </div>
                    <div class="me-4">
                        <img width="50" src="{{ asset('images/flags/1x1/cm.svg') }}" alt="Cameroun" class="rounded-circle">
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-110">
            {{-- <div><h3 class="text-center">Nous sommes le hub du paiement rapide et sécurisé</h3></div> --}}
            <div class="col-lg-4 col-md-6">
               <div class="services-inner-2 mb-30">
                  <div class="services-inner-2-content text-center">
                    <img src="{{ asset('images/icons/payementmarchand.png') }}" width="250" alt="Payement et Transfert.">
                     <h4 class="services-inner-2-title">@lang('property.ab_vi')</h4>
                     <p>@lang('property.ab_hu')</p>
                  </div>
               </div>
            </div>
            <div class="col-lg-4 col-md-6">
               <div class="services-inner-2 mb-30">
                  <div class="services-inner-2-content text-center">
                    <img src="{{ asset('images/icons/securitepayement.png') }}" width="250" alt="Securite.">
                     <h4 class="services-inner-2-title">@lang('property.ab_mi')</h4>
                     <p>
                        @lang('property.ab_ns_sm')
                     </p>
                  </div>
               </div>
            </div>
            <div class="col-lg-4 col-md-6">
               <div class="services-inner-2 mb-30">
                  <div class="services-inner-2-content text-center">
                    <img src="{{ asset('images/icons/payementmasse.png') }}" width="250" alt="Inovation Transoarent securite.">
                     <h4 class="services-inner-2-title">@lang('property.ab_va')</h4>
                     <p>@lang('property.ab_ino') <br> @lang('property.ab_trs') <br> @lang('property.ab_secur')</p>
                  </div>
               </div>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
@endpush

