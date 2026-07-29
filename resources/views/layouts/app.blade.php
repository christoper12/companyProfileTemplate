<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Company Profile')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#FEF2F2] text-[#111827] antialiased transition-colors duration-300 dark:bg-[#0F0F10] dark:text-[#F9FAFB]">
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>

    @yield('content')

    <button
        id="scroll-to-top"
        type="button"
        class="fixed bottom-6 right-6 z-[60] hidden h-14 w-14 items-center justify-center rounded-full border border-[#E5E7EB] bg-[#991B1B] text-white shadow-[0_20px_45px_-15px_rgba(153,27,27,0.45)] transition-all duration-300 hover:bg-[#7F1D1D] dark:border-[#27272A] dark:bg-[#DC2626] dark:hover:bg-[#B91C1C]"
        aria-label="Scroll to top"
    >
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 19V5" />
            <path d="m5 12 7-7 7 7" />
        </svg>
        <span class="pointer-events-none absolute inset-0 rounded-full border-2 border-[#FDE8E8]/40 dark:border-[#FDE8E8]/20" style="clip-path: inset(0 0 100% 0 round 9999px);"></span>
    </button>

</body>
</html>