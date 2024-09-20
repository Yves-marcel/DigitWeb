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
                                    @lang('property.adr')
                                </address>

                            </div>
                            <div class="footer-widget-content">
                                <div class="footer-widget-social2">
                                    <a class="footer-facebook" href="#"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                    <a class="footer-linkedin" href="#"><i
                                            class="fa-brands fa-linkedin-in"></i></a>
                                    <a href="#"><i class="fa-brands fa-github"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="footer-widget footer-widget-2 mb-40">
                            <h4 class="footer-widget-title mb-15">@lang('property.solutions')</h4>
                            <div class="footer-widget-link">
                                <ul>
                                    <li><a href="{{ route('products.payment') }}">@lang('property.payement_marchand')</a></li>
                                    <li><a href="{{ route('products.transfers') }}">@lang('property.transfert_argent')</a></li>
                                    <li><a target="_blank"
                                            href="https://documenter.getpostman.com/view/16390052/Tzedg4ca">@lang('property.api')</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="footer-widget footer-widget-2 footer-2-col-3 mb-40 ps-0">
                            <h4 class="footer-widget-title mb-15">@lang('property.ressources')</h4>
                            <div class="footer-widget-link">
                                <ul>
                                    <li><a href="{{ route('pricing') }}">@lang('property.tarifs')</a></li>
                                    <li><a target="_blank"
                                            href="https://documenter.getpostman.com/view/16390052/Tzedg4ca">@lang('property.dev')</a>
                                    </li>
                                    <li><a href="{{ route('studies-cases') }}">@lang('property.etude_cas')</a></li>
                                    <li><a href="{{ route('ressources') }}">@lang('property.re_gra')</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="footer-widget footer-widget-2 footer-2-col-3 mb-40 ps-0">
                            <h4 class="footer-widget-title mb-15">@lang('property.soc')</h4>
                            <div class="footer-widget-link">
                                <ul>
                                    <li><a href="{{ route('about') }}">@lang('property.apr')</a></li>
                                    <li><a href="https://paymetrust.breezy.hr/" target="_blank">@lang('property.carriere')</a>
                                    </li>
                                    <li><a href="{{ route('terms.cgu') }}">@lang('property.cdu')</a></li>
                                    <li><a href="{{ route('terms.politique') }}">@lang('property.plt')</a></li>
                                    <li><a href="{{ route('terms.cookies') }}">@lang('property.cookies')</a></li>
                                    <li><a href="{{ route('terms.mentions') }}">@lang('property.ml')</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6">
                        <div class="footer-widget footer-widget-2 footer-2-col-4 mb-40">
                            <h4 class="footer-widget-title mb-20">@lang('property.contact')</h4>
                            <div class="tpcontact-info-links">
                                <a href="mailto:{{ \App\Tools\Website::getSetting('sales_email', $settings) }}">
                                    <i><img src="img/icon/massage-icon.png" alt=""></i>
                                    {{ \App\Tools\Website::getSetting('sales_email', $settings) }}
                                </a>
                                <a href="#">
                                    <i><img src="img/icon/location-icon.png" alt=""></i>
                                    <address> @lang('property.adr').</address>
                                </a>
                            </div>
                            <div class="footer-widget-content ms-3">
                                <div class="footer-widget-social2">
                                    <a target="_blank" class="footer-facebook"
                                        href="https://www.facebook.com/paymetrust"><i
                                            class="fa-brands fa-facebook-f"></i></a>
                                    <a target="_blank" class="footer-linkedin"
                                        href="https://www.linkedin.com/company/paymetrust"><i
                                            class="fa-brands fa-linkedin-in"></i></a>
                                    <a target="_blank" href="https://github.com/Paymetrust"><i
                                            class="fa-brands fa-github"></i></a>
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
                            <span>© <?php echo date('Y'); ?> @lang('property.foot').</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>
