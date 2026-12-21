@extends('layouts.storefront', [
    'title' => 'ورود مشتری | فروشگاه صنعت جوان',
    'description' => 'ورود به حساب مشتری فروشگاه صنعت جوان.',
    'canonical' => route('customer.login'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page storefront-auth">
        <x-storefront.breadcrumbs :items="[['name' => 'ورود مشتری', 'url' => null]]" />
        <x-ui.card title="ورود به حساب مشتری">
            @if($errors->any())
                <x-ui.alert variant="error" title="ورود ناموفق بود">{{ $errors->first() }}</x-ui.alert>
            @endif
            <form method="POST" action="{{ route('customer.login.store') }}">
                @csrf
                <x-ui.input name="username" label="نام کاربری" required autofocus autocomplete="username" />
                <x-ui.input name="password" label="رمز عبور" type="password" required autocomplete="current-password" />
                <x-ui.button type="submit" variant="accent">وارد شوید</x-ui.button>
            </form>
            <p class="mt-3 mb-0 text-muted small">حساب ندارید؟ <a href="{{ route('customer.register') }}">ثبت نام کنید</a>.</p>
        </x-ui.card>
    </div>
</main>
@endsection
