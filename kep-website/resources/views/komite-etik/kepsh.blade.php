@extends('layouts.app')

@section('title', 'Komite Etik Penelitian Sosial Humaniora (KEPSH)')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Komite Etik') }}</span>
                <span aria-hidden="true">/</span>
                <span>KEPSH</span>
            </p>
            <h1 class="page-title">{{ __('Komite Etik Penelitian Sosial Humaniora (KEPSH)') }}</h1>
            <p class="page-lead">
                {{ __('Kaji etik bagi penelitian sosial humaniora yang melibatkan manusia sebagai subjek') }}
                {{ __('penelitian di lingkungan Politeknik Negeri Jakarta.') }}
            </p>
        </div>
    </section>

    {{-- ===== PENGANTAR ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <div class="doc-prose">
                <p>
                   {{ __('Penelitian di bidang ilmu sosial dan humaniora dalam pelaksanaannya seringkali') }}
                    {{ __('menimbulkan berbagai masalah etika. Etika penelitian dimaknai sebagai pengertian') }}
                    {{ __('yang mencakup dimensi-dimensi etika, hukum, sosial, dan budaya dalam setiap') }}
                    {{ __('kegiatan ilmiah yang melibatkan manusia sebagai subjek.') }}
                </p>
                <p>
                    {{ __('Sebagai institusi pendidikan vokasi yang terus mengembangkan budaya riset,') }}
                    {{ __('Politeknik Negeri Jakarta (PNJ) memiliki komitmen untuk memastikan setiap') }}
                    {{ __('penelitian yang melibatkan manusia dilakukan dengan akurasi, validitas, dan') }}
                    {{ __('standar etik yang terjaga, sekaligus mendapat pengakuan sejawat sebidang ilmu') }}
                    {{ __('<em>peer review</em>) dalam bentuk kemudahan publikasi ilmiah di tingkat') }}
                    {{ __('nasional maupun internasional.') }}
                </p>
                <p>
                   {{ __('Komite Etik Penelitian Sosial Humaniora (KEPSH) dibentuk sebagai bagian dari') }}
                    {{ __('Komite Etik Penelitian PNJ, bertugas melakukan kaji etik dan memberikan') }}
                    {{ __('persetujuan etik (<em>ethical clearance</em>) terhadap penelitian sosial') }}
                    {{ __('humaniora yang melibatkan manusia sebagai subjek, guna menjamin perlindungan') }}
                    {{ __('hak, martabat, dan kesejahteraan partisipan.') }}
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
                {{ __('Pengajuan kaji etik dapat dilakukan sebelum penelitian dimulai dan diajukan melalui Layanan Kaji Etik Online.') }}
            </p>

            <div class="doc-card">
                <h3 class="doc-card-title">{{ __('Dokumen dalam bentuk PDF') }}</h3>
                <ol class="doc-checklist">
                    <li>{{ __('Surat permohonan dari Ketua Departemen/Pusat/Institusi yang ditujukan kepada Kepala Komite Etik Penelitian PNJ') }}</li>
                    <li>{{ __('Proposal penelitian, bagi penelitian skripsi/tesis/disertasi telah disetujui oleh komisi pembimbing') }}</li>
                    <li>{{ __('Formulir protokol penelitian') }}</li>
                    <li>{{ __('Biodata semua peneliti') }}</li>
                    <li>{{ __('Daftar tim peneliti beserta keahliannya') }}</li>
                    <li>{{ __('Informed consent (Formulir persetujuan)') }}</li>
                    <li>{{ __('Naskah penjelasan sebelum persetujuan dari subjek penelitian') }}</li>
                    <li>{{ __('Kuesioner/Pedoman wawancara') }}</li>
                </ol>
            </div>

            <div class="doc-download">
                <span>{{ __('Formulir Pengajuan Etik') }}</span>
                <p>{{ __('Untuk melengkapi persyaratan di atas, berikut ini dilampirkan template Formulir dokumen pengajuan etik KEPSH.') }}</p>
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
            <p class="doc-eyebrow">Ketentuan</p>
            <h2 class="doc-heading">{{ __('Biaya Pengajuan Etik') }}</h2>

            <div class="doc-prose">
                <p>
                   {{ __('Berdasarkan [nomor SK Direktur/Rektor] tentang Penetapan Tarif Layanan Kaji Etik') }}
                    {{ __('Penelitian pada Komite Etik Penelitian, Politeknik Negeri Jakarta') }}
                    (<a href="#" target="_blank" rel="noopener">{{ __('dokumen salinan') }}</a>).
                </p>
                <p>
                    {{ __('Pembayaran tarif layanan kaji etik penelitian dilakukan melalui transfer ke') }}
                    {{ __('Bank [nama bank] cabang [cabang], rekening a.n. [nama rekening] q.q. KERJASAMA PNJ.') }}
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
                <p><strong>{{ __('Komite Etik Penelitian Sosial Humaniora (KEPSH)') }}</strong>,PNJ Depok</p>
                <ul class="doc-contact-list">
                    <li>
                        <span>{{ __('WA Bisnis') }}</span>
                        <a href="https://wa.me/(021) 7270036" target="_blank" rel="noopener">+(021) 7270036</a>
                    </li>
                    <li>
                        <span>Email</span>
                        <a href="mailto:kepsh@pnj.ac.id">kepsh@pnj.ac.id</a>
                    </li>
                </ul>
            </div>
        </div>
    </section>

@endsection