import './bootstrap';
import './navbar';

import AOS from 'aos';
import 'aos/dist/aos.css';
import { createIcons, icons } from 'lucide';
import PhotoSwipeLightbox from 'photoswipe/lightbox';
import 'photoswipe/style.css';

const storageKey = 'company-profile-theme';
const root = document.documentElement;
const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

const getStoredTheme = () => {
    const storedTheme = localStorage.getItem(storageKey);

    if (storedTheme === 'light' || storedTheme === 'dark') {
        return storedTheme;
    }

    return 'system';
};

const applyTheme = (themePreference = getStoredTheme()) => {
    const resolvedTheme = themePreference === 'system'
        ? (mediaQuery.matches ? 'dark' : 'light')
        : themePreference;

    root.classList.toggle('dark', resolvedTheme === 'dark');
    root.setAttribute('data-theme', resolvedTheme);
};

const toggleTheme = () => {
    const currentTheme = getStoredTheme();
    const nextTheme = currentTheme === 'dark'
        ? 'light'
        : currentTheme === 'light'
            ? 'dark'
            : (mediaQuery.matches ? 'light' : 'dark');

    localStorage.setItem(storageKey, nextTheme);
    applyTheme(nextTheme);
};

window.toggleTheme = toggleTheme;

applyTheme();

mediaQuery.addEventListener('change', () => {
    if (getStoredTheme() === 'system') {
        applyTheme('system');
    }
});

AOS.init({
    duration: 700,
    once: true,
});

createIcons({ icons });

const initScrollButton = () => {
    const scrollButton = document.getElementById('scroll-to-top');
    const progressRing = scrollButton?.querySelector('span');
    const threshold = 300;

    if (!scrollButton || !progressRing) {
        return;
    }

    const updateScrollButton = () => {
        const scrollTop = window.scrollY;
        const scrollHeight = document.documentElement.scrollHeight - window.innerHeight;
        const progress = scrollHeight > 0 ? Math.min(Math.max(scrollTop / scrollHeight, 0), 1) : 0;

        scrollButton.classList.toggle('hidden', scrollTop < threshold);
        scrollButton.classList.toggle('opacity-0', scrollTop < threshold);
        scrollButton.classList.toggle('scale-95', scrollTop < threshold);
        scrollButton.classList.toggle('opacity-100', scrollTop >= threshold);
        scrollButton.classList.toggle('scale-100', scrollTop >= threshold);
        scrollButton.classList.toggle('inline-flex', scrollTop >= threshold);
        scrollButton.classList.toggle('flex', scrollTop >= threshold);

        progressRing.style.clipPath = `inset(${100 - progress * 100}% 0 0 0 round 9999px)`;
    };

    scrollButton.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });

    window.addEventListener('scroll', updateScrollButton, { passive: true });
    window.addEventListener('resize', updateScrollButton);
    updateScrollButton();
};

const initGalleryLightbox = () => {
    const lightbox = new PhotoSwipeLightbox({
        gallery: '#gallery .grid',
        children: 'a[data-pswp-width]',
        pswpModule: () => import('photoswipe'),
        bgOpacity: 0.9,
        showHideOpacity: true,
        history: false,
        closeOnScroll: false,
        closeOnVerticalDrag: false,
        pinchToClose: true,
        wheelToZoom: true,
        doubleTapZoom: true,
        closeOnOutsideClick: true,
        preload: [1, 1],
    });

    lightbox.init();
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initScrollButton();
        initGalleryLightbox();
    });
} else {
    initScrollButton();
    initGalleryLightbox();
}