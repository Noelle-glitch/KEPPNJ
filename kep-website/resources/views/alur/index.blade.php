@extends('layouts.app')

@section('title', __('Alur Permohonan Persetujuan Komite Etik'))

@section('content')

    @php
        // Cari gambar sesuai bahasa aktif (alur-permohonan-en.png / alur-permohonan-id.png).
        // Kalau belum ada, pakai gambar bawaan dari controller.
        $localized = 'alur-permohonan-' . app()->getLocale() . '.png';
        $imageFile = file_exists(public_path('images/' . $localized)) ? $localized : $flowImage;
    @endphp

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Layanan Kaji Etik Online') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Alur Permohonan') }}</span>
            </p>
            <h1 class="page-title">{{ __('Alur Permohonan Persetujuan Komite Etik') }}</h1>
            <p class="page-lead">
                {{ __('Tahapan proses pengajuan kaji etik, mulai dari peneliti mengajukan permohonan hingga penerbitan Ethical Clearance oleh Komite Etik Penelitian.') }}
            </p>
        </div>
    </section>

    <section class="org-section">
        <div class="shell">
            <div class="org-image-card" data-org-node>
                <img src="{{ asset('images/' . $imageFile) }}" alt="{{ __('Alur Permohonan Persetujuan Komite Etik') }}">
            </div>
        </div>
    </section>

@endsection