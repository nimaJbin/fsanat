@extends('layouts.admin.authenticated', [
    'title' => 'تأیید سفارش '.$order->number, 'pageTitle' => 'تأیید سفارش '.$order->number,
    'pageDescription' => 'بررسی کالاها و ثبت تصمیم تأیید یا رد درخواست.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'تأیید کالا', 'url' => route('admin.approvals.index')], ['label' => $order->number]],
])

@section('content')
@php
    $decisionOptions = ['approve' => 'تأیید کالاها', 'reject' => 'رد درخواست'];
    $approvalLabel = fn (string $value) => match ($value) {
        'not_required' => 'بدون نیاز به تأیید',
        'pending' => 'در انتظار تأیید',
        'approved' => 'تأییدشده',
        'rejected' => 'ردشده',
        default => $value,
    };
    $approvalVariant = fn (string $value) => match ($value) {
        'approved' => 'success',
        'rejected' => 'error',
        'pending' => 'warning',
        default => 'neutral',
    };
    $shipmentLabel = fn (string $value) => match ($value) {
        'pending' => 'در انتظار ارسال',
        'shipped' => 'ارسالشده',
        'delivered' => 'تحویلشده',
        'canceled', 'failed' => 'ناموفق',
        default => $value,
    };
    $latestShipment = $order->relationLoaded('shipments') ? $order->shipments->last() : null;
@endphp
<div class="row row-cards">
    <div class="col-12 col-xl-8">
        <x-ui.card title="کالاهای سفارش {{ $order->number }}">
            <x-ui.table label="کالاهای سفارش {{ $order->number }}" :empty="$order->items->isEmpty()" empty-title="کالایی ثبت نشده است" empty-message="اقلام این سفارش در دسترس نیستند.">
                <x-slot:head><tr><th>محصول</th><th>SKU</th><th>تعداد</th><th>قیمت واحد</th><th>جمع</th></tr></x-slot:head>
                @foreach($order->items as $item)
                    <tr>
                        <td>{{ $item->product_name }}</td>
                        <td dir="ltr">{{ $item->sku }}</td>
                        <td>{{ number_format($item->quantity) }}</td>
                        <td>{{ number_format($item->unit_price_rial).' ریال' }}</td>
                        <td>{{ number_format($item->line_total_rial).' ریال' }}</td>
                    </tr>
                @endforeach
                <x-slot:footer><p class="h5 mb-0 text-end">جمع کل: {{ number_format($order->grand_total_rial).' ریال' }}</p></x-slot:footer>
            </x-ui.table>
        </x-ui.card>
    </div>
    <div class="col-12 col-xl-4">
        <x-ui.card title="تصمیم تأیید">
            @if($errors->any())<x-ui.alert variant="error" title="ثبت تصمیم ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <p>مشتری: {{ $order->user?->name ?? '—' }}</p>
            <p>وضعیت تأیید فعلی: <x-ui.badge :variant="$approvalVariant($order->approval_status->value)">{{ $approvalLabel($order->approval_status->value) }}</x-ui.badge></p>
            <p>پرداخت: {{ $order->payment_status->value === 'paid' ? 'پرداخت‌شده' : 'در انتظار تأیید پرداخت' }}</p>
            <p>ارسال: {{ $latestShipment ? $shipmentLabel($latestShipment->status->value) : 'ثبت نشده است' }}</p>

            <h2 class="h5 mt-4">اطلاعات گیرنده</h2>
            <p>گیرنده: {{ $order->customer_name }} — {{ $order->customer_phone }}</p>
            <p>نشانی: {{ $order->shipping_province }}، {{ $order->shipping_city }}، {{ $order->shipping_address }} — {{ $order->shipping_postal_code }}</p>
            @if($order->note)<p>توضیح مشتری: {{ $order->note }}</p>@endif

            <form method="POST" action="{{ route('admin.approvals.update', $order) }}" class="mt-4">
                @csrf
                @method('PUT')
                <x-ui.select name="decision" label="تصمیم" :options="$decisionOptions" required help="تأیید کالاها یا رد درخواست توسط کارشناس فروش." />
                <x-ui.button type="submit" variant="accent">ثبت تصمیم</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection
