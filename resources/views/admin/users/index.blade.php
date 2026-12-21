@extends('layouts.admin.authenticated', [
    'title' => 'کاربران', 'pageTitle' => 'کاربران',
    'pageDescription' => 'مدیریت وضعیت حساب‌ها و سطح دسترسی کاربران.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'کاربران']],
])

@section('content')
@php($roleOptions = collect(\App\Enums\UserRole::cases())->mapWithKeys(fn ($role): array => [$role->value => $role->label()])->all())
<x-ui.card description="تغییر نقش و وضعیت فعالیت هر کاربر از طریق همان ردیف ذخیره می‌شود.">
    <x-ui.table label="فهرست کاربران" :empty="$users->isEmpty()" empty-title="کاربری ثبت نشده است" empty-message="پس از ثبت حساب کاربری، فهرست کاربران در اینجا نمایش داده می‌شود.">
        <x-slot:head><tr><th>کاربر</th><th>ایمیل</th><th>تنظیمات حساب</th></tr></x-slot:head>
        @foreach($users as $user)
            <tr>
                <td>
                    <strong class="d-block">{{ $user->name }}</strong>
                    <small class="text-secondary" dir="ltr">{{ $user->username }}</small>
                </td>
                <td dir="ltr" class="small">{{ $user->email }}</td>
                <td>
                    <form method="POST" action="{{ route('admin.users.update', $user) }}" class="d-flex flex-wrap align-items-end gap-2">
                        @csrf
                        @method('PUT')
                        <div class="flex-grow-1">
                            <x-ui.select name="role" label="نقش" :options="$roleOptions" :selected="$user->role->value" id="user-{{ $user->id }}-role" aria-label="نقش {{ $user->name }}" />
                        </div>
                        <div>
                            <x-ui.checkbox name="is_active" label="حساب فعال" value="1" :checked="$user->is_active" id="user-{{ $user->id }}-active" />
                        </div>
                        <x-ui.button type="submit" variant="secondary">ذخیره</x-ui.button>
                    </form>
                </td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $users->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
