<section class="cb-gallery-slider">
    <div class="cb-gallery-slider__track">
        @foreach($data['items'] ?? [] as $item)
            <figure class="cb-gallery-slider__slide">
                @if(!empty($item['link']))<a href="{{ $item['link'] }}">@endif
                @if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="">@endif
                @if(!empty($item['link']))</a>@endif
            </figure>
        @endforeach
    </div>
</section>
