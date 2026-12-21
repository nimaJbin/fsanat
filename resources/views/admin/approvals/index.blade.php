@extends('layouts.admin.authenticated', [
    'title' => 'تأیید کالا', 'pageTitle' => 'تأیید کالا',
    'pageDescription' => 'بررسی سفارش‌هایی که نیاز به تأیید کارشناس فروش دارند.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'تأیید کالا']],
])

@section('content')
@php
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
@endphp
<x-ui.card>
    <x-ui.table label="فهرست سفارشات مرتبط با تأیید کالا" :empty="$orders->isEmpty()" empty-title="سفارشی برای بررسی وجود ندارد" empty-message="سفارش‌های ثبت‌شده توسط مشتریان در اینجا نمایش داده می‌شوند.">
        <x-slot:head><tr><th>شماره سفارش</th><th>مشتری</th><th>تعداد کالا</th><th>وضعیت تأیید</th><th>تاریخ ثبت</th><th class="text-end">عملیات</th></tr></x-slot:head>
        @foreach($orders as $order)
            <tr>
                <td dir="ltr">{{ $order->number }}</td>
                <td>{{ $order->user?->name ?? '—' }}</td>
                <td>{{ number_format($order->items_count) }}</td>
                <td><x-ui.badge :variant="$approvalVariant($order->approval_status->value)">{{ $approvalLabel($order->approval_status->value) }}</x-ui.badge></td>
                <td>{{ $order->created_at?->format('Y/m/d') ?? '—' }}</td>
                <td class="text-end"><x-ui.button :href="route('admin.approvals.show', $order)" variant="secondary">بررسی تأیید</x-ui.button></td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $orders->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
