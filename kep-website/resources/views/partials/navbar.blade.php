<header class="site-header">
    <div class="shell header-inner">

        <a class="brand" href="{{ route('home') }}">
            <img class="brand-logo" src="{{ asset('images/logopnj.png') }}"
                 alt="Logo Politeknik Negeri Jakarta"
                 onerror="this.style.display='none'">

            <span class="brand-text">
                <span class="brand-name">Politeknik Negeri Jakarta</span>
                <span class="brand-place">Depok, Indonesia</span>
            </span>
        </a>

        <nav class="main-nav" aria-label="Menu utama">
            <button class="nav-toggle" data-nav-toggle aria-expanded="false" aria-controls="navMenu">
                <span></span><span></span><span></span>
                Menu
            </button>

            <ul class="nav-menu" id="navMenu" data-nav-menu>

                <li class="nav-item has-sub">
                    <button class="nav-link" data-sub-toggle aria-expanded="false">
                        {{ __('Tentang KEP') }}
                        <svg class="nav-caret" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="nav-sub">
                        <li><a href="{{ route('struktur') }}">{{ __('Struktur Organisasi') }}</a></li>
                        <li><a href="{{ route('dashboard') }}">{{ __('Dashboard KEP') }}</a></li>
                        <li><a href="{{ route('faq') }}">{{ __('Q & A') }}</a></li>
                        <li><a href="{{ route('sertifikat') }}">{{ __('Sertifikat Tim KEP') }}</a></li>
                    </ul>
                </li>

                <li class="nav-item has-sub">
                    <button class="nav-link" data-sub-toggle aria-expanded="false">
                        {{ __('Komite Etik') }}
                        <svg class="nav-caret" viewBox="0 0 24 24" width="14" height="14" aria-hidden="true">
                            <path d="M6 9l6 6 6-6" fill="none" stroke="currentColor"
                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </button>
                    <ul class="nav-sub">
                        <li><a href="#">{{ __('Penelitian Kesehatan (KEPK)') }}</a></li>
                        <li><a href="#">{{ __('Hewan (KEH)') }}</a></li>
                        <li><a href="#">{{ __('Penelitian Sosial Humaniora (KEPSH)') }}</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('alur') }}">{{ __('Layanan Kaji Etik Online') }}</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('warta') }}">{{ __('Berita dan Informasi') }}</a>
                </li>

            </ul>
        </nav>

        <div class="header-actions">

            <button type="button" class="theme-toggle" data-theme-toggle aria-label="Ganti tampilan gelap/terang">
                <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                    <circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 2v2.4M12 19.6V22M4.2 4.2l1.7 1.7M18.1 18.1l1.7 1.7M2 12h2.4M19.6 12H22M4.2 19.8l1.7-1.7M18.1 5.9l1.7-1.7"
                          stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                </svg>
                <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true">
                    <path d="M20 14.5A8.5 8.5 0 1 1 9.5 4a7 7 0 0 0 10.5 10.5z" fill="currentColor"/>
                </svg>
            </button>

            <div class="lang-toggle" data-lang-toggle data-active="{{ app()->getLocale() }}" role="group" aria-label="Pilih bahasa">
                <span class="lang-thumb" aria-hidden="true"></span>

                <a href="{{ route('lang.switch', 'en') }}" class="lang-option" aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                        <clipPath id="usClip"><circle cx="12" cy="12" r="11"/></clipPath>
                        <g clip-path="url(#usClip)">
                            <rect width="24" height="24" fill="#fff"/>
                            @for ($i = 0; $i < 7; $i++)
                                <rect y="{{ $i * 3.4 }}" width="24" height="1.7" fill="#c8102e"/>
                            @endfor
                            <rect width="11" height="11.9" fill="#0a3161"/>
                        </g>
                    </svg>
                    EN
                </a>

                <a href="{{ route('lang.switch', 'id') }}" class="lang-option" aria-pressed="{{ app()->getLocale() === 'id' ? 'true' : 'false' }}">
                    <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true">
                        <clipPath id="idClip"><circle cx="12" cy="12" r="11"/></clipPath>
                        <g clip-path="url(#idClip)">
                            <rect width="24" height="12" fill="#ce1126"/>
                            <rect y="12" width="24" height="12" fill="#fff"/>
                        </g>
                    </svg>
                    ID
                </a>
            </div>

        </div>

    </div>

    <div class="header-rule"></div>
</header>