<section class="cb-cases">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-cases__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-cases__card">
                @if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="">@endif
                @if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
                @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                @if(!empty($item['link']))<a class="cb-cases__link" href="{{ $item['link'] }}">Подробнее</a>@endif
            </article>
        @endforeach
    </div>
</section>
