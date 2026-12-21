@extends('layouts.admin.authenticated', [
    'title' => $ticket->subject, 'pageTitle' => $ticket->subject,
    'pageDescription' => 'گفتگوی تیکت، تغییر وضعیت و ارسال پاسخ.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'تیکتهای پشتیبانی', 'url' => route('admin.tickets.index')], ['label' => $ticket->subject]],
])

@section('content')
@php
    $statusOptions = ['open' => 'باز', 'answered' => 'پاسخ دادهشده', 'closed' => 'بسته'];
    $statusLabel = fn (string $value) => $statusOptions[$value] ?? $value;
    $statusVariant = fn (string $value) => match ($value) {
        'open' => 'warning',
        'answered' => 'success',
        'closed' => 'neutral',
        default => 'info',
    };
@endphp
<div class="row row-cards">
    <div class="col-12 col-xl-8">
        <x-ui.card title="گفتگو" description="پیامهای مشتری و پاسخهای ثبتشده به ترتیب زمان.">
            <p class="text-secondary small">مشتری: {{ $ticket->user?->name ?? '—' }} — وضعیت: <x-ui.badge :variant="$statusVariant($ticket->status)">{{ $statusLabel($ticket->status) }}</x-ui.badge></p>
            <div class="list-group list-group-flush">
                @forelse($ticket->messages as $message)
                    <article class="list-group-item px-0">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-1">
                            <strong>{{ $message->sender_name }}</strong>
                            <time class="text-secondary small" @if($message->created_at) datetime="{{ $message->created_at->toISOString() }}" @endif>{{ $message->created_at?->format('Y/m/d H:i') ?? '—' }}</time>
                        </div>
                        <p class="mb-0">{{ $message->body }}</p>
                    </article>
                @empty
                    <x-ui.state type="empty" title="پیامی ثبت نشده است" message="پاسخ خود را در سمت چم ارسال کنید." />
                @endforelse
            </div>
        </x-ui.card>
    </div>
    <div class="col-12 col-xl-4">
        <x-ui.card title="وضعیت تیکت" class="mb-4">
            @if($errors->any())<x-ui.alert variant="error" title="بهروزرسانی ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
            <form method="POST" action="{{ route('admin.tickets.update', $ticket) }}">
                @csrf
                @method('PUT')
                <x-ui.select name="status" label="وضعیت جدید" :options="$statusOptions" :selected="$ticket->status" />
                <x-ui.button type="submit" variant="secondary">ذخیره وضعیت</x-ui.button>
            </form>
        </x-ui.card>

        <x-ui.card title="ارسال پاسخ">
            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                @csrf
                <x-ui.textarea name="body" label="متن پاسخ" :rows="5" required help="پاسخ شما به عنوان یک پیام جدید به گفتگو اضافه میشود." />
                <x-ui.button type="submit" variant="accent">ارسال پاسخ</x-ui.button>
            </form>
        </x-ui.card>
    </div>
</div>
@endsection
