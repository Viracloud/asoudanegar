<footer @class([
    'mt-8 w-full max-w-[335px] border-t pt-4 text-sm break-words lg:max-w-4xl',
    'border-[#b59654]' => $settings->brand_preset === 'navy-gold',
    'border-[#172844]' => $settings->brand_preset === 'navy',
])>
    <p class="font-semibold">{{ $companyName }}</p>
    @if ($address = $settings->localized('address'))
        <p>{{ $address }}</p>
    @endif
    <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-2">
        @foreach (['phone_primary', 'phone_secondary'] as $field)
            @if ($phone = $settings->$field)
                <li><a class="underline" dir="ltr" href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></li>
            @endif
        @endforeach
        @if ($settings->email)
            <li><a class="underline" dir="ltr" href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>
        @endif
        @if ($settings->whatsapp)
            <li><a class="underline" href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $settings->whatsapp) }}">{{ __('cms.attributes.whatsapp') }}</a></li>
        @endif
        @foreach (\App\Models\Setting::URL_FIELDS as $field)
            @if ($url = $settings->$field)
                <li><a class="underline" href="{{ $url }}">{{ __('cms.attributes.'.$field) }}</a></li>
            @endif
        @endforeach
    </ul>
</footer>
