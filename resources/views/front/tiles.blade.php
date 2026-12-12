<section class="cb-tiles" @if(!empty($data['bg_color'])) style="background:{{ $data['bg_color'] }}" @endif>
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    @if(!empty($data['description']))<p class="cb-tiles__desc">{{ $data['description'] }}</p>@endif
    <div class="cb-tiles__grid @if(!empty($data['show_numbers'])) cb-tiles__grid--numbered @endif">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-tiles__item">
                @if(!empty($item['image']))<img class="cb-tiles__img" src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}">@endif
                @if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
                @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
            </article>
        @endforeach
    </div>
</section>
