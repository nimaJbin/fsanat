@extends('layouts.storefront', [
    'title' => 'تیکتهای من | فروشگاه صنعت جوان',
    'description' => 'درخواستها و پیامهای پشتیبانی ثبتشده توسط مشتری.',
    'canonical' => route('customer.tickets.index'),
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
<main id="main-content">
    <div class="container-xl storefront-page">
        <x-storefront.breadcrumbs :items="[['name' => 'تیکتهای من', 'url' => null]]" />
        <header class="storefront-page__header d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div><h1>تیکتهای من</h1><p>درخواستها و پاسخهای پشتیبانی خود را پیگیری کنید.</p></div>
            <x-ui.button :href="route('customer.tickets.create')" variant="accent" icon="ti-plus">تیکت جدید</x-ui.button>
        </header>

        @if($tickets->isEmpty())
            <x-ui.state type="empty" title="تیکتی ثبت نشده است" message="در صورت نیاز به کمک، یک درخواست پشتیبانی ثبت کنید.">
                <x-ui.button :href="route('customer.tickets.create')" variant="accent">ثبت تیکت</x-ui.button>
            </x-ui.state>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th scope="col">موضوع</th><th scope="col">وضعیت</th><th scope="col">آخرین بهروزرسانی</th><th scope="col"><span class="visually-hidden">عملیات</span></th></tr></thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                            <tr>
                                <td class="fw-semibold">{{ $ticket->subject }}</td>
                                <td><x-ui.badge :variant="$statusVariant($ticket->status)">{{ $statusLabel($ticket->status) }}</x-ui.badge></td>
                                <td>{{ $ticket->updated_at?->format('Y/m/d H:i') ?? '—' }}</td>
                                <td class="text-end"><x-ui.button :href="route('customer.tickets.show', $ticket)" variant="secondary">جزئیات</x-ui.button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="storefront-pagination">{{ $tickets->links() }}</div>
        @endif
    </div>
</main>
@endsection
