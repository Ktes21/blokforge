<section class="cb-photo-desc-row">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-photo-desc-row__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-photo-desc-row__card">
                @if(!empty($item['image']))<img class="cb-photo-desc-row__img" src="{{ $item['image'] }}" alt="">@endif
                @if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
                @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
            </article>
        @endforeach
    </div>
</section>
