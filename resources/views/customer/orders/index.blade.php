@extends('layouts.storefront', [
    'title' => 'سفارش‌های من | فروشگاه صنعت جوان',
    'description' => 'وضعیت سفارش‌های ثبت‌شده توسط مشتری.',
    'canonical' => route('customer.orders.index'),
])

@section('content')
@php
    $statusVariant = fn ($status) => match ($status) {
        'completed' => 'success',
        'processing' => 'info',
        'canceled', 'expired' => 'error',
        default => 'warning',
    };
@endphp
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'سفارش‌های من', 'url' => null]]" />
        <header class="storefront-page__header"><h1>سفارش‌های من</h1><p>سفارش‌های ثبت‌شده و وضعیت پرداخت آن‌ها را پیگیری کنید.</p></header>

        @if($orders->isEmpty())
            <x-ui.state type="empty" title="سفارشی ثبت نشده است" message="پس از ثبت سفارش، وضعیت آن در اینجا نمایش داده می‌شود.">
                <x-ui.button :href="route('products.index')" variant="accent">مشاهده محصولات</x-ui.button>
            </x-ui.state>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th scope="col">شماره سفارش</th><th scope="col">تاریخ</th><th scope="col">تعداد کالا</th><th scope="col">مبلغ</th><th scope="col">وضعیت</th><th scope="col">پرداخت</th><th scope="col"><span class="visually-hidden">عملیات</span></th></tr></thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr>
                                <td dir="ltr">{{ $order->number }}</td>
                                <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                <td>{{ number_format($order->items_count) }}</td>
                                <td>{{ number_format($order->grand_total_rial).' ریال' }}</td>
                                <td><x-ui.badge :variant="$statusVariant($order->status->value)">{{ $order->status->label() }}</x-ui.badge></td>
                                <td>{{ $order->payment_status->value === 'paid' ? 'پرداخت‌شده' : 'در انتظار تأیید' }}</td>
                                <td class="text-end"><x-ui.button :href="route('customer.orders.show', $order)" variant="secondary">جزئیات</x-ui.button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="storefront-pagination">{{ $orders->links() }}</div>
        @endif
    </div>
</main>
@endsection
