<section class="cb-promo">
    <div class="cb-promo__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    @if(!empty($data['images']))
        <div class="cb-promo__collage">@foreach($data['images'] as $im)@if(!empty($im['image']))<img class="cb-promo__collage-img" src="{{ $im['image'] }}" alt="">@endif@endforeach</div>
    @elseif(!empty($data['image']))
        <img class="cb-promo__img" src="{{ $data['image'] }}" alt="">
    @endif
</section>
