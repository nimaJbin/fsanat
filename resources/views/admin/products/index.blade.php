@extends('layouts.admin.authenticated', [
    'title' => 'محصولات', 'pageTitle' => 'محصولات',
    'pageDescription' => 'مدیریت اطلاعات فروش، وضعیت و موجودی محصولات.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'محصولات']],
])

@section('page-actions')
    <x-ui.button :href="route('admin.products.create')" variant="accent" icon="ti-plus">محصول جدید</x-ui.button>
@endsection

@section('content')
@php
    $columns = [
        ['key' => 'name', 'label' => 'محصول', 'sortable' => true, 'class' => 'fw-semibold'],
        ['key' => 'sku', 'label' => 'SKU', 'sortable' => true, 'ltr' => true],
        ['key' => 'brand.name', 'label' => 'برند', 'sortable' => false],
        ['key' => 'price_rial', 'label' => 'قیمت', 'sortable' => true, 'type' => 'price', 'align' => 'end'],
        [
            'key' => 'stock_available',
            'label' => 'موجودی قابل فروش',
            'sortable' => true,
            'align' => 'center',
            'render' => fn ($product) => number_format(max(0, (int) $product->stock_available)),
        ],
        [
            'key' => 'status',
            'label' => 'وضعیت',
            'sortable' => true,
            'type' => 'status',
            'badge_map' => [
                'active' => 'success',
                'draft' => 'neutral',
                'inactive' => 'neutral',
                'frozen' => 'warning',
                'unavailable' => 'error',
            ],
        ],
    ];

    $actions = function (\App\Models\Product $product): array {
        $isFrozen = $product->status === \App\Enums\ProductStatus::Frozen;

        return [
            [
                'href' => route('admin.products.edit', $product),
                'icon' => 'ti-pencil',
                'label' => 'ویرایش',
                'variant' => 'secondary',
            ],
            [
                'action' => route('admin.products.freeze', $product),
                'method' => 'PUT',
                'icon' => $isFrozen ? 'ti-player-play' : 'ti-player-pause',
                'label' => $isFrozen ? 'رفع توقف' : 'توقف پویا',
                'variant' => 'secondary',
                'confirm' => $isFrozen ? null : 'توقف پویا باعث مخفی شدن موقت محصول از فروشگاه می‌شود. ادامه؟',
            ],
            [
                'action' => route('admin.products.destroy', $product),
                'method' => 'DELETE',
                'icon' => 'ti-trash',
                'label' => 'حذف',
                'variant' => 'danger',
                'confirm' => 'این محصول حذف شود؟',
            ],
        ];
    };
@endphp

<x-ui.card>
    <x-ui.table
        label="فهرست محصولات"
        :columns="$columns"
        :rows="$products"
        :actions="$actions"
        empty-title="محصولی ثبت نشده است"
        empty-message="اولین محصول کاتالوگ را ثبت کنید."
        searchable
        :search-value="$filters['search'] ?? ''"
        search-placeholder="نام محصول، کد کالا یا توضیح"
        filterable
        :filters="['status' => ['label' => 'وضعیت', 'placeholder' => 'همه وضعیت‌ها', 'options' => $statusOptions]]"
        :filter-values="$filters"
        toggleable
        table-id="admin-products"
    >
        <x-slot:footer>{{ $products->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection