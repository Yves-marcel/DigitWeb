<header>
    <div id="header-sticky" class="tptransparent__header header-green header-spaces">
       <div class="container">
          <div class="tp-mega-menu-wrapper">
             <div class="row align-items-center">
                <div class="col-xl-2 col-lg-6 col-sm-4 col-6">
                   <div class="tplogo__area">
                      <a href="{{ route('/') }}">
                         <img src="{{ env('APP_DEBUG') ? 'https://paymetrust.net/images/brand/logo.png' : asset('brand/logo.svg') }}" width="190" alt="Logo">
                      </a>
                   </div>
                </div>
                <div class="col-xl-5 col-lg-5  d-none d-xl-block">
                   <div class="tpmenu__area main-mega-menu ms-1">
                      <nav class="tp-main-menu-content">
                         <ul>
                            <li class="has-mega-menu">
                               <a href="#">Nos solutions</a>
                               <div class="tp-submenu submenu has-homemenu tp-mega-menu">
                                  <div class="row gx-6 row-cols-1 row-cols-md-2 row-cols-xl-5">
                                    <a href="{{ route('products.payment') }}" class="col homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/payment.svg') }}" alt="Encaissement en ligne">
                                        <div class="demo-name">
                                            <span>Encaissement en ligne</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('/') }}" class="col homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/qr.svg') }}" alt="Qr Collecte">
                                        <div class="demo-name">
                                            <span>Qr Collecte</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('products.transfers') }}" class="col homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/payout.svg') }}" alt="Règlement en ligne">
                                        <div class="demo-name">
                                            <span>Règlement en ligne</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('/') }}" class="col homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/api.svg') }}" alt="API Direct">
                                        <div class="demo-name">
                                            <span>API Direct</span>
                                        </div>
                                    </a>
                                    <a href="{{ route('/') }}" class="col homemenu">
                                        <img class="rounded" width="100" src="{{ asset('images/products/service.svg') }}" alt="Service manager">
                                        <div class="demo-name">
                                            <span>Service manager</span>
                                        </div>
                                    </a>
                                  </div>
                               </div>
                            </li>
                            <li>
                                <a href="https://documenter.getpostman.com/view/16390052/Tzedg4ca" target="_blank">Développeurs</a>
                             </li>
                             <li>
                                <a href="{{ route('pricing') }}">Tarifs</a>
                             </li>
                            <li class="has-mega-menu">
                               <a href="#">Ressources</a>
                               <div class="tp-mega-menu tp-submenu submenu">
                                  <div class="row">
                                     <div class="col-xl-6">
                                        <div class="tp-menu-banner">
                                           <ul>
                                              <li>
                                                 <a href="https://help.paymetrust.net/">
                                                    Support client
                                                 </a>
                                              </li>
                                              <li>
                                                 <a href="#">
                                                    Guide utilisateur
                                                 </a>
                                              </li>
                                              <li>
                                                 <a href="#">
                                                    Blog
                                                 </a>
                                              </li>
                                              <li>
                                                 <a href="{{ route('studies-cases') }}">
                                                    Etude de cas
                                                 </a>
                                              </li>
                                              <li>
                                                <a href="#">
                                                   Carrière
                                                </a>
                                             </li>
                                             <li>
                                                <a href="#">
                                                   Presse
                                                </a>
                                             </li>
                                             <li>
                                                <a href="javascript();" data-tf-slider="IpSOS5yU" data-tf-position="right" data-tf-opacity="100"
                                                data-tf-iframe-props="title=Contactez notre équipe" data-tf-transitive-search-params data-tf-medium="snippet">
                                                   Contactez notre équipe
                                                </a>
                                             </li>
                                           </ul>
                                        </div>
                                     </div>
                                     <div class="col-xl-6">
                                        <div class="tp-menu-banner-wrap" style="background-image: url({{ asset('images/discover.png') }});background-size: cover;">
                                           <div class="tp-menu-banner-content">
                                              <span>Etude de cas</span>
                                              <h5 class="tp-menu-banner-title-3">Découvrez comment paymetrust <br> peut améliorer votre business</h5>
                                              <div class="tp-menu-banner-btn">
                                                 <a href="{{ route('studies-cases') }}">
                                                    En savoir plus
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
                            </li>
                         </ul>
                      </nav>
                   </div>
                </div>
                <div class="col-xl-5 col-lg-6 col-sm-8 col-6">
                    <div class="tpheader__right  d-flex align-items-center justify-content-end">
                        <div class="d-flex align-items-center">
                            <div class="tpheader-btn-5 d-none d-md-block ms-2">
                                <a class="bg-white text-primary" href="https://dashboard.paymetrust.net/login">Connexion</a>
                            </div>
                           <div class="tpheader-btn-5 d-none d-md-block ms-2">
                                <a class="fs-6 cursor-pointer" href="javascript();" data-tf-slider="IpSOS5yU" data-tf-position="right" data-tf-opacity="100"
                                data-tf-iframe-props="title=Contactez notre équipe" data-tf-transitive-search-params data-tf-medium="snippet">Contactez notre équipe</a>
                            </div>
                           <div class="offcanvas-btn d-xl-none ml-20">
                              <button class="offcanvas-open-btn"><i class="fa-solid fa-bars"></i></button>
                           </div>
                        </div>
                        <div class="header-bottom__lang d-none d-lg-block d-flex align-items-center justify-content-end">
                            <ul>
                               <li>
                                  <a id="header-bottom__lang-toggle" href="javascript:void(0)">
                                     <span>
                                        <svg class="child-1" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                           <path d="M8.00098 15C11.867 15 15.001 11.866 15.001 8C15.001 4.13401 11.867 1 8.00098 1C4.13498 1 1.00098 4.13401 1.00098 8C1.00098 11.866 4.13498 15 8.00098 15Z" stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                           <path d="M5.19973 1.7002H5.89973C4.53473 5.7882 4.53473 10.2122 5.89973 14.3002H5.19973" stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                           <path d="M10.1016 1.7002C11.4666 5.7882 11.4666 10.2122 10.1016 14.3002" stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                           <path d="M1.70117 10.8001V10.1001C5.78917 11.4651 10.2132 11.4651 14.3012 10.1001V10.8001" stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                           <path d="M1.70117 5.90021C5.78917 4.53521 10.2132 4.53521 14.3012 5.90021" stroke="#9A9B9C" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                        FR
                                        <svg class="child-2" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                                           <path d="M1 1L5 5L9 1" stroke="#55585B" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                     </span>
                                  </a>
                                  <ul class="header-bottom__lang-submenu">
                                     <li>
                                        <a href="#">Anglais</a>
                                     </li>
                                  </ul>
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
                 <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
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
                       <img src="{{ asset('img/logo/logo.svg') }}" alt="Logo">
                    </a>
                 </div>
              </div>
              <div class="tp-main-menu-mobile mb-35"></div>
                <div class="offcanvas__btn">
                    <a href="#" class="tp-btn w-100 bg-white text-primary">Connexion</a>
                    <a href="#" class="tp-btn w-100">Ouvrir un compte</a>
                </div>
              <div class="offcanvas__contact mb-40">
                 <p class="offcanvas__contact-call"><a href="tel:{{ env('CONTACT_PHONE') }}">{{ env('CONTACT_PHONE') }}</a></p>
                 <p class="offcanvas__contact-mail"><a href="mailto:{{ env('CONTACT_EMAIL') }}">{{ env('CONTACT_EMAIL') }}</a></p>
              </div>
              <div class="offcanvas__social">
                 <a href="https://www.facebook.com/paymetrust"><i class="fab fa-facebook-f"></i></a>
                 <a href="https://twitter.com/paymetrust"><i class="fab fa-twitter"></i></a>
                 <a href="https://www.linkedin.com/company/paymetrust"><i class="fab fa-linkedin"></i></a>
                 <a href="https://github.com/Paymetrust"><i class="fab fa-github"></i></a>
              </div>
           </div>
        </div>
     </div>
     <div class="body-overlay"></div>
     <!-- offcanvas area end -->
