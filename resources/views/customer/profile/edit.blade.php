@extends('layouts.storefront', [
    'title' => 'ویرایش نمایه | فروشگاه صنعت جوان',
    'description' => 'بهروزرسانی اطلاعات حساب مشتری.',
    'canonical' => route('customer.profile.edit'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page storefront-auth">
        <x-storefront.breadcrumbs :items="[['name' => 'نمایه من', 'url' => null]]" />
        <x-ui.card title="اطلاعات حساب" description="نام و شماره تماس مورد استفاده در سفارشها را بهروزرسانی کنید.">
            @if($errors->any())<x-ui.alert variant="error" title="بهروزرسانی ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <form method="POST" action="{{ route('customer.profile.update') }}">
                @csrf
                @method('PUT')
                <x-ui.input name="name" label="نام و نام خانوادگی" :value="old('name', $user->name)" required autocomplete="name" maxlength="255" />
                <x-ui.input name="phone" label="شماره تماس" type="tel" :value="old('phone', $profile?->phone)" dir="ltr" autocomplete="tel" help="این شماره برای هماهنگی سفارش استفاده میشود." />
                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <x-ui.button :href="route('customer.orders.index')" variant="secondary">بازگشت به سفارشها</x-ui.button>
                    <x-ui.button type="submit" variant="accent">ذخیره تغییرات</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</main>
@endsection
