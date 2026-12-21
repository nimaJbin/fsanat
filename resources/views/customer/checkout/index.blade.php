@extends('layouts.storefront', [
    'title' => 'ثبت سفارش | فروشگاه صنعت جوان',
    'description' => 'تکمیل اطلاعات ارسال و ثبت سفارش.',
    'canonical' => route('checkout.index'),
])

@section('content')
@php($total = array_sum(array_column($items, 'line_total_rial')))
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'سبد خرید', 'url' => route('cart.index')], ['name' => 'ثبت سفارش', 'url' => null]]" />
        <header class="storefront-page__header"><h1>ثبت سفارش</h1><p>اطلاعات گیرنده و نشانی ارسال را وارد کنید. پرداخت پس از بررسی سفارش توسط فروشگاه تأیید می‌شود.</p></header>

        @if($errors->any())
            <x-ui.alert variant="error" title="سفارش ثبت نشد">{{ $errors->first() }}</x-ui.alert>
        @endif

        @if($items === [])
            <x-ui.state type="empty" title="سبد خرید خالی است" message="ابتدا محصولاتی را به سبد خرید اضافه کنید.">
                <x-ui.button :href="route('products.index')" variant="accent">مشاهده محصولات</x-ui.button>
            </x-ui.state>
        @else
            <form method="POST" action="{{ route('checkout.store') }}">
                @csrf
                <div class="row g-4">
                    <div class="col-12 col-lg-7">
                        <x-ui.card title="اطلاعات گیرنده و ارسال">
                            <x-ui.input name="customer_name" label="نام گیرنده" :value="old('customer_name', auth()->user()->name)" required />
                            <div class="row">
                                <div class="col-md-6"><x-ui.input name="customer_phone" label="شمارهٔ تماس" :value="old('customer_phone')" type="tel" required dir="ltr" /></div>
                                <div class="col-md-6"><x-ui.input name="customer_email" label="ایمیل (اختیاری)" :value="old('customer_email', auth()->user()->email)" type="email" dir="ltr" /></div>
                            </div>
                            <div class="row">
                                <div class="col-md-6"><x-ui.input name="shipping_province" label="استان" :value="old('shipping_province')" required /></div>
                                <div class="col-md-6"><x-ui.input name="shipping_city" label="شهر" :value="old('shipping_city')" required /></div>
                            </div>
                            <x-ui.input name="shipping_address" label="نشانی کامل" :value="old('shipping_address')" required />
                            <x-ui.input name="shipping_postal_code" label="کد پستی" :value="old('shipping_postal_code')" required dir="ltr" />
                            <div class="mb-3">
                                <label class="form-label" for="checkout-note">توضیح سفارش (اختیاری)</label>
                                <textarea class="form-control" id="checkout-note" name="note" rows="3" maxlength="500">{{ old('note') }}</textarea>
                            </div>
                        </x-ui.card>
                    </div>
                    <div class="col-12 col-lg-5">
                        <x-ui.card title="خلاصهٔ سفارش">
                            <ul class="list-unstyled mb-3">
                                @foreach($items as $item)
                                    <li class="d-flex justify-content-between gap-3 mb-2">
                                        <span>{{ $item['product']->name }} ({{ number_format($item['quantity']) }})</span>
                                        <strong>{{ number_format($item['line_total_rial']).' ریال' }}</strong>
                                    </li>
                                @endforeach
                            </ul>
                            <p class="h5">جمع کل: {{ number_format($total).' ریال' }}</p>
                            <x-ui.button type="submit" variant="accent">ثبت سفارش</x-ui.button>
                            <p class="text-muted small mt-3 mb-0">درگاه پرداخت توسط مالک فروشگاه بعداً معرفی می‌شود؛ فعلاً سفارش در وضعیت «در انتظار تأیید پرداخت» ثبت می‌شود.</p>
                        </x-ui.card>
                    </div>
                </div>
            </form>
        @endif
    </div>
</main>
@endsection
