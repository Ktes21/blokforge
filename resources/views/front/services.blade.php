<section class="cb-services">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-services__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-services__card">
                @if(!empty($item['image']))<img class="cb-services__img" src="{{ $item['image'] }}" alt="">@endif
                @if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
                @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                @if(!empty($item['price']))<p class="cb-services__price">{{ $item['price'] }}</p>@endif
                @include('blokforge::front._button', ['button' => $item['button'] ?? []])
            </article>
        @endforeach
    </div>
</section>
