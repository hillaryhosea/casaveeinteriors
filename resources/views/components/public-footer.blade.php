{{-- LUXURY EDITORIAL FOOTER --}}
<footer class="bg-casavee-black text-white border-t border-white/15">
    <div class="mx-auto max-w-[1440px] px-6 py-16 sm:px-10 lg:px-16 lg:py-20">
        <div class="grid grid-cols-1 gap-12 lg:grid-cols-12">
            {{-- Brand Column --}}
            <div class="lg:col-span-5 space-y-5">
                <a href="{{ route('home') }}" class="inline-block" aria-label="CasaVee Interiors Home">
                    <div class="h-16 w-40 overflow-hidden flex items-center">
                        <img
                            src="{{ asset('storage/images/logo/IMG_7739.PNG') }}"
                            alt="CasaVee Interiors Logo"
                            class="h-28 w-auto max-w-none object-contain"
                            loading="lazy"
                        />
                    </div>
                </a>
                <p class="font-serif text-2xl italic text-casavee-gold">
                    Spaces that inspire. Living that feels extraordinary.
                </p>
                <p class="max-w-md text-sm leading-relaxed text-white/70">
                    A luxury interior design studio founded by Vera Sidika. We transform spaces into thoughtfully designed environments that reflect individuality, sophistication and elevated living.
                </p>

                {{-- Social Media Links --}}
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a
                        href="https://www.instagram.com/casaveeinteriors"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="Instagram @casaveeinteriors"
                        class="inline-flex items-center gap-2.5 rounded-xs border border-white/15 bg-white/[0.04] px-4 py-2 text-xs font-medium tracking-wide text-white/85 transition-all hover:border-casavee-gold hover:text-casavee-gold"
                    >
                        <svg class="h-4 w-4 fill-current text-casavee-gold" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                        <span>@casaveeinteriors</span>
                    </a>

                    <a
                        href="https://www.tiktok.com/@casaveeinteriors"
                        target="_blank"
                        rel="noopener noreferrer"
                        aria-label="TikTok casaveeinteriors"
                        class="inline-flex items-center gap-2.5 rounded-xs border border-white/15 bg-white/[0.04] px-4 py-2 text-xs font-medium tracking-wide text-white/85 transition-all hover:border-casavee-gold hover:text-casavee-gold"
                    >
                        <svg class="h-4 w-4 fill-current text-casavee-gold" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                        <span>casaveeinteriors</span>
                    </a>
                </div>
            </div>

            {{-- Navigation Column --}}
            <div class="lg:col-span-3 space-y-4">
                <span class="text-xs font-medium uppercase tracking-[0.2em] text-casavee-gold">
                    Navigation
                </span>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ route('home') }}" class="hover:text-casavee-gold transition-colors">01. Home</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-casavee-gold transition-colors">02. About Us</a></li>
                    <li><a href="{{ route('services') }}" class="hover:text-casavee-gold transition-colors">03. Services</a></li>
                    <li><a href="{{ route('projects') }}" class="hover:text-casavee-gold transition-colors">04. Our Projects</a></li>
                    <li><a href="{{ route('casa-vee') }}" class="hover:text-casavee-gold transition-colors">05. Casa Vee</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-casavee-gold transition-colors">06. Contact</a></li>
                </ul>
            </div>

            {{-- Services & Contact Column --}}
            <div class="lg:col-span-4 space-y-4">
                <span class="text-xs font-medium uppercase tracking-[0.2em] text-casavee-gold">
                    Contact &amp; Enquiries
                </span>
                <p class="text-sm text-white/80">
                    Kenya &amp; International Residential and Commercial Interior Design
                </p>
                <div class="space-y-2 text-sm">
                    <p>
                        <span class="text-white/50 text-xs uppercase tracking-[0.14em] mr-2">Cell:</span>
                        <a href="tel:+254741800092" class="text-white hover:text-casavee-gold transition-colors">
                            +254741800092
                        </a>
                    </p>
                    <p>
                        <span class="text-white/50 text-xs uppercase tracking-[0.14em] mr-2">Email:</span>
                        <a href="mailto:info@casaveeinteriors.com" class="text-white hover:text-casavee-gold transition-colors">
                            info@casaveeinteriors.com
                        </a>
                    </p>
                </div>
                <div class="pt-2">
                    <a
                        href="{{ route('contact') }}"
                        class="inline-flex items-center gap-2 rounded-xs border border-casavee-gold/50 px-5 py-2.5 text-xs font-medium uppercase tracking-[0.16em] text-casavee-gold transition-all hover:bg-casavee-gold hover:text-casavee-black"
                    >
                        <span>Start Your Project</span>
                        <span aria-hidden="true">&nearr;</span>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-14 border-t border-white/10 pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/50">
            <p>&copy; {{ date('Y') }} CasaVee Interiors. Founded by Vera Sidika. All rights reserved.</p>
            <p class="uppercase tracking-[0.18em]">Luxury Interior Design &amp; Space Transformation</p>
        </div>
    </div>
</footer>

{{-- SITE-WIDE WHATSAPP & CONSULTATION INTEGRATION BUTTON (PDF Pages 12 & 14) --}}
<div class="fixed bottom-6 right-6 z-50">
    <a
        href="https://wa.me/254741800092"
        target="_blank"
        rel="noopener noreferrer"
        aria-label="WhatsApp & Consultation Enquiry on +254741800092"
        class="group flex items-center gap-3 rounded-full border border-casavee-gold/40 bg-casavee-black/90 px-5 py-3 text-xs font-medium uppercase tracking-[0.14em] text-white shadow-2xl backdrop-blur-md transition-all duration-300 hover:border-casavee-gold hover:bg-casavee-gold hover:text-casavee-black"
    >
        <span class="flex h-2 w-2 rounded-full bg-casavee-gold group-hover:bg-casavee-black"></span>
        <span>WhatsApp &amp; Consultation</span>
    </a>
</div>
