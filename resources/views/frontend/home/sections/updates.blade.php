<section class="home-updates" aria-labelledby="home-updates-title">
    <x-site::container>
        <h2 class="home-section-title" id="home-updates-title">{{ __('updates.heading') }}</h2>
        <div class="home-updates__grid">
            @foreach ($updates as $update)
                <article class="home-updates__card">
                    <div class="home-updates__media">
                        @if ($image = $update['image'])
                            <x-site::responsive-image :src="$image['src']" :width="$image['width']" :height="$image['height']"
                                :alt="$image['alt']" style="object-position: {{ $image['position'] }}" />
                        @else
                            <x-site::responsive-image :src="asset('assets/frontend/images/industry-600.jpg')"
                                width="600" height="400" :alt="__('frontend.photo_caption')" />
                        @endif
                        <p class="home-updates__category">{{ $update['category'] }}</p>
                    </div>
                    <div class="home-updates__body">
                        @if ($date = $update['updatedAt'])
                            <p class="home-updates__date">
                                {{ __('updates.updated') }}
                                <time datetime="{{ $date->toDateString() }}">{{ $date->locale(app()->getLocale())->isoFormat('LL') }}</time>
                            </p>
                        @endif
                        <h3 class="content-preview content-preview--2">{{ $update['title'] }}</h3>
                        <div class="home-updates__footer">
                            <x-site::button class="home-button" :href="$update['href']" :aria-label="__('frontend.read_more').' '.$update['title']">
                                {{ __('frontend.read_more') }} <span class="home-updates__arrow" aria-hidden="true">→</span>
                            </x-site::button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </x-site::container>
</section>
