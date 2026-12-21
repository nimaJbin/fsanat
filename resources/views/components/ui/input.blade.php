@props([
    'name',
    'label',
    'type' => 'text',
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
    @if($type === 'password')
        <div class="ui-password-field">
    @endif
            <input
                {{ $attributes->except('id')->class(['form-control', 'ui-password-field__input' => $type === 'password', 'is-invalid' => $errors->has($name)]) }}
                id="{{ $fieldId }}"
                name="{{ $name }}"
                type="{{ $type }}"
                value="{{ $type === 'password' ? '' : old($name, $value) }}"
                @required($required)
                @if($errors->has($name)) aria-invalid="true" aria-describedby="{{ $errorId }}"
                @elseif($help) aria-describedby="{{ $helpId }}" @endif
            >
            @if($type === 'password')
                <button
                    class="ui-password-toggle"
                    type="button"
                    data-password-toggle="{{ $fieldId }}"
                    aria-controls="{{ $fieldId }}"
                    aria-label="نمایش رمز عبور"
                    title="نمایش رمز عبور"
                >
                    <i class="ti ti-eye" aria-hidden="true"></i>
                </button>
            @endif
    @if($type === 'password')
        </div>
    @endif
    @error($name)<div class="invalid-feedback" id="{{ $errorId }}">{{ $message }}</div>@enderror
    @if($help && ! $errors->has($name))<div class="form-hint" id="{{ $helpId }}">{{ $help }}</div>@endif
</div>
