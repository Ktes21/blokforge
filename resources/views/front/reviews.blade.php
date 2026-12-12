<section class="cb-reviews">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-reviews__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-reviews__card">
                <p class="cb-reviews__rating">{{ str_repeat('★', (int)($item['rating'] ?? 5)) }}</p>
                @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
                <p class="cb-reviews__author">
                    @if(!empty($item['photo']))<img src="{{ $item['photo'] }}" alt="">@endif
                    <span>{{ $item['author'] ?? '' }}@if(!empty($item['date'])) · {{ $item['date'] }}@endif</span>
                </p>
            </article>
        @endforeach
    </div>
</section>
