@extends('layouts.app')

@section('title', 'Alur Permohonan Persetujuan Komite Etik')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Layanan Kaji Etik Online</span>
                <span aria-hidden="true">/</span>
                <span>Alur Permohonan</span>
            </p>
            <h1 class="page-title">Alur Permohonan Persetujuan Komite Etik</h1>
            <p class="page-lead">
                Tahapan proses pengajuan kaji etik, mulai dari peneliti mengajukan permohonan
                hingga penerbitan Ethical Clearance oleh Komite Etik Penelitian.
            </p>
        </div>
    </section>

    <section class="flow-section">
        <div class="shell">
            <div class="flow-board">

                {{-- ===== KOLOM PENELITI ===== --}}
                <div class="flow-col flow-col--peneliti">
                    <h2 class="flow-col-title">Peneliti</h2>

                    <div class="flow-steps">
                        <div class="flow-step flow-step--oval" data-flow-step>Mulai</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step" data-flow-step>Draft Kelengkapan Dokumen</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step" data-flow-step>Mengisi Formulir Pengajuan</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step flow-step--diamond" data-flow-step>Ajukan Permohonan?</div>

                        <div class="flow-branches">
                            <span class="flow-branch flow-branch--yes">
                                Ya
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                lanjut ke KEP
                            </span>
                            <span class="flow-branch flow-branch--no">
                                Tidak
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M12 19V5M6 11l6-6 6 6" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                kembali perbaiki
                            </span>
                        </div>

                        <div class="flow-arrow-down" aria-hidden="true"></div>
                        <div class="flow-step" data-flow-step>Melakukan Perbaikan</div>
                        <p class="flow-note">Kembali ke tahap Draft Kelengkapan Dokumen</p>

                        <div class="flow-divider" aria-hidden="true"></div>

                        <div class="flow-step" data-flow-step>Menerima Ethical Clearance</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>
                        <div class="flow-step flow-step--oval flow-step--end" data-flow-step>Selesai</div>
                    </div>
                </div>

                {{-- ===== KOLOM KEP ===== --}}
                <div class="flow-col flow-col--kep">
                    <h2 class="flow-col-title">KEP</h2>

                    <div class="flow-steps">
                        <div class="flow-step" data-flow-step>Menerima Pengajuan</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step" data-flow-step>Memeriksa Kelengkapan Dokumen &amp; Verifikasi</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step flow-step--diamond" data-flow-step>Dokumen Lengkap?</div>

                        <div class="flow-branches">
                            <span class="flow-branch flow-branch--yes">
                                Ya
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M12 19V5M6 11l6-6 6 6" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                lanjut review
                            </span>
                            <span class="flow-branch flow-branch--no">
                                Tidak
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M17 8l-10 8M7 8l10 8" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                kembalikan ke peneliti
                            </span>
                        </div>

                        <div class="flow-arrow-down" aria-hidden="true"></div>
                        <div class="flow-step" data-flow-step>Melakukan Review</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step" data-flow-step>Menyusun Kesimpulan Hasil Review</div>
                        <div class="flow-arrow-down" aria-hidden="true"></div>

                        <div class="flow-step flow-step--diamond" data-flow-step>Keputusan Disetujui?</div>

                        <div class="flow-branches">
                            <span class="flow-branch flow-branch--yes">
                                Ya
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M12 19V5M6 11l6-6 6 6" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                terbitkan clearance
                            </span>
                            <span class="flow-branch flow-branch--no">
                                Tidak
                                <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                                    <path d="M17 8l-10 8M7 8l10 8" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                kembalikan ke peneliti
                            </span>
                        </div>

                        <div class="flow-arrow-down" aria-hidden="true"></div>
                        <div class="flow-step" data-flow-step>Menerbitkan Ethical Clearance</div>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection