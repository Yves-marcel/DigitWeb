<footer>
    <div class="footer-area pt-100 footer-bg2 p-relative">
       <div class="container">
          <div class="footer-top">
             <div class="row">
                <div class="col-lg-3 col-md-6 col-sm-12 d-none">
                   <div class="footer-widget footer-2-col-1 mb-30">
                      <div class="footer-widget-logo mb-20">
                         <a href="{{ route('/') }}">
                            <img src="{{ asset('brand/logo.svg') }}" alt="Logo Paymetrust footer">
                         </a>
                      </div>
                      <div class="mb-40">
                        <address>
                            Immeuble du rond-point CNPS,
                            Abidjan-Cocody Angré 9ème tranche,
                            Côte d'Ivoire.
                        </address>

                      </div>
                      <div class="footer-widget-content">
                         <div class="footer-widget-social2">
                            <a class="footer-facebook" href="#"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="#"><i class="fa-brands fa-twitter"></i></a>
                            <a class="footer-linkedin" href="#"><i class="fa-brands fa-linkedin-in"></i></a>
                            <a href="#"><i class="fa-brands fa-github"></i></a>
                         </div>
                      </div>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                   <div class="footer-widget footer-widget-2 mb-40">
                      <h4 class="footer-widget-title mb-15">Nos solutions</h4>
                      <div class="footer-widget-link">
                         <ul>
                            <li><a href="{{ route('products.payment') }}">Paiement marchand</a></li>
                            <li><a href="{{ route('products.transfers') }}">Transfert d'argent</a></li>
                            <li><a href="{{ route('products.transfers') }}">API Direct</a></li>
                         </ul>
                      </div>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                   <div class="footer-widget footer-widget-2 footer-2-col-3 mb-40 ps-0">
                      <h4 class="footer-widget-title mb-15">Ressources</h4>
                      <div class="footer-widget-link">
                         <ul>
                            <li><a href="{{ route('pricing') }}">Tarifs</a></li>
                            <li><a target="_blank" href="https://documenter.getpostman.com/view/16390052/Tzedg4ca">Développeurs</a></li>
                            <li><a href="https://help.paymetrust.net/">Support client</a></li>
                            <li><a href="#">Guide d'utilisation</a></li>
                            <li><a href="{{ route('studies-cases') }}">Etude de cas</a></li>
                            <li><a href="{{ route('ressources') }}">Ressources graphiques</a></li>
                         </ul>
                      </div>
                   </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                    <div class="footer-widget footer-widget-2 footer-2-col-3 mb-40 ps-0">
                       <h4 class="footer-widget-title mb-15">Société</h4>
                       <div class="footer-widget-link">
                          <ul>
                             <li><a href="{{ route('about') }}">A propos</a></li>
                             <li><a href="#">Carrière</a></li>
                             <li><a href="{{ route('terms.cgu') }}">Conditions d'utilisation</a></li>
                             <li><a href="{{ route('terms.politique') }}">Politique de confidentialité</a></li>
                             <li><a href="{{ route('terms.mentions') }}">Mention légale</a></li>
                             <li><a href="{{ route('terms.cookies') }}">Cookies</a></li>
                          </ul>
                       </div>
                    </div>
                 </div>
                <div class="col-lg-3 col-md-6 col-sm-6">
                   <div class="footer-widget footer-widget-2 footer-2-col-4 mb-40">
                      <h4 class="footer-widget-title mb-20">Contactez notre équipe</h4>
                      <div class="tpcontact-info-links">
                         <a href="tel:{{ env('CONTACT_PHONE') }}">
                            <i><img src="img/icon/phone-icon.png" alt=""></i> {{ env('CONTACT_PHONE') }}
                         </a>
                         <a href="#">
                            <i><img src="img/icon/massage-icon.png" alt=""></i> {{ env('CONTACT_EMAIL') }}
                         </a>
                         <a href="#">
                            <i><img src="img/icon/location-icon.png" alt=""></i>
                            <address>Immeuble du rond-point CNPS,
                                Abidjan-Cocody Angré 9ème tranche,
                                Côte d'Ivoire.</address>
                         </a>
                      </div>
                      <div class="footer-widget-content ms-3">
                        <div class="footer-widget-social2">
                           <a target="_blank" class="footer-facebook" href="https://www.facebook.com/paymetrust"><i class="fa-brands fa-facebook-f"></i></a>
                           <a target="_blank" href="https://twitter.com/paymetrust"><i class="fa-brands fa-twitter"></i></a>
                           <a target="_blank" class="footer-linkedin" href="https://www.linkedin.com/company/paymetrust"><i class="fa-brands fa-linkedin-in"></i></a>
                           <a target="_blank" href="https://github.com/Paymetrust"><i class="fa-brands fa-github"></i></a>
                        </div>
                     </div>
                   </div>
                </div>
             </div>
          </div>
          <div class="footer-bottom">
             <div class="row">
                <div class="col-lg-12">
                   <div class="footer-widget-copyright footer-widget-copyright2 text-center">
                      <span>© 2023 Paymetrust. Tous droits réservés.</span>
                   </div>
                </div>
             </div>
          </div>
       </div>
    </div>
 </footer>
