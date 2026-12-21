@extends('layouts.admin.authenticated', [
    'title' => 'واردات دادهها', 'pageTitle' => 'واردات دادهها',
    'pageDescription' => 'مرور دستهبندیها و موجودی واردشده از فایلهای JSON.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'واردات دادهها']],
])

@section('page-actions')<x-ui.button :href="route('admin.imports.create')" variant="accent" icon="ti-plus">واردات جدید</x-ui.button>@endsection

@section('content')
@php
    $statusLabel = fn (string $value) => match ($value) {
        'pending' => 'در انتظار پیشنمایش',
        'previewed' => 'پیشنمایششده',
        'committed' => 'تکمیلشده',
        'failed' => 'ناموفق',
        default => $value,
    };
    $statusVariant = fn (string $value) => match ($value) {
        'committed' => 'success',
        'failed' => 'error',
        'previewed' => 'info',
        default => 'warning',
    };
@endphp
<x-ui.card>
    <x-ui.table label="فهرست دستههای واردات" :empty="$batches->isEmpty()" empty-title="وارداتی ثبت نشده است" empty-message="فایلهای JSON واردشده و نتیجه پیشنمایش آنها در اینجا نمایش داده میشوند.">
        <x-slot:head><tr><th>فایل دستهها</th><th>فایل موجودی</th><th>وضعیت</th><th>تعداد ردیفها</th><th>تاریخ</th></tr></x-slot:head>
        @foreach($batches as $batch)
            @php
                $categoryFile = $batch->categories_file_name ?? $batch->file_name ?? null;
                $inventoryFile = $batch->inventory_file_name ?? null;
                $categoryCount = $batch->categories_count ?? null;
                $inventoryCount = $batch->inventory_count ?? $batch->rows_count ?? null;
            @endphp
            <tr>
                <td dir="ltr" class="small">{{ $categoryFile ?? '—' }}</td>
                <td dir="ltr" class="small">{{ $inventoryFile ?? '—' }}</td>
                <td><x-ui.badge :variant="$statusVariant($batch->status)">{{ $statusLabel($batch->status) }}</x-ui.badge></td>
                <td>
                    @if($categoryCount !== null){{ number_format((int) $categoryCount) }} دسته@else—@endif
                    /
                    @if($inventoryCount !== null){{ number_format((int) $inventoryCount) }} ردیف موجودی@else—@endif
                </td>
                <td>{{ $batch->created_at?->format('Y/m/d H:i') ?? '—' }}</td>
            </tr>
        @endforeach
        <x-slot:footer>{{ $batches->links() }}</x-slot:footer>
    </x-ui.table>
</x-ui.card>
@endsection
