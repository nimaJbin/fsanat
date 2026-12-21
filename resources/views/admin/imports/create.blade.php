@extends('layouts.admin.authenticated', [
    'title' => 'واردات جدید', 'pageTitle' => 'واردات دادهها',
    'pageDescription' => 'انتخاب فایلهای JSON حاوی دستهها و موجودی.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'واردات دادهها', 'url' => route('admin.imports.index')], ['label' => 'جدید']],
])

@section('content')
<div class="row"><div class="col-12 col-xl-8"><x-ui.card title="واردات داده اولیه" description="فایلهای JSON حاوی دستهها و موجودی را انتخاب کنید.">
    <x-ui.alert variant="info" title="روند دو مرحلهای واردات">
        فایلها ابتدا پیشنمایش میشوند و خطاهای احتمالی نمایش داده میشوند. پس از تأیید پیشنمایش، دادهها به کاتالوگ و موجودی اضافه میشوند.
    </x-ui.alert>
    @if($errors->any())<x-ui.alert variant="error" title="آغاز واردات ناموفق بود">{{ $errors->first() }}</x-ui.alert>@endif
    <form method="POST" action="{{ route('admin.imports.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label" for="categories_json">فایل JSON دستهها <span class="text-danger" aria-hidden="true">*</span></label>
            <input class="form-control @error('categories_json') is-invalid @enderror" id="categories_json" name="categories_json" type="file" accept=".json,application/json" required @if($errors->has('categories_json')) aria-invalid="true" aria-describedby="categories_json-error" @endif>
            @error('categories_json')<div class="invalid-feedback" id="categories_json-error">{{ $message }}</div>@enderror
            <div class="form-hint">فایل JSON شامل فهرست دستهبندیها.</div>
        </div>
        <div class="mb-3">
            <label class="form-label" for="inventory_json">فایل JSON موجودی <span class="text-danger" aria-hidden="true">*</span></label>
            <input class="form-control @error('inventory_json') is-invalid @enderror" id="inventory_json" name="inventory_json" type="file" accept=".json,application/json" required @if($errors->has('inventory_json')) aria-invalid="true" aria-describedby="inventory_json-error" @endif>
            @error('inventory_json')<div class="invalid-feedback" id="inventory_json-error">{{ $message }}</div>@enderror
            <div class="form-hint">فایل JSON شامل ردیفهای موجودی کالاها.</div>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-end">
            <x-ui.button :href="route('admin.imports.index')" variant="secondary">انصراف</x-ui.button>
            <x-ui.button type="submit" variant="accent">پیشنمایش واردات</x-ui.button>
        </div>
    </form>
</x-ui.card></div></div>
@endsection
