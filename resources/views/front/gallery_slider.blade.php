<section class="cb-gallery-slider">
    <div class="cb-gallery-slider__track">
        @foreach($data['items'] ?? [] as $item)
            <figure class="cb-gallery-slider__slide">
                @if(!empty($item['image']))<img src="{{ $item['image'] }}" alt="">@endif
                @if(!empty($item['caption']))<figcaption>{{ $item['caption'] }}</figcaption>@endif
            </figure>
        @endforeach
    </div>
</section>
