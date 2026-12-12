<section class="cb-pricing">
    @if(!empty($data['title']))<h2 class="cb-section-title">{{ $data['title'] }}</h2>@endif
    <div class="cb-pricing__grid">
        @foreach($data['items'] ?? [] as $item)
            <article class="cb-pricing__card @if(!empty($item['featured'])) cb-pricing__card--featured @endif">
                @if(!empty($item['name']))<h3>{{ $item['name'] }}</h3>@endif
                <p class="cb-pricing__price">{{ $item['price'] ?? '' }}@if(!empty($item['period'])) <span>{{ $item['period'] }}</span>@endif</p>
                @if(!empty($item['features']))<ul>@foreach(preg_split('/\r\n|\r|\n/', $item['features']) as $f)@if(trim($f) !== '')<li>{{ trim($f) }}</li>@endif@endforeach</ul>@endif
                @include('blokforge::front._button', ['button' => $item['button'] ?? []])
            </article>
        @endforeach
    </div>
</section>
