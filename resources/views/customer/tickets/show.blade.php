@extends('layouts.storefront', [
    'title' => $ticket->subject.' | فروشگاه صنعت جوان',
    'description' => 'گفتگوی تیکت پشتیبانی.',
    'canonical' => route('customer.tickets.show', $ticket),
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
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'تیکتهای من', 'url' => route('customer.tickets.index')], ['name' => $ticket->subject, 'url' => null]]" />
        <header class="storefront-page__header"><h1>{{ $ticket->subject }}</h1><p>وضعیت: <x-ui.badge :variant="$statusVariant($ticket->status)">{{ $statusLabel($ticket->status) }}</x-ui.badge></p></header>

        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <x-ui.card title="گفتگو" description="پیامهای شما و پاسخهای پشتیبانی.">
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
                            <x-ui.state type="empty" title="پیامی ثبت نشده است" message="اولین پیام خود را ارسال کنید." />
                        @endforelse
                    </div>
                </x-ui.card>
            </div>
            <div class="col-12 col-lg-5">
                <x-ui.card title="ارسال پیام جدید">
                    @if($errors->any())<x-ui.alert variant="error" title="ارسال پیام ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
                    <form method="POST" action="{{ route('customer.tickets.reply', $ticket) }}">
                        @csrf
                        <x-ui.textarea name="body" label="متن پیام" :rows="5" :value="old('body')" required help="پیام شما به عنوان بخشی از همین گفتگو ثبت میشود." />
                        <x-ui.button type="submit" variant="accent">ارسال پیام</x-ui.button>
                    </form>
                </x-ui.card>
            </div>
        </div>
    </div>
</main>
@endsection
