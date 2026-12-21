@extends('layouts.admin.authenticated', [
    'title' => 'سفارش‌ها', 'pageTitle' => 'سفارش‌ها',
    'pageDescription' => 'بررسی سفارش‌های ثبت‌شده و وضعیت پرداخت آن‌ها.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'سفارش‌ها']],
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
<x-ui.card>
    <x-ui.table label="فهرست سفارشات" :empty="$orders->isEmpty()" empty-title="سفارشی ثبت نشده است" empty-message="سفارش‌های مشتریان در اینجا نمایش داده می‌شوند.">
        <x-slot:head><tr><th>شماره</th><th>مشتری</th><th>تاریخ</th><th>کالاها</th><th>مبلغ</th><th>وضعیت</th><th>پرداخت</th><th class="text-end">عملیات</th></tr></x-slot:head>
        @foreach($orders as $order)
            <tr>
                <td dir="ltr">{{ $order->number }}</td>
                <td>{{ $order->user?->name ?? '—' }}</td>
                <td>{{ $order->created_at->format('Y/m/d') }}</td>
                <td>{{ number_format($order->items_count) }}</td>
                <td>{{ number_format($order->grand_total_rial).' ریال' }}</td>
                <td><x-ui.badge :variant="$statusVariant($order->status->value)">{{ $order->status->label() }}</x-ui.badge></td>
                <td>{{ $order->payment_status->value === 'paid' ? 'پرداخت‌شده' : 'در انتظار' }}</td>
                <td class="text-end"><x-ui.button :href="route('admin.orders.show', $order)" variant="secondary">بررسی</x-ui.button></td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $orders->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
