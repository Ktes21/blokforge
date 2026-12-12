<section class="cb-files">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <ul class="cb-files__list">
        @foreach($data['items'] ?? [] as $item)
            @php($ext = !empty($item['file']) ? strtoupper(pathinfo($item['file'], PATHINFO_EXTENSION)) : '')
            <li><a href="{{ $item['file'] ?? '#' }}" download>{{ $item['title'] ?? '' }}</a>@if($ext)<span class="cb-files__ext">{{ $ext }}</span>@endif</li>
        @endforeach
    </ul>
</section>
