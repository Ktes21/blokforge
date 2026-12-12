<section class="cb-tabs" style="--cb-tab-active:{{ $data['color_active'] ?? '#295eff' }};--cb-tab-inactive:{{ $data['color_inactive'] ?? '#f4f4f4' }}">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-tabs__nav">
        @foreach($data['items'] ?? [] as $i => $item)<button type="button" class="cb-tabs__tab @if($i===0) cb-tabs__tab--active @endif">{{ $item['label'] ?? '' }}</button>@endforeach
    </div>
    @foreach($data['items'] ?? [] as $i => $item)
        <div class="cb-tabs__panel" @if($i > 0) hidden @endif>
            @if(!empty($item['title']))<h3>{{ $item['title'] }}</h3>@endif
            @if(!empty($item['text']))<p>{{ $item['text'] }}</p>@endif
            @if(!empty($item['image']))<img class="cb-tabs__photo" src="{{ $item['image'] }}" alt="{{ $item['title'] ?? '' }}">@endif
        </div>
    @endforeach
</section>
