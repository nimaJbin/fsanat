@props([
    'label' => 'جدول',
    'empty' => false,
    'emptyTitle' => 'داده‌ای پیدا نشد',
    'emptyMessage' => null,
    'columns' => [],
    'rows' => null,
    'searchable' => false,
    'searchValue' => '',
    'searchPlaceholder' => 'جستجو…',
    'filterable' => false,
    'filters' => [],
    'filterValues' => [],
    'toggleable' => false,
    'actions' => null,
    'actionsLabel' => 'عملیات',
    'tableId' => null,
])

@php
    $isDataDriven = count($columns) > 0;
    $queryParams = request()->query();
    $currentSort = $queryParams['sort'] ?? null;
    $currentDirection = ($queryParams['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
    $baseUrl = url()->current();
    $resolvedId = $tableId ?? 'tbl-'.substr(md5($label), 0, 10);

    $sortUrl = function (string $key) use ($queryParams, $baseUrl, $currentSort, $currentDirection): string {
        $nextQuery = $queryParams;
        $nextQuery['sort'] = $key;
        $nextQuery['dir'] = ($currentSort === $key && $currentDirection === 'asc') ? 'desc' : 'asc';

        return $baseUrl.'?'.http_build_query($nextQuery);
    };
@endphp

@if(! $isDataDriven)
    <div {{ $attributes->class(['ui-table']) }}>
        @if($empty)
            <x-ui.state type="empty" :title="$emptyTitle" :message="$emptyMessage" />
        @else
            <div class="table-responsive">
                <table class="table table-vcenter card-table" aria-label="{{ $label }}">
                    @isset($head)<thead>{{ $head }}</thead>@endisset
                    <tbody>{{ $slot }}</tbody>
                </table>
            </div>
            @isset($footer)<div class="ui-table__footer">{{ $footer }}</div>@endisset
        @endif
    </div>
@else
    <div {{ $attributes->class(['ui-table']) }} data-ui-table="{{ $resolvedId }}">
        @if($searchable || $filterable || $toggleable)
            <div class="ui-table__toolbar">
                @if($searchable || $filterable)
                    <form class="ui-table__filters" method="GET" action="{{ $baseUrl }}" role="search">
                        @if($searchable)
                            <div class="ui-table__field ui-table__field--search">
                                <label class="visually-hidden" for="table-search-{{ $resolvedId }}">جستجو</label>
                                <input
                                    class="form-control"
                                    id="table-search-{{ $resolvedId }}"
                                    type="search"
                                    name="search"
                                    value="{{ $searchValue }}"
                                    placeholder="{{ $searchPlaceholder }}"
                                >
                            </div>
                        @endif
                        @if($filterable)
                            @foreach($filters as $filterName => $filter)
                                <div class="ui-table__field">
                                    <label class="visually-hidden" for="table-filter-{{ $filterName }}-{{ $resolvedId }}">{{ $filter['label'] }}</label>
                                    <select class="form-select" id="table-filter-{{ $filterName }}-{{ $resolvedId }}" name="{{ $filterName }}">
                                        <option value="">{{ $filter['placeholder'] ?? $filter['label'] }}</option>
                                        @foreach($filter['options'] ?? [] as $optionValue => $optionLabel)
                                            <option value="{{ $optionValue }}" @selected((string) ($filterValues[$filterName] ?? '') === (string) $optionValue)>{{ $optionLabel }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        @endif
                        @if(! empty($queryParams['sort']))
                            <input type="hidden" name="sort" value="{{ $queryParams['sort'] }}">
                        @endif
                        @if(! empty($queryParams['dir']))
                            <input type="hidden" name="dir" value="{{ $queryParams['dir'] }}">
                        @endif
                        <div class="ui-table__field ui-table__field--actions">
                            <button class="btn btn-secondary" type="submit">
                                <i class="ti ti-filter" aria-hidden="true"></i>
                                <span>اعمال</span>
                            </button>
                            <a class="btn btn-ghost-secondary" href="{{ $baseUrl }}">حذف فیلترها</a>
                        </div>
                    </form>
                @endif
                @if($toggleable)
                    <div class="dropdown ui-table__columns">
                        <button class="btn btn-ghost-secondary" type="button" id="table-cols-{{ $resolvedId }}" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ti ti-columns" aria-hidden="true"></i>
                            <span>ستون‌ها</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end" aria-labelledby="table-cols-{{ $resolvedId }}">
                            @foreach($columns as $column)
                                <label class="dropdown-item ui-table__column-toggle">
                                    <input class="form-check-input" type="checkbox" checked data-column-toggle="{{ $column['key'] ?? '' }}">
                                    <span>{{ $column['label'] }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-vcenter card-table" aria-label="{{ $label }}">
                <thead>
                    <tr>
                        @foreach($columns as $column)
                            @php
                                $columnKey = $column['key'] ?? '';
                                $columnLabel = $column['label'] ?? '';
                                $columnSortable = ! empty($column['sortable']);
                                $columnAlign = $column['align'] ?? 'start';
                            @endphp
                            <th scope="col" data-column="{{ $columnKey }}" class="ui-table__th text-{{ $columnAlign }}">
                                @if($columnSortable && $columnKey !== '')
                                    <a
                                        class="ui-table__sort {{ $currentSort === $columnKey ? 'is-active' : '' }}"
                                        href="{{ $sortUrl($columnKey) }}"
                                        aria-label="مرتب‌سازی بر اساس {{ $columnLabel }}"
                                    >
                                        <span>{{ $columnLabel }}</span>
                                        <i class="ti {{ $currentSort === $columnKey ? ($currentDirection === 'asc' ? 'ti-chevron-up' : 'ti-chevron-down') : 'ti-arrows-sort' }}" aria-hidden="true"></i>
                                    </a>
                                @else
                                    {{ $columnLabel }}
                                @endif
                            </th>
                        @endforeach
                        @if($actions)
                            <th scope="col" class="ui-table__th text-end">{{ $actionsLabel }}</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows ?? [] as $row)
                        <tr>
                            @foreach($columns as $column)
                                @php
                                    $columnKey = $column['key'] ?? '';
                                    $columnType = $column['type'] ?? 'text';
                                    $columnAlign = $column['align'] ?? 'start';
                                    $value = $columnKey !== '' ? data_get($row, $columnKey) : null;
                                @endphp
                                <td
                                    data-column="{{ $columnKey }}"
                                    class="ui-table__cell text-{{ $columnAlign }} {{ $column['class'] ?? '' }}"
                                    @if(! empty($column['ltr'])) dir="ltr" @endif
                                >
                                    @if(isset($column['render']))
                                        {{ $column['render']($row) }}
                                    @elseif($columnType === 'status')
                                        @php
                                            $rawValue = $value instanceof \BackedEnum ? $value->value : $value;
                                            $statusLabel = ($value instanceof \BackedEnum && method_exists($value, 'label'))
                                                ? $value->label()
                                                : ($column['labels'][$rawValue] ?? $rawValue);
                                            $statusVariant = $column['badge_map'][$rawValue] ?? 'neutral';
                                        @endphp
                                        @if($statusLabel !== null && $statusLabel !== '')
                                            <x-ui.badge :variant="$statusVariant">{{ $statusLabel }}</x-ui.badge>
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    @elseif($columnType === 'price')
                                        @if($value !== null && $value !== '')
                                            {{ number_format((int) $value) }} ریال
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    @elseif($columnType === 'number')
                                        {{ number_format((int) ($value ?? 0)) }}
                                    @else
                                        @if($value instanceof \BackedEnum)
                                            {{ method_exists($value, 'label') ? $value->label() : $value->value }}
                                        @elseif($value !== null && $value !== '')
                                            {{ $value }}
                                        @else
                                            <span class="text-secondary">—</span>
                                        @endif
                                    @endif
                                </td>
                            @endforeach
                            @if($actions)
                                @php($rowActions = is_callable($actions) ? $actions($row) : $actions)
                                <td class="ui-table__cell ui-table__cell--actions text-end">
                                    <div class="ui-table__actions">
                                        @foreach($rowActions as $action)
                                            @include('components.ui.partials.table-action', ['action' => $action])
                                        @endforeach
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td class="ui-table__empty-cell" colspan="{{ count($columns) + ($actions ? 1 : 0) }}">
                                <x-ui.state type="empty" :title="$emptyTitle" :message="$emptyMessage" />
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @isset($footer)<div class="ui-table__footer">{{ $footer }}</div>@endisset
    </div>
@endif