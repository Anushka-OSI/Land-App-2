{{--
    One FAQ question/answer. Uses <details>, so it opens and closes without JavaScript
    and works with the keyboard and screen readers.

    <x-faq-item question="..." answer="..." :link="route('faq').'#faq-slug'" />
--}}
@props(['question', 'answer', 'link' => null])

<details class="group rounded-2xl border border-line bg-white transition open:border-primary-light open:shadow-soft">
    <summary class="flex min-h-touch cursor-pointer list-none items-center justify-between gap-4 rounded-2xl p-4 font-semibold text-ink marker:hidden hover:text-primary-dark sm:p-5 [&::-webkit-details-marker]:hidden">
        <span>{{ $question }}</span>
        <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-primary-tint text-primary transition-transform group-open:rotate-180 motion-reduce:transition-none">
            <x-icon name="chevron-down" class="h-5 w-5" />
        </span>
    </summary>
    <div class="px-4 pb-5 text-muted sm:px-5">
        <p class="whitespace-pre-line">{{ $answer }}</p>
        @if($link)
            <a href="{{ $link }}" class="mt-3 inline-flex items-center gap-1 font-semibold text-primary hover:text-primary-dark">
                {{ __('More on the FAQ page') }}<x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        @endif
    </div>
</details>
