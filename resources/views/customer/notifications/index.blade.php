@extends('layouts.storefront', [
    'title' => 'اعلانهای من | فروشگاه صنعت جوان',
    'description' => 'اعلانهای مربوط به سفارشها و حساب مشتری.',
    'canonical' => route('customer.notifications.index'),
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
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'اعلانهای من', 'url' => null]]" />
        <header class="storefront-page__header"><h1>اعلانهای من</h1><p>تازهترین پیامها درباره سفارشها و حساب شما.</p></header>

        @if($notifications->isEmpty())
            <x-ui.state type="empty" title="اعلانی ثبت نشده است" message="پس از ثبت سفارش یا تغییر وضعیت آن، اعلانها در اینجا نمایش داده میشوند." />
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th scope="col">نوع</th><th scope="col">پیام</th><th scope="col">وضعیت خواندن</th><th scope="col">تاریخ</th><th scope="col"><span class="visually-hidden">عملیات</span></th></tr></thead>
                    <tbody>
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
                                        <form method="POST" action="{{ route('customer.notifications.read', $notification) }}">
                                            @csrf
                                            @method('PUT')
                                            <x-ui.button type="submit" variant="secondary">خواندهشده</x-ui.button>
                                        </form>
                                    @else
                                        <span class="text-secondary">—</span>
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="storefront-pagination">{{ $notifications->links() }}</div>
        @endif
    </div>
</main>
@endsection
