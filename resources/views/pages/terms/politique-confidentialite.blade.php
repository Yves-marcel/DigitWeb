@extends('layouts.master')

@section('title', 'POLITIQUE DE CONFIDENTIALITE')

@section('content')

    <div class="container pt-110">
        <div class="row">
            <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
                <h3 class="text-white">@lang('property.plc')</h3>
            </div>
            <div class="col-md-12 py-5">
                <h4>@lang('property.plc_titre')</h4><br>
                <h4>@lang('property.plc_pre')</h4>
                <p>@lang('property.plc_remer') <a href="mailto:contact@paymetrust.net" style="color:#007cf5 ">contact@paymetrust.net</a>
                    @lang('property.plc_rem_ou') <a href="www.paymetrust.net" style="color: #007cf5">www.paymetrust.net</a> </p>
                <p>&nbsp;</p>
                <h4>@lang('property.plc_c')</h4>
                <p>@lang('property.plc_vs')</p>
                <h4>@lang('property.plc_pricipe')&nbsp;</h4>
                <p> <b>@lang('property.plc_mar')</b>&nbsp;@lang('property.plc_des')</p>
                <p>@lang('property.plc_cki')</p>
                <ul>
                    <li>@lang('property.plc_princi1')</li>
                    <li>@lang('property.plc_princi2')</li>
                </ul>
                <p></p>
                <p>@lang('property.plc_dcri')</p>
                <ul>
                    <li>@lang('property.plc_dcri1')</li>
                    <li>@lang('property.plc_dcri2')</li>
                    <li>@lang('property.plc_dcri3')</li>
                </ul>
                <p><br></p>
                <h4>@lang('property.plc_def') </h4>
                <ul>
                    <li><b>@lang('property.plc_def1g')</b> @lang('property.plc_def1')</li>
                    <li><b>@lang('property.plc_def2g')</b> @lang('property.plc_def2')</li>
                    <li><b>@lang('property.plc_def3g')</b> @lang('property.plc_def3')</li>
                    <li><b>@lang('property.plc_def4g')</b>@lang('property.plc_def4')</li>
                    <li><b>@lang('property.plc_def5g') </b>@lang('property.plc_def5')</li>
                </ul>
                <p></p>
                <h4>@lang('property.plc_prinapl')</h4>
                <ol>
                    <li><b>@lang('property.plc_prinaplg1')</b> @lang('property.plc_prinapl1')</li>
                    <li><b>@lang('property.plc_prinaplg2')</b> @lang('property.plc_prinapl2')</li>
                    <li><b>@lang('property.plc_prinaplg3')</b> @lang('property.plc_prinapl3')</li>
                    <li><b>@lang('property.plc_prinaplg4')</b> @lang('property.plc_prinapl4')</li>
                    <li><b>@lang('property.plc_prinaplg5')</b> @lang('property.plc_prinapl5')</li>
                    <li><b>@lang('property.plc_prinaplg6')</b> @lang('property.plc_prinapl6')</li>
                    <li><b>@lang('property.plc_prinaplg7')</b> @lang('property.plc_prinapl7')</li>
                </ol>

                <p></p><br>
                <h4>@lang('property.plc_infocol')</h4>
                <p>@lang('property.plc_infocolp')</p>
                <ol>
                    <li><b>@lang('property.plc_infocolg1')</b> @lang('property.plc_infocol1')</li>
                    <li><b>@lang('property.plc_infocolg2')</b> @lang('property.plc_infocol2')</li>
                    <li><b>@lang('property.plc_infocolg3')</b> @lang('property.plc_infocol3')</li>
                    <li><b>@lang('property.plc_infocolg4')</b> @lang('property.plc_infocol4')</li>
                    <li><b>@lang('property.plc_infocolg5')</b> @lang('property.plc_infocol5')</li>
                    <li><b>@lang('property.plc_infocolg6')</b> @lang('property.plc_infocol6')</li>
                </ol>

                <p></p><br>
                <h4>@lang('property.plc_utinfo')</h4>
                <p>@lang('property.plc_utinfop')</p>
                <ul>
                    <li>@lang('property.plc_utinfo1')</li>
                    <li>@lang('property.plc_utinfo2')</li>
                    <li>@lang('property.plc_utinfo3')</li>
                    <li>@lang('property.plc_utinfo4')</li>
                    <li>@lang('property.plc_utinfo5')</li>
                    <li>@lang('property.plc_utinfo6')</li>

                </ul>
                <p></p><br>

                <h4>@lang('property.plc_info_co_p')</h4>
                <ul>
                    <li><b>@lang('property.plc_info_co_pg1')</b> @lang('property.plc_info_co_p1')</li>
                    <li><b>@lang('property.plc_info_co_pg2')</b> @lang('property.plc_info_co_p2')</li>
                </ul>

                <p></p><br>
                <h4>@lang('property.plc_patainfo')</h4>
                <p>@lang('property.plc_patainfop')</p>
                <ul>
                    <li>@lang('property.plc_patainfo1')</li>
                    <li>@lang('property.plc_patainfo2')</li>
                    <li>@lang('property.plc_patainfo3')</li>
                    <li>@lang('property.plc_patainfo4')</li>
                </ul>





                {{-- <p>PAYMETRUST&nbsp;@lang('property.plc_despm')</p>
                <p>@lang('property.plc_iper')&nbsp;@lang('property.plc_desi')&nbsp;@lang('property.plc_cpte')&nbsp;@lang('property.plc_betc')&nbsp;@lang('property.plc_pe');
                </p>
                <p>@lang('property.plc_st')&nbsp;@lang('property.plc_desig'):</p>
                <p>@lang('property.plc_us')&nbsp;@lang('property.plc_des_per'): </p>
                <p>@lang('property.plc_cat')</p>
                <p>&nbsp;</p>
                <ol start="4">
                    <li>
                        <p>@lang('property.plc_nser')S&nbsp;</p>
                    </li>
                </ol>
                <p>@lang('property.plc_p_su')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_pres')&nbsp;@lang('property.plc_souh')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_secu')&nbsp;@lang('property.plc_infper')&nbsp;:
                            @lang('property.plc_pmtc')&nbsp;@lang('property.plc_pren')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_princi')&nbsp;@lang('property.plc_pk')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_respe')&nbsp;@lang('property.plc_ocu')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_prin')&nbsp;@lang('property.plc_trai')&nbsp;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_equi')&nbsp;@lang('property.plc_dtd')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_fina')&nbsp;@lang('property.plc_cara')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_exa')&nbsp;@lang('property.plc_dper')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_pconfi')&nbsp;@lang('property.plc_tcp')</p>
                    </li>
                </ul>
                <p>@lang('property.plc_col') «&nbsp;@lang('property.plc_bescol')&nbsp;»&nbsp;@lang('property.plc_pmtinh')&nbsp;@lang('property.plc_mer')</p>
                <p>&nbsp;</p>
                <ol start="5">
                    <li>
                        <p>@lang('property.plc_tinf')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_icol')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_ins')&nbsp;@lang('property.plc_did')/ &nbsp;@lang('property.plc_gouv')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_dc')&nbsp;@lang('property.plc_iop')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_docid')&nbsp;@lang('property.plc_telk')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_itek')&nbsp;@lang('property.plc_lsk')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_fin')&nbsp;@lang('property.plc_infkl')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_injp')&nbsp;/@lang('property.plc_dtrans')&nbsp;: @lang('property.plc_il')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_mak')&nbsp;: @lang('property.plc_cela')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_entr')</p>
                    </li>
                </ul>
                <p>@lang('property.plc_nspou')</p>
                <p>&nbsp;</p>
                <ol start="6">
                    <li>
                        <p>@lang('property.plc_cmtns')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_ifop')</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_incv')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_uti')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_cteki')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_rfor')&nbsp;</p>
                    </li>
                    <li>
                        <p>@lang('property.cki_cal').</p>
                    </li>
                </ul>
                <p>&nbsp;</p>
                <ol start="7">
                    <li>
                        <p>@lang('property.plc_trperso')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_ptrs')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_vtr_ens')&nbsp;@lang('property.plc_lske')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_obli')&nbsp;: @lang('property.plc_svo').</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_obleg')&nbsp;: @lang('property.plc_nsvs')</p>
                    </li>
                </ul>
                <p>&nbsp;</p>
                <ol start="8">
                    <li>
                        <p>@lang('property.plc_pkoi')&nbsp;</p>
                    </li>
                </ol>
                <p>@lang('property.plc_nscon')&nbsp;</p>
                <p>@lang('property.plc_alac')</p>
                <p>&nbsp;</p>
                <ol start="9">
                    <li>
                        <p>@lang('property.plc_comt')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_nsuti')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_creg')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_trvos')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_prote')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_founir')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_eva')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_evalu')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_cib')&nbsp;;</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_preta')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_uti')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_adpr')</p>
                    </li>
                </ul>
                <p>&nbsp;</p>
                <ol start="10">
                    <li>
                        <p>@lang('property.plc_secu')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_secuinfo')&nbsp;@lang('property.plc_nseng')&nbsp;@lang('property.plc_nmaint')</p>
                <p>@lang('property.plc_dotr')</p>
                <p>@lang('property.plc_lsq')</p>
                <p>@lang('property.plc_nsnseng')&nbsp;@lang('property.plc_nsprendnd')</p>
                <p>&nbsp;</p>
                <ol start="11">
                    <li>
                        <p>@lang('property.plc_cdp')&nbsp;</p>
                    </li>
                </ol>
                <p>@lang('property.plc_nciform')&nbsp;</p>
                <p>@lang('property.plc_nea')&nbsp;@lang('property.plc_lskc')</p>
                <p>&nbsp;</p>
                <ol start="12">
                    <li>
                        <p>@lang('property.plc_divinfo')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_nsdivulg')</p>
                <p>@lang('property.plc_pmtpa')&nbsp;:</p>
                <p>@lang('property.plc_accd').&nbsp;@lang('property.plc_nstem')&nbsp;;&nbsp;@lang('property.plc_painfo')&nbsp;@lang('property.plc_utis')
                </p>
                <p>@lang('property.plc_frs')&nbsp;@lang('property.plc_exig').</p>
                <p>@lang('property.plc_bnfoi')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_sa')
                        </p>
                    </li>
                    <li>
                        <p>@lang('property.plc_appcond')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_dect')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_prote')</p>
                    </li>
                </ul>
                <p>@lang('property.plc_sipay')</p>
                <p>&nbsp;</p>
                <ol start="13">
                    <li>
                        <p>@lang('property.plc_mktg')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_nspov')&nbsp;@lang('property.plc_vspver').&nbsp;@lang('property.plc_vller')</p>
                <p>@lang('property.plc_nsdem')</p>
                <p>&nbsp;</p>
                <ol start="14">
                    <li>
                        <p>@lang('property.plc_vdrt')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_enfoc')&nbsp;:</p>
                <ul>
                    <li>
                        <p>@lang('property.plc_drt')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_drdem')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_drpmt')&nbsp;@lang('property.plc_vsdrt')&nbsp;@lang('property.plc_vlntr')&nbsp;@lang('property.plc_exidrt')
                        </p>
                    </li>
                    <li>
                        <p>@lang('property.plc_drtcori')&nbsp;@lang('property.plc_vsegl')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_drtopo')&nbsp;@lang('property.plc_vsdrt')
                        </p>
                    </li>
                    <li>
                        <p>@lang('property.plc_retr')&nbsp;@lang('property.plc_vsreti')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_retr')&nbsp;@lang('property.plc_vsreti')</p>
                    </li>
                    <li>
                        <p>@lang('property.plc_drtact')&nbsp;@lang('property.plc_sivs')&nbsp;contact@paymetrust.net.</p>
                    </li>
                </ul>
                <p>@lang('property.plc_sish')&nbsp;@lang('property.plc_nsconter')&nbsp;@lang('property.plc_lskq')</p>
                <p>&nbsp;</p>
                <ol start="15">
                    <li>
                        <p>@lang('property.plc_ckies')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_cmnbr')</p>
                <p>@lang('property.plc_ctnav')&nbsp;</p>
                <p>&nbsp;</p>
                <ol start="16">
                    <li>
                        <p>@lang('property.plc_mr')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_lsite')</p>
                <p>@lang('property.plc_sivpmt')&nbsp;<a
                        href="https://flutterwave.com/us/privacy-policy#contactus">@lang('property.contact')</a>
                    @lang('property.plc_uti')</p>
                <p>&nbsp;</p>
                <ol start="17">
                    <li>
                        <p>@lang('property.plc_trsd')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_ntrentr')&nbsp;@lang('property.plc_enftl')&nbsp;@lang('property.plc_dplu')</p>
                <p>&nbsp;</p>
                <ol start="18">
                    <li>
                        <p>@lang('property.plc_msntr')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_igty')&nbsp;@lang('property.plc_stb')&nbsp;@lang('property.plc_tmod')&nbsp;&nbsp;@lang('property.plc_sivctr')</p>
                <p>&nbsp;</p>
                <ol start="19">
                    <li>
                        <p>@lang('property.plc_info')</p>
                    </li>
                </ol>
                <p>@lang('property.plc_prbes')&nbsp;dcp@paymetrust.net.</p>
                <p>@lang('property.plc_ndels')</p>
                <p><br>@lang('property.contact')Nous contacter <a href="mailto:dcp@paymetrust.net">dcp@paymetrust.net</a>.</p> --}}
                <br>
                <h4>@lang('property.plc_conta')</h4>
                <p>@lang('property.plc_contades')<br> E-mail:<a href="mailto:contact@paymetrust.net" style="color:#007cf5 ">
                        contact@paymetrust.net</a> </p>
                <br>
                <h4>@lang('property.plc_mjr')</h4>
                <p>@lang('property.plc_mjrdesc')</p>


                <p>&nbsp;</p>
                <h4>@lang('property.plc_ctpol')</h4>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush
