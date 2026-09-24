@php
    $contact = array_merge([
        'address' => 'Jl. Prof. Dr. G.A. Siwabessy, Kampus UI, Depok 16425, Jawa Barat',
        'phone'   => '+62 812-3456-7890',
        'email'   => 'kep@pnj.ac.id',
    ], $contact ?? []);
@endphp
<footer class="site-footer">
    <div class="footer-container">
        <!-- Kolom Informasi Kontak -->
        <div class="footer-info">
            <h3 class="footer-title">Our Contact</h3>

            <div class="contact-item">
                <span class="contact-label">Alamat</span>
                <p>{{ $contact['address'] }}</p>
            </div>

            <div class="contact-item">
                <span class="contact-label">Telepon</span>
                <p><a href="tel:{{ str_replace(' ', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></p>
            </div>

            <div class="contact-item">
                <span class="contact-label">Email</span>
                <p><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
            </div>

            <div class="contact-item">
                <span class="contact-label">Sosial Media</span>
                <div class="social-links">
                    <a href="#" target="_blank" rel="noopener">Twitter</a>
                    <a href="#" target="_blank" rel="noopener">Facebook</a>
                    <a href="#" target="_blank" rel="noopener">Instagram</a>
                    <a href="#" target="_blank" rel="noopener">Linkedin</a>
                </div>
            </div>
        </div>

        <!-- Kolom Peta Interaktif -->
        <div class="footer-map-box">
            <a href="https://www.google.com/maps/search/pnj/@-6.5360773,105.8487658,7z/data=!3m1!4b1?entry=ttu&g_ep=EgoyMDI2MDkxNC4wIKXMDSoASAFQAw%3D%3D"
               target="_blank"
               rel="noopener"
               class="map-link-wrapper"
               aria-label="Buka lokasi kampus di Google Maps">
                <div class="map-image-placeholder">
                    <img src="{{ asset('images/petapnj.png') }}" alt="Peta Lokasi Kampus PNJ" onerror="this.style.display='none';">
                    <div class="map-overlay">
                        <span>📍 Klik untuk Buka di Google Maps</span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; {{ date('Y') }} Komite Etik Penelitian PNJ University. All Rights Reserved.</p>
    </div>
</footer>