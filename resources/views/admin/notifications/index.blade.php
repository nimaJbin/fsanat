@extends('layouts.admin.authenticated', [
    'title' => 'اعلانها', 'pageTitle' => 'اعلانها',
    'pageDescription' => 'اعلانهای ثبتشده و وضعیت خواندهشدن آنها.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'اعلانها']],
])

@section('content')
@php
    $typeLabels = [
        'order' => 'سفارش',
        'payment' => 'پرداخت',
        'shipment' => 'ارسال',
        'inventory' => 'موجودی',
        'ticket' => 'تیکت',
        'wallet' => 'کیف پول',
        'import' => 'واردات',
        'system' => 'سیستم',
    ];
    $typeLabel = fn ($value) => $typeLabels[$value] ?? $value;
@endphp
<x-ui.card>
    <x-ui.table label="فهرست اعلانها" :empty="$notifications->isEmpty()" empty-title="اعلانی ثبت نشده است" empty-message="اعلانهای مربوط به سفارشها، موجودی و سایر رویدادها در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>نوع</th><th>پیام</th><th>وضعیت خواندن</th><th>تاریخ</th><th class="text-end">عملیات</th></tr></x-slot:head>
        @foreach($notifications as $notification)
            <tr>
                <td><x-ui.badge variant="neutral">{{ $typeLabel($notification->type) }}</x-ui.badge></td>
                <td>{{ $notification->message }}</td>
                <td>
                    @if($notification->read_at)
                        <x-ui.badge variant="success">خواندهشده</x-ui.badge>
                    @else
                        <x-ui.badge variant="warning">خواندهنشده</x-ui.badge>
                    @endif
                </td>
                <td>{{ $notification->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
                <td class="text-end">
                    @unless($notification->read_at)
                        <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                            @csrf
                            @method('PUT')
                            <x-ui.button type="submit" variant="secondary">علامتگذاری بهعنوان خواندهشده</x-ui.button>
                        </form>
                    @else
                        <span class="text-secondary">—</span>
                    @endunless
                </td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $notifications->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
