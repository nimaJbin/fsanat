@extends('layouts.storefront', [
    'title' => 'ثبت نام مشتری | فروشگاه صنعت جوان',
    'description' => 'ایجاد حساب مشتری برای ثبت سفارش در فروشگاه صنعت جوان.',
    'canonical' => route('customer.register'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page storefront-auth">
        <x-storefront.breadcrumbs :items="[['name' => 'ثبت نام مشتری', 'url' => null]]" />
        <x-ui.card title="ایجاد حساب مشتری">
            @if($errors->any())
                <x-ui.alert variant="error" title="ثبت نام ناموفق بود">{{ $errors->first() }}</x-ui.alert>
            @endif
            <form method="POST" action="{{ route('customer.register.store') }}">
                @csrf
                <x-ui.input name="name" label="نام و نام خانوادگی" :value="old('name')" required autofocus />
                <div class="row">
                    <div class="col-md-6"><x-ui.input name="username" label="نام کاربری" :value="old('username')" required autocomplete="username" dir="ltr" /></div>
                    <div class="col-md-6"><x-ui.input name="phone" label="شمارهٔ تماس" :value="old('phone')" type="tel" dir="ltr" /></div>
                </div>
                <x-ui.input name="email" label="ایمیل" :value="old('email')" type="email" required autocomplete="email" dir="ltr" />
                <div class="row">
                    <div class="col-md-6"><x-ui.input name="password" label="رمز عبور" type="password" required autocomplete="new-password" /></div>
                    <div class="col-md-6"><x-ui.input name="password_confirmation" label="تأیید رمز عبور" type="password" required autocomplete="new-password" /></div>
                </div>
                <x-ui.button type="submit" variant="accent">ایجاد حساب</x-ui.button>
            </form>
            <p class="mt-3 mb-0 text-muted small">از قبل حساب دارید؟ <a href="{{ route('customer.login') }}">وارد شوید</a>.</p>
        </x-ui.card>
    </div>
</main>
@endsection
