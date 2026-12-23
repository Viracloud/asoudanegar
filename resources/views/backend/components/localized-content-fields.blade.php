<div data-settings-tabs>
    <div class="mb-3" data-tab-list aria-label="{{ __('about.languages') }}" hidden>
        @foreach (config('locales.supported') as $code => $language)
            <button class="cms-tab" type="button" id="{{ $prefix }}-tab-{{ $code }}" aria-controls="{{ $prefix }}-panel-{{ $code }}"
                lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</button>
        @endforeach
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section id="{{ $prefix }}-panel-{{ $code }}" class="card-custom-p mb-3">
            <h2 class="section-title" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</h2>
            @foreach ($fieldGroups ?? ['' => array_keys($fields)] as $heading => $keys)
                @if ($heading)
                    <h3 class="section-title mt-3">{{ $heading }}</h3>
                @endif
                <div class="row g-3">
                    @foreach ($keys as $key)
                        @php($limit = $fields[$key])
                        @include('backend.components.cms-field', [
                            'field' => $key.'_'.$code, 'label' => __($catalog.'.'.($key === 'title' ? $titleKey : $key)), 'value' => $record->getAttribute($key.'_'.$code),
                            'type' => $limit > 255 ? 'textarea' : 'text', 'limit' => $limit,
                            'richText' => in_array($key, $richTextFields ?? [], true),
                            'rows' => in_array($key, $richTextFields ?? [], true) ? 8 : 4,
                            'column' => in_array($key, $richTextFields ?? [], true) || $limit > 255 ? 'col-12' : 'col-12 col-md-6',
                            'lang' => $language['lang'], 'dir' => $language['dir'],
                        ])
                    @endforeach
                </div>
            @endforeach
        </section>
    @endforeach
</div>
