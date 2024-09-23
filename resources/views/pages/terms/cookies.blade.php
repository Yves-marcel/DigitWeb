@extends('layouts.master')

@section('title', "Cookies")

@section('content')

<div class="container pt-110">
    <div class="row">
        <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
            <h3 class="text-white">
                @lang('property.poli_ok')
                </h3>
        </div>
        <div class="col-md-12 py-5">
            <p>@lang('property.pmt_ns_tr') «&nbsp;Site&nbsp;») @lang('property.pour_aide')pour aider à personnaliser le Site et à améliorer votre expérience.</p>
            <p>@lang('property.reserv_droi')&nbsp;@lang('property.ns_info_ts') «&nbsp;@lang('property.dern_jr')&nbsp;» @lang('property.ct_pol')&nbsp;@lang('property.ts_chan')</p>
            <p>@lang('property.ns_encourag') &nbsp;@lang('property.util_conti')</p>
            <p><br></p>
            <ol>
            <li>
            <p>@lang('property.def_cok')</p>
            </li>
            </ol>
            <p>@lang('property.cook_chaine')&nbsp;</p>
            <p><br></p>
            <ol start="2">
            <li>
            <p>@lang('property.tp_ck')</p>
            </li>
            </ol>
            <p>@lang('property.tp_suv')</p>
            <ul>
            <li>
            <p>@lang('property.cki_pub')&nbsp;: @lang('property.cook_pub_pl')</p>
            </li>
            <li>
            <p>@lang('property.anlise')&nbsp;: @lang('property.cki_suv')</p>
            </li>
            <li>
            <p>@lang('property.ns-cokci')&nbsp;: @lang('property.cki_inter')</p>
            </li>
            <li>
            <p>@lang('property.cki_persona')&nbsp;: @lang('property.cki_reco_vi')</p>
            </li>
            <li>
            <p>@lang('property.cki_sery')&nbsp;: @lang('property.cki_iden')</p>
            </li>
            <li>
            <p>@lang('property.cki_de')&nbsp;@lang('property.gest_c')&nbsp;: @lang('property.cki_ges_st')</p>
            </li>
            </ul>
            <p>@lang('property.kico')&nbsp;@lang('property.trs')&nbsp;: @lang('property.cki_ui')</p>
            <p><br></p>
            <ol start="3">
            <li>
            <p>@lang('property.uti_coki')</p>
            </li>
            </ol>
            <p>@lang('property.expl_cki')</p>
            <p>@lang('property.cki_ofr')</p>
            <p><br></p>
            <ol start="4">
            <li>
            <p>@lang('property.crtlcki')&nbsp; &nbsp; &nbsp;</p>
            </li>
            </ol>
            <p>@lang('property.nav_co')&nbsp;@lang('property.cep_ckiv')&nbsp;@lang('property.vei_svt')</p>
            <p><br></p>
            <ol start="5">
            <li>
            <p>@lang('property.otr_sv')</p>
            </li>
            </ol>
            <p>@lang('property.pls_ens')</p>
            <p>&nbsp;@lang('property.cki_bali')</p>
            <p><br></p>
            <ol start="6">
            <li>
            <p>@lang('property.pol_confi')</p>
            </li>
            </ol>
            <p>@lang('property.plus_info_f')&nbsp;@lang('property.con_po')&nbsp; @lang('property.ct_pol')&nbsp;@lang('property.po_util')</p>
            <p><br></p>
            <ol start="7">
            <li>
            <p>@lang('property.cki_cal')</p>
            </li>
            </ol>
            <p>@lang('property.cki_ttes_acss')&nbsp;<a href="mailto:dcp@paymetrust.net">dcp@paymetrust.net</a>.</p>
            <p>@lang('property.cki_pouvo')</p>
            <p><br><br><br></p>
            <p>@lang('property.cki_ms_jr')</p>
            <p><br></p>
            <p><br></p>
            <p><br></p>
            </div>
    </div>
</div>

@endsection

@push('scripts')
@endpush
