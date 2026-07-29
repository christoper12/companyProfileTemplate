<section class="bg-[#FEF2F2] dark:bg-[#0F0F10]">
    <div class="mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-3xl rounded-[2rem] border border-[#E5E7EB] bg-white/90 p-10 text-center shadow-sm shadow-slate-900/5 dark:border-[#27272A] dark:bg-slate-950/95 dark:shadow-black/20" data-aos="fade-up">
            <p class="text-sm font-semibold uppercase tracking-[0.32em] text-[#991B1B] dark:text-[#FCA5A5]">Make an impact</p>
            <h2 class="mt-4 text-3xl font-semibold leading-tight text-[#111827] dark:text-[#F9FAFB] sm:text-4xl">Ready to build something meaningful?</h2>
            <p class="mx-auto mt-4 max-w-2xl text-base leading-8 text-slate-600 dark:text-slate-300">Work with a team that values clarity, calm confidence, and a polished digital presence that supports your next chapter.</p>
            <a href="#contact" class="mt-8 inline-flex items-center justify-center rounded-full bg-[#991B1B] px-8 py-3 text-sm font-semibold text-white shadow-[0_18px_45px_-25px_rgba(153,27,27,0.65)] transition duration-200 ease-in-out hover:bg-[#B91C1C]">Start a project</a>
        </div>
    </div>
</section>

