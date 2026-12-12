<section class="cb-files">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ul class="cb-files__list">
        @foreach($data['items'] ?? [] as $item)
            <li><a href="{{ $item['url'] ?? '#' }}" download>{{ $item['title'] ?? '' }}</a>@if(!empty($item['meta'])) <span>{{ $item['meta'] }}</span>@endif</li>
        @endforeach
    </ul>
</section>
