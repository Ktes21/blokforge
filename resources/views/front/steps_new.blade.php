<section class="cb-steps">
    @if(!empty($data['logo']))<img class="cb-steps__logo" src="{{ $data['logo'] }}" alt="">@endif
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ol class="cb-steps__list">
        @foreach($data['items'] ?? [] as $item)<li class="cb-steps__item">{{ $item['text'] ?? '' }}</li>@endforeach
    </ol>
</section>
