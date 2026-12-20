@extends('layouts.storefront', [
    'title' => 'محصولات | فروشگاه صنعت جوان',
    'description' => 'فهرست محصولات فعال فروشگاه صنعت جوان؛ جست‌وجو و فیلتر بر اساس دسته‌بندی، برند، قیمت و موجودی.',
    'canonical' => route('products.index'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'محصولات', 'url' => null]]" />

        <header class="storefront-page__header">
            <h1>محصولات کاتالوگ</h1>
            <p>محصولات فعال فروشگاه را بر اساس دسته‌بندی، برند و قیمت مقایسه کنید.</p>
        </header>

        <form class="storefront-filter-form" method="GET" action="{{ route('products.index') }}" role="search" aria-label="فیلتر محصولات">
            <div class="storefront-filter-grid">
                <div class="storefront-form-field">
                    <label for="catalog-search">جست‌وجو</label>
                    <input id="catalog-search" name="search" type="search" value="{{ $selectedFilters['search'] }}" maxlength="100" placeholder="نام محصول، کد کالا یا توضیح">
                </div>
                <div class="storefront-form-field">
                    <label for="catalog-category">دسته‌بندی</label>
                    <select id="catalog-category" name="category">
                        <option value="">همهٔ دسته‌بندی‌ها</option>
                        @foreach($categories as $id => $name)
                            <option value="{{ $id }}" @selected((string) ($selectedFilters['category'] ?? '') === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="storefront-form-field">
                    <label for="catalog-brand">برند</label>
                    <select id="catalog-brand" name="brand">
                        <option value="">همهٔ برندها</option>
                        @foreach($brands as $id => $name)
                            <option value="{{ $id }}" @selected((string) ($selectedFilters['brand'] ?? '') === (string) $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="storefront-form-field">
                    <label for="catalog-sort">ترتیب نمایش</label>
                    <select id="catalog-sort" name="sort">
                        <option value="newest" @selected($selectedFilters['sort'] === 'newest')>جدیدترین</option>
                        <option value="price_asc" @selected($selectedFilters['sort'] === 'price_asc')>ارزان‌ترین</option>
                        <option value="price_desc" @selected($selectedFilters['sort'] === 'price_desc')>گران‌ترین</option>
                        <option value="name_asc" @selected($selectedFilters['sort'] === 'name_asc')>نام (الف تا ی)</option>
                        <option value="name_desc" @selected($selectedFilters['sort'] === 'name_desc')>نام (ی تا الف)</option>
                    </select>
                </div>
            </div>
            <div class="storefront-filter-actions">
                <button class="storefront-button storefront-button--accent" type="submit">اعمال فیلتر</button>
                <a class="storefront-button storefront-button--secondary" href="{{ route('products.index') }}">حذف فیلترها</a>
            </div>
        </form>

        <p class="storefront-results-count" role="status">{{ number_format($products->total()) }} محصول یافت شد</p>

        @if($products->isEmpty())
            <x-ui.state type="empty" title="محصولی با این مشخصات یافت نشد" message="فیلترها را تغییر دهید یا همهٔ محصولات را مشاهده کنید.">
                <x-ui.button :href="route('products.index')" variant="secondary">حذف فیلترها</x-ui.button>
            </x-ui.state>
        @else
            <x-storefront.product-grid :products="$products->items()" empty="محصولی یافت نشد" />
            <div class="storefront-pagination">{{ $products->links() }}</div>
        @endif
    </div>
</main>
@endsection
