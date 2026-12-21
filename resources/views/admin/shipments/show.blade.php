@extends('layouts.admin.authenticated', [
    'title' => 'ارسال سفارش '.$order->number, 'pageTitle' => 'ارسال سفارش '.$order->number,
    'pageDescription' => 'اطلاعات حامل و بهروزرسانی وضعیت ارسال.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'ارسال سفارشها', 'url' => route('admin.shipments.index')], ['label' => $order->number]],
])

@section('content')
@php
    $statusOptions = [
        'pending' => 'در انتظار ارسال',
        'shipped' => 'ارسالشده',
        'delivered' => 'تحویلشده',
        'failed' => 'ناموفق',
    ];
    $statusLabel = fn (string $value) => $statusOptions[$value] ?? $value;
    $statusVariant = fn (string $value) => match ($value) {
        'delivered' => 'success',
        'shipped' => 'info',
        'failed' => 'error',
        default => 'warning',
    };
@endphp
<div class="row row-cards">
    <div class="col-12 col-xl-7">
        <x-ui.card title="سفارش {{ $order->number }}">
            <p>مشتری: {{ $order->user?->name ?? '—' }}</p>
            <p>گیرنده: {{ $order->customer_name }} — {{ $order->customer_phone }}</p>
            <p>نشانی: {{ $order->shipping_province }}، {{ $order->shipping_city }}، {{ $order->shipping_address }} — {{ $order->shipping_postal_code }}</p>
            <p>پرداخت: {{ $order->payment_status->value === 'paid' ? 'پرداختشده' : 'در انتظار تأیید پرداخت' }}</p>
        </x-ui.card>
        <x-ui.card title="اطلاعات ارسال" class="mt-4">
            <p>حامل: {{ $shipment->carrier ?: '—' }}</p>
            <p>شماره رهگیری: <span dir="ltr">{{ $shipment->tracking_number ?: '—' }}</span></p>
            <p>وضعیت فعلی: <x-ui.badge :variant="$statusVariant($shipment->status->value)">{{ $statusLabel($shipment->status->value) }}</x-ui.badge></p>
        </x-ui.card>
    </div>
    <div class="col-12 col-xl-5">
        <x-ui.card title="بهروزرسانی وضعیت ارسال">
            @if($errors->any())<x-ui.alert variant="error" title="بهروزرسانی ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <form method="POST" action="{{ route('admin.shipments.update', $shipment) }}">
                @csrf
                @method('PUT')
                <x-ui.select name="status" label="وضعیت جدید" :options="$statusOptions" :selected="$shipment->status->value" required />
                <x-ui.button type="submit" variant="accent">ذخیره وضعیت</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection
