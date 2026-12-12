<section class="cb-info-photo">
    <div class="cb-info-photo__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        {!! $data['body'] ?? '' !!}
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    @if(!empty($data['image']))<img class="cb-info-photo__img" src="{{ $data['image'] }}" alt="">@endif
</section>
