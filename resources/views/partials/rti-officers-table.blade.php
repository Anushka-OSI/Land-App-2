{{--
    One table of RTI officers on the Right to Information page (Head Office or Regional Offices).
    Each row carries data-* values that the filters above the tables use.

    @include('partials.rti-officers-table', ['id' => 'rti-head', 'heading' => ..., 'officers' => $headOfficers])
--}}
@php
    $headers = [__('Name'), __('RTI Officer Type'), __('Office'), __('District'), __('Province'),
        __('Address'), __('Telephone'), __('Email')];
@endphp

<section id="{{ $id }}" class="mt-10 first:mt-0" data-rti-section aria-labelledby="{{ $id }}-title">
    <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
        <h2 id="{{ $id }}-title" class="text-xl font-bold text-ink sm:text-2xl">{{ $heading }}</h2>
        <p class="text-sm font-medium text-muted" aria-live="polite">
            <span data-rti-count>{{ count($officers) }}</span> / {{ count($officers) }} {{ __('officers') }}
        </p>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-soft ring-1 ring-line">
        <div class="overflow-x-auto" @if(! count($officers)) hidden @endif>
            <table class="w-full min-w-[1100px] border-collapse text-left text-sm">
                <thead class="bg-primary-dark text-white">
                    <tr>
                        @foreach($headers as $header)
                            <th scope="col" class="whitespace-nowrap px-4 py-3 text-xs font-bold uppercase tracking-wider">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach($officers as $officer)
                        @php
                            $office = $officer->office_label;
                        @endphp
                        <tr class="align-top transition-colors odd:bg-white even:bg-page/60 hover:bg-primary-tint/40"
                            data-rti-row
                            data-office="{{ $officer->isHeadOffice() ? 'head_office' : 'regional' }}"
                            data-district="{{ $officer->district }}"
                            data-province="{{ $officer->province }}"
                            data-type="{{ $officer->rti_type }}">
                            <td class="min-w-[11rem] px-4 py-3 font-semibold text-ink">{{ $officer->name }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block whitespace-nowrap rounded-full bg-primary-tint px-2.5 py-0.5 text-xs font-semibold text-primary-dark">{{ __($officer->type_label) }}</span>
                            </td>
                            <td class="min-w-[11rem] px-4 py-3">{{ $office ? __($office) : '' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->district ? __($officer->district) : '' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->province_label ? __($officer->province_label) : '' }}</td>
                            <td class="min-w-[14rem] px-4 py-3 whitespace-pre-line">{{ $officer->address }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if($officer->telephone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $officer->telephone) }}" class="hover:text-primary hover:underline">{{ $officer->telephone }}</a>@endif
                            </td>
                            <td class="px-4 py-3">
                                @if($officer->email)<a href="mailto:{{ $officer->email }}" class="break-all text-primary hover:underline">{{ $officer->email }}</a>@endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p class="px-4 py-8 text-center text-muted" data-rti-empty @if(count($officers)) hidden @endif>
            {{ count($officers) ? __('No officers match your filters.') : __('No officers listed yet.') }}
        </p>
    </div>
</section>
