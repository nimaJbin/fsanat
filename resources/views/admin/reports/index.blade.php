@extends('layouts.admin.authenticated', [
    'title' => 'گزارش فروش', 'pageTitle' => 'گزارش فروش',
    'pageDescription' => 'شاخص‌های عملیاتی محاسبه‌شده از سوابق سفارش‌ها و موجودی.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'گزارش فروش']],
])

@section('content')
@php
    $rial = fn ($value) => number_format((int) $value).' ریال';
    $topProducts = $report['top_products'] ?? [];
@endphp
<x-ui.alert variant="info" title="منبع اعداد">
    شاخص‌های این صفحه از سوابق ثبت‌شده سفارش‌ها و موجودی کاتالوگ محاسبه می‌شوند و مقدار نمایشی ندارند.
</x-ui.alert>

<div class="row row-cards mb-4">
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="کل سفارش‌ها" :value="number_format((int) ($report['orders_total'] ?? 0))" icon="ti-shopping-cart" variant="neutral" />
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="سفارش‌های پرداخت‌شده" :value="number_format((int) ($report['paid_orders'] ?? 0))" icon="ti-circle-check" variant="success" />
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="درآمد" :value="$rial($report['revenue_rial'] ?? 0)" icon="ti-cash" variant="neutral" />
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="بهای تمام‌شده کالا" :value="$rial($report['base_cost_rial'] ?? 0)" icon="ti-packages" variant="neutral" />
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="سود ناخالص" :value="$rial($report['gross_profit_rial'] ?? 0)" icon="ti-trending-up" variant="success" />
    </div>
    <div class="col-12 col-sm-6 col-xl-4">
        <x-ui.metric label="کالاهای کم‌موجودی" :value="number_format((int) ($report['low_stock_count'] ?? 0))" icon="ti-alert-triangle" variant="warning" context="نیاز به بررسی موجودی" />
    </div>
</div>

<x-ui.card title="پرفروشترین محصولات" description="بر اساس تعداد و درآمد ثبتشده در سفارشها.">
    <x-ui.table label="پرفروش ترین محصولات" :empty="empty($topProducts)" empty-title="فروش ثبتشدهای وجود ندارد" empty-message="پس از ثبت سفارش، محصولات پرفروش در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>محصول</th><th>تعداد فروختهشده</th><th>درآمد</th></tr></x-slot:head>
        @foreach($topProducts as $product)
            <tr>
                <td>{{ $product['name'] }}</td>
                <td>{{ number_format((int) $product['quantity']) }}</td>
                <td>{{ $rial($product['revenue_rial']) }}</td>
            </tr>
        @endforeach
    </x-ui.table>
</x-ui.card>
@endsection
