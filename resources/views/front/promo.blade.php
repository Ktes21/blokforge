<section class="cb-promo" @if(!empty($data['bg_color'])) style="background:{{ $data['bg_color'] }}" @endif>
    <div class="cb-promo__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @foreach($data['buttons'] ?? [] as $btn)
            @include('blokforge::front._button', ['button' => $btn['button'] ?? []])
        @endforeach
    </div>
    <div class="cb-promo__photos">
        @if(!empty($data['image']))<img class="cb-promo__img" src="{{ $data['image'] }}" alt="{{ $data['image_alt'] ?? '' }}">@endif
        @if(!empty($data['image2']))<img class="cb-promo__img" src="{{ $data['image2'] }}" alt="{{ $data['image2_alt'] ?? '' }}">@endif
    </div>
</section>
