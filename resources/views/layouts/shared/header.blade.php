<header>
    <div id="header-sticky" class="tptransparent__header header-green header-spaces col-lg-12">
        <div class="container">
            <div class="tp-mega-menu-wrapper">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-6 col-sm-4 col-6">
                        <div class="tplogo__area">
                            <a href="{{ route('/') }}">
                                <img src="{{ asset('brand/logo.png') }}" width="190" alt="Logo">
                            </a>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-5  d-none d-xl-block">
                        <div class="tpmenu__area main-mega-menu ms-1">
                            <nav class="tp-main-menu-content">
                                <ul>
                                    <li class="has-mega-menu">
                                        <a href="#">@lang('property.solutions')</a>
                                        <div class="tp-submenu submenu has-homemenu tp-mega-menu solutions">
                                            <div class="row gx-6 row-cols-1 row-cols-md-2 row-cols-xl-4">
                                                <a href="{{ route('products.payment') }}"
                                                    class="col-md-4 homemenu has-mega-menu">
                                                    <img class="rounded" width="100"
                                                        src="{{ asset('images/icons/payementmarchand.png') }}"
                                                        alt="Paiement en ligne">
                                                    <div class="demo-name">
                                                        <span>@lang('property.payement_marchand')</span>
                                                    </div>
                                                </a>
                                                <a href="{{ route('products.transfers') }}" class="col-md-4 homemenu">
                                                    <img class="rounded" width="100"
                                                        src="{{ asset('images/icons/payementmasse.png') }}"
                                                        alt="Paiement de masse">
                                                    <div class="demo-name">
                                                        <span>@lang('property.transfert_argent')</span>
                                                    </div>
                                                </a>
                                                {{-- <a target="_blank" href="https://documenter.getpostman.com/view/16390052/Tzedg4ca" class="col-md-4 homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/api.svg') }}" alt="API Direct">
                                        <div class="demo-name">
                                            <span>@lang('property.api')</span>
                                        </div>
                                    </a> --}}
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <a href="https://documenter.getpostman.com/view/16390052/Tzedg4ca"
                                            target="_blank">@lang('property.dev')</a>
                                    </li>
                                    <li>
                                        <a href="https://paymetrust.breezy.hr" target="_blank"> @lang('property.carriere')</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('studies-cases') }}"> @lang('property.etude_cas')</a>
                                    </li>

                                    {{-- <li class="has-mega-menu">
                               <a href="#">@lang('property.ressources')</a>
                               {{-- <div class="tp-mega-menu tp-submenu submenu">
                                  <div class="row">
                                     <div class="col-xl-6">
                                        <div class="tp-menu-banner">
                                           <ul>
                                              <li>
                                                 <a href="{{ asset('documents/guide-back-office-marchand_FR_V2.6.pdf') }}" class="guide-download" download>
                                                    @lang('property.guide_utilisateur')
                                                 </a>
                                              </li>
                                              <li>
                                                 <a href="{{ route('studies-cases') }}">
                                                    @lang('property.etude_cas')
                                                 </a>
                                              </li>
                                              <li>
                                                <a href="https://paymetrust.breezy.hr" target="_blank">
                                                   @lang('property.carriere')
                                                </a>
                                             </li>
                                             <li>
                                                <a href="{{route('contact')}}">
                                                 @lang('property.contact')
                                                </a>
                                             </li>
                                           </ul>
                                        </div>
                                     </div>
                                     <div class="col-xl-6">
                                        <div class="tp-menu-banner-wrap" style="background-image: url({{ asset('images/discover.png') }});background-size: cover;">
                                           <div class="tp-menu-banner-content">
                                              <span> @lang('property.etude_cas')</span>
                                              <h5 class="tp-menu-banner-title-3">@lang('property.decouvrez') <br>@lang('property.decouvrez_cmt')</h5>
                                              <div class="tp-menu-banner-btn">
                                                 <a href="{{ route('studies-cases') }}">
                                                     @lang('property.en_savoir_plus')
                                                    <span>
                                                       <svg width="9" height="10" viewBox="0 0 9 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                          <path d="M1 1.5L8 8.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                          <path d="M8 1.5V8.5H1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                       </svg>
                                                    </span>
                                                 </a>
                                              </div>
                                           </div>
                                        </div>
                                     </div>
                                  </div>
                               </div> 
                            </li> --}}
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-sm-8 col-6">
                        <div class="tpheader__right  d-flex align-items-center justify-content-end">
                            <div class="d-flex align-items-center">
                                <div class="tpheader-btn-5 d-none d-md-block ms-2">
                                    <a class="bg-white text-primary"
                                        href="https://dashboard.paymetrust.net/login">@lang('property.conect')</a>
                                </div>
                                <div class="offcanvas-btn d-xl-none ml-20 ">
                                    <button class="offcanvas-open-btn"><i class="fa-solid fa-bars"></i></button>
                                </div>
                            </div>
                            <div id="ctpmt" class="tpcta-wrapper text-center tpheader-btn-3 d-none d-md-block ms-2">
                                <a class="light-blue-btn-head" href="{{ route('contact') }}" data-tf-position="right"
                                    data-tf-opacity="100" data-tf-iframe-props="title=Contactez notre équipe"
                                    data-tf-transitive-search-params data-tf-medium="snippet">@lang('property.cne')</a>
                            </div>
                            <div id="lang" class="dropdown">

                                <button id="languageDropdown" class="btn btn-light dropdown-toggle" type="button"
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <svg class="child-1" width="16" height="16" viewBox="0 0 16 16"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8.00098 15C11.867 15 15.001 11.866 15.001 8C15.001 4.13401 11.867 1 8.00098 1C4.13498 1 1.00098 4.13401 1.00098 8C1.00098 11.866 4.13498 15 8.00098 15Z"
                                            stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M5.19973 1.7002H5.89973C4.53473 5.7882 4.53473 10.2122 5.89973 14.3002H5.19973"
                                            stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M10.1016 1.7002C11.4666 5.7882 11.4666 10.2122 10.1016 14.3002"
                                            stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path
                                            d="M1.70117 10.8001V10.1001C5.78917 11.4651 10.2132 11.4651 14.3012 10.1001V10.8001"
                                            stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M1.70117 5.90021C5.78917 4.53521 10.2132 4.53521 14.3012 5.90021"
                                            stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a id="fr"
                                            class="dropdown-item {{ Session::get('locale') == 'fr' ? 'disabled' : '' }}"
                                            href="{{ route('setLang', ['lang' => 'fr']) }}"> 🇫🇷
                                            {{ Session::get('locale') == 'fr' ? __('property.french') : __('property.français') }}
                                            </a>
                                    </li>
                                    <li><a id="en"
                                            class="dropdown-item {{ Session::get('locale') == 'en' ? 'disabled' : '' }}"
                                            href="{{ route('setLang', ['lang' => 'en']) }}">🇺🇸
                                            {{ Session::get('locale') == 'fr' ? __('property.english') : __('property.anglais') }}
                                            
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>


<!-- offcanvas area start -->
<div class="offcanvas__area">
    <div class="offcanvas__wrapper">
        <div class="offcanvas__close">
            <button class="offcanvas__close-btn offcanvas-close-btn">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path d="M11 1L1 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                    <path d="M1 1L11 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </button>
        </div>
        <div class="offcanvas__content">
            <div class="offcanvas__top mb-50 d-flex justify-content-between align-items-center">
                <div class="offcanvas__logo logo">
                    <a href="{{ route('/') }}">
                        <img src="{{ asset('brand/logo.png') }}" width="200" alt="Logo">

                    </a>
                </div>
            </div>
            <div class="tp-main-menu-mobile mb-35"></div>
            <div class="offcanvas__btn">
                <a href="https://dashboard.paymetrust.net/login"
                    class="tp-btn w-100 bg-white text-primary">@lang('property.conect')</a>
                <a href="{{ route('contact') }}" class="tp-btn w-100">@lang('property.contact')</a>
            </div>
            <div class="offcanvas__contact mb-40">
                <p class="offcanvas__contact-mail"><a
                        href="mailto:{{ \App\Tools\Website::getSetting('sales_email', $settings) }}"></a></p>
            </div>
            <div class="offcanvas__social">
                <a href="https://www.facebook.com/paymetrust"><i class="fab fa-facebook-f"></i></a>
                <a href="https://www.linkedin.com/company/paymetrust"><i class="fab fa-linkedin"></i></a>
                <a href="https://github.com/Paymetrust"><i class="fab fa-github"></i></a>
            </div>
        </div>
    </div>
</div>
<div class="body-overlay"></div>
<!-- offcanvas area end -->
