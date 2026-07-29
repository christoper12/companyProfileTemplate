@php
$slides = [
    [
        'eyebrow' => 'Strategic Growth',
        'title' => 'Crafting elegant digital experiences for ambitious companies.',
        'description' => 'We design premium websites and company profiles that feel clear, modern, and unmistakably refined.',
        'primary' => 'Explore Services',
        'secondary' => 'View Portfolio',
        'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1800&q=80',
    ],
    [
        'eyebrow' => 'Brand Positioning',
        'title' => 'A calm, confident presence that earns trust at first glance.',
        'description' => 'From messaging to interface design, every detail is shaped to reflect authority and thoughtful execution.',
        'primary' => 'Book a Call',
        'secondary' => 'See Our Work',
        'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1800&q=80',
    ],
    [
        'eyebrow' => 'Digital Launch',
        'title' => 'Modern storytelling for founders who want to lead with clarity.',
        'description' => 'We build polished online experiences that turn first impressions into lasting relationships.',
        'primary' => 'Start a Project',
        'secondary' => 'Learn More',
        'image' => 'https://images.unsplash.com/photo-1497366754035-f200968a6e72?auto=format&fit=crop&w=1800&q=80',
    ],
];
@endphp

<section id="home" class="relative min-h-screen overflow-hidden bg-[#0F0F10] text-[#F9FAFB]" aria-label="Featured company highlights">
    <div class="relative h-screen">
        @foreach ($slides as $index => $slide)
            <article
                class="absolute inset-0 flex items-center transition-opacity duration-700 ease-out {{ $index === 0 ? 'opacity-100 z-10' : 'pointer-events-none opacity-0 z-0' }}"
                data-slide="{{ $index }}"
                aria-hidden="{{ $index === 0 ? 'false' : 'true' }}"
            >
                <img src="{{ $slide['image'] }}" alt="{{ $slide['title'] }}" class="absolute inset-0 h-full w-full object-cover" />
                <div class="absolute inset-0 bg-[#0F0F10]/40"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-[#0F0F10] via-[#0F0F10]/80 to-[#18181B]/40"></div>

                <div class="relative z-10 mx-auto flex w-full max-w-7xl items-center px-4 py-24 sm:px-6 lg:px-8 lg:py-32">
                    <div class="max-w-3xl">
                        <p class="inline-flex rounded-full border border-white/20 bg-white/10 px-4 py-2 text-sm font-medium uppercase tracking-[0.35em] text-[#F3E8E8] backdrop-blur-sm">
                            {{ $slide['eyebrow'] }}
                        </p>
                        <h1 class="mt-6 text-4xl font-semibold leading-[0.95] tracking-tight sm:text-5xl lg:text-7xl">
                            {{ $slide['title'] }}
                        </h1>
                        <p class="mt-6 max-w-2xl text-lg leading-8 text-[#D1D5DB] sm:text-xl">
                            {{ $slide['description'] }}
                        </p>
                        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                            <a href="#services" class="inline-flex items-center justify-center rounded-full bg-[#991B1B] px-6 py-3 text-sm font-semibold text-white shadow-[0_10px_30px_-12px_rgba(153,27,27,0.4)] transition hover:bg-[#7F1D1D]">
                                {{ $slide['primary'] }}
                            </a>
                            <a href="#gallery" class="inline-flex items-center justify-center rounded-full border border-[#991B1B]/30 bg-[#991B1B]/10 px-6 py-3 text-sm font-semibold text-[#FDE7E7] backdrop-blur-sm transition hover:bg-[#991B1B]/20">
                                {{ $slide['secondary'] }}
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="absolute inset-x-0 bottom-0 z-20 flex items-center justify-between px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex items-center gap-3">
            <button type="button" class="rounded-full border border-white/20 bg-white/10 p-3 text-white backdrop-blur-sm transition hover:bg-white/20" data-slider-button="prev" aria-label="Previous slide">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M15 18l-6-6 6-6" />
                </svg>
            </button>
            <button type="button" class="rounded-full border border-white/20 bg-white/10 p-3 text-white backdrop-blur-sm transition hover:bg-white/20" data-slider-button="next" aria-label="Next slide">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 6l6 6-6 6" />
                </svg>
            </button>
        </div>

        <div class="flex items-center gap-2" data-slider-dots aria-label="Slide navigation">
            @foreach ($slides as $index => $slide)
                <button
                    type="button"
                    class="h-2.5 w-2.5 rounded-full transition {{ $index === 0 ? 'bg-[#F9FAFB]' : 'bg-white/40' }}"
                    data-slide-dot="{{ $index }}"
                    aria-label="Go to slide {{ $index + 1 }}"
                ></button>
            @endforeach
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const slides = Array.from(document.querySelectorAll('[data-slide]'));
        const dots = Array.from(document.querySelectorAll('[data-slide-dot]'));
        const hero = document.getElementById('top');
        const prevButton = document.querySelector('[data-slider-button="prev"]');
        const nextButton = document.querySelector('[data-slider-button="next"]');

        let activeIndex = 0;
        let autoplayTimer = null;
        let isPaused = false;

        const showSlide = (index) => {
            activeIndex = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === activeIndex;
                slide.classList.toggle('opacity-100', isActive);
                slide.classList.toggle('z-10', isActive);
                slide.classList.toggle('opacity-0', !isActive);
                slide.classList.toggle('z-0', !isActive);
                slide.classList.toggle('pointer-events-none', !isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            dots.forEach((dot, dotIndex) => {
                dot.classList.toggle('bg-[#F9FAFB]', dotIndex === activeIndex);
                dot.classList.toggle('bg-white/40', dotIndex !== activeIndex);
            });
        };

        const startAutoplay = () => {
            if (autoplayTimer || isPaused) {
                return;
            }

            autoplayTimer = window.setInterval(() => {
                showSlide(activeIndex + 1);
            }, 5000);
        };

        const stopAutoplay = () => {
            if (autoplayTimer) {
                window.clearInterval(autoplayTimer);
                autoplayTimer = null;
            }
        };

        prevButton?.addEventListener('click', () => {
            showSlide(activeIndex - 1);
            stopAutoplay();
            startAutoplay();
        });

        nextButton?.addEventListener('click', () => {
            showSlide(activeIndex + 1);
            stopAutoplay();
            startAutoplay();
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.getAttribute('data-slide-dot')));
                stopAutoplay();
                startAutoplay();
            });
        });

        hero?.addEventListener('mouseenter', () => {
            isPaused = true;
            stopAutoplay();
        });

        hero?.addEventListener('mouseleave', () => {
            isPaused = false;
            startAutoplay();
        });

        showSlide(0);
        startAutoplay();
    });
</script>
