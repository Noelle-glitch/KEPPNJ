@extends('layouts.app')

@section('title', __('Beranda — Komite Etik Penelitian PNJ'))

@section('content')

    {{-- ============ HERO SLIDER ============ --}}
    <section class="hero" aria-roledescription="carousel" aria-label="{{ __('Sorotan') }}">
        <div class="slider" data-slider>
            <div class="slider-track" data-slider-track>
                @forelse ($slides as $i => $slide)
                    <figure class="slide" role="group" aria-label="{{ __('Slide') }} {{ $i + 1 }}">
                        <img src="{{ asset('images/'.$slide['image']) }}"
                             alt="{{ isset($slide['caption']) ? __($slide['caption']) : __('Foto sorotan KEP PNJ') }}">
                    </figure>
                @empty
                    <figure class="slide slide-empty" role="group" aria-label="{{ __('Slide') }} 1"></figure>
                    <figure class="slide slide-empty" role="group" aria-label="{{ __('Slide') }} 2"></figure>
                    <figure class="slide slide-empty" role="group" aria-label="{{ __('Slide') }} 3"></figure>
                @endforelse
            </div>

            <button class="slider-nav slider-prev" data-slider-prev aria-label="{{ __('Slide sebelumnya') }}">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                    <path d="M14 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <button class="slider-nav slider-next" data-slider-next aria-label="{{ __('Slide berikutnya') }}">
                <svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true">
                    <path d="M10 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2"
                          stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div class="slider-dots" data-slider-dots></div>
        </div>
    </section>

    {{-- ============ SAMBUTAN ============ --}}
    <section class="welcome">
        <div class="shell">
            <p class="welcome-eyebrow">{{ __('Selamat Datang') }}</p>
            <h1 class="welcome-title">{{ __($profile['title'] ?? 'Komite Etik Penelitian PNJ University') }}</h1>

            <div class="prose">
                @forelse ($profile['paragraphs'] ?? [] as $paragraph)
                    <p>{{ __($paragraph) }}</p>
                @empty
                    <p>{{ __('Komite Etik Penelitian PNJ University adalah lembaga yang bertugas menilai dan memberikan persetujuan etik terhadap penelitian yang melibatkan manusia sebagai subjek penelitian. Kami berkomitmen untuk memastikan bahwa penelitian dilakukan dengan memperhatikan prinsip-prinsip etika dan perlindungan terhadap hak-hak subjek penelitian.') }}</p>
                @endforelse
            </div>

<div class="signature">
    <p>{{ __('Salam Hangat') }},</p>
    <p>{{ __(rtrim(data_get($profile, 'signer_role', 'Kepala'), ',')) }},</p>
    <p class="signature-name">{{ data_get($profile, 'signer_name') }}</p>
</div>
        </div>
    </section>

    {{-- ============ AJUKAN KAJI ETIK ============ --}}
    <section class="submit" id="ajukan">
        <div class="shell">
            <h2 class="submit-heading">
                {{ __('Ayo Ajukan Kaji Etik!') }}<br>
                {{ __('Sebelum Riset Dilakukan Untuk Menjamin Kepatuhan Etik') }}
            </h2>

            <ul class="services-grid services-grid-2">

                <li class="service-card service-card--a">
                    <span class="service-icon">
                        <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                            <path d="M12 2 3 7v6c0 5 4 8.5 9 9 5-.5 9-4 9-9V7l-9-5z"
                                  fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M9 12l2 2 4-4" fill="none" stroke="currentColor" stroke-width="1.8"
                                  stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <h3 class="service-title">{{ __('Kode Etik Penelitian pada Survey Manusia') }}</h3>
                    <p class="service-desc">{{ __('Pedoman etik bagi peneliti yang melibatkan manusia sebagai subjek dalam kegiatan survei dan penelitian.') }}</p>
                    <a class="service-cta" href="{{ route('survei-manusia') }}">
                        {{ __('Selengkapnya') }}
                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </li>

                <li class="service-card service-card--b">
                    <span class="service-icon">
                        <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                            <rect x="3" y="4" width="7" height="16" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            <rect x="14" y="4" width="7" height="16" rx="1.5" fill="none" stroke="currentColor" stroke-width="1.8"/>
                            <path d="M10 9h4M10 15h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <h3 class="service-title">{{ __('Alur Permohonan Persetujuan Komite Etik') }}</h3>
                    <p class="service-desc">{{ __('Tahapan pengajuan dari peneliti hingga penerbitan Ethical Clearance oleh Komite Etik Penelitian.') }}</p>
                    <a class="service-cta" href="{{ route('alur') }}">
                        {{ __('Selengkapnya') }}
                        <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </a>
                </li>

            </ul>
        </div>
    </section>

@endsection