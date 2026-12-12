<section class="cb-color-slider">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-color-slider__stage">
        @foreach($data['items'] ?? [] as $i => $item)
            @if(!empty($item['image']))<img class="cb-color-slider__photo" src="{{ $item['image'] }}" alt="{{ $item['name'] ?? '' }}" @if($i > 0) hidden @endif>@endif
        @endforeach
    </div>
    <div class="cb-color-slider__swatches">
        @foreach($data['items'] ?? [] as $item)
            <button type="button" class="cb-color-slider__swatch" style="background:{{ $item['color'] ?? '#ccc' }}" title="{{ $item['name'] ?? '' }}"></button>
        @endforeach
    </div>
</section>
