<section class="cb-links-list">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ul>
        @foreach($data['items'] ?? [] as $item)
            <li><a href="{{ $item['href'] ?? '#' }}" @if(!empty($item['download'])) download @endif>{{ $item['text'] ?? '' }}</a></li>
        @endforeach
    </ul>
</section>
