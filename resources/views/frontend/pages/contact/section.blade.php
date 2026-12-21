<section class="contact-section" aria-labelledby="page-heading">
    <x-site::container class="contact-layout">
        @if ($address || $footerMapLink || $contactGroups->isNotEmpty() || $contactSocials)
            @include('frontend.pages.contact.information')
        @endif
        @include('frontend.pages.contact.form')
    </x-site::container>
</section>
