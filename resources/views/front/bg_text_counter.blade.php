<section class="cb-bg-counter" @if(!empty($data['image'])) style="background-image:url('{{ $data['image'] }}')" @endif>
    <div class="cb-bg-text__overlay" style="opacity:{{ ((int)($data['overlay'] ?? 50)) / 100 }}"></div>
    <div class="cb-bg-counter__inner">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['subtitle']))<p class="cb-bg-text__subtitle">{{ $data['subtitle'] }}</p>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    </div>
    @if(!empty($data['items']))
        <div class="cb-bg-counter__panel">
            @foreach($data['items'] as $item)
                <div class="cb-bg-counter__item"><strong>{{ $item['value'] ?? '' }}</strong><span>{{ $item['caption'] ?? '' }}</span></div>
            @endforeach
        </div>
    @endif
</section>
