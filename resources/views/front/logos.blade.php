<section class="cb-logos"><div class="cb-logos__list">
    @foreach($data['items'] ?? [] as $item)
        @if(!empty($item['image']))
            @if(!empty($item['link']))<a href="{{ $item['link'] }}">@endif
            <img class="cb-logos__img" src="{{ $item['image'] }}" alt="{{ $item['alt'] ?? '' }}">
            @if(!empty($item['link']))</a>@endif
        @endif
    @endforeach
</div></section>
