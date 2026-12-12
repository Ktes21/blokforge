<section class="cb-bg-text" @if(!empty($data['image'])) style="background-image:url('{{ $data['image'] }}')" @endif>
    <div class="cb-bg-text__overlay" style="opacity:{{ ((int)($data['overlay'] ?? 50)) / 100 }}"></div>
    <div class="cb-bg-text__inner">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['subtitle']))<p class="cb-bg-text__subtitle">{{ $data['subtitle'] }}</p>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    </div>
</section>
