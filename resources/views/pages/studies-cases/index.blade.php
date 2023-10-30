@extends('layouts.master')

@section('title', 'Étude de cas')

@section('content')

      <!-- portfolio-area-start -->
      <section class="portfolio-area pt-190 pb-110">
        <div class="container">
           <div class="row">
              <div class="col-lg-12">
                 <div class="portfolio-inner-2 text-center mb-50">
                    <h4 class="portfolio-inner-2-head">Étude de cas</h4>
                    <p>Découvrez avec des cas d'étude comment utiliser <br> nos solutions plus efficacement</p>
                 </div>
              </div>
           </div>
           <div class="row">
              <div class="col-lg-12">
                 <div class="portfolio-inner-masonary portfolio-inner-masonary-2 text-center masonary-menu mb-60">
                    <button class="active mb-2" data-filter="*"><span>Toutes les solutions</span></button>
                    @foreach ($products as $product)
                    <button class="mb-2" data-filter=".{{ $product->slug }}"><span>{{ $product->name }}</span></button>
                    @endforeach
                 </div>
              </div>
           </div>
           <div class="row">
              @foreach ($items as $item)
              <div class="col-lg-4 col-md-6 grid-item {{ $item->product->slug }}">
                @include('pages.studies-cases.components.item')
              </div>
              @endforeach
           </div>
        </div>
     </section>
     <!-- portfolio-area-end -->

@endsection

@push('scripts')
@endpush
