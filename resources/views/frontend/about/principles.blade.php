@php($principles = array_filter(['mission', 'vision', 'values'], fn ($field) => filled($about->localized($field))))
@if ($principles)
<div class="about-principles">
    @foreach ($principles as $field)
        <div class="about-principles__item">
            <{{ $headingLevel }}>{{ __('about.fields.'.$field) }}</{{ $headingLevel }}>
            <p>{{ $about->localized($field) }}</p>
        </div>
    @endforeach
</div>
@endif
