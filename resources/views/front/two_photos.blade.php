<section class="cb-two-photos">
    @foreach($data['items'] ?? [] as $item)
        <figure class="cb-two-photos__item">
            @if(!empty($item['image']))<img class="cb-two-photos__img" src="{{ $item['image'] }}" alt="">@endif
            @if(!empty($item['caption']))<figcaption>{{ $item['caption'] }}</figcaption>@endif
        </figure>
    @endforeach
</section>
