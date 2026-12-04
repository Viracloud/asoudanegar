@php($specifications = array_filter(array_map(fn ($field) => [$field, $product->localized($field)], $product::SPECIFICATIONS), fn ($item) => $item[1] !== null && $item[1] !== ''))
@if ($specifications)
    <h2>{{ __('catalog.specifications') }}</h2>
    <dl class="catalog-specifications">
        @foreach ($specifications as [$field, $value])
            <div><dt>{{ __('catalog.'.$field) }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
@endif
