@extends('layouts.master')

@section('title', "Conditions générales d'utilisation")

@section('content')

    <div class="container pt-110">
        <div class="row">
            <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
                <h3 class="text-white">@lang('property.condi_gene_ut')</h3>
            </div>
            <div class="col-md-12">
                <p><br></p>
                <h4>@lang('property.condi_gene_tittre')</h4>
                <p><br></p>
                <p>@lang('property.condi_site_web')
                <p>@lang('property.conditio_appli')</p>
                <p>@lang('property.condi_pmt')</p>
                <p>@lang('property.condi_confiden')
                    («&nbsp;@lang('property.cnd_sup')&nbsp;»)</p>
                <p>@lang('property.cnd_eche')</p>
                <p><br></p>
                <h5>@lang('property.cnd_lect')</h5>
                <p><br></p>
                <ol>
                    <li>
                        <h5>@lang('property.res_age')</h5>
                    </li>
                </ol>
                <p>@lang('property.pour_serv')</p>
                <p><br></p>
                <ol start="2">
                    <li>
                        <h5>@lang('property.prop_int')</h5>
                    </li>
                </ol>
                <p>@lang('property.except_indi')&nbsp;</p>
                <p><br></p>
                <ol start="3">
                    <li>
                        <h5>@lang('property.lic_uti')</h5>
                    </li>
                </ol>
                <p>@lang('property.acc_uti')</p>
                <p>@lang('property.serv_prote')</p>
                <p>@lang('property.respe_dispo')</p>
                <p>@lang('property.cnd_com')</p>
                <p><br></p>
                <ol start="4">
                    <li>
                        <h5>@lang('property.qua_uti')</h5>
                    </li>
                </ol>
                <p>@lang('property.uti_serv')</p>
                <p><br></p>
                <ol start="5">
                    <li>
                        <h5>@lang('property.clo_pa')</h5>
                    </li>
                </ol>
                <p>@lang('property.pmt_assur')
                    «&nbsp;@lang('property.pmt_eta')&nbsp;» @lang('property.sans_garan')</p>
                <p>@lang('property.expli_uti_serv')</p>
                <p><br></p>
                <ol start="6">
                    <li>
                        <h5>@lang('property.close_lim')</h5>
                    </li>
                </ol>
                <p>@lang('property.acep_lim') &nbsp;@lang('property.pmt_restri')</p>
                <p>@lang('property.cnd_hypo')</p>
                <p><br></p>
                <ol start="7">
                    <li>
                        <h5>@lang('property.respo_indem')</h5>
                    </li>
                </ol>
                <p>@lang('property.par_pres')</p>
                <p><br></p>
                <ol start="8">
                    <li>
                        <h5>@lang('property.vltio_cnd')</h5>
                    </li>
                </ol>
                <p>@lang('property.sans_preju')</p>
                <p><br></p>
                <ol start="9">
                    <li>
                        <h5>@lang('property.cki')&nbsp;</h5>
                    </li>
                </ol>
                <p>@lang('property.cnd_sur_web')</p>
                <p>@lang('property.nav_cki')
                </p>
                <p><br></p>
                <ol start="10">
                    <li>
                        <h5>@lang('property.mach_pro')</h5>
                    </li>
                </ol>
                <p>@lang('property.reco_pmt')</p>
                <p>@lang('property.list_exo')</p>
                <p><br></p><br>
                <ol start="11">
                    <li>
                        <h5>@lang('property.marchand_prohi')</h5>
                    </li>
                </ol>
                <p>@lang('property.ma_titr')</p>
                <h5>@lang('property.ma_sou_titr1')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr1_li1')</li>
                    <li>@lang('property.ma_sou_titr1_li2')</li>
                    <li>@lang('property.ma_sou_titr1_li3')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr2')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr2_li1')</li>
                    <li>@lang('property.ma_sou_titr2_li2')</li>
                    <li>@lang('property.ma_sou_titr2_li3')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr3')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr3_li1')</li>
                    <li>@lang('property.ma_sou_titr3_li2')</li>
                    <li>@lang('property.ma_sou_titr3_li3')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr4')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr4_li1')</li>
                    <li>@lang('property.ma_sou_titr4_li2')</li>
                    <li>@lang('property.ma_sou_titr4_li3')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr5')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr5_li1')</li>
                    <li>@lang('property.ma_sou_titr5_li2')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr6')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr6_li1')</li>
                    <li>@lang('property.ma_sou_titr6_li2')</li>
                    <li>@lang('property.ma_sou_titr6_li3')</li><br>
                </ul>
                <h5>@lang('property.ma_sou_titr7')</h5>
                <ul>
                    <li>@lang('property.ma_sou_titr7_li1')</li>
                    <li>@lang('property.ma_sou_titr7_li2')</li><br>
                </ul>
                <p><br></p>
                <ol start="12">
                    <li>
                        <h5>@lang('property.mds_rest')</h5>
                    </li>
                </ol>
                <p>@lang('property.pmt_recon')</p>
                <p>@lang('property.lts_ca')</p>
                <p><br></p>
                <p><br></p>
                <ol start="13">
                    <li>
                        <h5>@lang('property.mds_sou_mds')</h5>
                    </li>
                </ol>
                <p>@lang('property.af_ser_pmt')&nbsp;@lang('property.cdtion')&nbsp; @lang('property.ett')
                    &nbsp;@lang('property.politi_confodem')&nbsp;</p>
                <p>@lang('property.ts_fond')&nbsp;@lang('property.condition_uti_pmt')</p>
                <p>@lang('property.vvcomp')&nbsp;<a href="http://www.paymetrust.net" style="color:#007cf5">www.paymetrust.net</a>
                    et&nbsp;<a href="mailto:contact@paymetrust.net" style="color:#007cf5">contact@paymetrust.net</a>.&nbsp;
                </p>
                <p><br></p>
                <ol start="14">
                    <li>
                        <h5>@lang('property.uti')</h5>
                    </li>
                </ol>
                <p>@lang('property.auto_pay')</p>

                <p><br></p>
                <ol start="15">
                    <li>
                        <h5>@lang('property.gene')</h5>
                    </li>
                </ol>
                <p>@lang('property.rev_cond')
                    &nbsp;<a href="http://www.paymetrust.net" style="color:#007cf5">www.paymetrust.net</a>
                    @lang('property.regira')</p>
                <p>@lang('property.dleca')</p>
                <p><br></p>
                <ol start="16">
                    <li>
                        <h5>@lang('property.droi_app')</h5>
                    </li>
                </ol>
                <p>@lang('property.cdt_inter').</p>
                <p>@lang('property.cdt_gene')</p>
                <p><br></p>
                <p><br></p>
                <p><br></p>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush
