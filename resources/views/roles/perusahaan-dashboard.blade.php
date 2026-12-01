@extends('partials.layout')

@section('title', 'Dashboard Perusahaan')
@section('header_title', 'Dashboard Perusahaan')

@section('content')
    <div class="page-header">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('perusahaan.dashboard') }}">HRIS</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dashboard Perusahaan</li>
            </ol>
        </nav>
    </div>

    <div class="page-card">
        <h2 class="page-title h5 mb-2">Selamat datang, {{ auth()->user()->name }}</h2>
        <p class="text-muted mb-0">
            Anda login dengan hak akses <strong>{{ auth()->user()->roleLabel() }}</strong>.
        </p>
    </div>
@endsection
