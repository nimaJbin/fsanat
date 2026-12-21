@extends('layouts.admin.authenticated', [
    'title' => 'کیف پول کاربران', 'pageTitle' => 'کیف پول کاربران',
    'pageDescription' => 'نمای کلی موجودی کیف پول و دسترسی به دفتر تراکنشها.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'کیف پول کاربران']],
])

@section('content')
<x-ui.card description="موجودی نمایشدادهشده، جمع تراکنشهای ثبتشده در دفتر کیف پول است.">
    <x-ui.table label="فهرست موجودی کیف پول کاربران" :empty="$users->isEmpty()" empty-title="کاربری ثبت نشده است" empty-message="پس از ثبت حساب کاربری، موجودی کیف پول در اینجا نمایش داده میشود.">
        <x-slot:head><tr><th>کاربر</th><th>نام کاربری</th><th>موجودی کیف پول</th><th class="text-end">عملیات</th></tr></x-slot:head>
        @foreach($users as $user)
            <tr>
                <td class="fw-semibold">{{ $user->name }}</td>
                <td dir="ltr" class="small">{{ $user->username }}</td>
                <td>{{ number_format((int) ($user->wallet_balance_rial ?? 0)).' ریال' }}</td>
                <td class="text-end"><x-ui.button :href="route('admin.wallets.show', $user)" variant="secondary">مشاهده دفتر</x-ui.button></td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $users->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
