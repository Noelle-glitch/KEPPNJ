@php
    $contact = array_merge([
        'address' => 'Jl. Prof. Dr. G.A. Siwabessy, Kampus UI, Depok 16425, Jawa Barat',
        'phone'   => '+62 812-3456-7890',
        'email'   => 'kep@pnj.ac.id',
    ], $contact ?? []);
@endphp

<footer class="site-footer">

    {{-- Gelombang dekoratif di atas footer --}}
    <div class="footer-wave" aria-hidden="true">
        <svg viewBox="0 0 1440 56" preserveAspectRatio="none">
            <path d="M0 0H1440V24C1200 52 960 52 720 32C480 12 240 12 0 36Z"/>
        </svg>
    </div>

    <div class="footer-container">

        {{-- Kolom 1: profil singkat + sosial media --}}
        <div class="footer-col footer-brand">
            <div class="footer-brand-head">
                <span class="footer-logo">
                    <img src="{{ asset('images/logopnj.png') }}" alt="Logo PNJ" onerror="this.remove()">
                </span>
                <strong>{{ __('Komite Etik Penelitian') }}</strong>
            </div>
            <p class="footer-brand-desc">{{ __('Menjamin penelitian di Politeknik Negeri Jakarta berjalan dengan integritas, akuntabilitas, dan perlindungan terhadap subjek penelitian.') }}</p>

            <div class="footer-social">
                <a href="#" target="_blank" rel="noopener" aria-label="Twitter">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M23 3a10.9 10.9 0 0 1-3.14 1.53 4.48 4.48 0 0 0-7.86 3v1A10.66 10.66 0 0 1 3 4s-4 9 5 13a11.64 11.64 0 0 1-7 2c9 5 20 0 20-11.5a4.5 4.5 0 0 0-.08-.83A7.72 7.72 0 0 0 23 3z"/>
                    </svg>
                </a>
                <a href="#" target="_blank" rel="noopener" aria-label="Facebook">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                    </svg>
                </a>
                <a href="#" target="_blank" rel="noopener" aria-label="Instagram">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>
                        <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                        <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>
                    </svg>
                </a>
                <a href="#" target="_blank" rel="noopener" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/>
                        <rect x="2" y="9" width="4" height="12"/>
                        <circle cx="4" cy="4" r="2"/>
                    </svg>
                </a>
            </div>
        </div>

        {{-- Kolom 2: kontak --}}
        <div class="footer-col">
            <h3 class="footer-title">{{ __('Hubungi Kami') }}</h3>

            <ul class="footer-contact-list">
                <li>
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>
                        </svg>
                    </span>
                    <div>
                        <span class="footer-label">{{ __('Alamat') }}</span>
                        <p>{{ $contact['address'] }}</p>
                    </div>
                </li>
                <li>
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                        </svg>
                    </span>
                    <div>
                        <span class="footer-label">{{ __('Telepon') }}</span>
                        <p><a href="tel:{{ str_replace(' ', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></p>
                    </div>
                </li>
                <li>
                    <span class="footer-icon">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <div>
                        <span class="footer-label">{{ __('Email') }}</span>
                        <p><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
                    </div>
                </li>
            </ul>
        </div>

        {{-- Kolom 3: peta --}}
        <div class="footer-col footer-map-box">
            <a href="https://www.google.com/maps/search/pnj/@-6.5360773,105.8487658,7z/data=!3m1!4b1?entry=ttu&g_ep=EgoyMDI2MDkxNC4wIKXMDSoASAFQAw%3D%3D"
               target="_blank" rel="noopener" class="map-link-wrapper"
               aria-label="{{ __('Buka lokasi kampus di Google Maps') }}">
                <div class="map-image-placeholder">
                    <img src="{{ asset('images/petapnj.png') }}" alt="{{ __('Peta Lokasi Kampus PNJ') }}" onerror="this.style.display='none';">
                    <div class="map-overlay">
                        <span>📍 {{ __('Klik untuk buka di Google Maps') }}</span>
                    </div>
                </div>
            </a>
        </div>

    </div>

    <div class="footer-bottom">
        <div class="shell">
            <p>&copy; {{ date('Y') }} {{ __('Komite Etik Penelitian PNJ University') }}. {{ __('Seluruh hak cipta dilindungi.') }}</p>
        </div>
    </div>
</footer>