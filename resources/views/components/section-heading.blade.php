@props(['eyebrow' => null, 'title', 'description' => null, 'align' => 'left'])

<div class="@if($align === 'center') mx-auto text-center @endif max-w-3xl">
    @if ($eyebrow)
        <p class="text-sm font-semibold uppercase tracking-[0.35em] text-[#991B1B] dark:text-[#FCA5A5]">
            {{ $eyebrow }}
        </p>
    @endif

    <h2 class="mt-3 text-3xl font-semibold tracking-tight text-[#111827] dark:text-[#F9FAFB] sm:text-4xl">
        {{ $title }}
    </h2>

    @if ($description)
        <p class="mt-4 text-lg leading-8 text-[#6B7280] dark:text-[#D1D5DB]">
            {{ $description }}
        </p>
    @endif
</div>
