<header id="top" class="sticky top-0 z-50 border-b border-[#E5E7EB]/80 bg-[#FEF2F2]/80 backdrop-blur-xl shadow-[0_10px_30px_-20px_rgba(17,24,39,0.2)] transition-all duration-300 ease-out dark:border-[#27272A]/80 dark:bg-[#0F0F10]/80">
    <div id="navbar-shell" class="relative mx-auto flex max-w-7xl items-center justify-between px-4 py-4 transition-all duration-300 sm:px-6 lg:px-8 lg:py-5">
        <a href="#top" class="flex items-center gap-3 transition-all duration-300" aria-label="Company Profile home">
            <img
                id="logo-badge"
                src="{{ asset('images/logo.svg') }}"
                alt="Company Profile logo"
                class="h-14 w-auto rounded-xl object-contain shadow-sm shadow-[#991B1B]/15 transition-all duration-300"
            >
        </a>

        <nav class="hidden items-center gap-7 text-sm font-medium md:flex" aria-label="Primary navigation">
            <a href="#home" data-nav-link class="group relative px-1 py-2 text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">
                <span class="relative z-10">Home</span>
                <span class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 rounded-full bg-[#991B1B] transition-transform duration-300 group-hover:scale-x-100 dark:bg-[#FCA5A5]"></span>
            </a>
            <a href="#about" data-nav-link class="group relative px-1 py-2 text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">
                <span class="relative z-10">About</span>
                <span class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 rounded-full bg-[#991B1B] transition-transform duration-300 group-hover:scale-x-100 dark:bg-[#FCA5A5]"></span>
            </a>
            <a href="#services" data-nav-link class="group relative px-1 py-2 text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">
                <span class="relative z-10">Services</span>
                <span class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 rounded-full bg-[#991B1B] transition-transform duration-300 group-hover:scale-x-100 dark:bg-[#FCA5A5]"></span>
            </a>
            <a href="#gallery" data-nav-link class="group relative px-1 py-2 text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">
                <span class="relative z-10">Gallery</span>
                <span class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 rounded-full bg-[#991B1B] transition-transform duration-300 group-hover:scale-x-100 dark:bg-[#FCA5A5]"></span>
            </a>
            <a href="#contact" data-nav-link class="group relative px-1 py-2 text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">
                <span class="relative z-10">Contact</span>
                <span class="pointer-events-none absolute bottom-0 left-0 h-[2px] w-full origin-left scale-x-0 rounded-full bg-[#991B1B] transition-transform duration-300 group-hover:scale-x-100 dark:bg-[#FCA5A5]"></span>
            </a>
        </nav>

        <div class="flex items-center gap-2 sm:gap-3">
            <button
                id="theme-toggle"
                type="button"
                class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E5E7EB]/80 bg-white/80 text-[#4B5563] shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#FDE8E8]/80 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:bg-[#18181B]/80 dark:text-[#F9FAFB] dark:hover:bg-[#27272A]/80 dark:hover:text-[#FCA5A5]"
                aria-label="Toggle color theme"
                aria-pressed="false"
            >
                <svg id="theme-icon-light" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="4.5"></circle>
                    <path d="M12 2.5v2"></path>
                    <path d="M12 19.5v2"></path>
                    <path d="M4.5 4.5l1.4 1.4"></path>
                    <path d="M18.1 18.1l1.4 1.4"></path>
                    <path d="M2.5 12h2"></path>
                    <path d="M19.5 12h2"></path>
                    <path d="M4.5 19.5l1.4-1.4"></path>
                    <path d="M18.1 5.9l1.4-1.4"></path>
                </svg>
                <svg id="theme-icon-dark" class="hidden h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M20 15.4A8.6 8.6 0 0 1 8.6 4 8.6 8.6 0 1 0 20 15.4Z"></path>
                </svg>
            </button>

            <button
                id="mobile-menu-toggle"
                type="button"
                class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-[#E5E7EB]/80 bg-white/80 text-[#4B5563] transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#FDE8E8]/80 hover:text-[#991B1B] md:hidden dark:border-[#27272A]/70 dark:bg-[#18181B]/80 dark:text-[#F9FAFB] dark:hover:bg-[#27272A]/80 dark:hover:text-[#FCA5A5]"
                aria-controls="mobile-menu-panel"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span data-hamburger-line class="absolute left-1/2 top-[13px] h-[2px] w-5 -translate-x-1/2 rounded-full bg-current transition-all duration-300"></span>
                <span data-hamburger-line class="absolute left-1/2 top-[22px] h-[2px] w-5 -translate-x-1/2 rounded-full bg-current transition-all duration-300"></span>
                <span data-hamburger-line class="absolute left-1/2 top-[30px] h-[2px] w-5 -translate-x-1/2 rounded-full bg-current transition-all duration-300"></span>
            </button>
        </div>
    </div>

    <div id="mobile-menu-panel" class="absolute inset-x-0 top-full z-40 hidden border-t border-[#E5E7EB]/80 bg-[#FEF2F2]/95 opacity-0 -translate-y-2 backdrop-blur-xl transition-all duration-300 dark:border-[#27272A]/80 dark:bg-[#0F0F10]/95 md:hidden">
        <div class="mx-auto max-w-7xl px-4 py-3 sm:px-6 lg:px-8">
            <nav class="flex flex-col" aria-label="Mobile navigation">
                <a href="#home" data-nav-link-mobile class="border-b border-[#E5E7EB]/70 px-1 py-3 text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">Home</a>
                <a href="#about" data-nav-link-mobile class="border-b border-[#E5E7EB]/70 px-1 py-3 text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">About</a>
                <a href="#services" data-nav-link-mobile class="border-b border-[#E5E7EB]/70 px-1 py-3 text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">Services</a>
                <a href="#gallery" data-nav-link-mobile class="border-b border-[#E5E7EB]/70 px-1 py-3 text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">Gallery</a>
                <a href="#contact" data-nav-link-mobile class="border-b border-[#E5E7EB]/70 px-1 py-3 text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:border-[#27272A]/70 dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]">Contact</a>
                <button
                    id="mobile-theme-toggle"
                    type="button"
                    class="flex items-center justify-between px-1 py-3 text-left text-[0.95rem] font-medium text-[#4B5563] transition-colors duration-200 hover:text-[#991B1B] dark:text-[#D1D5DB] dark:hover:text-[#FCA5A5]"
                    aria-label="Toggle color theme"
                >
                    <span>Theme</span>
                    <span id="mobile-theme-label" class="rounded-full bg-white/80 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-[0.24em] text-[#6B7280] dark:bg-[#0F0F10]/80 dark:text-[#D1D5DB]">System</span>
                </button>
            </nav>
        </div>
    </div>
</header>

<script>
    (() => {
        const root = document.documentElement;
        const header = document.getElementById('top');
        const shell = document.getElementById('navbar-shell');
        const logoBadge = document.getElementById('logo-badge');
        const companyName = document.getElementById('company-name');
        const companyTagline = document.getElementById('company-tagline');
        const themeToggle = document.getElementById('theme-toggle');
        const mobileThemeToggle = document.getElementById('mobile-theme-toggle');
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu-panel');
        const hamburgerLines = Array.from(document.querySelectorAll('[data-hamburger-line]'));
        const desktopLinks = Array.from(document.querySelectorAll('[data-nav-link]'));
        const mobileLinks = Array.from(document.querySelectorAll('[data-nav-link-mobile]'));
        const allLinks = [...desktopLinks, ...mobileLinks];
        const storageKey = 'company-profile-theme';
        const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');

        const applyTheme = (themePreference) => {
            const resolvedTheme = themePreference === 'system'
                ? (mediaQuery.matches ? 'dark' : 'light')
                : themePreference;

            root.classList.toggle('dark', resolvedTheme === 'dark');

            const isDark = resolvedTheme === 'dark';
            const lightIcon = document.getElementById('theme-icon-light');
            const darkIcon = document.getElementById('theme-icon-dark');
            const mobileThemeLabel = document.getElementById('mobile-theme-label');

            if (themeToggle) {
                themeToggle.setAttribute('aria-pressed', String(isDark));
                themeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
            }

            if (mobileThemeToggle) {
                mobileThemeToggle.setAttribute('aria-pressed', String(isDark));
                mobileThemeToggle.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
            }

            if (mobileThemeLabel) {
                mobileThemeLabel.textContent = resolvedTheme === 'dark' ? 'Dark' : resolvedTheme === 'light' ? 'Light' : 'System';
            }

            if (lightIcon && darkIcon) {
                lightIcon.classList.toggle('hidden', isDark);
                darkIcon.classList.toggle('hidden', !isDark);
            }
        };

        const getThemePreference = () => {
            const savedTheme = localStorage.getItem(storageKey);
            return savedTheme === 'light' || savedTheme === 'dark' || savedTheme === 'system'
                ? savedTheme
                : 'system';
        };

        const setThemePreference = (themePreference) => {
            localStorage.setItem(storageKey, themePreference);
            applyTheme(themePreference);
        };

        const updateNavbarState = () => {
            const scrolled = window.scrollY > 12;

            if (header) {
                header.classList.toggle('shadow-[0_14px_40px_-22px_rgba(17,24,39,0.35)]', scrolled);
            }

            if (shell) {
                shell.classList.toggle('py-3', scrolled);
                shell.classList.toggle('lg:py-4', scrolled);
            }

            if (logoBadge) {
                logoBadge.classList.toggle('h-10', scrolled);
                logoBadge.classList.toggle('w-10', scrolled);
                logoBadge.classList.toggle('h-11', !scrolled);
                logoBadge.classList.toggle('w-11', !scrolled);
            }

            if (companyName) {
                companyName.classList.toggle('text-[0.96rem]', scrolled);
                companyName.classList.toggle('text-[1.05rem]', !scrolled);
            }

            if (companyTagline) {
                companyTagline.classList.toggle('text-[0.62rem]', scrolled);
                companyTagline.classList.toggle('text-[0.68rem]', !scrolled);
            }
        };

        const updateActiveLink = (activeId) => {
            allLinks.forEach((link) => {
                const isActive = link.getAttribute('href') === `#${activeId}`;
                const underline = link.querySelector('span:last-child');
                const isDark = root.classList.contains('dark');

                link.classList.toggle('text-[#991B1B]', isActive);
                link.classList.toggle('text-[#FCA5A5]', isActive && isDark);
                link.classList.toggle('text-[#4B5563]', !isActive && !isDark);
                link.classList.toggle('text-[#D1D5DB]', !isActive && isDark);
                link.classList.toggle('font-semibold', isActive);
                link.classList.toggle('font-medium', !isActive);

                if (underline) {
                    underline.classList.toggle('scale-x-100', isActive);
                    underline.classList.toggle('scale-x-0', !isActive);
                }
            });
        };

        const setMenuOpen = (isOpen) => {
            if (!mobileMenu || !mobileMenuToggle) {
                return;
            }

            mobileMenu.classList.toggle('hidden', !isOpen);
            mobileMenu.classList.toggle('opacity-0', !isOpen);
            mobileMenu.classList.toggle('-translate-y-2', !isOpen);
            mobileMenu.classList.toggle('opacity-100', isOpen);
            mobileMenu.classList.toggle('translate-y-0', isOpen);
            mobileMenuToggle.setAttribute('aria-expanded', String(isOpen));
            document.body.classList.toggle('overflow-hidden', isOpen);

            hamburgerLines.forEach((line, index) => {
                line.classList.toggle('translate-y-[8px]', isOpen && index === 0);
                line.classList.toggle('rotate-45', isOpen && index === 0);
                line.classList.toggle('opacity-0', isOpen && index === 1);
                line.classList.toggle('-translate-y-[8px]', isOpen && index === 2);
                line.classList.toggle('-rotate-45', isOpen && index === 2);
            });
        };

        const closeMobileMenu = () => setMenuOpen(false);

        const toggleTheme = () => {
            const currentPreference = getThemePreference();
            const nextPreference = currentPreference === 'dark'
                ? 'light'
                : currentPreference === 'light'
                    ? 'dark'
                    : (mediaQuery.matches ? 'light' : 'dark');

            setThemePreference(nextPreference);
        };

        if (themeToggle) {
            themeToggle.addEventListener('click', toggleTheme);
        }

        if (mobileThemeToggle) {
            mobileThemeToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                toggleTheme();
                closeMobileMenu();
            });
        }

        if (mobileMenuToggle && mobileMenu) {
            mobileMenuToggle.addEventListener('click', () => {
                const isExpanded = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                setMenuOpen(!isExpanded);
            });

            allLinks.forEach((link) => {
                link.addEventListener('click', closeMobileMenu);
            });

            document.addEventListener('click', (event) => {
                if (!header?.contains(event.target) && !mobileMenuToggle.contains(event.target)) {
                    closeMobileMenu();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeMobileMenu();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    closeMobileMenu();
                }
            });
        }

        const sections = Array.from(document.querySelectorAll('section[id]'));

        if (sections.length) {
            const observer = new IntersectionObserver((entries) => {
                const visibleEntry = entries
                    .filter((entry) => entry.isIntersecting)
                    .sort((a, b) => b.intersectionRatio - a.intersectionRatio)[0];

                if (visibleEntry) {
                    updateActiveLink(visibleEntry.target.id);
                }
            }, {
                rootMargin: '-35% 0px -45% 0px',
                threshold: [0.2, 0.4],
            });

            sections.forEach((section) => observer.observe(section));
        }

        applyTheme(getThemePreference());
        updateNavbarState();
        updateActiveLink('');

        window.addEventListener('scroll', updateNavbarState, { passive: true });

        mediaQuery.addEventListener('change', () => {
            if (getThemePreference() === 'system') {
                applyTheme('system');
            }
        });
    })();
</script>
