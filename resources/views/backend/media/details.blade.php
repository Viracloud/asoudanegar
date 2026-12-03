<p class="small text-body-secondary">
    <span dir="ltr">{{ $media->mime_type }} · {{ $media->width }} × {{ $media->height }}</span><br>
    {{ __('cms.bytes', ['size' => number_format($media->byte_size)]) }}
</p>
