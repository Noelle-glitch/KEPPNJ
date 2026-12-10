@extends('layouts.app')

@section('title', 'Kode Etik Penelitian pada Survey Manusia')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Kode Etik Penelitian pada Survey Manusia') }}</span>
            </p>
            <h1 class="page-title">Kode Etik Penelitian pada Survey Manusia</h1>
            <p class="page-lead">
                Pedoman etik bagi peneliti yang melibatkan manusia sebagai subjek dalam
                kegiatan survei dan penelitian di lingkungan Politeknik Negeri Jakarta.
            </p>
        </div>
    </section>

    {{-- ===== PENGANTAR ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <div class="doc-prose">
                <p>
                    Tulis paragraf pengantar di sini — jelaskan mengapa etika penelitian penting
                    dalam kegiatan survei dan penelitian yang melibatkan manusia sebagai subjek,
                    serta kedudukan Komite Etik Penelitian dalam menjamin perlindungan hak, martabat,
                    dan kesejahteraan partisipan.
                </p>
                <p>
                    Tulis paragraf kedua di sini — konteks kelembagaan, dasar hukum/peraturan yang
                    melandasi (SK Rektor, Peraturan Majelis Wali Amanat, dsb.), dan cakupan bidang
                    yang tercakup dalam kaji etik sosial humaniora.
                </p>
            </div>
        </div>
    </section>

    {{-- ===== PERSYARATAN PENGAJUAN ===== --}}
    <section class="doc-section doc-section--tint">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">{{ __('Panduan Pengajuan') }}</p>
            <h2 class="doc-heading">{{ __('Persyaratan Pengajuan') }}</h2>
            <p class="doc-intro">
                {{ __('Pengajuan kaji etik dapat dilakukan sebelum penelitian dimulai') }}
                {{ __('dan diajukan melalui Layanan Kaji Etik Online') }}
            </p>

            <div class="doc-card">
                <h3 class="doc-card-title">{{ __('Dokumen dalam bentuk PDF') }}</h3>
                <ol class="doc-checklist">
                    <li>{{ __('Surat permohonan dari Ketua Departemen/Pusat/Institusi yang ditujukan kepada Kepala Komite Etik Penelitian PNJ') }}</li>
                    <li>{{ __('Proposal penelitian, bagi penelitian skripsi/tesis/disertasi telah disetujui oleh komisi pembimbing') }}</li>
                    <li>{{ __('Formulir protokol penelitian') }}</li>
                    <li>{{ __('Biodata semua peneliti') }}</li>
                    <li>{{ __('Daftar tim peneliti beserta keahliannya') }}</li>
                    <li><em>Informed consent</em> (Formulir persetujuan)</li>
                    <li>{{ __('Naskah penjelasan sebelum persetujuan dari subjek penelitian') }}</li>
                    <li>{{ __('Kuesioner/Pedoman wawancara') }}</li>
                </ol>
            </div>

            <div class="doc-download">
                <span>{{ __('Formulir Pengajuan Etik') }}</span>
                <p>{{ __('Untuk melengkapi persyaratan di atas, berikut ini dilampirkan template Formulir dokumen pengajuan etik.') }}</p>
                <a class="doc-btn" href="#" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                        <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 19h16" fill="none" stroke="currentColor"
                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    {{ __('Unduh Template') }}
                </a>
            </div>
        </div>
    </section>

    {{-- ===== BIAYA PENGAJUAN ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">{{ __('Ketentuan') }}</p>
            <h2 class="doc-heading">{{ __('Biaya Pengajuan Etik') }}</h2>

            <div class="doc-prose">
                <p>
                    {{ __('Berdasarkan [nomor SK/peraturan] tentang Penetapan Tarif Layanan Kaji Etik Penelitian') }}
                    {{ __('pada Komite Etik Penelitian, Politeknik Negeri Jakarta') }}
                    (<a href="#" target="_blank" rel="noopener">{{ __('dokumen salinan') }}</a>).
                </p>
                <p>
                    {{ __('Pembayaran tarif layanan kaji etik penelitian dilakukan melalui transfer ke Bank [nama bank]') }}
                    {{ __('cabang [cabang], rekening a.n. [nama rekening] q.q. KERJASAMA PNJ.') }}
                </p>
                <p class="doc-highlight">
                    {{ __('Pembayaran dilakukan setelah mendapatkan invoice pembayaran kaji etik.') }}
                </p>
            </div>
        </div>
    </section>

    {{-- ===== INFORMASI LEBIH LANJUT ===== --}}
    <section class="doc-section doc-section--tint">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">{{ __('Kontak') }}</p>
            <h2 class="doc-heading">{{ __('Informasi Lebih Lanjut') }}</h2>

            <div class="doc-contact-card">
                <p><strong>{{ __('Komite Etik Penelitian') }}</strong>,PNJ Depok</p>
                <ul class="doc-contact-list">
                    <li>
                        <span>{{ __('WA Bisnis') }}</span>
                        <a href="https://wa.me/(021) 7270036" target="_blank" rel="noopener">+(021) 7270036</a>
                    </li>
                    <li>
                        <span>{{ __('Email') }}</span>
                        <a href="mailto:kep@pnj.ac.id">kep@pnj.ac.id</a>
                    </li>
                </ul>
            </div>
        </div>
    </section>

@endsection