@extends('layouts.app')

@section('title', __('Tanya Jawab (Q&A)'))

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">{{ __('Beranda') }}</a>
                <span aria-hidden="true">/</span>
                <span>{{ __('Tentang KEP') }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('Q & A') }}</span>
            </p>
            <h1 class="page-title">{{ __('Tanya Jawab') }}</h1>
            <p class="page-lead">
                {{ __('Pertanyaan yang paling sering diajukan seputar Komite Etik Penelitian dan proses kaji etik.') }}
            </p>
        </div>
    </section>

    {{-- ===== DAFTAR FAQ (ACCORDION) ===== --}}
    <section class="doc-section">
        <div class="shell doc-narrow">

            <div class="faq-list">
                @foreach ($faqs as $i => $faq)
                    <div class="faq-item" data-faq-item>
                        <button type="button" class="faq-question" data-faq-toggle aria-expanded="false">
                            {{ __($faq['q']) }}
                            <svg class="faq-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <div class="faq-answer" data-faq-answer>
                            <p>{{ __($faq['a']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- ===== AJAKAN TANYA ASISTEN (di luar loop, cuma tampil sekali) ===== --}}
            <div class="faq-cta faq-cta--slim">
                <p>{{ __('Belum menemukan jawabannya?') }}</p>
                <button type="button" class="faq-cta-link" data-open-chat>
                    {{ __('Tanya Asisten KEP') }}
                    <svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </button>
            </div>

        </div>
    </section>

@endsection