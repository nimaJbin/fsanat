@extends('layouts.admin.authenticated', [
    'title' => 'ارسال سفارشها', 'pageTitle' => 'ارسال سفارشها',
    'pageDescription' => 'ثبت حامل و شماره رهگیری برای سفارشهای پرداختشده.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'ارسال سفارشها']],
])

@section('content')
@php
    $shipmentLabel = fn (string $value) => match ($value) {
        'pending' => 'در انتظار ارسال',
        'shipped' => 'ارسالشده',
        'delivered' => 'تحویلشده',
        'canceled', 'failed' => 'ناموفق',
        default => $value,
    };
    $shipmentVariant = fn (string $value) => match ($value) {
        'delivered' => 'success',
        'shipped' => 'info',
        'canceled', 'failed' => 'error',
        default => 'warning',
    };
@endphp
<x-ui.card description="پس از ثبت حامل و شماره رهگیری، وضعیت ارسال را میتوان از صفحه جزئیات بهروزرسانی کرد.">
    <x-ui.table label="سفارشهای آماده ارسال" :empty="$orders->isEmpty()" empty-title="سفارش آمادهای برای ارسال وجود ندارد" empty-message="سفارشهای پرداختشده یا در دست پردازش در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>شماره سفارش</th><th>مشتری</th><th>پرداخت</th><th>وضعیت ارسال</th><th>ثبت ارسال</th></tr></x-slot:head>
        @foreach($orders as $order)
            @php($latestShipment = $order->relationLoaded('shipments') ? $order->shipments->last() : null)
            <tr>
                <td dir="ltr">{{ $order->number }}</td>
                <td>{{ $order->user?->name ?? '—' }}</td>
                <td>{{ $order->payment_status->value === 'paid' ? 'پرداختشده' : 'در انتظار تأیید' }}</td>
                <td>
                    @if($latestShipment)
                        <x-ui.badge :variant="$shipmentVariant($latestShipment->status->value)">{{ $shipmentLabel($latestShipment->status->value) }}</x-ui.badge>
                    @else
                        <span class="text-secondary">ثبت نشده است</span>
                    @endif
                </td>
                <td>
                    <form method="POST" action="{{ route('admin.shipments.store', $order) }}" class="d-flex flex-wrap align-items-end gap-2">
                        @csrf
                        <div class="flex-grow-1">
                            <x-ui.input name="carrier" label="حامل" :value="old('carrier')" id="order-{{ $order->id }}-carrier" placeholder="نام حامل" />
                        </div>
                        <div class="flex-grow-1">
                            <x-ui.input name="tracking_number" label="شماره رهگیری" :value="old('tracking_number')" id="order-{{ $order->id }}-tracking" dir="ltr" placeholder="اختیاری" />
                        </div>
                        <x-ui.button type="submit" variant="accent">ثبت ارسال</x-ui.button>
                    </form>
                </td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $orders->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
