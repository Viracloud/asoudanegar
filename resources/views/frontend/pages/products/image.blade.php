<x-site::responsive-image
    :src="route('frontend.products.image', ['locale' => app()->getLocale(), 'media' => $image])"
    :width="$image->width"
    :height="$image->height"
    :alt="$image->alt() ?? ''"
    :eager="$eager ?? false"
/>
