@extends('layouts.app')

@section('title', __('Berita dan Informasi'))

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Berita dan Informasi') }}</span>
            </p>
            <h1 class="page-title">{{ __('Berita dan Informasi') }}</h1>
            <p class="page-lead">{{ __('Arsip warta berkala Komite Etik Penelitian, diterbitkan setiap tiga bulan.') }}</p>
        </div>
    </section>

    {{-- ===== SAMPUL WARTA (berdampingan) ===== --}}
    <section class="doc-section">
        <div class="shell">
            @if (count($editions) > 0)
                <ul class="warta-grid">
                    @foreach ($editions as $edition)
                        @php
                            // Cek apakah ada cover dari Filament (Storage) atau dari folder public/images
                            $coverUrl = null;
                            if (!empty($edition->cover_image)) {
                                $coverUrl = asset('storage/' . $edition->cover_image);
                            } elseif (!empty($edition['cover']) && file_exists(public_path('images/' . $edition['cover']))) {
                                $coverUrl = asset('images/' . $edition['cover']);
                            }

                            // Ambil data dari object Model News atau Array bawaan
                            $title = $edition->title ?? $edition['title'] ?? 'Warta PNJ';
                            $period = $edition->edition ?? $edition['period'] ?? '';
                            $year = $edition->year ?? \Illuminate\Support\Str::afterLast($period, ' ');
                            $flipbook = $edition->file_path ? asset('storage/' . $edition->file_path) : ($edition->external_link ?? $edition['flipbook'] ?? '#');
                        @endphp
                        <li class="warta-card">
                            <button type="button"
                                    class="warta-cover {{ $coverUrl ? '' : 'is-empty' }}"
                                    data-flipbook-open="{{ $flipbook }}"
                                    aria-label="{{ __('Baca') }} {{ $title }} {{ __($period) }}">

                                @if ($coverUrl)
                                    <img src="{{ $coverUrl }}" alt="{{ $title }}" loading="lazy">
                                @else
                                    <span class="warta-placeholder">
                                        <svg viewBox="0 0 24 24" width="44" height="44" aria-hidden="true">
                                            <rect x="4" y="3" width="16" height="18" rx="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
                                            <path d="M8 8h8M8 12h8M8 16h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                                        </svg>
                                        <span>{{ $title }}</span>
                                    </span>
                                @endif

                                <span class="warta-badge">{{ $year }}</span>

                                <span class="warta-overlay">
                                    <span>
                                        {{ __('Baca sekarang') }}
                                        <svg viewBox="0 0 24 24" width="15" height="15" aria-hidden="true">
                                            <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
                                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </span>
                                </span>
                            </button>

                            <div class="warta-info">
                                <h3 class="warta-title">{{ $title }}</h3>
                                <p class="warta-period">{{ __('Edisi') }} {{ __($period) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="cert-empty">
                    <p>{{ __('Belum ada edisi warta yang ditambahkan.') }}</p>
                </div>
            @endif
        </div>
    </section>

    {{-- ===== LINK TERKAIT ===== --}}
    @if (isset($relatedLinks) && count($relatedLinks) > 0)
        <section class="doc-section doc-section--tint">
            <div class="shell doc-narrow">
                <p class="doc-eyebrow">{{ __('Rujukan') }}</p>
                <h2 class="doc-heading">{{ __('Link Terkait') }}</h2>

                <ul class="related-list">
                    @foreach ($relatedLinks as $link)
                        <li>
                            <a href="{{ $link['url'] ?? $link->url }}" target="_blank" rel="noopener">
                                {{ __($link['title'] ?? $link->title) }}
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

    {{-- 
    Fitur Langganan belum di pakai bgt
    <section class="doc-section">
        <div class="shell doc-narrow">
            <div class="subscribe-card">
                <div>
                    <h2 class="subscribe-title">{{ __('Langganan Warta') }}</h2>
                    <p class="subscribe-desc">{{ __('Bergabunglah dengan mailing kami untuk tetap up to date dan mendapatkan pemberitahuan warta terbaru.') }}</p>
                </div>
                <form class="subscribe-form" action="#" method="post" onsubmit="event.preventDefault()">
                    <input type="email" name="email" placeholder="{{ __('Alamat email Anda') }}" required>
                    <button type="submit">{{ __('Berlangganan') }}</button>
                </form>
            </div>
        </div>
    </section>--}}
    
    

    {{-- ===== MODAL PEMBACA FLIPBOOK ===== --}}
    <div class="flipbook-modal" data-flipbook-modal hidden>
        <div class="flipbook-modal-inner">
            <button type="button" class="flipbook-close" data-flipbook-close aria-label="{{ __('Tutup') }}">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                    <path d="M6 6l12 12M18 6L6 18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/>
                </svg>
            </button>
            <iframe data-flipbook-frame src="" title="Warta PNJ" allowfullscreen loading="lazy"></iframe>
        </div>
    </div>

@endsection