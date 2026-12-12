<section class="cb-links-accordion">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    @foreach($data['groups'] ?? [] as $group)
        <details class="cb-links-accordion__group">
            <summary>{{ $group['title'] ?? '' }}</summary>
            <ul>
                @foreach($group['links'] ?? [] as $link)
                    <li><a href="{{ $link['href'] ?? '#' }}" @if(!empty($link['download'])) download @endif>{{ $link['text'] ?? '' }}</a></li>
                @endforeach
            </ul>
        </details>
    @endforeach
</section>
