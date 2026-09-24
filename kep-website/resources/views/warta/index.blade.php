@extends('layouts.app')

@section('title', 'Berita dan Informasi')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Berita dan Informasi</span>
            </p>
            <h1 class="page-title">Berita dan Informasi</h1>
            <p class="page-lead">
                Arsip warta berkala Komite Etik Penelitian, diterbitkan setiap tiga bulan.
            </p>
        </div>
    </section>

    {{-- ===== DAFTAR EDISI WARTA ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            @if (count($editions) > 0)
                <ul class="news-list">
                    @foreach ($editions as $edition)
                        <li class="news-item">
                            <span class="news-icon">
                                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                                    <rect x="4" y="3" width="16" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <div class="news-body">
                                <h3 class="news-title">Warta PNJ</h3>
                                <p class="news-meta">Edisi {{ $edition['period'] }}</p>
                            </div>
                            <button type="button" class="news-link" data-flipbook-open="{{ $edition['flipbook'] }}">
    Baca
    <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true">
        <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
              stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</button>
                                Baca
                                <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true">
                                    <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="doc-card" style="text-align:center; color: var(--tinta-lembut);">
                    Belum ada edisi warta yang ditambahkan.
                </div>
            @endif
        </div>
    </section>

    {{-- ===== LINK TERKAIT ===== --}}
    @if (count($relatedLinks) > 0)
        <section class="doc-section doc-section--tint">
            <div class="shell doc-narrow">
                <p class="doc-eyebrow">Rujukan</p>
                <h2 class="doc-heading">Link Terkait</h2>

                <ul class="related-list">
                    @foreach ($relatedLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" target="_blank" rel="noopener">
                                {{ $link['title'] }}
                                <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true">
                                    <path d="M7 17L17 7M9 7h8v8" fill="none" stroke="currentColor"
                                          stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- ===== LANGGANAN ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">
            <div class="subscribe-card">
                <div>
                    <h2 class="subscribe-title">Langganan Warta</h2>
                    <p class="subscribe-desc">Bergabunglah dengan mailing kami untuk tetap up to date dan mendapatkan pemberitahuan warta terbaru.</p>
                </div>
                <form class="subscribe-form" action="#" method="post">
                    <input type="email" name="email" placeholder="Alamat email Anda" required>
                    <button type="submit">Berlangganan</button>
                </form>
            </div>
        </div>
    </section>

@endsection