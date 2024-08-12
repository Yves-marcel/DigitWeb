@extends('layouts.master')

@section('title', "MENTIONS LEGALES")

@section('content')

<div class="container pt-110">
    <div class="row">
        <div class="col-md-12 text-center py-5 bg-dark rounded mt-4">
            <h3 class="text-white">@lang('property.leg')</h3>
        </div>
        <div class="col-md-12 py-5">
            <ol>
            <li>
            <p>@lang('property.leg_dir')</p>
            </li>
            </ol>
            <p>@lang('property.leg_dir_pub')</p>
            <ol start="2">
            <li>
            <p>@lang('property.leg_edi')</p>
            </li>
            </ol>
            <p>@lang('property.leg_ce')&nbsp;@lang('property.leg_comp'),&nbsp;Cocody II-plateaux <a href="mailto:contact@paymetrust.net">contact@paymetrust.net</a>,&nbsp;<a href="http://www.paymetrust.net">www.paymetrust.net</a>.</p>
            <ol start="3">
            <li>
            <p>@lang('property.leg_heb')</p>
            </li>
            </ol>
            <p>@lang('property.leg_heb_gle')</p>
            <p><a href="https://paymetrust.net/terms/conditions-generales">@lang('property.leg_confi')</a></p>
            <p>&nbsp;</p>
            <p>@lang('property.leg_men')</p>
            <p>&nbsp;</p>
            <p><br></p>
            </div>
    </div>
</div>

@endsection

@push('scripts')
@endpush
