@extends('layouts.master')

@section('title', 'Étude de cas')

@section('content')
      <!-- breadcrumb-area-start -->
      <div class="breadcrumb-services-area services-details-bg scene breadcrumb-bg p-relative">
        <div class="about-inner-shape">

        </div>
     </div>
     <!-- breadcrumb-services-area-end -->

     <!-- portfolio-details-area-start -->
     <section class="portfolio-area-start pb-70">
        <div class="container">
           <div class="row">
              <div class="col-lg-12">
                 <div class="portfolio-details mb-95">
                    <div class="portfolio-details-top text-center">
                       <h4 class="portfolio-details-title mb-50 fs-1">{{ $item->name }}</h4>
                    </div>
                    <ul class="portfolio-details-info text-center pl-170 pr-170">
                       <li>
                          <div class="portfolio-details-info-item">
                             <span>Solution</span>
                             <p>{{ $item->product->name }}</p>
                          </div>
                       </li>
                       <li>
                          <div class="portfolio-details-info-item">
                             <span>Secteur d'activité</span>
                             <p>{{ $item->sector->name }}</p>
                          </div>
                       </li>
                    </ul>
                    <div class="portfolio-details-thumb text-center">
                       <img src="{{ $item->cover }}" alt="{{ $item->name }}">
                    </div>
                    <div class="portfolio-details-content pt-65 pl-100 pr-100">
                       {!! $item->content !!}
                    </div>
                 </div>
              </div>
           </div>
           <div class="row">
              <div class="col-lg-12">
                 <div class="portfolio-details-related">
                    <h4 class="portfolio-details-related-title">Etudes de cas similaires:</h4>
                 </div>
              </div>
           </div>
           <div class="row">
              <div class="col-lg-4 col-md-6">
                 @include('pages.studies-cases.components.item')
              </div>
              <div class="col-lg-4 col-md-6">
                @include('pages.studies-cases.components.item')
              </div>
              <div class="col-lg-4 col-md-6">
                @include('pages.studies-cases.components.item')
              </div>
           </div>
        </div>
     </section>
     <!-- portfolio-details-area-end -->
@endsection

@push('scripts')
@endpush
