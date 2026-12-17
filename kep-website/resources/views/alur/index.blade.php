
@extends('layouts.app')

@section('title', __('Alur Permohonan Persetujuan Komite Etik'))

@section('content')

    @php
        $localized = 'alur-permohonan-' . app()->getLocale() . '.png';
        $imageFile = file_exists(public_path('images/' . $localized))
            ? $localized
            : $flowImage;
    @endphp

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Layanan Kaji Etik') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Alur Permohonan') }}</span>
            </p>

            <h1 class="page-title">
                {{ __('Alur Permohonan Persetujuan Komite Etik') }}
            </h1>

            <p class="page-lead">
                {{ __('Tahapan proses pengajuan kaji etik, mulai dari peneliti mengajukan permohonan hingga penerbitan Ethical Clearance oleh Komite Etik Penelitian.') }}
            </p>
        </div>
    </section>

    <div class="flow-row">

        {{-- KIRI: Gambar Alur --}}
        <div class="flow-col-image">
            <img
                src="{{ asset('images/' . $imageFile) }}"
                alt="{{ __('Alur Permohonan KEP PNJ') }}"
                class="flow-image"
            >
        </div>

        {{-- KANAN: Kartu Dokumen --}}
        <div class="flow-col-cards">

            {{-- Kartu 1 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">
                    {{ __('⦿ / RINGKASAN PROTOKOL PENELITIAN') }}
                </span>

                <h2 class="flow-card-title">
                    {{ __('RINGKASAN PROTOKOL PENELITIAN') }}
                </h2>

                <p class="flow-card-desc">
                    {{ __('Unduh dokumen RINGKASAN PROTOKOL PENELITIAN, kemudian isi sesuai kebutuhan pengajuan pemeriksaan etik.') }}
                </p>

                <a
                    href="{{ asset('storage/documents/Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx') }}"
                    download
                    class="flow-card-btn flow-btn-primary"
                >
                    {{ __('Lihat Dokumen') }} ⬇
                </a>
            </div>

            {{-- Kartu 2 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">
                    {{ __('⦿ / Lembar Penjelasan kepada Calon Partisipan Penelitian') }}
                </span>

                <h2 class="flow-card-title">
                    {{ __('Formulir Lembar Penjelasan') }}
                </h2>

                <p class="flow-card-desc">
                    {{ __('Lihat dan unduh dokumen Formulir Lembar Penjelasan kepada Calon Partisipan Penelitian untuk kelengkapan berkas pengajuan etik.') }}
                </p>

                <a
                    href="{{ asset('storage/documents/LEMBAR PENJELASAN KEPADA CALON PARTISIPAN.docx') }}"
                    download
                    class="flow-card-btn flow-btn-primary"
                >
                    {{ __('Lihat Dokumen') }} ⬇
                </a>
            </div>

            {{-- Kartu 3 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">
                    {{ __('⦿ / Lampiran 1.') }}
                </span>

                <h2 class="flow-card-title">
                    {{ __('RINGKASAN PROTOKOL PENELITIAN') }}
                </h2>

                <a
                    href="{{ asset('storage/documents/Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx') }}"
                    download
                    class="flow-card-btn flow-btn-primary"
                >
                    {{ __('Lihat Dokumen') }} ⬇
                </a>
            </div>

        </div>
    </div>

    <section class="flow-section">
        <div class="shell">

            {{-- Deskripsi --}}
            <div class="flow-description">
                <p>
                    {{ __('Komite Etik Penelitian (KEP) Politeknik Negeri Jakarta (PNJ) adalah unit yang menangani pengajuan dan persetujuan etik (ethical approval) untuk kegiatan penelitian di lingkungan PNJ.') }}
                </p>
            </div>

            {{-- Kartu Akses Layanan --}}
            <div class="flow-cards-grid">

                {{-- Kartu 1: Simlitmas --}}
                <div class="flow-card flow-card-light">
                    <span class="flow-card-eyebrow">
                        {{ __('01 / Akses Simlitmas') }}
                    </span>

                    <h2 class="flow-card-title">
                        {{ __('Simlitmas') }}
                    </h2>

                    <p class="flow-card-desc">
                        {{ __('Jika sudah memiliki akses, silakan buka di Simlitmas.') }}
                    </p>

                    <a
                        href="https://simlitmas.pnj.ac.id/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flow-card-btn flow-btn-primary"
                    >
                        {{ __('Buka Simlitmas') }} ↗
                    </a>
                </div>

                {{-- Kartu 2: Formulir Etik --}}
                <div class="flow-card flow-card-dark">
                    <span class="flow-card-eyebrow">
                        {{ __('02 / FORMULIR Eksternal') }}
                    </span>

                    <h2 class="flow-card-title">
                        {{ __(' Formulir Etik') }}
                    </h2>

                    <p class="flow-card-desc">
                        {{ __('Lengkapi Formulir Etik melalui tautan Google Forms.') }}
                    </p>

                    <a
                        href="https://docs.google.com/forms/d/1dIzxlMrI57FggICxh5SWhAtYc4gjW6YmSOShWzZJKNI/edit"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flow-card-btn flow-btn-secondary"
                    >
                        {{ __('Isi Formulir') }} ↗
                    </a>
                </div>

                {{-- Kartu: Instrumen Kuesioner --}}
<div class="flow-card flow-card-dark flow-card-survey">
    <span class="flow-card-eyebrow">
        {{ __('03 / Instrumen Kuesioner') }}
    </span>

    <h2 class="flow-card-title">
        {{ __('Survei Penelitian') }}
    </h2>

    <p class="flow-card-desc">
        {{ __('Lengkapi formulir instrumen penelitian melalui Google Forms menggunakan WiFi PNJ.') }}
    </p>

    <a
        href="https://docs.google.com/forms/d/e/1FAIpQLSc0tdZHqGIp82Ee1UO64fbyXLeu8_B1xJ-3-E_NoPfzQyY0Zg/viewform?pli=1"
        target="_blank"
        rel="noopener noreferrer"
        class="flow-card-btn flow-btn-secondary"
    >
        {{ __('Isi Formulir') }} ↗
    </a>
</div>
                </div>

            </div>
        </div>
    </section>

@endsection
