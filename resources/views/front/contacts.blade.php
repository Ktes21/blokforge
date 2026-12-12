<section class="cb-contacts">
    <div class="cb-contacts__body">
        @if(!empty($data['title']))<h2 class="cb-contacts__title">{{ $data['title'] }}</h2>@endif
        @if(!empty($data['subtitle']))<p class="cb-contacts__subtitle">{{ $data['subtitle'] }}</p>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @foreach($data['items'] ?? [] as $item)
            <p class="cb-contacts__item cb-contacts__item--{{ $item['icon'] ?? 'none' }}">@if(!empty($item['label']))<span>{{ $item['label'] }}</span> @endif{{ $item['value'] ?? '' }}</p>
        @endforeach
        @if(!empty($data['socials']))
            <p class="cb-contacts__socials">@foreach($data['socials'] as $s)<a class="cb-social cb-social--{{ $s['icon'] ?? '' }}" href="{{ $s['link'] ?? '#' }}" rel="noopener" target="_blank">{{ $s['icon'] ?? '' }}</a>@endforeach</p>
        @endif
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    <div class="cb-contacts__side">
        @if(($data['side_type'] ?? 'photo') === 'map')
            {!! $data['map_embed'] ?? '' !!}
        @elseif(!empty($data['image']))
            <img src="{{ $data['image'] }}" alt="{{ $data['image_alt'] ?? '' }}">
        @endif
    </div>
</section>
