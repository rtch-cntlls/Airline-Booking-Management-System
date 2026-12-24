@extends('layout.admin')

@section('title', 'Revenue Analytics — Skyline Airways')
@section('page_title', 'Overview Analytics')

@section('content')
<div class="d-flex flex-column gap-3">

    @include('admin.pages.dashboard.analytics.summary')

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            @include('admin.pages.dashboard.analytics.cabin-table')
        </div>
        <div class="col-12 col-xl-5">
            <div class="card bg-white border-0 rounded-3 h-100">   
                <div class="card-body p-3 p-md-4">
                    @include('admin.pages.dashboard.chart.cabin')
                </div>
            </div>
        </div>
    </div>

    <div class="card bg-white border-0 rounded-3">
        <div class="card-body p-1">
            @include('admin.pages.dashboard.chart.revenue')
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-5">
            <div class="card bg-white border-0 rounded-3 h-100">
                <div class="card-body p-1">
                    @include('admin.pages.dashboard.chart.route')
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-7">
            @include('admin.pages.dashboard.analytics.routes-table')
        </div>
    </div>

</div>
@endsection
