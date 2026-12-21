@extends('layouts.storefront', [
    'title' => 'سفارش '.$order->number.' | فروشگاه صنعت جوان',
    'description' => 'جزئیات سفارش و وضعیت پرداخت.',
    'canonical' => route('customer.orders.show', $order),
])

@section('content')
@php
    $statusVariant = fn ($status) => match ($status) {
        'completed' => 'success',
        'processing' => 'info',
        'canceled', 'expired' => 'error',
        default => 'warning',
    };
    $shipmentLabel = fn ($status) => match ($status) {
        'pending' => 'در انتظار ارسال',
        'shipped' => 'ارسالشده',
        'delivered' => 'تحویلشده',
        'canceled', 'failed' => 'ناموفق',
        default => $status,
    };
@endphp
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'سفارش‌های من', 'url' => route('customer.orders.index')], ['name' => $order->number, 'url' => null]]" />
        <header class="storefront-page__header"><h1>سفارش {{ $order->number }}</h1><p>ثبت‌شده در {{ $order->created_at->format('Y/m/d H:i') }}</p></header>

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <x-ui.card title="کالاهای سفارش">
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead><tr><th scope="col">محصول</th><th scope="col">تعداد</th><th scope="col">قیمت واحد</th><th scope="col">جمع</th></tr></thead>
                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}<small class="d-block text-muted" dir="ltr">{{ $item->sku }}</small></td>
                                        <td>{{ number_format($item->quantity) }}</td>
                                        <td>{{ number_format($item->unit_price_rial).' ریال' }}</td>
                                        <td>{{ number_format($item->line_total_rial).' ریال' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <p class="h5 text-end mt-3">جمع کل: {{ number_format($order->grand_total_rial).' ریال' }}</p>
                </x-ui.card>
            </div>
            <div class="col-12 col-lg-5">
                <x-ui.card title="وضعیت سفارش">
                    <p><x-ui.badge :variant="$statusVariant($order->status->value)">{{ $order->status->label() }}</x-ui.badge></p>
                    <p>پرداخت: {{ $order->payment_status->value === 'paid' ? 'پرداخت‌شده' : 'در انتظار تأیید پرداخت' }}</p>
                    @if(in_array($order->approval_status->value, ['pending', 'rejected'], true))
                        <x-ui.alert :variant="$order->approval_status->value === 'rejected' ? 'error' : 'warning'" :title="$order->approval_status->value === 'rejected' ? 'تأیید کالا رد شد' : 'در انتظار تأیید کالا'">
                            @if($order->approval_status->value === 'rejected')
                                کارشناس فروش تأیید کالاهای این سفارش را رد کرده است. در صورت نیاز با پشتیبانی تماس بگیرید.
                            @else
                                کالاهای سفارش توسط کارشناس فروش بررسی میشوند و پس از تأیید، روند ارسال آغاز میشود.
                            @endif
                        </x-ui.alert>
                    @endif
                    @if($order->relationLoaded('shipments') && $order->shipments->isNotEmpty())
                        <div class="mt-3 border-top pt-3">
                            <h2 class="h5">وضعیت ارسال</h2>
                            @foreach($order->shipments as $shipment)
                                <p class="small mb-2">
                                    حامل: {{ $shipment->carrier ?: '—' }} —
                                    شماره رهگیری: <span dir="ltr">{{ $shipment->tracking_number ?: '—' }}</span> —
                                    وضعیت: {{ $shipmentLabel($shipment->status->value) }}
                                </p>
                            @endforeach
                        </div>
                    @endif
                    <p>گیرنده: {{ $order->customer_name }} — {{ $order->customer_phone }}</p>
                    <p>نشانی: {{ $order->shipping_province }}، {{ $order->shipping_city }}، {{ $order->shipping_address }} — {{ $order->shipping_postal_code }}</p>
                    @if($order->note)<p>توضیح: {{ $order->note }}</p>@endif
                    <x-ui.alert variant="warning" title="پرداخت توسط فروشگاه تأیید می‌شود">
                        درگاه پرداخت توسط مالک فروشگاه بعداً معرفی می‌شود. تا آن زمان پرداخت سفارش به صورت دستی بررسی می‌شود.
                    </x-ui.alert>
                </x-ui.card>
            </div>
        </div>
    </div>
</main>
@endsection
