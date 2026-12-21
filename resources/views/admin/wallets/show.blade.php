@extends('layouts.admin.authenticated', [
    'title' => 'کیف پول '.$user->name, 'pageTitle' => 'کیف پول '.$user->name,
    'pageDescription' => 'دفتر تراکنشها و ثبت تنظیم دستی موجودی.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'کیف پول کاربران', 'url' => route('admin.wallets.index')], ['label' => $user->name]],
])

@section('content')
@php
    $directionOptions = ['credit' => 'واریز', 'debit' => 'برداشت'];
    $directionLabel = fn (string $value) => $directionOptions[$value] ?? $value;
    $directionVariant = fn (string $value) => $value === 'credit' ? 'success' : 'error';
@endphp
<x-ui.alert variant="warning" title="دفتر کیف پول تنهاافزوده است">
    تراکنش ثبتشده قابل ویرایش یا حذف نیست. برای تغییر موجودی باید تراکنش تنظیم جدیدی ثبت شود؛ بنابراین پیش از ثبت، مبلغ و جهت را بررسی کنید.
</x-ui.alert>

<div class="row row-cards mb-4">
    <div class="col-12 col-md-6">
        <x-ui.card title="موجودی فعلی">
            <p class="h2 mb-0">{{ number_format((int) ($user->wallet_balance_rial ?? 0)).' ریال' }}</p>
            <p class="text-secondary small mb-0">کاربر: {{ $user->name }} — <span dir="ltr">{{ $user->username }}</span></p>
        </x-ui.card>
    </div>
</div>

<div class="row row-cards">
    <div class="col-12 col-xl-7">
        <x-ui.card title="تراکنشهای کیف پول">
            <x-ui.table label="تراکنشهای کیف پول {{ $user->name }}" :empty="$transactions->isEmpty()" empty-title="تراکنشی ثبت نشده است" empty-message="تنظیمات دستی موجودی در اینجا به صورت تنهاافزوده ثبت میشوند.">
                <x-slot:head><tr><th>تاریخ</th><th>جهت</th><th>مبلغ</th><th>توضیح</th><th>موجودی پس از تراکنش</th></tr></x-slot:head>
                @foreach($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
                        <td><x-ui.badge :variant="$directionVariant($transaction->direction)">{{ $directionLabel($transaction->direction) }}</x-ui.badge></td>
                        <td>{{ number_format((int) $transaction->amount_rial).' ریال' }}</td>
                        <td>{{ $transaction->note ?: '—' }}</td>
                        <td>{{ number_format((int) $transaction->balance_after).' ریال' }}</td>
                    </tr>
                @endforeach
                <x-slot:footer>{{ $transactions->links() }}</x-slot:footer>
            </x-ui.table>
        </x-ui.card>
    </div>
    <div class="col-12 col-xl-5">
        <x-ui.card title="ثبت تنظیم دستی موجودی">
            @if($errors->any())<x-ui.alert variant="error" title="ثبت تراکنش ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <form method="POST" action="{{ route('admin.wallets.adjust', $user) }}">
                @csrf
                <x-ui.input name="amount_rial" label="مبلغ (ریال)" type="number" min="1" step="1" required help="مبلغ مثبت وارد کنید و جهت تراکنش را در فیلد بعدی تعیین کنید." />
                <x-ui.select name="direction" label="جهت تراکنش" :options="$directionOptions" required />
                <x-ui.textarea name="note" label="توضیح" :rows="3" help="دلیل تنظیم موجودی را ثبت کنید." />
                <x-ui.button type="submit" variant="accent">ثبت تراکنش</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection
