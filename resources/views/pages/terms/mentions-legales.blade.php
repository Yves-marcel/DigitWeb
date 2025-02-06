@extends('layouts.master')

@section('title', 'MENTIONS LEGALES')

@section('content')

    <div class="container pt-110">
        <div class="row">
            <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
                <h3 class="text-white">@lang('property.leg')</h3>
            </div>
            <div class="col-md-12 py-5">
                <h4>@lang('property.mleg')</h4><br>
                <ul style=" list-style-type: none;">
                    <li>
                        <h4>@lang('property.leg_dir')</h4>
                    </li>
                </ul>
                <p>@lang('property.leg_dir_pub')</p>
                <ul start="2">
                    <li style=" list-style-type: none;">
                        <h4>@lang('property.leg_edi')</h4>
                    </li>
                </ul>
                <p>@lang('property.leg_ce')&nbsp;<b>@lang('property.leg_pmtsas')</b>,&nbsp;@lang('property.leg_inscrit') <br>
                    &nbsp;<b>@lang('property.leg_num')</b>, &nbsp;@lang('property.leg_avec')
                    &nbsp;<b>@lang('property.leg_num_comp')</b>.<br>
                    @lang('property.leg_siege')<br>
                    @lang('property.leg_toute_quest')
                    <b><a href="{{ config('app.email_contact_link') }}">{{ config('app.contact_email_text') }}</a></b>&nbsp;
                    @lang('property.leg_vst')
                    <a href="{{ config('app.pmt_web_site_link') }}" style="color: #007cf5;">
                        {{ config('app.pmt_web_site_link_text') }}</a>.
                </p>
                <ul start="3">
                    <li style=" list-style-type: none;">
                        <h4>@lang('property.leg_heb')</h4>
                    </li>
                </ul>
                <p>@lang('property.leg_heb_gle') &nbsp; <b>@lang('property.leg_gle')</b>, @lang('property.leg_sti') &nbsp; <b>@lang('property.leg_rue')</b>,
                    &nbsp;@lang('property.leg_via') <b>@lang('property.leg_cld')</b></p>
                <p><a href="{{ config('app.condition_generale_link') }}">@lang('property.leg_confi')</a>
                </p>
                <p>&nbsp;</p>
                <p>@lang('property.leg_men')</p>
                <p>&nbsp;</p>
                <p><br></p><br>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
@endpush
