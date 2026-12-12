<section class="cb-info-accent">
    <div class="cb-info-accent__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    @if(!empty($data['image']))<img class="cb-info-accent__img" src="{{ $data['image'] }}" alt="">@endif
</section>
