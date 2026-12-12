<section class="cb-photo-text @if(!empty($data['reverse'])) cb-photo-text--reverse @endif">
    @if(!empty($data['image']))<img class="cb-photo-text__img" src="{{ $data['image'] }}" alt="">@endif
    <div class="cb-photo-text__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
</section>
