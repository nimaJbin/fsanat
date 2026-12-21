@extends('layouts.admin.authenticated', [
    'title' => 'گزارش رویدادها', 'pageTitle' => 'گزارش رویدادها',
    'pageDescription' => 'سوابق عملیات انجامشده توسط کاربران و سیستم.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'گزارش رویدادها']],
])

@section('content')
<x-ui.card description="عملیات ثبتشده قابل ویرایش نیستند و برای بررسی تغییرات کاربران استفاده میشوند.">
    <x-ui.table label="فهرست رویدادهای ثبتشده" :empty="$logs->isEmpty()" empty-title="رویدادی ثبت نشده است" empty-message="پس از انجام عملیات توسط کاربران، سوابق آنها در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>کاربر</th><th>عملیات</th><th>نوع موجودیت</th><th>شناسه</th><th>تاریخ</th></tr></x-slot:head>
        @foreach($logs as $log)
            <tr>
                <td>{{ $log->actor?->name ?? 'سیستم' }}</td>
                <td><span class="badge bg-secondary-lt text-secondary" dir="ltr">{{ $log->action }}</span></td>
                <td class="small">{{ $log->subject_type }}</td>
                <td dir="ltr" class="small">{{ $log->subject_id ?? '—' }}</td>
                <td>{{ $log->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $logs->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
