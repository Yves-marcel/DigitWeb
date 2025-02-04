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
                <p>@lang('property.plc_remer') <a href="{{ config('app.email_contact_link') }}" style="color:#007cf5 ">
                        {{ config('app.contact_email_text') }}</a>
                    @lang('property.plc_rem_ou') <a href="www.paymetrust.net"
                        style="color: #007cf5">{{ config('app.pmt_web_site_link') }}</a>
                </p>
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
                <br>
                <h4>@lang('property.plc_conta')</h4>
                <p>@lang('property.plc_contades')<br> E-mail: <a href="{{ config('app.email_contact_link') }}" style="color:#007cf5 ">
                        {{ config('app.contact_email_text') }}</a> </p>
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
