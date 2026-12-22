<section class="cb-steps">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ol class="cb-steps__list">
        @foreach($data['items'] ?? [] as $item)
            <li class="cb-steps__item">@if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif</li>
        @endforeach
        @if(!empty($data['final_title']))
            <li class="cb-steps__item cb-steps__item--final" @if(!empty($data['final_color'])) style="background:{{ $data['final_color'] }}" @endif><h3>{{ $data['final_title'] }}</h3></li>
        @endif
    </ol>
</section>
