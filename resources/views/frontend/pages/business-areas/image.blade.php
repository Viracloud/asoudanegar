@if ($image)
    <figure class="{{ $figureClass ?? 'about-company__image' }}">
        <x-site::responsive-image
            :src="route('frontend.business-areas.image', ['locale' => app()->getLocale(), 'media' => $image])"
            :width="$image->width"
            :height="$image->height"
            :alt="$image->alt() ?: ($fallbackAlt ?? '')"
            :eager="$eager ?? false"
            style="object-position: {{ max(0, min(100, (int) ($image->focal_x ?? 50))) }}% {{ max(0, min(100, (int) ($image->focal_y ?? 50))) }}%"
        />
    </figure>
@endif
