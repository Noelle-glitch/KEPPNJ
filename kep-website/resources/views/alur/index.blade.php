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
                <span>{{ __('Layanan Kaji Etik') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Alur Permohonan') }}</span>
            </p>
            <h1 class="page-title">{{ __('Alur Permohonan Persetujuan Komite Etik') }}</h1>
            <p class="page-lead">
                {{ __('Tahapan proses pengajuan kaji etik, mulai dari peneliti mengajukan permohonan hingga penerbitan Ethical Clearance oleh Komite Etik Penelitian.') }}
            </p>
        </div>
    </section>

    <div class="flow-row">

        {{-- KIRI: Gambar Alur --}}
        <div class="flow-col-image">
            <img src="{{ asset('images/' . $imageFile) }}" alt="Alur Permohonan KEP PNJ" class="flow-image">
        </div>

        {{-- KANAN: 3 Kartu Lampiran --}}
        <div class="flow-col-cards">

            {{-- Kartu 1 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">⦿ / RINGKASAN PROTOKOL PENELITIAN</span>
                <h2 class="flow-card-title">RINGKASAN PROTOKOL PENELITIAN</h2>
                <p class="flow-card-desc">
                    Unduh dokumen RINGKASAN PROTOKOL PENELITIAN, kemudian isi sesuai kebutuhan pengajuan pemeriksaan etik.
                </p>
                <a href="{{ asset('public/documents/LEMBAR PERSETUJUAN PARTISIPAN.docx') }}" download
                    class="flow-card-btn flow-btn-primary">
                    View Document ⬇
                </a>
            </div>

            {{-- Kartu 2 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">⦿ / Lembar Penjelasan kepada Calon Partisipan Penelitian</span>
                <h2 class="flow-card-title">Formulir Lembar Penjelasan</h2>
                <p class="flow-card-desc">
                    Lihat dan unduh dokumen Formulir Lembar Penjelasan kepada Calon Partisipan Penelitian untuk kelengkapan
                    berkas pengajuan etik.
                </p>
                <a href="{{ asset('public/documents/LEMBAR PENJELASAN KEPADA CALON PARTISIPAN.docx') }}" download
                    class="flow-card-btn flow-btn-primary">
                    View Document ⬇
                </a>
            </div>

            {{-- Kartu 3 --}}
            <div class="flow-card flow-card-light">
                <span class="flow-card-eyebrow">⦿ / Lampiran 1.</span>
                <h2 class="flow-card-title">RINGKASAN PROTOKOL PENELITIAN</h2>
                <a href="{{ asset('public/documents/Lampiran 1. RINGKASAN PROTOKOL PENELITIAN.docx') }}" download
                    class="flow-card-btn flow-btn-primary">
                    View Document ⬇
                </a>
            </div>

        </div>

    </div>



    <section class="flow-section">
        <div class="shell">

            {{-- Deskripsi Sementara --}}
            <div class="flow-description">
                <p>
                    {{ __('Komite Etik Penelitian (KEP) Politeknik Negeri Jakarta (PNJ) adalah unit yang menangani pengajuan dan persetujuan etik (ethical approval) untuk kegiatan penelitian di lingkungan PNJ') }}
                </p>
            </div>


            {{-- 2 Kartu Besar (Style & Teks mengikuti foto ke-2, warna tetap original) --}}
            <div class="flow-cards-grid">

                {{-- Kartu 1: Putih / Terang dengan tombol biru muda --}}
                <div class="flow-card flow-card-light">
                    <span class="flow-card-eyebrow">01 / Akses Simlitmas</span>
                    <h2 class="flow-card-title">Simlitmas</h2>
                    <p class="flow-card-desc">
                        Jika sudah memiliki akses, silakan buka di Simlitmas.
                    </p>
                    <a href="https://simlitmas.pnj.ac.id/" class="flow-card-btn flow-btn-primary">
                        Buka Simlitmas ↗
                    </a>
                </div>

                {{-- Kartu 2: Biru Tua (#2c3e7a) dengan tombol putih --}}
                <div class="flow-card flow-card-dark">
                    <span class="flow-card-eyebrow">02 / FORMULIR Eksternal</span>
                    <h2 class="flow-card-title">Formulir Etik</h2>
                    <p class="flow-card-desc">
                        Lengkapi Formulir Etik melalui tautan Google Forms.
                    </p>
                    <a href="https://docs.google.com/forms/d/1dIzxlMrI57FggICxh5SWhAtYc4gjW6YmSOShWzZJKNI/edit"
                        class="flow-card-btn flow-btn-secondary">
                        Isi formulir ↗
                    </a>
                </div>

            </div>
        </div>
    </section>

@endsection