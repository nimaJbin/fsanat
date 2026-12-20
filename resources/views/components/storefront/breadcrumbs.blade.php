@props(['items' => []])
<nav class="storefront-breadcrumbs" aria-label="مسیر صفحه">
    <ol>
        <li><a href="{{ route('home') }}">خانه</a></li>
        @foreach($items as $item)
            <li>
                @if(! empty($item['url']))
                    <a href="{{ $item['url'] }}">{{ $item['name'] }}</a>
                @else
                    <span aria-current="page">{{ $item['name'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
