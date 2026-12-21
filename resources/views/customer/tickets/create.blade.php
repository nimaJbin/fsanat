@extends('layouts.storefront', [
    'title' => 'ثبت تیکت | فروشگاه صنعت جوان',
    'description' => 'ثبت درخواست پشتیبانی جدید.',
    'canonical' => route('customer.tickets.create'),
])

@section('content')
<main id="main-content">
    <div class="container-xl storefront-page storefront-auth">
        <x-storefront.breadcrumbs :items="[['name' => 'تیکتهای من', 'url' => route('customer.tickets.index')], ['name' => 'تیکت جدید', 'url' => null]]" />
        <x-ui.card title="ثبت تیکت جدید" description="درخواست یا مشکل خود را شرح دهید تا کارشناس پشتیبانی بررسی کند.">
            @if($errors->any())<x-ui.alert variant="error" title="ثبت تیکت ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <form method="POST" action="{{ route('customer.tickets.store') }}">
                @csrf
                <x-ui.input name="subject" label="موضوع" :value="old('subject')" required maxlength="255" autofocus />
                <x-ui.textarea name="body" label="توضیح" :rows="6" :value="old('body')" required help="مشکل یا درخواست خود را به طور کامل شرح دهید." />
                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <x-ui.button :href="route('customer.tickets.index')" variant="secondary">انصراف</x-ui.button>
                    <x-ui.button type="submit" variant="accent">ثبت تیکت</x-ui.button>
                </div>
            </form>
        </x-ui.card>
    </div>
</main>
@endsection
