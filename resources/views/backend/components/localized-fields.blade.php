@foreach ($fields as $key => $limit)
    <fieldset class="mb-4">
        <legend class="h6">{{ $fieldLabels[$key] ?? __('cms.fields.'.$key) }}</legend>
        <div class="row g-3">
            @foreach (config('locales.supported') as $code => $language)
                @include('backend.components.cms-field', [
                    'field' => $key.'_'.$code,
                    'label' => $language['label'],
                    'value' => $record?->getAttribute($key.'_'.$code),
                    'type' => in_array($key, ['description', 'seo_description']) ? 'textarea' : 'text',
                    'limit' => $limit,
                    'column' => 'col-12 col-lg-4',
                    'lang' => $language['lang'],
                    'dir' => $language['dir'],
                ])
            @endforeach
        </div>
    </fieldset>
@endforeach
