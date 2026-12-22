@php
    $variant = $action['variant'] ?? 'secondary';
    $icon = $action['icon'] ?? 'ti-dots';
    $label = $action['label'] ?? 'عملیات';
@endphp

@if(! empty($action['href']))
    <x-ui.button
        :href="$action['href']"
        :variant="$variant"
        :icon="$icon"
        :aria-label="$label"
        :title="$label"
        class="ui-icon-btn"
    />
@elseif(! empty($action['action']))
    <form
        method="POST"
        action="{{ $action['action'] }}"
        class="d-inline"
        @if(! empty($action['confirm'])) onsubmit="return confirm('{{ $action['confirm'] }}')" @endif
    >
        @csrf
        @method($action['method'] ?? 'POST')
        <x-ui.button
            type="submit"
            :variant="$variant"
            :icon="$icon"
            :aria-label="$label"
            :title="$label"
            class="ui-icon-btn"
        />
    </form>
@endif