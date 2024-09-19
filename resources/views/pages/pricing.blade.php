@extends('layouts.master')

@section('title', 'Tarification')

@section('content')
    <section>
        <div class="banner-5 p-relative">
            <div class="container pt-50">
                <div class="row justify-content-center align-items-center">
                    <div class="col-xl-5 col-lg-6">
                        <img src="{{ asset('images/collecte.jpg') }}" class="rounded" alt="Envoyez de l'argent à vos clients">

                    </div>
                    <div class="col-xl-7 col-lg-6">
                        <div class="banner-5-content p-relative">
                            <h4 class="banner-4-title fs-1">@lang('property.pri_ta')</h4>
                            <p>@lang('property.pris_pas')</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div class="container">
        <div class="row">
            <div class="portfolio-inner-2 text-center mb-50">
                <h4 class="portfolio-inner-2-head fs-1">@lang('property.pri_cardh')</h4>
                <p>@lang('property.pri_cardp')</p>
            </div>
            <div class="col-md-4">
                <div class="card mb-15" style="width: 23rem; height:20rem;">
                    <img src="{{ asset('images/pricing/payment3.jpg') }}" alt="">
                    <div class="card-body">
                        <h5 class="card-title">@lang('property.pri_casea')</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card mb-15" style="width: 23rem; height:20rem;">
                    <img src="{{ asset('images/pricing/payment1.jpg') }}" alt="">
                    <div class="card-body">
                        <h5 class="card-title">@lang('property.pri_caseb')</h5>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card" style="width: 23rem; height:20rem;">
                    <img src="{{ asset('images/pricing/payment2.jpg') }}" alt="">
                    <div class="card-body">
                        <h5 class="card-title">@lang('property.pri_casec')</h5>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('components.interconnected')


    <section class="cta-area pt-105">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="tpsection-wrapper text-center mb-50">
                        <h2 class="tpsection-title-two">@lang('property.pri_be') <br>
                            <span class="big-shape2">
                                @lang('property.pri_tam')
                                <svg width="305" height="31" viewBox="0 0 305 31" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.6805 18.9903C2.6805 18.9903 192.566 -5.15589 299.014 12.3064"
                                        stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                                    <path d="M3.00818 14.9796C3.00818 14.9796 196.421 -0.186388 302.477 21.9968"
                                        stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                                </svg>
                            </span>
                        </h2>
                        <p style="line-height: 32px;">@lang('property.pri_ns_ofr') <br> @lang('property.pri_ki')</p>
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-6">
                    <div class="tpcta-wrapper text-center">
                        <a href="{{ route('contact') }}">
                            <button type="button" class="light-blue-btn mr-20">@lang('property.contact')</button>
                        </a>

                    </div>

                </div>

            </div>
        </div>
        </div>
    </section>

    <div class="brand-area pb-30 pt-85">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-10 col-xl-8 col-lg-10">
                    <div class="tpbrand tpbrand-active">
                        @foreach (\App\Tools\Website::partners() as $partner)
                            <div class="tpbrand-item me-5">
                                <img src="{{ asset($partner['logo']) }}" alt="{{ $partner['name'] }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
