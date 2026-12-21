@extends('layouts.storefront', [
    'title' => 'سبد خرید | فروشگاه صنعت جوان',
    'description' => 'بررسی محصولات انتخاب‌شده پیش از ثبت سفارش.',
    'canonical' => route('cart.index'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'سبد خرید', 'url' => null]]" />
        <header class="storefront-page__header"><h1>سبد خرید</h1><p>محصولات انتخاب‌شده خود را پیش از ثبت سفارش بررسی کنید.</p></header>

        @if($isEmpty)
            <x-ui.state type="empty" title="سبد خرید خالی است" message="برای شروع، محصولی از کاتالوگ انتخاب کنید.">
                <x-ui.button :href="route('products.index')" variant="accent">مشاهده محصولات</x-ui.button>
            </x-ui.state>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th scope="col">محصول</th><th scope="col">تعداد</th><th scope="col">قیمت واحد</th><th scope="col">جمع</th><th scope="col"><span class="visually-hidden">عملیات</span></th></tr></thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item['product']->name }}</td>
                                <td>{{ number_format($item['quantity']) }}</td>
                                <td>{{ $item['unit_price_rial'] !== null ? number_format($item['unit_price_rial']).' ریال' : 'استعلام قیمت' }}</td>
                                <td>{{ number_format($item['line_total_rial']).' ریال' }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" variant="danger">حذف</x-ui.button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mt-4">
                <strong>جمع کل: {{ number_format(array_sum(array_column($items, 'line_total_rial'))).' ریال' }}</strong>
                @auth
                    @if(auth()->user()->role === \App\Enums\UserRole::Customer)
                        <x-ui.button :href="route('checkout.index')" variant="accent">ادامه و ثبت سفارش</x-ui.button>
                    @else
                        <x-ui.button :href="route('admin.dashboard')" variant="secondary">حساب کاربری کارکنان</x-ui.button>
                    @endif
                @else
                    <x-ui.button :href="route('customer.login')" variant="accent">برای ثبت سفارش وارد شوید</x-ui.button>
                @endauth
            </div>
        @endif
    </div>
</main>
@endsection
