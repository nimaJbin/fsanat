@props(['product'])
<article {{ $attributes->class(['storefront-product-card']) }}>
    <div class="storefront-product-card__media">
        @if(! empty($product['discount_percent']))
            <div class="storefront-product-card__badges">
                <span class="storefront-product-card__discount">{{ $product['discount_percent'] }}٪ تخفیف</span>
            </div>
        @endif
        <img
            src="{{ $product['image_url'] ?? asset('images/samples/images.png') }}"
            alt="{{ $product['image_alt'] ?? $product['name'] }}"
            class="storefront-product-card__img"
            loading="lazy"
        >
    </div>
    <div class="storefront-product-card__body">
        <span class="storefront-product-card__eyebrow">{{ $product['eyebrow'] ?? 'محصول صنعتی' }}</span>
        <h3>
            @if(! empty($product['url']))
                <a href="{{ $product['url'] }}">{{ $product['name'] }}</a>
            @else
                {{ $product['name'] }}
            @endif
        </h3>
        <div class="storefront-product-card__specs">
            @foreach(($product['specs'] ?? []) as $spec)
                <span>{{ $spec }}</span>
            @endforeach
        </div>
        <span class="storefront-product-card__stock storefront-product-card__stock--{{ $product['stock_variant'] ?? ($product['available'] ? 'available' : 'unavailable') }}">
            {{ $product['stock'] }}
        </span>
        <div class="storefront-product-card__pricing">
            @if(! empty($product['old_price']))
                <del>{{ $product['old_price'] }}</del>
            @endif
            <strong>{{ $product['price'] }}</strong>
        </div>
        @if($product['available'] && ! empty($product['url']))
            <a href="{{ $product['url'] }}" class="storefront-product-card__cta">
                مشاهده محصول<i class="ti ti-arrow-left" aria-hidden="true"></i>
            </a>
        @elseif($product['available'])
            <a href="{{ route('products.index') }}" class="storefront-product-card__cta">
                مشاهده محصول<i class="ti ti-arrow-left" aria-hidden="true"></i>
            </a>
        @else
            <span class="storefront-product-card__cta storefront-product-card__cta--disabled">ناموجود</span>
        @endif
    </div>
</article>
