@extends('layouts.master')

@section('title', 'Tarification')

@section('content')

      <!-- portfolio-area-start -->
      <section class="portfolio-area pt-190">
        <div class="container">
           <div class="row">
              <div class="col-lg-12">
                <div class="portfolio-inner-2 text-center mb-50">
                    <h4 class="portfolio-inner-2-head fs-1">Une tarification claire. <br> Pas de surprises et adaptée <br> à tous les secteurs d'activité</h4>
                    <p>Pas de frais minimum ou de frais cachés. <br> Avec Paymetrust vous ne payez que les transactions réussies</p>
                </div>
              </div>
           </div>
        </div>
     </section>

     <section class="about-area p-relative pt-170 pb-180">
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
              <h4 class="about-inner-title-3 text-white">Notre offre</h4>
              <p class="text-light">
                Notre tarification s’adapte à votre activité et vos besoins, afin d’être plus transparente et optimal pour votre activité.
              </p>
              <ul class="about-inner-list">
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> Accès complet à toutes les fonctionnalités du back-office marchand</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> Facturation uniquement sur les transactions réussies</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> Configuration simple et statistiques en temps réel</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> Accepter des paiements en ligne dans plus de 8 pays et 3 devises</li>
                 <li class="text-light"><i class="fa-sharp fa-solid fa-circle-check text-white"></i> Profiter d’une diversité de moyens de paiement nationaux et internationaux</li>
              </ul>
           </div>
        </div>
     </section>

     @include('components.interconnected')


    <section class="cta-area pt-105">
        <div class="container">
           <div class="row justify-content-center">
              <div class="col-lg-8">
                 <div class="tpsection-wrapper text-center mb-50">
                    <h2 class="tpsection-title-two">Besoin d'un <br>
                       <span class="big-shape2">
                          tarif sur mesure ?
                          <svg width="305" height="31" viewBox="0 0 305 31" fill="none"
                             xmlns="http://www.w3.org/2000/svg">
                             <path d="M2.6805 18.9903C2.6805 18.9903 192.566 -5.15589 299.014 12.3064" stroke="#FFCE5A"
                                stroke-width="5" stroke-linecap="round" />
                             <path d="M3.00818 14.9796C3.00818 14.9796 196.421 -0.186388 302.477 21.9968"
                                stroke="#FFCE5A" stroke-width="5" stroke-linecap="round" />
                          </svg>
                       </span>
                    </h2>
                    <p style="line-height: 32px;">Nous offrons une tarification avantageuse aux entreprises <br> qui traitent un volume supérieur à 50 000 000 XOF par mois.</p>
                 </div>
              </div>
           </div>
           <div class="row justify-content-center">
              <div class="col-lg-6">
                 <div class="tpcta-wrapper text-center">
                    <a class="tpcta-btn mr-5" href="tel:{{ env('CONTACT_PHONE') }}">{{ env('CONTACT_PHONE') }}</a>
                    <a class="green-btn" href="javascript();" data-tf-slider="IpSOS5yU" data-tf-position="right" data-tf-opacity="100"
                    data-tf-iframe-props="title=Contactez notre équipe" data-tf-transitive-search-params data-tf-medium="snippet">Contactez notre équipe</a>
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
