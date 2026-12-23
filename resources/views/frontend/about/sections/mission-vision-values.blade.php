<section class="about-principles" aria-label="{{ __('about.sections.principles') }}">
    <x-site::container>
        <div class="about-principles__grid">
            @foreach ($principles as $principle)
                <article class="about-principles__card">
                    @include('frontend.about.icon', ['icon' => $principle['icon']])
                    <h2>{{ $principle['title'] }}</h2>
                    <p>{{ $principle['description'] }}</p>
                </article>
            @endforeach
        </div>
    </x-site::container>
</section>
