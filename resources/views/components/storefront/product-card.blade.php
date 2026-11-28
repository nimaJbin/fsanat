@props(['product'])
<article {{ $attributes->class(['storefront-product-card']) }}>
    <div class="storefront-product-card__media">
        <div class="storefront-product-card__badges">
            <span class="storefront-product-card__demo">دمو</span>
            @if(!empty($product['discount_percent']))
                <span class="storefront-product-card__discount">{{ $product['discount_percent'] }}٪ تخفیف</span>
            @endif
        </div>
        <button class="storefront-product-card__fav" type="button" aria-label="افزودن {{ $product['name'] }} به علاقه‌مندی‌ها">
            <i class="ti ti-heart" aria-hidden="true"></i>
        </button>
        <img
            src="{{ asset('images/samples/images.png') }}"
            alt="{{ $product['name'] }}"
            class="storefront-product-card__img"
            loading="lazy"
        >
    </div>
    <div class="storefront-product-card__body">
        <span class="storefront-product-card__eyebrow">{{ $product['eyebrow'] }}</span>
        <h3>{{ $product['name'] }}</h3>
        <div class="storefront-product-card__specs">
            @foreach(($product['specs'] ?? []) as $spec)
                <span>{{ $spec }}</span>
            @endforeach
        </div>
        <span class="storefront-product-card__stock storefront-product-card__stock--{{ $product['stock_variant'] ?? ($product['available'] ? 'available' : 'unavailable') }}">
            {{ $product['stock'] }}
        </span>
        <div class="storefront-product-card__pricing">
            @if(!empty($product['old_price']))
                <del>{{ $product['old_price'] }}</del>
            @endif
            <strong>{{ $product['price'] }}</strong>
        </div>
        <a
            href="#support"
            class="storefront-product-card__cta {{ $product['available'] ? '' : 'storefront-product-card__cta--disabled' }}"
        >
            @if($product['available'])
                مشاهده محصول<i class="ti ti-arrow-left" aria-hidden="true"></i>
            @else
                ناموجود
            @endif
        </a>
    </div>
</article>
