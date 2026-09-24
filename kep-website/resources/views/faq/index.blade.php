@extends('layouts.app')

@section('title', 'Tanya Jawab (Q&A)')

@section('content')

    <section class="page-header">
        <div class="shell">
            <p class="page-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                <span>Tentang KEP</span>
                <span aria-hidden="true">/</span>
                <span>Q & A</span>
            </p>
            <h1 class="page-title">Tanya Jawab</h1>
            <p class="page-lead">
                Pertanyaan yang paling sering diajukan seputar Komite Etik Penelitian dan proses kaji etik.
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
                            {{ $faq['q'] }}
                            <svg class="faq-icon" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                                <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor"
                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </button>
                        <div class="faq-answer" data-faq-answer>
                            <p>{{ $faq['a'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ===== CTA HUBUNGI CS PNJ ===== --}}
    <section class="doc-section doc-section--tint">
        <div class="shell doc-narrow">
            <div class="faq-cta">
                <div class="faq-cta-icon">
                    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true">
                        <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"
                              fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                    </svg>
                </div>
                <div class="faq-cta-body">
                    <h2>Masih ada pertanyaan lain?</h2>
                    <p>Kalau jawaban di atas belum menjawab pertanyaan Anda, hubungi langsung Customer Service PNJ untuk bantuan lebih lanjut.</p>
                </div>
                <a class="faq-cta-btn" href="https://wa.me/62xxxxxxxxxx?text=Halo%2C%20saya%20ingin%20bertanya%20seputar%20Komite%20Etik%20Penelitian%20PNJ"
                   target="_blank" rel="noopener">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                        <path d="M20.5 3.5A10.4 10.4 0 0 0 3.6 15.9L2 22l6.3-1.6A10.4 10.4 0 0 0 20.5 3.5z"
                              fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        <path d="M8.5 9.5c.3 2.6 2.4 4.7 5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    Chat CS PNJ
                </a>
            </div>
        </div>
    </section>

@endsection