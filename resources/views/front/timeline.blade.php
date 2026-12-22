<section class="cb-timeline">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ol class="cb-timeline__list">
        @foreach($data['items'] ?? [] as $item)
            <li class="cb-timeline__item">
                <span class="cb-timeline__date">{{ $item['date'] ?? '' }}</span>
                <div>@if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif</div>
            </li>
        @endforeach
    </ol>
</section>
