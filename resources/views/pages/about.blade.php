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
    <section class="brand-area pb-50">
    </section>
    <!-- brand-area-end -->
    <section class="pb-110">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-10">
                    <div>
                        <br>
                        <br>
                        <div class="card-body m-4">
                            <p>@lang('property.ab_pmt')
                            </p>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <div class="container mt-5">
            <div class="row d-flex justify-content-center">
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/ci.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.ci')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/Mali.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.mli')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/sn.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.sn')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/tg.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.tg')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/bf.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.bf')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/bj.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.bn')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/gn.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.gn')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/cm.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.cm')</h5>
                    </div>
                </div>
            </div>
            <div class="row d-flex justify-content-center">
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/rdc.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="text-center">@lang('property.rdc')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/tchad.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="text-center">@lang('property.tc')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/congobraza.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.braza')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/gabon.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="text-center">@lang('property.gb')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/lb.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="text-center">@lang('property.lb')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/Niger.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="card-title text-center">@lang('property.ng')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <img width="40" src="{{ asset('images/flags/1x1/Tanzanie.png') }}"
                        class="card-img-top rounded-circle img-fluid" alt="Image de la carte">
                    <div class="card-body">
                        <h5 class="text-center">@lang('property.tz')</h5>
                    </div>
                </div>
                <div class="col-4 col-sm-4 col-md-3 col-lg-2 mb-3 text-center" style="width: 8rem;">
                    <div class="card-body">
                        <h5 class="text-center"></h5>
                    </div>
                </div>
            </div>
        </div>

    </section>
    <section>
        <div class="container">
            <div class="row g-4 g-xl-6 cdsbg">
                <div class="col-md-6 col-lg-4 mb-50">
                    <div class="card border p-4 h-100 cardbd">
                        <div class="card-body p-0">
                            <div class="mb-20"><img src="{{ asset('images/icons/vision.png') }}" width="50"
                                    alt="Inovation Transoarent securite." class="ibg"></div>
                            <h4 class="card-title mb-3">@lang('property.ab_vi')</h4>
                            <p>@lang('property.ab_hu')</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-50 ">
                    <div class="card border p-4 h-100 cardbd">
                        <div class="card-body p-0">

                            <div class="mb-20"><img src="{{ asset('images/icons/mission.png') }}" width="50"
                                    alt="Inovation Transoarent securite." class="ibg"></div>

                            <h4 class="card-title mb-3">@lang('property.ab_mi')</h4>
                            <p>
                                @lang('property.ab_ns_sm')
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 mb-50 ">
                    <div class="card border p-4 h-100 cardbd">
                        <div class="card-body p-0">

                            <div class="mb-20"><img src="{{ asset('images/icons/valeur.png') }}" width="50"
                                    alt="Inovation Transoarent securite." class="ibg"></div>

                            <h4 class="card-title mb-3">@lang('property.ab_va')</h4>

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
