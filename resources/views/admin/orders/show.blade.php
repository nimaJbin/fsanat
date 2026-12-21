@extends('layouts.admin.authenticated', [
    'title' => 'سفارش '.$order->number, 'pageTitle' => 'سفارش '.$order->number,
    'pageDescription' => 'جزئیات سفارش، وضعیت پرداخت و عملیات مجاز.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'سفارشات', 'url' => route('admin.orders.index')], ['label' => $order->number]],
])

@section('content')
<div class="row row-cards">
    <div class="col-12 col-xl-8">
        <x-ui.card title="کالاهای سفارش">
            <x-ui.table label="کالاهای سفارش {{ $order->number }}">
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
        <x-ui.card title="وضعیت و پرداخت">
            @if($errors->any())<x-ui.alert variant="error" title="بهروزرسانی ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <p>مشتری: {{ $order->user?->name ?? '—' }}</p>
            <p>گیرنده: {{ $order->customer_name }} — {{ $order->customer_phone }}</p>
            <p>نشانی: {{ $order->shipping_province }}، {{ $order->shipping_city }}، {{ $order->shipping_address }} — {{ $order->shipping_postal_code }}</p>
            <p>وضعیت فعلی: {{ $order->status->label() }} / پرداخت: {{ $order->payment_status->value === 'paid' ? 'پرداخت‌شده' : 'در انتظار تأیید' }}</p>
            @if($order->note)<p>توضیح مشتری: {{ $order->note }}</p>@endif
            @if(! in_array($order->status, [\App\Enums\OrderStatus::Completed, \App\Enums\OrderStatus::Canceled], true))
                <form method="POST" action="{{ route('admin.orders.update', $order) }}">
                    @csrf
                    @method('PUT')
                    @php($statuses = collect(\App\Enums\OrderStatus::cases())->mapWithKeys(fn ($status): array => [$status->value => $status->label()])->all())
                    <x-ui.select name="status" label="وضعیت جدید" :options="$statuses" :selected="$order->status->value" />
                    <x-ui.checkbox name="payment_status" label="پرداخت تأیید شد" value="paid" :checked="$order->payment_status->value === 'paid'" />
                    <x-ui.button type="submit" variant="accent">ذخیره وضعیت</x-ui.button>
                </form>
            @endif
        </x-ui.card>
    </div>
</div>
@endsection
