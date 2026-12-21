@props([
    'name',
    'label',
    'rows' => 4,
    'value' => null,
    'help' => null,
    'required' => false,
])

@php($fieldId = $attributes->get('id', 'field-'.$name))
@php($errorId = $fieldId.'-error')
@php($helpId = $fieldId.'-help')

<div class="mb-3">
    <label class="form-label" for="{{ $fieldId }}">
        {{ $label }}
        @if($required)<span class="text-danger" aria-hidden="true">*</span>@endif
    </label>
    <textarea
        {{ $attributes->except('id')->class(['form-control', 'is-invalid' => $errors->has($name)]) }}
        id="{{ $fieldId }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        @required($required)
        @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $errorId }}"
        @elseif($help) aria-describedby="{{ $helpId }}" @endif
    >{{ old($name, $value) }}</textarea>
    @error($name)<div class="invalid-feedback" id="{{ $errorId }}">{{ $message }}</div>@enderror
    @if($help && ! $errors->has($name))<div class="form-hint" id="{{ $helpId }}">{{ $help }}</div>@endif
</div>
