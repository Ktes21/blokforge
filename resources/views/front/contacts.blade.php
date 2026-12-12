<section class="cb-contacts">
    <div class="cb-contacts__body">
        @if(!empty($data['title']))<h2 class="cb-contacts__title">{{ $data['title'] }}</h2>@endif
        @if(!empty($data['subtitle']))<p class="cb-contacts__subtitle">{{ $data['subtitle'] }}</p>@endif
        @foreach($data['items'] ?? [] as $item)
            <p class="cb-contacts__item"><span>{{ $item['label'] ?? '' }}</span> {{ $item['value'] ?? '' }}</p>
        @endforeach
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    <div class="cb-contacts__side">
        @if(($data['side_type'] ?? 'photo') === 'map')
            {!! $data['map_embed'] ?? '' !!}
        @elseif(!empty($data['image']))
            <img src="{{ $data['image'] }}" alt="">
        @endif
    </div>
</section>
