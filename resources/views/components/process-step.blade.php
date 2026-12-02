{{--
    One step of the "How it works" timeline. Vertical on phones, horizontal from md.
    The connecting line is drawn by the step itself (hidden on the last step).

    <x-process-step :number="1" :step="$step" :last="false" />
--}}
@props(['number', 'step', 'last' => false])

<li class="relative flex gap-4 pb-8 last:pb-0 md:flex-1 md:flex-col md:items-center md:gap-0 md:pb-0 md:text-center">
    {{-- Connector: down on phones, across from md --}}
    @unless($last)
        <span class="absolute left-7 top-14 h-[calc(100%-3.5rem)] w-0.5 bg-primary-light md:left-[calc(50%+2.25rem)] md:top-7 md:h-0.5 md:w-[calc(100%-4.5rem)]" aria-hidden="true"></span>
    @endunless

    <span class="relative z-10 flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-primary text-white shadow-soft ring-4 ring-primary-tint">
        <x-icon :name="$step['icon']" class="h-7 w-7" />
        <span class="absolute -right-1 -top-1 flex h-6 w-6 items-center justify-center rounded-full bg-accent text-sm font-bold text-ink" aria-hidden="true">{{ $number }}</span>
    </span>

    <div class="pt-1 md:mt-4 md:px-2 md:pt-0">
        <h3 class="font-bold text-ink">
            <span class="sr-only">{{ __('Step') }} {{ $number }}: </span>{{ __($step['title']) }}
        </h3>
        <p class="mt-1 text-sm text-muted">{{ __($step['description']) }}</p>
    </div>
</li>
