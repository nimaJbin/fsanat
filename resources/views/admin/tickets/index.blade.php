@extends('layouts.admin.authenticated', [
    'title' => 'تیکتهای پشتیبانی', 'pageTitle' => 'تیکتهای پشتیبانی',
    'pageDescription' => 'بررسی و پاسخگویی به درخواستهای ثبتشده توسط مشتریان.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'تیکتهای پشتیبانی']],
])

@section('content')
@php
    $statusLabel = fn (string $value) => match ($value) {
        'open' => 'باز',
        'answered' => 'پاسخ دادهشده',
        'closed' => 'بسته',
        default => $value,
    };
    $statusVariant = fn (string $value) => match ($value) {
        'open' => 'warning',
        'answered' => 'success',
        'closed' => 'neutral',
        default => 'info',
    };
@endphp
<x-ui.card>
    <x-ui.table label="فهرست تیکتهای پشتیبانی" :empty="$tickets->isEmpty()" empty-title="تیکتی ثبت نشده است" empty-message="درخواستهای مشتریان در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>موضوع</th><th>وضعیت</th><th>مشتری</th><th>آخرین بهروزرسانی</th><th class="text-end">عملیات</th></tr></x-slot:head>
        @foreach($tickets as $ticket)
            <tr>
                <td class="fw-semibold">{{ $ticket->subject }}</td>
                <td><x-ui.badge :variant="$statusVariant($ticket->status)">{{ $statusLabel($ticket->status) }}</x-ui.badge></td>
                <td>{{ $ticket->user?->name ?? '—' }}</td>
                <td>{{ $ticket->updated_at?->format('Y/m/d H:i') ?? '—' }}</td>
                <td class="text-end"><x-ui.button :href="route('admin.tickets.show', $ticket)" variant="secondary">بررسی</x-ui.button></td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $tickets->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
