@props(['title', 'id', 'link', 'href' => '#categories', 'eyebrow' => null, 'subtitle' => null])
<header class="storefront-section-heading">
    <div class="storefront-section-heading__title">
        @if($eyebrow)
            <p>{{ $eyebrow }}</p>
        @endif
        <div class="storefront-section-heading__row">
            <h2 id="{{ $id }}">{{ $title }}</h2>
            {{ $meta ?? '' }}
        </div>
        @if($subtitle)
            <p class="storefront-section-heading__subtitle">{{ $subtitle }}</p>
        @endif
    </div>
    <a href="{{ $href }}">{{ $link }}<i class="ti ti-chevron-left" aria-hidden="true"></i></a>
</header>
