@extends('layouts.main')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Overview Profiling Unit Entry</h1>
    @include('dashboard.profiling.form_filter')
    @include('dashboard.profiling.data')

@endsection