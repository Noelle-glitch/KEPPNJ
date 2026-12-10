
@extends('layouts.app')

@php

    $faqs = [
        [
            'q' => 'Apa itu Komite Etik Penelitian (KEP)?',
            'a' => 'KEP adalah unit independen di Politeknik Negeri Jakarta yang bertugas menilai kelayakan etik suatu penelitian sebelum dilaksanakan, guna melindungi hak, martabat, dan kesejahteraan subjek penelitian, baik manusia maupun hewan.',
        ],
        [
            'q' => 'Siapa saja yang wajib mengajukan kaji etik?',
            'a' => 'Seluruh peneliti (dosen, mahasiswa, maupun tenaga kependidikan) yang penelitiannya melibatkan manusia atau hewan sebagai subjek, termasuk penelitian skripsi, tesis, dan disertasi.',
        ],
        [
            'q' => 'Berapa lama proses kaji etik biasanya berlangsung?',
            'a' => 'Rata-rata proses memakan waktu sekitar 14 hari kerja sejak dokumen dinyatakan lengkap, tergantung kompleksitas penelitian dan kelengkapan berkas yang diajukan.',
        ],
        [
            'q' => 'Bagaimana cara mengajukan permohonan kaji etik?',
            'a' => 'Pengajuan dilakukan melalui Layanan Kaji Etik Online dengan melengkapi dokumen sesuai kategori penelitian (Kesehatan/KEPK, Hewan/KEH, atau Sosial Humaniora/KEPSH). Detail persyaratan bisa dilihat di halaman masing-masing kategori.',
        ],
        [
            'q' => 'Apakah ada biaya untuk pengajuan kaji etik?',
            'a' => 'Ya, biaya layanan kaji etik mengacu pada SK Rektor yang berlaku. Rincian tarif dan cara pembayaran dijelaskan di halaman masing-masing kategori kaji etik.',
        ],
        [
            'q' => 'Apa yang terjadi jika pengajuan ditolak atau perlu revisi?',
            'a' => 'Peneliti akan menerima catatan perbaikan dari Komite Etik dan dapat mengajukan kembali setelah melakukan revisi sesuai catatan tersebut.',
        ],
    ];
@endphp

@section('title', __('Tanya Jawab (Q&A)'))

@section('content')

    {{-- PAGE HEADER --}}
    <section class="page-header">
        <div class="shell">

            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">
                    {{ __('Beranda') }}
                </a>

                <span aria-hidden="true">/</span>

                <span>{{ __('Tentang KEP') }}</span>

                <span aria-hidden="true">/</span>

                <span>{{ __('Q & A') }}</span>
            </p>

            <h1 class="page-title">
                {{ __('Tanya Jawab') }}
            </h1>

            <p class="page-lead">
                {{ __('Pertanyaan yang paling sering diajukan seputar Komite Etik Penelitian dan proses kaji etik.') }}
            </p>

        </div>
    </section>


    {{-- FAQ ACCORDION --}}
    <section class="doc-section">
        <div class="shell doc-narrow">

            <div class="faq-list">

                @foreach ($faqs as $faq)

                    <div class="faq-item" data-faq-item>

                        {{-- QUESTION --}}
                        <button
                            type="button"
                            class="faq-question"
                            data-faq-toggle
                            aria-expanded="false"
                        >
                            {{ __($faq['q']) }}

                            <svg
                                class="faq-icon"
                                viewBox="0 0 24 24"
                                width="18"
                                height="18"
                                aria-hidden="true"
                            >
                                <path
                                    d="M6 9l6 6 6-6"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </button>

                        {{-- ANSWER --}}
                        <div class="faq-answer" data-faq-answer>
                            <p>{{ __($faq['a']) }}</p>
                        </div>

                    </div>

                @endforeach

            </div>


            {{-- FAQ CALL TO ACTION --}}
            <div class="faq-cta faq-cta--slim">

                <p>
                    {{ __('Belum menemukan jawabannya?') }}
                </p>

                <button
                    type="button"
                    class="faq-cta-link"
                    data-open-chat
                >
                    {{ __('Tanya Asisten KEP') }}

                    <svg
                        viewBox="0 0 24 24"
                        width="16"
                        height="16"
                        aria-hidden="true"
                    >
                        <path
                            d="M5 12h14M13 6l6 6-6 6"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </button>

            </div>

        </div>
    </section>

@endsection
