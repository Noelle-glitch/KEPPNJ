@extends('layouts.app')

@section('title', 'Komite Etik Penelitian Sosial Humaniora (KEPSH)')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Komite Etik</span>
                <span aria-hidden="true">/</span>
                <span>KEPSH</span>
            </p>
            <h1 class="page-title">Komite Etik Penelitian Sosial Humaniora (KEPSH)</h1>
            <p class="page-lead">
                Kaji etik bagi penelitian sosial humaniora yang melibatkan manusia sebagai subjek
                penelitian di lingkungan Politeknik Negeri Jakarta.
            </p>
        </div>
    </section>

    {{-- ===== PENGANTAR ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <div class="doc-prose">
                <p>
                    Penelitian di bidang ilmu sosial dan humaniora dalam pelaksanaannya seringkali
                    menimbulkan berbagai masalah etika. Etika penelitian dimaknai sebagai pengertian
                    yang mencakup dimensi-dimensi etika, hukum, sosial, dan budaya dalam setiap
                    kegiatan ilmiah yang melibatkan manusia sebagai subjek.
                </p>
                <p>
                    Sebagai institusi pendidikan vokasi yang terus mengembangkan budaya riset,
                    Politeknik Negeri Jakarta (PNJ) memiliki komitmen untuk memastikan setiap
                    penelitian yang melibatkan manusia dilakukan dengan akurasi, validitas, dan
                    standar etik yang terjaga, sekaligus mendapat pengakuan sejawat sebidang ilmu
                    (<em>peer review</em>) dalam bentuk kemudahan publikasi ilmiah di tingkat
                    nasional maupun internasional.
                </p>
                <p>
                    Komite Etik Penelitian Sosial Humaniora (KEPSH) dibentuk sebagai bagian dari
                    Komite Etik Penelitian PNJ, bertugas melakukan kaji etik dan memberikan
                    persetujuan etik (<em>ethical clearance</em>) terhadap penelitian sosial
                    humaniora yang melibatkan manusia sebagai subjek, guna menjamin perlindungan
                    hak, martabat, dan kesejahteraan partisipan.
                </p>
            </div>
        </div>
    </section>

    {{-- ===== PERSYARATAN PENGAJUAN ===== --}}
    <section class="doc-section doc-section--tint">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">Panduan Pengajuan</p>
            <h2 class="doc-heading">Persyaratan Pengajuan</h2>
            <p class="doc-intro">
                Pengajuan kaji etik dapat dilakukan <strong>sebelum penelitian dimulai</strong>
                dan diajukan melalui <strong>Layanan Kaji Etik Online</strong>.
            </p>

            <div class="doc-card">
                <h3 class="doc-card-title">Dokumen dalam bentuk PDF</h3>
                <ol class="doc-checklist">
                    <li>Surat permohonan dari Ketua Departemen/Pusat/Institusi yang ditujukan kepada Kepala Komite Etik Penelitian PNJ</li>
                    <li>Proposal penelitian, bagi penelitian skripsi/tesis/disertasi telah disetujui oleh komisi pembimbing</li>
                    <li>Formulir protokol penelitian</li>
                    <li>Biodata semua peneliti</li>
                    <li>Daftar tim peneliti beserta keahliannya</li>
                    <li><em>Informed consent</em> (Formulir persetujuan)</li>
                    <li>Naskah penjelasan sebelum persetujuan dari subjek penelitian</li>
                    <li>Kuesioner/Pedoman wawancara</li>
                </ol>
            </div>

            <div class="doc-download">
                <span>Borang Pengajuan Etik</span>
                <p>Untuk melengkapi persyaratan di atas, berikut ini dilampirkan template borang dokumen pengajuan etik KEPSH.</p>
                <a class="doc-btn" href="#" target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                        <path d="M12 3v12m0 0l-4-4m4 4l4-4M4 19h16" fill="none" stroke="currentColor"
                              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Unduh Template
                </a>
            </div>
        </div>
    </section>

    {{-- ===== BIAYA PENGAJUAN ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">Ketentuan</p>
            <h2 class="doc-heading">Biaya Pengajuan Etik</h2>

            <div class="doc-prose">
                <p>
                    Berdasarkan [nomor SK Direktur/Rektor] tentang Penetapan Tarif Layanan Kaji Etik
                    Penelitian pada Komite Etik Penelitian, Politeknik Negeri Jakarta
                    (<a href="#" target="_blank" rel="noopener">dokumen salinan</a>).
                </p>
                <p>
                    Pembayaran tarif layanan kaji etik penelitian dilakukan melalui transfer ke
                    Bank [nama bank] cabang [cabang], rekening a.n. [nama rekening] q.q. KERJASAMA PNJ.
                </p>
                <p class="doc-highlight">
                    Pembayaran dilakukan setelah mendapatkan invoice pembayaran kaji etik.
                </p>
            </div>
        </div>
    </section>

    {{-- ===== INFORMASI LEBIH LANJUT ===== --}}
    <section class="doc-section doc-section--tint">
        <div class="shell doc-narrow">
            <p class="doc-eyebrow">Kontak</p>
            <h2 class="doc-heading">Informasi Lebih Lanjut</h2>

            <div class="doc-contact-card">
                <p><strong>Komite Etik Penelitian Sosial Humaniora (KEPSH)</strong>, Gedung [nama gedung] Lantai [nomor], Kampus PNJ Depok</p>
                <ul class="doc-contact-list">
                    <li>
                        <span>WA Bisnis</span>
                        <a href="https://wa.me/62xxxxxxxxxx" target="_blank" rel="noopener">+62 xxx-xxxx-xxxx</a>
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