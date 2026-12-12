<section class="cb-accent" @if(!empty($data['color'])) style="background:{{ $data['color'] }}" @endif>
    @if(!empty($data['title']))<h2 class="cb-accent__title">{{ $data['title'] }}</h2>@endif
    @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
</section>
