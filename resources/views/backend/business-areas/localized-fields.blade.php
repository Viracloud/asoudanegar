<div data-settings-tabs>
    <div class="mb-3" data-tab-list aria-label="{{ __('about.languages') }}" hidden>
        @foreach (config('locales.supported') as $code => $language)
            <button class="cms-tab" type="button" id="area-tab-{{ $code }}" aria-controls="area-panel-{{ $code }}"
                lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</button>
        @endforeach
    </div>
    @foreach (config('locales.supported') as $code => $language)
        <section id="area-panel-{{ $code }}" class="mb-3">
            <h2 class="h6" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</h2>
            <div class="row g-3">
                @foreach ($fields as $key => $limit)
                    @include('backend.components.cms-field', [
                        'field' => $key.'_'.$code, 'label' => __('business-areas.'.($key === 'title' ? 'area_title' : $key)), 'value' => $record->getAttribute($key.'_'.$code),
                        'type' => $limit > 255 ? 'textarea' : 'text', 'limit' => $limit,
                        'column' => $limit > 255 ? 'col-12' : 'col-12 col-md-6',
                        'lang' => $language['lang'], 'dir' => $language['dir'],
                    ])
                @endforeach
            </div>
        </section>
    @endforeach
</div>
