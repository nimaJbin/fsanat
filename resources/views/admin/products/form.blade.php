@php
    $editing = $product->exists;
    $primaryCategory = $product->categories->firstWhere('pivot.is_primary', true)?->id;
    $selectedCategories = $product->categories->pluck('id')->all();
    $images = $product->images->sortBy('sort_order')->values();
    $selectedDefault = old('default_image');
    if ($selectedDefault === null && $images->isNotEmpty()) {
        $selectedDefault = 'existing:'.$images->firstWhere('is_default', true)?->id;
    }
@endphp
@extends('layouts.admin.authenticated', [
    'title' => $editing ? 'ویرایش محصول' : 'محصول جدید', 'pageTitle' => $editing ? 'ویرایش محصول' : 'ثبت محصول',
    'pageDescription' => 'اطلاعات پایه، قیمت، موجودی و تصاویر محصول را یکجا ثبت کنید.',
    'breadcrumbs' => [['label' => 'داشبورد', 'url' => route('admin.dashboard')], ['label' => 'محصولات', 'url' => route('admin.products.index')], ['label' => $editing ? 'ویرایش' : 'جدید']],
])

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">@csrf @if($editing) @method('PUT') @endif
        <div class="row row-cards">
            <div class="col-12 col-xl-8"><x-ui.card title="اطلاعات محصول">
                <x-ui.input name="name" label="نام محصول" :value="$product->name" required maxlength="255" />
                <div class="row"><div class="col-md-6"><x-ui.input name="sku" label="SKU" :value="$product->sku" maxlength="100" dir="ltr" /></div><div class="col-md-6"><x-ui.input name="slug" label="شناسه URL" :value="$product->slug" maxlength="255" required /></div></div>
                <div class="mb-3"><label class="form-label" for="field-description">توضیح کوتاه</label><textarea class="form-control @error('description') is-invalid @enderror" id="field-description" name="description" rows="5" maxlength="5000">{{ old('description', $product->description) }}</textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="row"><div class="col-md-6"><x-ui.select name="brand_id" label="برند" :selected="$product->brand_id" :options="$brands"><option value="">بدون برند</option></x-ui.select></div><div class="col-md-6"><x-ui.select name="primary_category_id" label="دستهٔ اصلی" :selected="$primaryCategory" :options="$categories" required /></div></div>
                <div class="mb-3"><label class="form-label" for="field-category-ids">دسته‌های فرعی</label><select class="form-select @error('category_ids') is-invalid @enderror" id="field-category-ids" name="category_ids[]" multiple size="5">@foreach($categories as $id => $name)<option value="{{ $id }}" @selected(in_array((string) $id, array_map('strval', old('category_ids', $selectedCategories)), true))>{{ $name }}</option>@endforeach</select>@error('category_ids')<div class="invalid-feedback">{{ $message }}</div>@enderror<div class="form-hint">اختیاری؛ برای انتخاب چند مورد از Ctrl استفاده کنید.</div></div>
            </x-ui.card></div>
            <div class="col-12 col-xl-4"><x-ui.card title="فروش و موجودی">
                <x-ui.input name="price_rial" label="قیمت فروش (ریال)" type="number" :value="$product->price_rial" min="0" />
                <x-ui.input name="base_cost_rial" label="هزینهٔ پایه (ریال)" type="number" :value="$product->inventory?->base_cost_rial" min="0" />
                <x-ui.input name="quantity_on_hand" label="موجودی فعلی" type="number" :value="$product->inventory?->quantity_on_hand ?? 0" required min="0" />
                <x-ui.input name="reorder_point" label="حد هشدار موجودی" type="number" :value="$product->inventory?->reorder_point ?? 0" required min="0" />
                <x-ui.select name="status" label="وضعیت محصول" :selected="$product->status?->value ?? 'draft'" :options="$statuses" required />
                <x-ui.checkbox name="requires_approval" label="فروش نیازمند تأیید باشد" :checked="$product->requires_approval" />
            </x-ui.card></div>
            <div class="col-12"><x-ui.card title="تصاویر محصول">
                @if($images->isNotEmpty())
                    <p class="text-muted small">تصویر اصلی محصول در کاتالوگ و صفحهٔ محصول نمایش داده می‌شود. می‌توانید متن جایگزین را ویرایش یا تصویری را حذف کنید.</p>
                    @foreach($images as $image)
                        <div class="row g-2 align-items-center mb-3">
                            <div class="col-auto">
                                <img src="{{ asset('storage/'.$image->path) }}" alt="{{ $image->alt ?? $product->name }}" width="64" height="64" class="rounded border object-fit-cover">
                            </div>
                            <div class="col">
                                <label class="form-label" for="image-alt-{{ $image->id }}">متن جایگزین تصویر {{ $loop->iteration }}</label>
                                <input class="form-control" id="image-alt-{{ $image->id }}" name="image_alts[{{ $image->id }}]" value="{{ old('image_alts.'.$image->id, $image->alt) }}" maxlength="255">
                            </div>
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="default_image" id="default-image-{{ $image->id }}" value="existing:{{ $image->id }}" @checked($selectedDefault === 'existing:'.$image->id)>
                                    <label class="form-check-label" for="default-image-{{ $image->id }}">تصویر اصلی</label>
                                </div>
                            </div>
                            <div class="col-auto">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remove_images[]" id="remove-image-{{ $image->id }}" value="{{ $image->id }}" @checked(in_array((string) $image->id, array_map('strval', old('remove_images', [])), true))>
                                    <label class="form-check-label" for="remove-image-{{ $image->id }}">حذف</label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
                <div class="mb-3">
                    <label class="form-label" for="product-images">افزودن تصویر</label>
                    <input class="form-control @error('images') is-invalid @enderror @error('images.*') is-invalid @enderror" id="product-images" name="images[]" type="file" accept="image/jpeg,image/png,image/webp" multiple>
                    @error('images')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @error('images.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-hint">حداکثر ۵ تصویر JPG، PNG یا WebP تا ۲ مگابایت. متن جایگزین تصویرهای جدید از نام محصول گرفته می‌شود.</div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="default_image" id="default-image-new" value="new:0" @checked($selectedDefault === 'new:0')>
                    <label class="form-check-label" for="default-image-new">اولین تصویر آپلودشده به عنوان تصویر اصلی</label>
                </div>
                @if($images->isEmpty())
                    <div class="form-hint mt-2">در صورت عدم بارگذاری تصویر، تصویر جایگزین مجاز کاتالوگ نمایش داده می‌شود.</div>
                @endif
            </x-ui.card></div>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-end mt-4"><x-ui.button :href="route('admin.products.index')" variant="secondary">انصراف</x-ui.button><x-ui.button type="submit" variant="accent">ذخیره محصول</x-ui.button></div>
    </form>
@endsection
