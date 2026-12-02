{{--
    One table of RTI officers on the Right to Information page (Head Office or Regional Offices).
    Each row carries data-* values that the filters above the tables use.

    @include('partials.rti-officers-table', ['id' => 'rti-head', 'heading' => ..., 'officers' => $headOfficers])
--}}
@php
    $headers = [__('Title'), __('Name'), __('Designation'), __('RTI Officer Type'), __('Office'), __('District'), __('Province'),
        __('Address 01'), __('Address 02'), __('Address 03'), __('Telephone 01'), __('Fax'), __('Mobile No.'), __('Email')];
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
            <table class="w-full min-w-[1600px] border-collapse text-left text-sm">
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
                            $office = $officer->isHeadOffice() ? __('Head Office') : $officer->regionalOffice?->textIn('name');
                            $address = [$officer->address_1, $officer->address_2, $officer->address_3];
                        @endphp
                        <tr class="align-top transition-colors odd:bg-white even:bg-page/60 hover:bg-primary-tint/40"
                            data-rti-row
                            data-office="{{ $officer->isHeadOffice() ? 'head_office' : 'office-' . $officer->regional_office_id }}"
                            data-district="{{ $officer->district }}"
                            data-province="{{ $officer->province }}"
                            data-type="{{ $officer->rti_type }}">
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->title }}</td>
                            <td class="min-w-[11rem] px-4 py-3 font-semibold text-ink">{{ $officer->name }}</td>
                            <td class="min-w-[11rem] px-4 py-3">{{ $officer->designation }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-block whitespace-nowrap rounded-full bg-primary-tint px-2.5 py-0.5 text-xs font-semibold text-primary-dark">{{ __($officer->type_label) }}</span>
                            </td>
                            <td class="min-w-[11rem] px-4 py-3">{{ $office }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->district ? __($officer->district) : '' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->province_label ? __($officer->province_label) : '' }}</td>
                            @foreach($address as $line)
                                <td class="min-w-[9rem] px-4 py-3">{{ $line }}</td>
                            @endforeach
                            <td class="whitespace-nowrap px-4 py-3">
                                @if($officer->telephone)<a href="tel:{{ preg_replace('/[^\d+]/', '', $officer->telephone) }}" class="hover:text-primary hover:underline">{{ $officer->telephone }}</a>@endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $officer->fax }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                @if($officer->mobile)<a href="tel:{{ preg_replace('/[^\d+]/', '', $officer->mobile) }}" class="hover:text-primary hover:underline">{{ $officer->mobile }}</a>@endif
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
