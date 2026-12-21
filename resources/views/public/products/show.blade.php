@extends('layouts.storefront', [
    'title' => $product['name'].' | فروشگاه صنعت جوان',
    'description' => \Illuminate\Support\Str::limit(strip_tags($product['description'] ?: $product['name'].' — مشخصات، قیمت و وضعیت موجودی در فروشگاه صنعت جوان.'), 150),
    'canonical' => route('products.show', ['id' => $product['id'], 'slug' => $product['slug']]),
])

@section('content')
@php
    $breadcrumbs = [['name' => 'محصولات', 'url' => route('products.index')]];
    if ($product['primary_category']) {
        $breadcrumbs[] = ['name' => $product['primary_category']['name'], 'url' => $product['primary_category']['url']];
    }
    $breadcrumbs[] = ['name' => $product['name'], 'url' => null];
@endphp
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="$breadcrumbs" />

        <article class="storefront-product-detail">
            <div class="storefront-product-detail__gallery">
                <img src="{{ $product['default_image_url'] }}" alt="{{ $product['default_image_alt'] }}" class="storefront-product-detail__main-image">
                @if(count($product['images']) > 1)
                    <div class="storefront-product-detail__thumbs" aria-label="تصاویر محصول">
                        @foreach($product['images'] as $image)
                            <img src="{{ $image['url'] }}" alt="{{ $image['alt'] }}" loading="lazy">
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="storefront-product-detail__info">
                @if($product['brand'])
                    <span class="storefront-product-detail__brand">{{ $product['brand'] }}</span>
                @endif
                <h1>{{ $product['name'] }}</h1>
                @if($product['sku'])
                    <p class="storefront-product-detail__sku">کد کالا: <span dir="ltr">{{ $product['sku'] }}</span></p>
                @endif
                @if($product['categories'] !== [])
                    <p class="storefront-product-detail__categories">
                        دسته‌بندی:
                        @foreach($product['categories'] as $category)
                            <a href="{{ $category['url'] }}">{{ $category['name'] }}</a>@if(! $loop->last)<span aria-hidden="true">،</span>@endif
                        @endforeach
                    </p>
                @endif

                <div class="storefront-product-detail__price">{{ $product['price_formatted'] }}</div>
                <span class="storefront-product-card__stock storefront-product-card__stock--{{ $product['stock_variant'] }}">
                    {{ $product['stock'] }}
                </span>

                @if($product['requires_approval'])
                    <p class="storefront-product-detail__notice">فروش این محصول نیازمند تأیید کارشناس فروش است.</p>
                @endif

                @if($product['description'])
                    <div class="storefront-product-detail__description">
                        {!! nl2br(e($product['description'])) !!}
                    </div>
                @endif

                <div class="storefront-product-detail__actions">
                    @if($product['available'])
                        <form method="POST" action="{{ route('cart.add', ['product' => $product['id']]) }}">
                            @csrf
                            <button class="storefront-button storefront-button--accent" type="submit">افزودن به سبد خرید</button>
                        </form>
                    @endif
                    <a class="storefront-button storefront-button--secondary" href="{{ route('products.index') }}">بازگشت به فهرست محصولات</a>
                </div>
                <p class="storefront-product-detail__notice">ثبت سفارش آنلاین در مرحلهٔ سفارش‌ها فعال می‌شود؛ برای استعلام خرید با پشتیبانی تماس بگیرید.</p>
            </div>
        </article>
    </div>
</main>
@endsection
