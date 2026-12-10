@extends('layouts.app')

@section('title', 'Sertifikat Tim KEP')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Tentang KEP') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Sertifikat Tim KEP') }}</span>
            </p>
            <h1 class="page-title">{{ __('Sertifikat Tim KEP') }}</h1>
        </div>
    </section>

    <section class="cert-section">
        <div class="shell">

            @if (count($certificates) > 0)
                <ul class="cert-grid">
                    @foreach ($certificates as $file)
                        <li class="cert-card">
                            <img src="{{ asset('images/'.$file) }}" alt="Sertifikat Tim KEP">
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="cert-empty">
                    <p>Belum ada sertifikat yang ditambahkan.</p>
                </div>
            @endif

        </div>
    </section>

@endsection