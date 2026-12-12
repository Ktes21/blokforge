<section class="cb-map-wrap">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-map">{!! $data['embed'] ?? '' !!}</div>
</section>
