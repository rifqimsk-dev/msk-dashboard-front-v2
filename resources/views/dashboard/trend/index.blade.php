@extends('layouts.main')

@section('content')
    <div class="max-w-full mx-auto">
        <!-- Title -->
        <h1 class="text-2xl font-bold text-slate-800 mb-6">
            Daily Unit Entry Trend Dashboard
        </h1>

        <!-- Grid -->
        <div class="grid grid-cols-12 gap-6">
            <!-- Line Chart -->
            <div class="col-span-12 lg:col-span-6 bg-white rounded-xl shadow p-5">
                <h2 class="font-bold text-slate-700 mb-4">
                    Trend Unit Entry Daily
                </h2>
                <div id="lineChart"></div>
            </div>

            <!-- Stat Cards -->
            <div class="col-span-12 lg:col-span-6 grid grid-cols-2 gap-4">
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-semibold text-slate-700">
                        Average Daily Unit Entry
                    </h2>
                    <h3 class="text-3xl font-bold text-slate-800">52</h3>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-semibold text-slate-700">Highest Day</h2>
                    <h3 class="text-3xl font-bold text-emerald-600">72 unit</h3>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-semibold text-slate-700">Lowest Day</h2>
                    <h3 class="text-3xl font-bold text-rose-500">31 unit</h3>
                </div>
                <div class="bg-white rounded-xl shadow p-4">
                    <h2 class="font-semibold text-slate-700">
                        Achievement vs Target
                    </h2>
                    <h3 class="text-3xl font-bold text-blue-600">88%</h3>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="col-span-12 lg:col-span-6 bg-white rounded-xl shadow p-5">
                <h2 class="font-semibold text-slate-700 mb-4">
                    Perbandingan Unit Entry Harian
                </h2>
                <div id="barChart"></div>
            </div>

            <!-- Pie Chart -->
            <div class="col-span-12 lg:col-span-3 bg-white rounded-xl shadow p-5">
                <h2 class="font-semibold text-slate-700 mb-4">
                    Proporsi Unit Entry
                </h2>
                <div id="pieChart"></div>
            </div>

            <!-- Heatmap -->
            <div class="col-span-12 lg:col-span-3 bg-white rounded-xl shadow p-5">
                <h2 class="font-semibold text-slate-700 mb-4">Heatmap Unit</h2>
                <div id="heatmapChart"></div>
            </div>
        </div>
    </div>

    @include('dashboard.trend.script')

@endsection