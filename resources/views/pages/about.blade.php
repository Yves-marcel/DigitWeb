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
                            <img src="{{ asset('images/office.jpg') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-inner-content">
                        <h4 class="about-inner-title">Nous facilitons les transactions en Afrique et dans le monde.</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about-area-end -->
</div>
<!-- breadcrumb-about-area-end -->

<!-- brand-area-start -->
<section class="brand-area pb-120">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-2 offset-lg-5 col-md-4">
                <div class="brand-wrapper ">
                    <div class="brand-inner-content">
                        <h4 class="brand-inner-title">Faites défiler <br> vers le bas</h4>
                        <a href="#our-misson">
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
                    </div>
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
        </div>
    </div>
</section>
<!-- brand-area-end -->


@endsection

@push('scripts')
@endpush
