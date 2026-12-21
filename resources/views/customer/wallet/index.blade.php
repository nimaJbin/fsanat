@extends('layouts.storefront', [
    'title' => 'کیف پول من | فروشگاه صنعت جوان',
    'description' => 'موجودی و تراکنشهای کیف پول مشتری.',
    'canonical' => route('customer.wallet.index'),
])

@section('content')
@php
    $directionLabel = fn (string $value) => match ($value) {
        'credit' => 'واریز',
        'debit' => 'برداشت',
        default => $value,
    };
    $directionVariant = fn (string $value) => $value === 'credit' ? 'success' : 'error';
@endphp
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'کیف پول من', 'url' => null]]" />
        <header class="storefront-page__header"><h1>کیف پول من</h1><p>موجودی و تراکنشهای ثبتشده کیف پول شما.</p></header>

        <div class="row g-4 mb-4">
            <div class="col-12 col-md-6">
                <x-ui.card title="موجودی فعلی">
                    <p class="h2 mb-0">{{ number_format((int) ($balance_rial ?? 0)).' ریال' }}</p>
                </x-ui.card>
            </div>
        </div>

        <x-ui.alert variant="info" title="نحوه تغییر موجودی">
            در حال حاضر موجودی کیف پول تنها از طریق تنظیمات دستی مدیریت فروشگاه تغییر میکند و شارژ آنلاین پشتیبانی نمیشود. تراکنشهای ثبتشده نیز قابل ویرایش یا حذف نیستند.
        </x-ui.alert>

        <x-ui.card title="تراکنشها">
            @if($transactions->isEmpty())
                <x-ui.state type="empty" title="تراکنشی ثبت نشده است" message="پس از ثبت تنظیم دستی توسط فروشگاه، تراکنشها در اینجا نمایش داده میشوند." />
            @else
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th scope="col">تاریخ</th><th scope="col">جهت</th><th scope="col">مبلغ</th><th scope="col">توضیح</th><th scope="col">موجودی پس از تراکنش</th></tr></thead>
                        <tbody>
                            @foreach($transactions as $transaction)
                                <tr>
                                    <td>{{ $transaction->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
                                    <td><x-ui.badge :variant="$directionVariant($transaction->direction)">{{ $directionLabel($transaction->direction) }}</x-ui.badge></td>
                                    <td>{{ number_format((int) $transaction->amount_rial).' ریال' }}</td>
                                    <td>{{ $transaction->note ?: '—' }}</td>
                                    <td>{{ number_format((int) $transaction->balance_after).' ریال' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="storefront-pagination">{{ $transactions->links() }}</div>
            @endif
        </x-ui.card>
    </div>
</main>
@endsection
