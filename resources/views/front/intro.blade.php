<section class="cb-intro">
    <div class="cb-intro__body">
        @if(!empty($data['title']))<h2 class="cb-intro__title">{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p class="cb-intro__text">{{ $data['text'] }}</p>@endif
        @include('blokforge::front._button', ['button' => $data['button'] ?? []])
    </div>
    @if(!empty($data['image']))
        <div class="cb-intro__photo"><img src="{{ $data['image'] }}" alt=""></div>
    @endif
</section>
