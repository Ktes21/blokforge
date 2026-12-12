<section class="cb-info-photo">
    <div class="cb-info-photo__body">
        @if(!empty($data['title']))<h2>{{ $data['title'] }}</h2>@endif
        @if(!empty($data['text']))<p>{{ $data['text'] }}</p>@endif
        @if(!empty($data['tags']))
            <p class="cb-tags">@foreach($data['tags'] as $tag)<span class="cb-tag" @if(!empty($tag['color'])) style="background:{{ $tag['color'] }}" @endif>{{ $tag['text'] ?? '' }}</span>@endforeach</p>
        @endif
    </div>
    @if(!empty($data['image']))<img class="cb-info-photo__img" src="{{ $data['image'] }}" alt="{{ $data['image_alt'] ?? '' }}">@endif
</section>