<footer class="bg-[#FEF2F2] text-[#111827] dark:bg-[#0F0F10] dark:text-[#F9FAFB]">
    <div class="mx-auto max-w-7xl px-4 pb-16 pt-12 sm:px-6 lg:px-8">
        <div class="grid gap-10 md:grid-cols-2 xl:grid-cols-4" data-aos="fade-up">
            <div class="space-y-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-3xl bg-[#FEE2E2] dark:bg-[#27272A]">
                    <img src="{{ asset('images/logo.svg') }}" alt="Company logo" class="h-8 w-8 object-contain">
                </div>
                <div>
                    <p class="text-lg font-semibold text-[#111827] dark:text-[#F9FAFB]">Company Profile</p>
                    <p class="mt-3 max-w-sm text-sm leading-7 text-slate-600 dark:text-slate-300">Premium strategy, digital design, and seamless execution for modern businesses.</p>
                </div>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-[#991B1B] dark:text-[#FCA5A5]">Navigation</h3>
                <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="#about" class="transition hover:text-[#B91C1C] dark:hover:text-white">About</a></li>
                    <li><a href="#services" class="transition hover:text-[#B91C1C] dark:hover:text-white">Services</a></li>
                    <li><a href="#gallery" class="transition hover:text-[#B91C1C] dark:hover:text-white">Gallery</a></li>
                    <li><a href="#contact" class="transition hover:text-[#B91C1C] dark:hover:text-white">Contact</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-[#991B1B] dark:text-[#FCA5A5]">Contact</h3>
                <ul class="mt-6 space-y-3 text-sm text-slate-600 dark:text-slate-300">
                    <li><a href="mailto:hello@company.com" class="transition hover:text-[#B91C1C] dark:hover:text-white">hello@company.com</a></li>
                    <li><a href="tel:+1234567890" class="transition hover:text-[#B91C1C] dark:hover:text-white">+1 (234) 567-890</a></li>
                    <li>123 Premium Avenue, Suite 200</li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold uppercase tracking-[0.24em] text-[#991B1B] dark:text-[#FCA5A5]">Social</h3>
                @php
                    $socialClass = "flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 text-slate-600 transition-all duration-300 hover:border-[#991B1B] hover:bg-[#991B1B] hover:text-white dark:border-zinc-700 dark:text-slate-300 dark:hover:border-[#991B1B] dark:hover:bg-[#991B1B]";
                @endphp
                <div class="mt-6 flex flex-wrap items-center gap-3">
                    <!-- WhatsApp -->
                    <a href="#" aria-label="WhatsApp" class="{{ $socialClass }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.04 0C5.42 0 .04 5.38.04 12c0 2.12.55 4.2 1.6 6.03L0 24l6.14-1.6A11.93 11.93 0 0012.04 24c6.62 0 12-5.38 12-12 0-3.2-1.25-6.2-3.52-8.52zM12.04 21.8a9.75 9.75 0 01-4.98-1.37l-.36-.22-3.64.95.97-3.55-.24-.37A9.74 9.74 0 1121.8 12a9.77 9.77 0 01-9.76 9.8zm5.35-7.3c-.3-.15-1.8-.89-2.08-.99-.28-.1-.48-.15-.68.15-.2.3-.78.99-.95 1.2-.18.2-.35.23-.65.08-.3-.15-1.27-.47-2.42-1.5-.9-.8-1.5-1.78-1.67-2.08-.18-.3-.02-.46.13-.6.14-.14.3-.35.45-.53.15-.18.2-.3.3-.5.1-.2.05-.38-.02-.53-.08-.15-.68-1.65-.94-2.26-.25-.6-.5-.52-.68-.53h-.58c-.2 0-.53.08-.8.38-.28.3-1.05 1.03-1.05 2.52s1.08 2.93 1.23 3.13c.15.2 2.12 3.23 5.14 4.53.72.31 1.28.5 1.72.64.72.23 1.38.2 1.9.12.58-.08 1.8-.73 2.05-1.44.25-.7.25-1.3.18-1.43-.08-.13-.28-.2-.58-.35z"/>
                        </svg>
                    </a>
                    <!-- Facebook -->
                    <a href="#" aria-label="Facebook" class="{{ $socialClass }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                            <path d="M22 12a10 10 0 10-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.23.2 2.23.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56V12h2.77l-.44 2.89h-2.33v6.99A10 10 0 0022 12z"/>
                        </svg>
                    </a>
                    <!-- Instagram -->
                    <a href="#" aria-label="Instagram" class="{{ $socialClass }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                            <path d="M7.75 2C4.57 2 2 4.57 2 7.75v8.5C2 19.43 4.57 22 7.75 22h8.5C19.43 22 22 19.43 22 16.25v-8.5C22 4.57 19.43 2 16.25 2h-8.5zm0 2h8.5A3.75 3.75 0 0120 7.75v8.5A3.75 3.75 0 0116.25 20h-8.5A3.75 3.75 0 014 16.25v-8.5A3.75 3.75 0 017.75 4zm8.75 1a1.25 1.25 0 100 2.5A1.25 1.25 0 0016.5 5zM12 7a5 5 0 100 10 5 5 0 000-10zm0 2a3 3 0 110 6 3 3 0 010-6z"/>
                        </svg>
                    </a>
                    <!-- YouTube -->
                    <a href="#" aria-label="YouTube" class="{{ $socialClass }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                            <path d="M23.5 6.2a3 3 0 00-2.1-2.1C19.6 3.5 12 3.5 12 3.5s-7.6 0-9.4.6A3 3 0 00.5 6.2 31.6 31.6 0 000 12a31.6 31.6 0 00.5 5.8 3 3 0 002.1 2.1c1.8.5 9.4.5 9.4.5s7.6 0 9.4-.5a3 3 0 002.1-2.1A31.6 31.6 0 0024 12a31.6 31.6 0 00-.5-5.8zM9.6 15.5v-7L16 12l-6.4 3.5z"/>
                        </svg>
                    </a>
                    <!-- TikTok -->
                    <a href="#" aria-label="TikTok" class="{{ $socialClass }}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-5 w-5 fill-current">
                            <path d="M16.5 0h3a5.5 5.5 0 004.5 4.5v3a8.4 8.4 0 01-4.5-1.3v9.3a8 8 0 11-8-8h.5v3a5 5 0 105 5V0z"/>
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="mt-12 border-t border-[#E5E7EB] pt-6 dark:border-[#27272A]">
            <div class="flex flex-col gap-3 text-sm text-[#6B7280] dark:text-[#D1D5DB] lg:flex-row lg:items-center lg:justify-between">
                <p>© {{ date('Y') }} Company Name. All rights reserved.</p>
                <p>Designed & Developed</p> 
                <!--  by Christopher Bintang Sangjaya -->
            </div>
        </div>
    </div>
</footer>
