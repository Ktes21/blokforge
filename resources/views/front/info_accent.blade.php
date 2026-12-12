@php($bg = ($data['bg_mode'] ?? 'gradient') === 'gradient'
    ? 'background:linear-gradient(90deg, '.($data['bg_color'] ?? '#295eff').', '.($data['bg_color2'] ?? '#7aa2ff').')'
    : 'background:'.($data['bg_color'] ?? '#295eff'))
<section class="cb-info-accent" style="{{ $bg }}">
    <div class="cb-info-accent__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['accent_text']))
            <p class="cb-info-accent__accent">@if(!empty($data['accent_link']))<a href="{{ $data['accent_link'] }}">{{ $data['accent_text'] }}</a>@else{{ $data['accent_text'] }}@endif</p>
        @endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
    </div>
    @if(!empty($data['image']))<img class="cb-info-accent__img" src="{{ $data['image'] }}" alt="{{ $data['image_alt'] ?? '' }}">@endif
</section>
