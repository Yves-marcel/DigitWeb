@extends('layouts.master')

@section('title', 'Tarification')

@section('content')

      <!-- portfolio-area-start -->
      <section class="portfolio-area pt-190">
        <div class="container">
           <div class="row">
              <div class="col-lg-12">
                <div class="portfolio-inner-2 text-center mb-50">
                    <h4 class="portfolio-inner-2-head fs-1">@lang('property.pri_ta')</h4>
                    <p>@lang('property.pris_pas')</p>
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
            <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
            <div class="card-body">
              <h5 class="card-title">@lang('property.pri_casea')</h5>
            </div>
          </div>
        </div>
    
        <div class="col-md-4">
          <div class="card mb-15" style="width: 23rem; height:20rem;">
            <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
            <div class="card-body">
              <h5 class="card-title">@lang('property.pri_caseb')</h5>
            </div>
          </div>
        </div>
    
        <div class="col-md-4">
          <div class="card" style="width: 23rem; height:20rem;">
            <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
            <div class="card-body">
              <h5 class="card-title">@lang('property.pri_casec')</h5>
            </div>
          </div>
        </div>
      </div>
    </div>
     {{-- <section class="about-area p-relative pt-170 pb-180">
        <div class="fix">
           <div class="container-fluid">
              <div class="row align-items-center">
                 <div class="col-lg-12">
                    <div class="about-inner-slide tpabout-inner-active">
                       <div class="about-inner-item">
                          <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
                       </div>
                       <div class="about-inner-item">
                          <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
                       </div>
                       <div class="about-inner-item">
                          <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
                       </div>
                       <div class="about-inner-item">
                          <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
                       </div>
                       <div class="about-inner-item">
                          <img src="{{ asset('images/pricing/one.jpg') }}" alt="">
                       </div>
                    </div>
                 </div>
              </div>
           </div>
        </div>
        <div class="about-inner-box bg-dark">
           <div class="about-inner-content-3">
              <h4 class="about-inner-title-3 text-white">@lang('property.pri_of')</h4>
              <p class="text-light">
               @lang('property.pri_nt')
              </p>
              <ul class="about-inner-list">
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> @lang('property.pri_acc')</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> @lang('property.pri_fac')</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> @lang('property.pri_conf')</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> @lang('property.pri_acep')</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> @lang('property.pri_prof')</li>
              </ul>
           </div>
        </div>
     </section> --}}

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
                             <path d="M2.6805 18.9903C2.6805 18.9903 192.566 -5.15589 299.014 12.3064" stroke="#FFCE5A"
                                stroke-width="5" stroke-linecap="round" />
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
                  <a href="{{route('contact')}}">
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
