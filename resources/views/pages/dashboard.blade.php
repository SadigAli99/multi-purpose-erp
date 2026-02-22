@extends('layouts.master')

@section('page-title', 'İdarə paneli')

@section('content')
    <!-- Page header -->
    <section class="page-header">
        <h1>İdarə paneli</h1>
    </section>

    <!-- Page content -->
    <section class="page-content">
        <!-- STATS CARDS -->
        <div class="grid grid-4 gap-3 mb-3">

            <div class="card stat-card stat-primary">
                <h4>İstifadəçilər</h4>
                <p class="card-value">1,245</p>
            </div>

            <div class="card stat-card stat-success">
                <h4>Məhsullar</h4>
                <p class="card-value">320</p>
            </div>

            <div class="card stat-card stat-warning">
                <h4>Sifarişlər</h4>
                <p class="card-value">87</p>
            </div>

            <div class="card stat-card stat-danger">
                <h4>Gəlir</h4>
                <p class="card-value">₼12,430</p>
            </div>

        </div>

        <!-- CHARTS -->
        <div class="d-flex gap-3">

            <div class="card w-75 p-2">
                <h4>Aylıq statistika</h4>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>

            <div class="card w-25 p-2">
                <h4>Paylanma</h4>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>

        </div>
    </section>
@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('assets/js/charts.js') }}"></script>
@endpush
