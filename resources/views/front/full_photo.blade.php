<figure class="cb-full-photo">
    @if(!empty($data['image']))<img src="{{ $data['image'] }}" alt="">@endif
    @if(!empty($data['caption']))<figcaption>{{ $data['caption'] }}</figcaption>@endif
</figure>
