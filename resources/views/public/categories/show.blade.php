@extends('layouts.storefront', [
    'title' => $category->name.' | فروشگاه صنعت جوان',
    'description' => 'محصولات فعال دسته‌بندی '.$category->name.' در فروشگاه صنعت جوان؛ مشخصات، قیمت و وضعیت موجودی.',
    'canonical' => route('categories.show', ['id' => $category->id, 'slug' => $category->slug]),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="$breadcrumbs" />

        <header class="storefront-page__header">
            <h1>{{ $category->name }}</h1>
            <p>{{ number_format($products->total()) }} محصول فعال در این دسته‌بندی و زیرمجموعه‌های آن.</p>
        </header>

        @if($category->children->isNotEmpty())
            <nav class="storefront-category-chips" aria-label="زیرمجموعه‌های {{ $category->name }}">
                @foreach($category->children as $child)
                    <a class="storefront-category-chip" href="{{ route('categories.show', ['id' => $child->id, 'slug' => $child->slug]) }}">{{ $child->name }}</a>
                @endforeach
            </nav>
        @endif

        @if($products->isEmpty())
            <x-ui.state type="empty" title="در این دسته‌بندی محصول فعالی وجود ندارد" message="می‌توانید سایر محصولات کاتالوگ را مشاهده کنید.">
                <x-ui.button :href="route('products.index')" variant="secondary">مشاهده همهٔ محصولات</x-ui.button>
            </x-ui.state>
        @else
            <x-storefront.product-grid :products="$products->items()" empty="در این دسته‌بندی محصول فعالی وجود ندارد" />
            <div class="storefront-pagination">{{ $products->links() }}</div>
        @endif
    </div>
</main>
@endsection
