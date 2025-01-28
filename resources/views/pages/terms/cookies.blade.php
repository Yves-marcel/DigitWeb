@extends('layouts.master')

@section('title', 'Cookies')

@section('content')

    <div class="container pt-110">
        <div class="row">
            <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
                <h3 class="text-white">
                    @lang('property.poli_ok')
                </h3>
            </div>
            <div class="col-md-12 py-5">
                <h4>@lang('property.poli_ck')</h4>
                <p>@lang('property.pmt_ns_tr1')<br><br>
                    @lang('property.pmt_ns_tr2')<br><br>
                    @lang('property.pmt_ns_tr3')
                </p>
                <p><br></p>
                <h4>@lang('property.def_cok')</h4>
                <p>@lang('property.cook_chaine')&nbsp;</p>
                <p><br></p>
                <h4>@lang('property.tp_ck')</h4>
                <p>@lang('property.tp_suv')</p>
                <ol>
                    <li>
                        <p><b>@lang('property.cki_pub')</b>&nbsp;: @lang('property.cook_pub_pl')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.anlise')</b>&nbsp;: @lang('property.cki_suv')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.ns-cokci')</b>&nbsp;: @lang('property.cki_inter')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.cki_persona')</b>&nbsp;: @lang('property.cki_reco_vi')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.cki_sery')</b>&nbsp;: @lang('property.cki_iden')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.gest_c')</b>&nbsp;: @lang('property.cki_ges_st')</p>
                    </li>
                    <li>
                        <p><b>@lang('property.kico')</b> : @lang('property.cki_ui')</p>
                    </li>
                </ol>
                <p><br></p>
                <h4>@lang('property.uti_coki')</h4>
                <p>@lang('property.cki_ofr')</p>
                <ul>
                    <li>
                        <p>@lang('property.cki_enre')</p>
                    </li>
                    <li>
                        <p>@lang('property.cki_eva')</p>
                    </li>
                    <li>
                        <p>@lang('property.cki_assur')</p>
                    </li>
                </ul>
                <p><br></p>
                <h4>@lang('property.crtlcki')</h4>
                <p>@lang('property.nav_co')</p>
                <p><br></p>
                <h4>@lang('property.otr_sv')</h4>
                <p>@lang('property.pls_ens')</p>
                <p><br></p>
                <h4>@lang('property.pol_confi')</h4>
                <p>@lang('property.plus_info_f')&nbsp;@lang('property.con_po')&nbsp; @lang('property.ct_pol')&nbsp;@lang('property.po_util')</p>
                <p><br></p>
                <h4>@lang('property.cki_cal')</h4>
                <p>@lang('property.cki_ttes_acss')&nbsp;<b><a href="{{ env('SUPPORT_EMAIL') }}">{{ env('SUPPORT_EMAIL_TEXT') }}</a></b>.
                </p>
                <p><br></p>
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
